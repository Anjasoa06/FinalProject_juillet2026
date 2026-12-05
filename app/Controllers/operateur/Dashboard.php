<?php

namespace App\Controllers\operateur;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\OperateurModel;
use App\Models\TypeOperationModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('operateur_logged_in')) {
            return redirect()->to('/operateur');
        }

        $db = db_connect();
        $clientModel = new ClientModel();
        $transactionModel = new TransactionModel();
        $operateurModel = new OperateurModel();
        $typeModel = new TypeOperationModel();

        // ==========================
        // STATISTIQUES GÉNÉRALES
        // ==========================
        $total_clients = $clientModel->countAll();
        $total_transactions = $transactionModel->countAll();
        $total_solde = $clientModel->selectSum('solde')->get()->getRow()->solde ?? 0;

        // ==========================
        // RÉCUPÉRER LES TYPES
        // ==========================
        $typeRetrait = $typeModel->where('code', 'RETRAIT')->first();
        $typeTransfert = $typeModel->where('code', 'TRANSFERT')->first();

        // ==========================
        // 1. FRAIS DE RETRAIT
        // ==========================
        $frais_retrait = 0;
        if ($typeRetrait) {
            $result = $transactionModel
                ->select('SUM(frais) as total')
                ->where('type_operation_id', $typeRetrait['id'])
                ->where('statut', 'reussie')
                ->get()
                ->getRow();
            $frais_retrait = $result->total ?? 0;
        }

        // ==========================
        // 2. FRAIS DE TRANSFERT INTERNE
        // ==========================
        $frais_transfert_interne = 0;
        if ($typeTransfert) {
            $result = $transactionModel
                ->select('SUM(frais) as total')
                ->where('type_operation_id', $typeTransfert['id'])
                ->where('est_inter_operateur', 0)
                ->where('statut', 'reussie')
                ->get()
                ->getRow();
            $frais_transfert_interne = $result->total ?? 0;
        }

        // ==========================
        // 3. COMMISSIONS DES AUTRES OPÉRATEURS
        // ==========================
        $commissions_autres = 0;
        $commissions_par_operateur = [];

        try {
            // Total des commissions
            $result = $db->table('transactions t')
                ->select('SUM(t.commission_inter_operateur) as total')
                ->where('t.est_inter_operateur', 1)
                ->where('t.statut', 'reussie')
                ->get()
                ->getRow();
            $commissions_autres = $result->total ?? 0;

            // Commissions par opérateur
            $commissions_par_operateur = $db->table('transactions t')
                ->select('
                    o.id as operateur_id,
                    o.nom as operateur_nom,
                    o.code as operateur_code,
                    SUM(t.commission_inter_operateur) as total_commission,
                    COUNT(*) as nb_transferts
                ')
                ->join('operateurs o', 'o.id = t.operateur_destinataire_id', 'left')
                ->where('t.est_inter_operateur', 1)
                ->where('t.statut', 'reussie')
                ->groupBy('t.operateur_destinataire_id')
                ->get()
                ->getResultArray();
        } catch (\Exception $e) {
            $commissions_autres = 0;
            $commissions_par_operateur = [];
        }

        // ==========================
        // 4. TOTAL DES GAINS
        // ==========================
        $total_gains = $frais_retrait + $frais_transfert_interne + $commissions_autres;

        // ==========================
        // 5. DERNIÈRES TRANSACTIONS
        // ==========================
        $recent_transactions = $transactionModel
            ->select('transactions.*, 
                      types_operations.libelle as type_libelle,
                      types_operations.code as type_code,
                      ce.nom as expediteur_nom,
                      ce.prenom as expediteur_prenom,
                      cd.nom as destinataire_nom,
                      cd.prenom as destinataire_prenom')
            ->join('types_operations', 'types_operations.id = transactions.type_operation_id', 'left')
            ->join('clients ce', 'ce.id = transactions.expediteur_id', 'left')
            ->join('clients cd', 'cd.id = transactions.destinataire_id', 'left')
            ->orderBy('transactions.created_at', 'DESC')
            ->limit(10)
            ->findAll();

        $data = [
            'total_clients' => $total_clients,
            'total_transactions' => $total_transactions,
            'total_solde' => $total_solde,
            'frais_retrait' => $frais_retrait,
            'frais_transfert_interne' => $frais_transfert_interne,
            'commissions_autres' => $commissions_autres,
            'total_gains' => $total_gains,
            'commissions_par_operateur' => $commissions_par_operateur,
            'recent_transactions' => $recent_transactions,
            'operateurs' => $operateurModel->getActifs()
        ];

        return view('operateur/dashboard', $data);
    }
}