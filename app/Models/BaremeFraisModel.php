<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeFraisModel extends Model
{
    protected $table = 'baremes_frais';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'type_operation_id',
        'montant_min',
        'montant_max',
        'taux_pourcentage',
        'frais_fixe',
        'actif'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'date_creation';
    protected $updatedField = 'date_modification';

    public function getFrais($typeOperationId, $montant)
    {
        $bareme = $this
            ->where('type_operation_id', $typeOperationId)
            ->where('montant_min <=', $montant)
            ->where('montant_max >=', $montant)
            ->first();

        if (!$bareme) {
            return 0;
        }

        return ($montant * $bareme['taux_pourcentage']) / 100 + $bareme['frais_fixe'];
    }
}