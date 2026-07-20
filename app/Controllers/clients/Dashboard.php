<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $clientId = session()->get('client_id');
        
        $clientModel = new ClientModel();
        $client = $clientModel->find($clientId);

        $transactionModel = new TransactionModel();
        $transactions = $transactionModel
            ->where('expediteur_id', $clientId)
            ->orWhere('destinataire_id', $clientId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->find();

        return view('clients/dashboard', [
            'client' => $client,
            'transactions' => $transactions
        ]);
    }
}