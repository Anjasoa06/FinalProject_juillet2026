<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class Client extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new ClientModel();
        $data['clients'] = $model->orderBy('id', 'DESC')->findAll();
        
        return view('operateur/clients', $data);
    }

    public function show($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $clientModel = new ClientModel();
        $transactionModel = new TransactionModel();

        $client = $clientModel->find($id);
        $transactions = $transactionModel
            ->where('expediteur_id', $id)
            ->orWhere('destinataire_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('operateur/client_detail', [
            'client' => $client,
            'transactions' => $transactions
        ]);
    }

    public function toggle($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new ClientModel();
        $client = $model->find($id);
        
        if ($client) {
            $newStatus = $client['statut'] == 'actif' ? 'inactif' : 'actif';
            $model->update($id, ['statut' => $newStatus]);
        }

        return redirect()->to('/operateur/clients')->with('success', 'Statut modifié');
    }
}