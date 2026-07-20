<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;
use App\Models\BaremeFraisModel;

class Retrait extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('clients/retrait');
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $montant = $this->request->getPost('montant');

        // Validation
        if (empty($montant) || !is_numeric($montant) || $montant <= 0) {
            return redirect()->back()->with('error', 'Montant invalide');
        }

        $clientId = session()->get('client_id');
        $clientModel = new ClientModel();
        $client = $clientModel->find($clientId);

        // Recuperer le type RETRAIT
        $typeModel = new TypeOperationModel();
        $typeRetrait = $typeModel->where('code', 'RETRAIT')->first();

        if (!$typeRetrait) {
            return redirect()->back()->with('error', 'Type d\'operation RETRAIT non trouve');
        }

        // Calculer les frais
        $baremeModel = new BaremeFraisModel();
        $bareme = $baremeModel
            ->where('type_operation_id', $typeRetrait['id'])
            ->where('montant_min <=', $montant)
            ->where('montant_max >=', $montant)
            ->first();

        if (!$bareme) {
            return redirect()->back()->with('error', 'Aucun bareme de frais trouve pour ce montant');
        }

        $frais = ($montant * $bareme['taux_pourcentage']) / 100;
        $montantTotal = $montant + $frais;

        // Verifier le solde
        if ($client['solde'] < $montantTotal) {
            return redirect()->back()->with('error', 'Solde insuffisant. Solde actuel: ' . number_format($client['solde'], 0, ',', ' ') . ' AR');
        }

        $soldeAvant = $client['solde'];
        $soldeApres = $soldeAvant - $montantTotal;

        // Enregistrer la transaction
        $transactionModel = new TransactionModel();
        $transactionModel->insert([
            'reference' => 'RET_' . date('YmdHis') . '_' . $clientId,
            'type_operation_id' => $typeRetrait['id'],
            'expediteur_id' => $clientId,
            'destinataire_id' => null,
            'montant' => $montant,
            'frais' => $frais,
            'montant_total' => $montantTotal,
            'solde_avant' => $soldeAvant,
            'solde_apres' => $soldeApres,
            'description' => 'Retrait de ' . number_format($montant, 0, ',', ' ') . ' AR (Frais: ' . number_format($frais, 0, ',', ' ') . ' AR)',
            'statut' => 'reussie'
        ]);

        // Mettre a jour le solde
        $clientModel->update($clientId, ['solde' => $soldeApres]);

        return redirect()->to('/dashboard')->with('success', 'Retrait de ' . number_format($montant, 0, ',', ' ') . ' AR effectue avec succes. Frais: ' . number_format($frais, 0, ',', ' ') . ' AR');
    }
}