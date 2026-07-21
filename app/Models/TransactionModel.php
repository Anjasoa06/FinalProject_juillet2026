<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'reference', 'type_operation_id', 'expediteur_id', 'destinataire_id',
        'montant', 'frais', 'montant_total', 'solde_avant', 'solde_apres',
        'description', 'statut', 'operateur_destinataire_id', 
        'commission_inter_operateur', 'est_inter_operateur'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Gains de l'opérateur principal
    /**
     * @return array<string, mixed>
     */
    public function getGainsPrincipal($dateDebut = null, $dateFin = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('
                SUM(CASE WHEN t.type_operation_id = (SELECT id FROM types_operations WHERE code = "RETRAIT") THEN t.frais ELSE 0 END) as frais_retrait,
                SUM(CASE WHEN t.type_operation_id = (SELECT id FROM types_operations WHERE code = "TRANSFERT") AND t.est_inter_operateur = 0 THEN t.frais ELSE 0 END) as frais_transfert_interne,
                SUM(CASE WHEN t.type_operation_id = (SELECT id FROM types_operations WHERE code = "TRANSFERT") AND t.est_inter_operateur = 1 THEN t.frais ELSE 0 END) as frais_transfert_externe,
                SUM(CASE WHEN t.type_operation_id = (SELECT id FROM types_operations WHERE code = "TRANSFERT") THEN t.frais ELSE 0 END) as frais_transfert_total,
                COUNT(*) as total_transactions
            ')
            ->where('t.statut', 'reussie');

        if ($dateDebut) {
            $builder->where('t.created_at >=', $dateDebut);
        }
        if ($dateFin) {
            $builder->where('t.created_at <=', $dateFin . ' 23:59:59');
        }

        return $builder->get()->getRowArray();
    }

    // Gains des autres opérateurs
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getGainsAutresOperateurs($dateDebut = null, $dateFin = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('
                o.id as operateur_id,
                o.nom as operateur_nom,
                o.code as operateur_code,
                COUNT(*) as nb_transferts,
                SUM(t.montant) as montant_total,
                SUM(t.commission_inter_operateur) as total_commission
            ')
            ->join('operateurs o', 'o.id = t.operateur_destinataire_id')
            ->where('t.est_inter_operateur', 1)
            ->where('t.statut', 'reussie')
            ->groupBy('t.operateur_destinataire_id');

        if ($dateDebut) {
            $builder->where('t.created_at >=', $dateDebut);
        }
        if ($dateFin) {
            $builder->where('t.created_at <=', $dateFin . ' 23:59:59');
        }

        return $builder->get()->getResultArray();
    }

    // Situation des paiements par opérateur
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getSituationPaiements($dateDebut = null, $dateFin = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('
                o.id as operateur_id,
                o.nom as operateur_nom,
                o.code as operateur_code,
                COUNT(*) as nb_transferts,
                SUM(t.montant) as montant_total,
                SUM(t.commission_inter_operateur) as total_commission
            ')
            ->join('operateurs o', 'o.id = t.operateur_destinataire_id')
            ->where('t.est_inter_operateur', 1)
            ->where('t.statut', 'reussie')
            ->groupBy('t.operateur_destinataire_id');

        if ($dateDebut) {
            $builder->where('t.created_at >=', $dateDebut);
        }
        if ($dateFin) {
            $builder->where('t.created_at <=', $dateFin . ' 23:59:59');
        }

        return $builder->get()->getResultArray();
    }

    // Transactions inter-opérateurs
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getTransactionsInterOperateurs($dateDebut = null, $dateFin = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('
                t.*,
                o.nom as operateur_destinataire_nom,
                o.code as operateur_destinataire_code,
                ce.nom as expediteur_nom,
                ce.prenom as expediteur_prenom,
                cd.nom as destinataire_nom,
                cd.prenom as destinataire_prenom
            ')
            ->join('operateurs o', 'o.id = t.operateur_destinataire_id', 'left')
            ->join('clients ce', 'ce.id = t.expediteur_id', 'left')
            ->join('clients cd', 'cd.id = t.destinataire_id', 'left')
            ->where('t.est_inter_operateur', 1)
            ->where('t.statut', 'reussie')
            ->orderBy('t.created_at', 'DESC');

        if ($dateDebut) {
            $builder->where('t.created_at >=', $dateDebut);
        }
        if ($dateFin) {
            $builder->where('t.created_at <=', $dateFin . ' 23:59:59');
        }

        return $builder->get()->getResultArray();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getMontantsAEnvoyerParOperateur($dateDebut = null, $dateFin = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('
                o.id as operateur_id,
                o.nom as operateur_nom,
                o.code as operateur_code,
                COUNT(*) as nb_transferts,
                SUM(t.montant) as montant_transfere,
                SUM(t.commission_inter_operateur) as commission_totale,
                SUM(t.montant - t.commission_inter_operateur) as montant_a_envoyer
            ')
            ->join('operateurs o', 'o.id = t.operateur_destinataire_id', 'left')
            ->where('t.est_inter_operateur', 1)
            ->where('t.statut', 'reussie')
            ->groupBy('t.operateur_destinataire_id')
            ->orderBy('montant_a_envoyer', 'DESC');

        if ($dateDebut) {
            $builder->where('t.created_at >=', $dateDebut);
        }
        if ($dateFin) {
            $builder->where('t.created_at <=', $dateFin . ' 23:59:59');
        }

        return $builder->get()->getResultArray();
    }
}