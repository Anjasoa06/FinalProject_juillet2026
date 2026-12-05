<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\OperateurModel;

class Gain extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $transactionModel = new TransactionModel();
        $operateurModel = new OperateurModel();

        // Filtres de période
        $periode = $this->request->getGet('periode') ?? 'mois';
        $dateDebut = $this->getDateDebut($periode);
        $dateFin = date('Y-m-d');

        // 1. Gains de l'opérateur principal
        $gainsPrincipal = $transactionModel->getGainsPrincipal($dateDebut, $dateFin);
        
        $totalPrincipal = ($gainsPrincipal['frais_retrait'] ?? 0)
            + ($gainsPrincipal['frais_transfert_interne'] ?? 0)
            + ($gainsPrincipal['frais_transfert_externe'] ?? 0);

        // 2. Gains des autres opérateurs
        $gainsAutres = $transactionModel->getGainsAutresOperateurs($dateDebut, $dateFin);
        $totalAutres = array_sum(array_column($gainsAutres, 'total_commission'));

        // 3. Total général
        $totalGeneral = $totalPrincipal + $totalAutres;

        // 4. Calcul des pourcentages
        $pourcentages = [
            'frais_retrait' => $totalGeneral > 0 ? round(($gainsPrincipal['frais_retrait'] / $totalGeneral) * 100, 1) : 0,
            // 'frais_transfert' now represents total transfer fees (internal + external)
            'frais_transfert' => $totalGeneral > 0 ? round(($gainsPrincipal['frais_transfert_total'] / $totalGeneral) * 100, 1) : 0,
            'frais_transfert_externe' => $totalGeneral > 0 ? round(($gainsPrincipal['frais_transfert_externe'] / $totalGeneral) * 100, 1) : 0,
            'total_principal' => $totalGeneral > 0 ? round(($totalPrincipal / $totalGeneral) * 100, 1) : 0,
            'total_autres' => $totalGeneral > 0 ? round(($totalAutres / $totalGeneral) * 100, 1) : 0
        ];

        foreach ($gainsAutres as &$g) {
            $g['pourcentage'] = $totalGeneral > 0 ? round(($g['total_commission'] / $totalGeneral) * 100, 1) : 0;
        }

        $data = [
            'gainsPrincipal' => $gainsPrincipal,
            'totalPrincipal' => $totalPrincipal,
            'gainsAutres' => $gainsAutres,
            'totalAutres' => $totalAutres,
            'totalGeneral' => $totalGeneral,
            'pourcentages' => $pourcentages,
            'periode' => $periode,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'operateurs' => $operateurModel->getActifs()
        ];

        return view('operateur/gains', $data);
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