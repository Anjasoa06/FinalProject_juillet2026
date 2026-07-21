<?php

namespace App\Models;

use CodeIgniter\Model;

class EpargneModel extends Model
{
    protected $table = 'epargnes';
    protected $primaryKey = 'id';

    protected $allowedFields = ['client_id','solde'];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getByClient($clientId){
        $result = $this->where('client_id', $clientId) ->first();
        if(!result){
            $this->insert(['client_id' => $clientId, 'solde' => 0]);
            
        }
        return $result;
    }

    public function getSolde($clientId){
    $epargne = $this->getByClient($clientId);
    return $epargne ? $epargne['solde'] : 0;
}

    public function crediter($clientId, $montant, $description= ''){
        $epargne = $this->getByClient($clientId);
        if(!$epargne){
            return false;
        }

        $nouveauSolde = $epargne['solde'] + $montant;
        return $this ->update($epargne['id'], ['solde' => $nouveauSolde]);
    }

    public function debiter($clientId, $montant, $description = ''){
        $epargne = $this->getByClient($clientId);
        if(!$epargne){
            return false;
        }
        if($epargne){
            return false;
        }
    $nouveauSolde = $epargne['solde'] - $montant;
    return $this->update($epargne['id'], ['solde' => $nouveauSolde]);
    }

    public function getTotalEpargne()
    {
        return $this->selectSum('solde')->first()['solde'] ?? 0;
    }

}
