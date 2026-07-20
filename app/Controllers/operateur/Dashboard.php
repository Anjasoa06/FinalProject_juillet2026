<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\BaremeModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $clientModel = new ClientModel();
        $transactionModel = new TransactionModel();
        $baremeModel = new BaremeModel();

        $data = [
            'total_clients' => $clientModel->countAll(),
            'total_transactions' => $transactionModel->countAll(),
            'total_gains' => $transactionModel->selectSum('frais')->get()->getRow()->frais ?? 0,
            'total_solde' => $clientModel->selectSum('solde')->get()->getRow()->solde ?? 0,
            'recent_transactions' => $transactionModel->orderBy('created_at', 'DESC')->limit(10)->find()
        ];

        return view('operateur/dashboard', $data);
    }
}