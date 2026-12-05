<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\BaremeFraisModel;
use App\Models\ClientModel;
use App\Models\CommissionInterOperateurModel;
use App\Models\OperateurModel;
use App\Models\PrefixeModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;

class Transfert extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('clients/transfert');
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $numeroInput = trim($this->request->getPost('numeros'));
        $montantTotal = $this->request->getPost('montant');

        // Validation
        if (empty($numeroInput)) {
            return redirect()->back()->with('error', 'Veuillez saisir au moins un numero');
        }

        // Separer les numeros
        $numeros = array_map('trim', explode(',', $numeroInput));
        $numeros = array_filter($numeros, function($n) {
            return !empty($n) && preg_match('/^[0-9]{10}$/', $n);
        });

        if (empty($numeros)) {
            return redirect()->back()->with('error', 'Format de numero invalide. Utilisez: 0341234567, 0341234568');
        }

        if (empty($montantTotal) || !is_numeric($montantTotal) || $montantTotal <= 0) {
            return redirect()->back()->with('error', 'Montant total invalide');
        }

        $paiementDirect = $this->request->getPost('payer_directement') !== '0';

        $clientId = session()->get('client_id');
        $clientModel = new ClientModel();
        $client = $clientModel->find($clientId);

        // Identifier les operateurs source et destination via les prefixe
        $prefixModel = new \App\Models\PrefixeModel();
        $operateurModel = new OperateurModel();
        $operateurPrincipal = $operateurModel->getByCode('OPR');
        $operateurExpediteur = $prefixModel->getOperateurByNumero($client['numero']);
        $operateurExpediteurId = $operateurExpediteur['operateur_id'] ?? ($operateurPrincipal['id'] ?? null);

        $operateurDestinataireId = null;
        $destinatairePrefixe = null;

        foreach ($numeros as $numero) {
            $operateurDestinataire = $prefixModel->getOperateurByNumero($numero);
            if (!$operateurDestinataire || empty($operateurDestinataire['operateur_id'])) {
                return redirect()->back()->with('error', 'Le numero ' . $numero . ' n\'a pas de prefixe operateur configure');
            }

            if ($operateurDestinataireId === null) {
                $operateurDestinataireId = (int) $operateurDestinataire['operateur_id'];
                $destinatairePrefixe = substr($numero, 0, 3);
                continue;
            }

            if ((int) $operateurDestinataire['operateur_id'] !== $operateurDestinataireId) {
                return redirect()->back()->with('error', 'Tous les numeros doivent appartenir au meme operateur');
            }
        }

        if (!$operateurDestinataireId) {
            return redirect()->back()->with('error', 'Impossible de determiner l\'operateur de destination');
        }

        // Verifier que les prefixes des destinataires existent bien dans la configuration
        foreach ($numeros as $numero) {
            $prefixe = substr($numero, 0, 3);
            if (!$prefixModel->findByPrefixe($prefixe)) {
                return redirect()->back()->with('error', 'Le prefixe ' . $prefixe . ' du numero ' . $numero . ' n\'est pas configure');
            }
        }

        // Recuperer le type TRANSFERT
        $typeModel = new TypeOperationModel();
        $typeTransfert = $typeModel->where('code', 'TRANSFERT')->first();

        if (!$typeTransfert) {
            return redirect()->back()->with('error', 'Type d\'operation TRANSFERT non trouve');
        }

        // Calculer le montant par destinataire
        $nbDestinataires = count($numeros);
        $montantParDestinataire = floor($montantTotal / $nbDestinataires);

        if ($montantParDestinataire < 100) {
            return redirect()->back()->with('error', 'Le montant par destinataire est inferieur a 100 AR. Minimum: ' . (100 * $nbDestinataires) . ' AR');
        }

        // Calculer les frais pour un seul transfert
        $baremeModel = new BaremeFraisModel();
        $bareme = $baremeModel
            ->where('type_operation_id', $typeTransfert['id'])
            ->where('montant_min <=', $montantParDestinataire)
            ->where('montant_max >=', $montantParDestinataire)
            ->first();

        if (!$bareme) {
            return redirect()->back()->with('error', 'Aucun bareme de frais trouve pour ce montant');
        }

        $fraisParTransfert = ($montantParDestinataire * $bareme['taux_pourcentage']) / 100 + ($bareme['frais_fixe'] ?? 0);
        $fraisTotal = $fraisParTransfert * $nbDestinataires;
        
        $estInterOperateur = 0;
        $commissionParTransfert = 0;
        
        // Si destination est un autre operateur, calculer la commission en plus des frais normaux
        if ($operateurExpediteurId && $operateurDestinataireId && (int) $operateurExpediteurId !== (int) $operateurDestinataireId) {
            $estInterOperateur = 1;
            $commissionRow = db_connect()->table('commissions_inter_operateurs')
                ->where('operateur_source_id', (int) $operateurExpediteurId)
                ->where('operateur_destination_id', (int) $operateurDestinataireId)
                ->where('actif', 1)
                ->get()
                ->getRowArray();

            if ($commissionRow) {
                $commissionParTransfert = max(0, ((float) $montantParDestinataire * (float) $commissionRow['pourcentage']) / 100 + (float) $commissionRow['frais_fixe']);
            }
        }
        
        $commissionTotal = $commissionParTransfert * $nbDestinataires;
        $montantTotalAvecFrais = $montantTotal + $fraisTotal + $commissionTotal;

        // Verifier le solde de l'expediteur
        if ($client['solde'] < $montantTotalAvecFrais) {
            return redirect()->back()->with('error', 'Solde insuffisant. Solde actuel: ' . number_format($client['solde'], 0, ',', ' ') . ' AR - Total requis: ' . number_format($montantTotalAvecFrais, 0, ',', ' ') . ' AR');
        }

        // Verifier que tous les destinataires existent
        $destinataires = [];
        foreach ($numeros as $numero) {
            $destinataire = $clientModel->findByNumero($numero);
            if (!$destinataire) {
                return redirect()->back()->with('error', 'Le numero ' . $numero . ' n\'existe pas');
            }
            if ($destinataire['id'] == $clientId) {
                return redirect()->back()->with('error', 'Vous ne pouvez pas vous transferer a vous-meme');
            }
            $destinataires[] = $destinataire;
        }

        $soldeAvant = $client['solde'];
        $soldeApres = $soldeAvant - $montantTotalAvecFrais;

        // Effectuer les transferts
        $transactionModel = new TransactionModel();
        $transfertsReussis = 0;
        $erreurs = [];

        foreach ($destinataires as $index => $destinataire) {
            try {
                // Enregistrer la transaction
                $transactionModel->insert([
                    'reference' => 'TRA_' . date('YmdHis') . '_' . $clientId . '_' . ($index + 1),
                    'type_operation_id' => $typeTransfert['id'],
                    'expediteur_id' => $clientId,
                    'destinataire_id' => $destinataire['id'],
                    'montant' => $montantParDestinataire,
                    'frais' => $fraisParTransfert,
                    'montant_total' => $montantParDestinataire + $fraisParTransfert,
                    'solde_avant' => $soldeAvant,
                    'solde_apres' => $soldeApres,
                    'description' => 'Transfert de ' . number_format($montantParDestinataire, 0, ',', ' ') . ' AR a ' . ($destinataire['prenom'] ?? '') . ' ' . ($destinataire['nom'] ?? $destinataire['numero']),
                    'statut' => 'reussie',
                    'operateur_destinataire_id' => $operateurDestinataireId,
                    'commission_inter_operateur' => $commissionParTransfert,
                    'est_inter_operateur' => $estInterOperateur
                ]);

                // Mettre a jour le solde du destinataire
                $soldeDestinataireAvant = $destinataire['solde'];
                $soldeDestinataireApres = $soldeDestinataireAvant + $montantParDestinataire;
                $clientModel->update($destinataire['id'], ['solde' => $soldeDestinataireApres]);

                $transfertsReussis++;
            } catch (\Exception $e) {
                $erreurs[] = $destinataire['numero'] . ': ' . $e->getMessage();
            }
        }

        // Mettre a jour le solde de l'expediteur
        $clientModel->update($clientId, ['solde' => $soldeApres]);

        $message = 'Transferts multiples effectues avec succes. ';
        $message .= $transfertsReussis . ' sur ' . $nbDestinataires . ' reussis. ';
        $message .= 'Montant total: ' . number_format($montantTotal, 0, ',', ' ') . ' AR. ';
        $message .= 'Frais totaux: ' . number_format($fraisTotal, 0, ',', ' ') . ' AR.';
        if ($paiementDirect) {
            $message .= ' Paiement direct des frais et commissions active.';
        }

        if (!empty($erreurs)) {
            $message .= ' Erreurs: ' . implode('; ', $erreurs);
        }

        return redirect()->to('/dashboard')->with('success', $message);
    }
}