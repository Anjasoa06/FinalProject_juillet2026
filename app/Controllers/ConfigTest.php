<?php

namespace App\Controllers;

class ConfigTest extends BaseController
{
    public function index()
    {
        echo "<h1>Test de configuration CodeIgniter</h1>";
        
        try {
            // Tester la connexion
            $db = \Config\Database::connect();
            echo "<p style='color:green;'>Connexion reussie !</p>";
            
            // Afficher la configuration
            echo "<h3>Configuration :</h3>";
            $config = config('Database');
            echo "Driver : " . $config->default['DBDriver'] . "<br>";
            echo "Database : " . $config->default['database'] . "<br>";
            
            // Tester une requête
            $result = $db->query("SELECT COUNT(*) as total FROM clients");
            $row = $result->getRow();
            echo "Nombre de clients : " . ($row->total ?? 0) . "<br>";
            
        } catch (\Exception $e) {
            echo "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
        }
    }
}