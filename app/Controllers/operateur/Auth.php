<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    private $email = 'admin@mobilemoney.com';
    private $password = 'admin123';

    public function index()
    {
        // Si déjà connecté en tant qu'opérateur, rediriger vers le dashboard
        if (session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur/dashboard');
        }
        
        return view('operateur/login');
    }

    public function login()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if ($email == $this->email && $password == $this->password) {
            session()->set([
                'operateur_logged_in' => true,
                'operateur_email' => $email
            ]);
            return redirect()->to('/operateur/dashboard')->with('success', 'Bienvenue dans l\'espace opérateur');
        }

        return redirect()->back()->with('error', 'Email ou mot de passe incorrect');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Déconnecté avec succès');
    }
}