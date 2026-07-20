<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\PrefixeModel;

class Prefixe extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new PrefixeModel();
        $data['prefixes'] = $model->findAll();
        return view('operateur/prefixes', $data);
    }

    public function store()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $prefixe = $this->request->getPost('prefixe');

        if (empty($prefixe)) {
            return redirect()->back()->with('error', 'Préfixe invalide');
        }

        $model = new PrefixeModel();
        
        // Vérifier si le préfixe existe déjà
        $existing = $model->where('prefixe', $prefixe)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Ce préfixe existe déjà');
        }

        $model->insert(['prefixe' => $prefixe]);
        return redirect()->to('/operateur/prefixes')->with('success', 'Préfixe ajouté avec succès');
    }

    public function delete($id)
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new PrefixeModel();
        $model->delete($id);
        return redirect()->to('/operateur/prefixes')->with('success', 'Préfixe supprimé');
    }
}