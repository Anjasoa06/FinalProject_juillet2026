<?php

namespace App\Controllers\clients;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\PrefixModel;

class Auth extends BaseController
{
    public function index()
    {
        // Si déjà connecté en tant que client, rediriger vers le dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        
        return view('clients/login');
    }

    public function login()
    {
        $numero = trim($this->request->getPost('numero'));

        // Verifier le format
        if (!preg_match('/^[0-9]{10}$/', $numero)) {
            return redirect()->back()->with('error', 'Numero invalide. Format: 0341234567');
        }

        // Verifier le prefixe
        $prefixe = substr($numero, 0, 3);
        $prefixModel = new PrefixModel();
        $prefix = $prefixModel->where('prefixe', $prefixe)->first();

        if (!$prefix) {
            return redirect()->back()->with('error', 'Prefixe non autorise par l\'operateur');
        }

        // Trouver ou creer le client
        $clientModel = new ClientModel();
        $client = $clientModel->findByNumero($numero);

        if (!$client) {
            $clientModel->insert([
                'numero' => $numero,
                'solde' => 0
            ]);
            $client = $clientModel->findByNumero($numero);
        }

        // Demarrer la session
        session()->set([
            'client_id' => $client['id'],
            'numero' => $client['numero'],
            'nom' => $client['nom'] ?? '',
            'prenom' => $client['prenom'] ?? '',
            'logged_in' => true
        ]);

        return redirect()->to('/dashboard')->with('success', 'Bienvenue ' . ($client['prenom'] ?? 'Client'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}