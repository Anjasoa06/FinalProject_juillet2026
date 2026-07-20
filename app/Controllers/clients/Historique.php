<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\ClientModel;

class Historique extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $clientId = session()->get('client_id');
        
        $transactionModel = new TransactionModel();
        $transactions = $transactionModel
            ->where('expediteur_id', $clientId)
            ->orWhere('destinataire_id', $clientId)
            ->orderBy('created_at', 'DESC')
            ->find();

        // Recuperer les noms des clients pour l'affichage
        $clientModel = new ClientModel();
        $clients = $clientModel->findAll();
        $clientMap = [];
        foreach ($clients as $c) {
            $clientMap[$c['id']] = ($c['nom'] ?? '') . ' ' . ($c['prenom'] ?? '');
        }

        return view('clients/historique', [
            'transactions' => $transactions,
            'clientMap' => $clientMap
        ]);
    }
}