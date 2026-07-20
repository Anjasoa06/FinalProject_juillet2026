<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\PrefixeModel;
use App\Models\OperateurModel;

class Prefixe extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $model = new PrefixeModel();
        $operateurModel = new OperateurModel();
        
        $data['prefixes'] = $model->getWithOperateur();
        $data['operateurs'] = $operateurModel->findAll();
        
        return view('operateur/prefixes', $data);
    }

    public function store()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $prefixe = $this->request->getPost('prefixe');
        $operateurId = $this->request->getPost('operateur_id');

        if (empty($prefixe) || empty($operateurId)) {
            return redirect()->back()->with('error', 'Préfixe et opérateur obligatoires');
        }

        if (!preg_match('/^[0-9]{3}$/', $prefixe)) {
            return redirect()->back()->with('error', 'Le préfixe doit être composé de 3 chiffres');
        }

        $model = new PrefixeModel();
        
        $existing = $model->where('prefixe', $prefixe)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Ce préfixe existe déjà');
        }

        $operateurModel = new OperateurModel();
        $operateur = $operateurModel->find($operateurId);
        if (!$operateur) {
            return redirect()->back()->with('error', 'Opérateur invalide');
        }

        $operateurPrincipal = $operateurModel->getByCode('OPR');
        $isOther = ($operateurPrincipal && (int) $operateurId !== (int) $operateurPrincipal['id']) ? 1 : 0;

        $model->insert([
            'prefixe' => $prefixe,
            'operateur_id' => $operateurId,
            'is_other_operator' => $isOther
        ]);

        return redirect()->to('/operateur/prefixes')->with('success', 'Préfixe ajouté');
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