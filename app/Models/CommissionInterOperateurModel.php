<?php

namespace App\Models;

use CodeIgniter\Model;

class CommissionInterOperateurModel extends Model
{
    protected $table = 'commissions_inter_operateurs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'operateur_source_id', 
        'operateur_destination_id', 
        'pourcentage', 
        'frais_fixe', 
        'actif'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'date_creation';
    protected $updatedField = 'date_modification';

    public function getWithOperateurs()
    {
        return $this->select('commissions_inter_operateurs.*, 
                              s.nom as source_nom, s.code as source_code,
                              d.nom as dest_nom, d.code as dest_code')
                    ->join('operateurs s', 's.id = commissions_inter_operateurs.operateur_source_id')
                    ->join('operateurs d', 'd.id = commissions_inter_operateurs.operateur_destination_id')
                    ->orderBy('commissions_inter_operateurs.id', 'DESC')
                    ->findAll();
    }

    public function getCommission($sourceId, $destinationId)
    {
        return $this->where('operateur_source_id', $sourceId)
                    ->where('operateur_destination_id', $destinationId)
                    ->where('actif', 1)
                    ->first();
    }

    public function calculateCommission($montant, $sourceId, $destinationId)
    {
        $commission = $this->getCommission($sourceId, $destinationId);
        
        if (!$commission) {
            return 0;
        }
        
        return max(0, ((float) $montant * (float) $commission['pourcentage']) / 100 + (float) $commission['frais_fixe']);
    }
}