<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\CommissionInterOperateurModel;
use App\Models\OperateurModel;

class Commission extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new CommissionInterOperateurModel();
        $operateurModel = new OperateurModel();
        
        $data['commissions'] = $model->getWithOperateurs();
        $data['operateurs'] = $operateurModel->getActifs();
        
        return view('operateur/commissions', $data);
    }

    public function store()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $sourceId = $this->request->getPost('operateur_source_id');
        $destinationId = $this->request->getPost('operateur_destination_id');
        $pourcentage = $this->request->getPost('pourcentage');
        $fraisFixe = $this->request->getPost('frais_fixe') ?? 0;

        if (empty($sourceId) || empty($destinationId) || empty($pourcentage)) {
            return redirect()->back()->with('error', 'Tous les champs sont obligatoires');
        }

        if ($sourceId == $destinationId) {
            return redirect()->back()->with('error', 'Source et destination doivent être différents');
        }

        if ($pourcentage < 0) {
            return redirect()->back()->with('error', 'Le pourcentage doit être >= 0');
        }

        $model = new CommissionInterOperateurModel();
        
        $existing = $model->where('operateur_source_id', $sourceId)
                          ->where('operateur_destination_id', $destinationId)
                          ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Cette commission existe déjà');
        }

        $model->insert([
            'operateur_source_id' => $sourceId,
            'operateur_destination_id' => $destinationId,
            'pourcentage' => $pourcentage,
            'frais_fixe' => $fraisFixe,
            'actif' => 1
        ]);

        return redirect()->to('/operateur/commissions')->with('success', 'Commission ajoutée');
    }

    public function delete($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new CommissionInterOperateurModel();
        $model->delete($id);

        return redirect()->to('/operateur/commissions')->with('success', 'Commission supprimée');
    }

    public function toggle($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new CommissionInterOperateurModel();
        $commission = $model->find($id);
        
        if ($commission) {
            $newStatus = $commission['actif'] ? 0 : 1;
            $model->update($id, ['actif' => $newStatus]);
        }

        return redirect()->to('/operateur/commissions')->with('success', 'Statut modifié');
    }
}