<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;

class Gain extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $transactionModel = new TransactionModel();
        $typeModel = new TypeOperationModel();

        // Gains par type d'opération
        $gains = $transactionModel
            ->select('types_operations.code, types_operations.libelle, COUNT(transactions.id) as nombre, SUM(transactions.frais) as total_frais')
            ->join('types_operations', 'types_operations.id = transactions.type_operation_id')
            ->groupBy('transactions.type_operation_id')
            ->findAll();

        // Total des gains
        $total_gains = $transactionModel->selectSum('frais')->get()->getRow()->frais ?? 0;

        // Nombre total de transactions
        $total_transactions = $transactionModel->countAll();

        // Gains par jour (derniers 30 jours)
        $gains_journaliers = $transactionModel
            ->select('DATE(created_at) as date, SUM(frais) as total_frais, COUNT(*) as nombre')
            ->where('created_at >=', date('Y-m-d', strtotime('-30 days')))
            ->groupBy('DATE(created_at)')
            ->orderBy('date', 'DESC')
            ->findAll();

        $data = [
            'gains' => $gains,
            'total_gains' => $total_gains,
            'total_transactions' => $total_transactions,
            'gains_journaliers' => $gains_journaliers
        ];

        return view('operateur/gains', $data);
    }

    public function detail($typeId)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $transactionModel = new TransactionModel();
        
        $transactions = $transactionModel
            ->where('type_operation_id', $typeId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->response->setJSON($transactions);
    }
}