<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeOperationModel extends Model
{
    protected $table = 'types_operations';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'code',
        'libelle',
        'description',
        'actif',
        'promotion_pourcentage',
        'promotion_actif'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'date_creation';

    public function getTypeId($code)
    {
        $result = $this->where('code',$code)->first();
        return $result ? $result['id'] : null;
    }

    public function getTypesActifs(){
        return $this->where('actif',1)->findAll();
    }

    public function getPromotion($typeId){
        $type = $this->find($typeId);
        if($type && $type['promotion_actif'] && $type['promotion_pourcentage'] > 0)
            {
                return $type['promotion_pourcentage'];
            } 
            return 0;
    }

    public function isPromotionActive($typeId){
        $type = $this->find($typeId);
        return $type && $type['promotion_actif'] == 1 && $type['promotion_pourcentage'] > 0;
    }

    public function getTypewithPromotion(){
        return $this->where('actif',1)
        ->where('promotion_actif', 1)
        ->where('promotion_pourcentage', 0)
        ->findAll();
    }
}