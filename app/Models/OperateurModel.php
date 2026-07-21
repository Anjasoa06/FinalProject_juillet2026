<?php

namespace App\Models;

use CodeIgniter\Model;

class OperateurModel extends Model
{
    protected $table = 'operateurs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'code', 'description', 'actif'];
    protected $useTimestamps = true;
    protected $createdField = 'date_creation';

    public function getActifs()
    {
        return $this->where('actif', 1)->findAll();
    }

    public function getOtherOperateurs($excludeId = null)
    {
        $builder = $this->where('actif', 1);

        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->findAll();
    }

    public function getByCode($code)
    {
        return $this->where('code', $code)->first();
    }
}