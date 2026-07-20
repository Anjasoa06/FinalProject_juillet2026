<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\CommissionInterOperateurModel;
use App\Models\OperateurModel;
use App\Models\PrefixeModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;
use App\Models\BaremeFraisModel;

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

        $numeroDestinataire = $this->request->getPost('numero');
        $montant = $this->request->getPost('montant');

        // Validation
        if (empty($numeroDestinataire) || !preg_match('/^[0-9]{10}$/', $numeroDestinataire)) {
            return redirect()->back()->with('error', 'Numero du destinataire invalide');
        }

        if (empty($montant) || !is_numeric($montant) || $montant <= 0) {
            return redirect()->back()->with('error', 'Montant invalide');
        }

        $clientId = session()->get('client_id');
        $clientModel = new ClientModel();
        $client = $clientModel->find($clientId);

        // Verifier que ce n'est pas soi-meme
        if ($client['numero'] == $numeroDestinataire) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas vous transferer a vous-meme');
        }

        // Verifier que le destinataire existe
        $destinataire = $clientModel->findByNumero($numeroDestinataire);

        if (!$destinataire) {
            return redirect()->back()->with('error', 'Numero du destinataire non trouve');
        }

        // Recuperer le type TRANSFERT
        $typeModel = new TypeOperationModel();
        $typeTransfert = $typeModel->where('code', 'TRANSFERT')->first();

        if (!$typeTransfert) {
            return redirect()->back()->with('error', 'Type d\'operation TRANSFERT non trouve');
        }

        // Calculer les frais
        $baremeModel = new BaremeFraisModel();
        $bareme = $baremeModel
            ->where('type_operation_id', $typeTransfert['id'])
            ->where('montant_min <=', $montant)
            ->where('montant_max >=', $montant)
            ->first();

        if (!$bareme) {
            return redirect()->back()->with('error', 'Aucun bareme de frais trouve pour ce montant');
        }

        $frais = ($montant * $bareme['taux_pourcentage']) / 100;

        $prefixeModel = new PrefixeModel();
        $operateurExpediteur = $prefixeModel->getOperateurByNumero($client['numero']);
        $operateurDestinataire = $prefixeModel->getOperateurByNumero($numeroDestinataire);

        $operateurModel = new OperateurModel();
        $operateurPrincipal = $operateurModel->getByCode('OPR');

        $operateurExpediteurId = $operateurExpediteur['operateur_id'] ?? ($operateurPrincipal['id'] ?? null);
        $operateurDestinataireId = $operateurDestinataire['operateur_id'] ?? null;

        $commission = 0;
        $estInterOperateur = 0;

        if ($operateurExpediteurId && $operateurDestinataireId && (int) $operateurExpediteurId !== (int) $operateurDestinataireId) {
            $estInterOperateur = 1;

            $commissionModel = new CommissionInterOperateurModel();
            $commission = (float) $commissionModel->calculateCommission(
                $montant,
                (int) $operateurExpediteurId,
                (int) $operateurDestinataireId
            );
        }

        $montantTotal = $montant + $frais + $commission;

        // Verifier le solde de l'expediteur
        if ($client['solde'] < $montantTotal) {
            return redirect()->back()->with('error', 'Solde insuffisant. Solde actuel: ' . number_format($client['solde'], 0, ',', ' ') . ' AR');
        }

        // Preparer les soldes
        $soldeAvantEmetteur = $client['solde'];
        $soldeApresEmetteur = $soldeAvantEmetteur - $montantTotal;
        $soldeAvantDestinataire = $destinataire['solde'];
        $soldeApresDestinataire = $soldeAvantDestinataire + $montant;

        // Enregistrer la transaction
        $transactionModel = new TransactionModel();
        $transactionModel->insert([
            'reference' => 'TRA_' . date('YmdHis') . '_' . $clientId,
            'type_operation_id' => $typeTransfert['id'],
            'expediteur_id' => $clientId,
            'destinataire_id' => $destinataire['id'],
            'montant' => $montant,
            'frais' => $frais,
            'montant_total' => $montantTotal,
            'solde_avant' => $soldeAvantEmetteur,
            'solde_apres' => $soldeApresEmetteur,
            'description' => 'Transfert de ' . number_format($montant, 0, ',', ' ') . ' AR a ' . $destinataire['nom'] . ' ' . $destinataire['prenom'],
            'statut' => 'reussie',
            'operateur_destinataire_id' => $operateurDestinataireId,
            'commission_inter_operateur' => $commission,
            'est_inter_operateur' => $estInterOperateur
        ]);

        // Mettre a jour les soldes
        $clientModel->update($clientId, ['solde' => $soldeApresEmetteur]);
        $clientModel->update($destinataire['id'], ['solde' => $soldeApresDestinataire]);

        return redirect()->to('/dashboard')->with('success', 'Transfert de ' . number_format($montant, 0, ',', ' ') . ' AR a ' . $destinataire['nom'] . ' ' . $destinataire['prenom'] . ' effectue avec succes');
    }
}