<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\BaremeModel;
use App\Models\TypeOperationModel;

class Bareme extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $baremeModel = new BaremeModel();
        $typeModel = new TypeOperationModel();

        $data['baremes'] = $baremeModel->getWithType();
        $data['types'] = $typeModel->findAll();
        
        return view('operateur/baremes', $data);
    }

    public function store()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $data = [
            'type_operation_id' => $this->request->getPost('type_operation_id'),
            'montant_min' => $this->request->getPost('montant_min'),
            'montant_max' => $this->request->getPost('montant_max'),
            'taux_pourcentage' => $this->request->getPost('taux_pourcentage'),
            'frais_fixe' => $this->request->getPost('frais_fixe') ?? 0
        ];

        if (empty($data['type_operation_id']) || empty($data['montant_min']) || empty($data['montant_max'])) {
            return redirect()->back()->with('error', 'Tous les champs sont obligatoires');
        }

        $model = new BaremeModel();
        $model->insert($data);

        return redirect()->to('/operateur/baremes')->with('success', 'Barème ajouté');
    }

    public function update($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $data = [
            'montant_min' => $this->request->getPost('montant_min'),
            'montant_max' => $this->request->getPost('montant_max'),
            'taux_pourcentage' => $this->request->getPost('taux_pourcentage'),
            'frais_fixe' => $this->request->getPost('frais_fixe') ?? 0,
            'actif' => $this->request->getPost('actif') ? 1 : 0
        ];

        $model = new BaremeModel();
        $model->update($id, $data);

        return redirect()->to('/operateur/baremes')->with('success', 'Barème modifié');
    }

    public function delete($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new BaremeModel();
        $model->delete($id);

        return redirect()->to('/operateur/baremes')->with('success', 'Barème supprimé');
    }
}