<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixeModel extends Model
{
    protected $table = 'prefixes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['prefixe', 'operateur_id', 'is_other_operator'];

    public function getWithOperateur()
    {
        return $this->select('prefixes.*, operateurs.nom as operateur_nom, operateurs.code as operateur_code')
                    ->join('operateurs', 'operateurs.id = prefixes.operateur_id', 'left')
                    ->orderBy('prefixes.id', 'DESC')
                    ->findAll();
    }

    public function getByOperateur($operateurId)
    {
        return $this->where('operateur_id', $operateurId)->findAll();
    }

    public function findByPrefixe($prefixe)
    {
        return $this->where('prefixe', $prefixe)->first();
    }

    public function getOperateurByPrefixe($prefixe)
    {
        return $this->select('prefixes.*, operateurs.id as operateur_id, operateurs.nom as operateur_nom, operateurs.code as operateur_code')
                    ->join('operateurs', 'operateurs.id = prefixes.operateur_id', 'left')
                    ->where('prefixe', $prefixe)
                    ->first();
    }

    public function getOperateurByNumero($numero)
    {
        if (strlen($numero) < 3) {
            return null;
        }

        return $this->getOperateurByPrefixe(substr($numero, 0, 3));
    }

    public function isOtherOperator($prefixe)
    {
        $result = $this->where('prefixe', $prefixe)->first();
        return $result ? $result['is_other_operator'] : false;
    }
}