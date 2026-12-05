<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nom',
        'prenom',
        'numero',
        'solde',
        'statut',
        'pourcentage_epargne' 
    ];

    protected $useTimestamps = true;
    protected $createdField = 'date_creation';
    protected $updatedField = 'date_modification';

    public function findByNumero($numero)
    {
        return $this->where('numero', $numero)->first();
    }

    public function getClientsActifs()
    {
        return $this->where('statut', 'actif')->findAll();
    }

    public function getTotalSolde(){
        return $this->selectSum('solde')->first()['solde']?? 0;
    }

    public function getSoldeMoyen(){
        return $this->selectAvg('solde')->first()['solde'] ?? 0;
    }

}