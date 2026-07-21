<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeModel extends Model
{
    protected $table = 'baremes_frais';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'type_operation_id', 'montant_min', 'montant_max', 
        'taux_pourcentage', 'frais_fixe', 'actif'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_creation';
    protected $updatedField = 'date_modification';

    public function getWithType()
    {
        return $this->select('baremes_frais.*, types_operations.code as type_code, types_operations.libelle as type_libelle')
                    ->join('types_operations', 'types_operations.id = baremes_frais.type_operation_id')
                    ->findAll();
    }

    public function getByType($typeId)
    {
        return $this->where('type_operation_id', $typeId)
                    ->orderBy('montant_min', 'ASC')
                    ->findAll();
    }

    public function calculerFrais($typeId, $montant, $estInterOperateur = false){
        if($montant < 100) {
            return 0;
        }

        $bareme = $this -> where ('type_operation_id', $typeId)
        ->where ('actif', 1 )
        ->where('montant_min <=', $montant)
        ->where('montant_max >=', $montant)
        ->first();

        if (!$bareme){
            return 0
        }
        $frais = ($montant * $bareme)
    }
}