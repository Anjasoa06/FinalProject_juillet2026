<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\TypeOperationsModel;

class TypeOperation extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new TypeOperationsModel();
        $data['types'] = $model->findAll();
        return view('operateur/types', $data);
    }

    public function store()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $code = $this->request->getPost('code');
        $libelle = $this->request->getPost('libelle');
        $description = $this->request->getPost('description');

        if (empty($code) || empty($libelle)) {
            return redirect()->back()->with('error', 'Code et libellé obligatoires');
        }

        $model = new TypeOperationModel();
        $model->insert([
            'code' => strtoupper($code),
            'libelle' => $libelle,
            'description' => $description
        ]);

        return redirect()->to('/operateur/types')->with('success', 'Type ajouté');
    }

    public function update($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new TypeOperationModel();
        $data = [
            'libelle' => $this->request->getPost('libelle'),
            'description' => $this->request->getPost('description'),
            'actif' => $this->request->getPost('actif') ? 1 : 0
        ];

        $model->update($id, $data);
        return redirect()->to('/operateur/types')->with('success', 'Type modifié');
    }

    public function delete($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new TypeOperationModel();
        $model->delete($id);
        return redirect()->to('/operateur/types')->with('success', 'Type supprimé');
    }
}