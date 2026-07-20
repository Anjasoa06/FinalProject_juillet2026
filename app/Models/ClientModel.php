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
        'solde'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'date_creation';
    protected $updatedField = 'date_modification';

    public function findByNumero($numero)
    {
        return $this->where('numero', $numero)->first();
    }

    public function getSolde($clientId)
    {
        $client = $this->find($clientId);
        return $client ? $client['solde'] : 0;
    }
}