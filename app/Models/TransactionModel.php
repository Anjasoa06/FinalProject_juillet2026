<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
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

    public function getWithTypes($clientId)
    {
        return $this->db->table('transactions t')
            ->select('t.*, to.code as type_code, to.libelle as type_libelle')
            ->join('types_operations to', 'to.id = t.type_operation_id')
            ->where('t.expediteur_id', $clientId)
            ->orWhere('t.destinataire_id', $clientId)
            ->orderBy('t.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}