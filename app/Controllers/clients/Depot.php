<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;
use App\Models\EpargneModel;

class Depot extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('clients/depot');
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

        // Recuperer le type DEPOT
        $typeModel = new TypeOperationModel();
        $typeDepot = $typeModel->where('code', 'DEPOT')->first();

        if (!$typeDepot) {
            return redirect()->back()->with('error', 'Type d\'operation DEPOT non trouve');
        }

        $pourcentageEpargne = $client['pourcentage_epargne'] ?? 0;
        $montantEpargne = ($montant * $pourcentageEpargne) /100;
        $montantPrincipal = $montant - $montantEpargne;
        $soldeAvant = $client['solde'];
        $soldeApres = $soldeAvant + $montant;

        
        // Enregistrer la transaction
        $transactionModel = new TransactionModel();
        $transactionModel->insert([
            'reference' => 'DEP_' . date('YmdHis') . '_' . $clientId,
            'type_operation_id' => $typeDepot['id'],
            'expediteur_id' => $clientId,
            'destinataire_id' => null,
            'montant' => $montant,
            'frais' => 0,
            'montant_total' => $montant,
            'solde_avant' => $soldeAvant,
            'solde_apres' => $soldeApres,
            'description' => 'Depot de ' . number_format($montant, 0, ',', ' ') . ' AR',
            'statut' => 'reussie'
        ]);

        // Mettre a jour le solde
        $clientModel->update($clientId, ['solde' => $soldeApres]);

        return redirect()->to('/dashboard')->with('success', 'Depot de ' . number_format($montant, 0, ',', ' ') . ' AR effectue avec succes');
    }
}