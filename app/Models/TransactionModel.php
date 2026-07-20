<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'reference',
        'type_operation_id',
        'expediteur_id',
        'destinataire_id',
        'montant',
        'frais',
        'montant_total',
        'solde_avant',
        'solde_apres',
        'description',
        'statut'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getGainsByType()
    {
        return $this->select('types_operations.code, types_operations.libelle, COUNT(transactions.id) as nombre, SUM(transactions.frais) as total_frais')
                    ->join('types_operations', 'types_operations.id = transactions.type_operation_id')
                    ->where('transactions.statut', 'reussie')
                    ->groupBy('transactions.type_operation_id')
                    ->findAll();
    }

    // Ajouter cette méthode pour le total des gains
    public function getTotalGains()
    {
        return $this->selectSum('frais')->where('statut', 'reussie')->get()->getRow()->frais ?? 0;
    }
}