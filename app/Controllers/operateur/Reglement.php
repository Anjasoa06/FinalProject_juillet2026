<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class Reglement extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $periode = $this->request->getGet('periode') ?? 'mois';
        $dateDebut = $this->getDateDebut($periode);
        $dateFin = date('Y-m-d');

        $transactionModel = new TransactionModel();

        $montants = $transactionModel->getMontantsAEnvoyerParOperateur($dateDebut, $dateFin);
        $transactions = $transactionModel->getTransactionsInterOperateurs($dateDebut, $dateFin);

        $totalTransfere = array_sum(array_map(static fn ($row) => (float) ($row['montant_transfere'] ?? 0), $montants));
        $totalCommission = array_sum(array_map(static fn ($row) => (float) ($row['commission_totale'] ?? 0), $montants));
        $totalAEnvoyer = array_sum(array_map(static fn ($row) => (float) ($row['montant_a_envoyer'] ?? 0), $montants));

        return view('operateur/reglements', [
            'periode' => $periode,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'montants' => $montants,
            'transactions' => $transactions,
            'totalTransfere' => $totalTransfere,
            'totalCommission' => $totalCommission,
            'totalAEnvoyer' => $totalAEnvoyer,
        ]);
    }

    private function getDateDebut($periode)
    {
        switch ($periode) {
            case 'jour':
                return date('Y-m-d');
            case 'semaine':
                return date('Y-m-d', strtotime('-7 days'));
            case 'mois':
                return date('Y-m-01');
            case 'annee':
                return date('Y-01-01');
            default:
                return date('Y-m-01');
        }
    }
}