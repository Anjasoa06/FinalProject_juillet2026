<?php
echo "<h1>Test de configuration</h1>";

// 1. Vérifier le fichier
$dbFile = 'C:/Users/Oracle/Documents/S4/m.Rojo/Exam_final/FinalProject_juillet2026/writable/base.db';
echo "Chemin : " . $dbFile . "<br>";
echo "Existe : " . (file_exists($dbFile) ? 'OUI' : 'NON') . "<br>";
echo "Lisible : " . (is_readable($dbFile) ? 'OUI' : 'NON') . "<br>";

// 2. Tester la connexion SQLite
if (file_exists($dbFile)) {
    try {
        $db = new SQLite3($dbFile);
        echo "Connexion SQLite reussie<br>";
        $result = $db->query("SELECT COUNT(*) as total FROM clients");
        $row = $result->fetchArray();
        echo "Nombre de clients : " . ($row['total'] ?? 0) . "<br>";
        $db->close();
    } catch (Exception $e) {
        echo "Erreur SQLite : " . $e->getMessage();
    }
}

// 3. Vérifier la configuration de CodeIgniter
echo "<hr>";
echo "<h2>Configuration CodeIgniter</h2>";
$config = config('Database');
echo "Driver : " . $config->default['DBDriver'] . "<br>";
echo "Database : " . $config->default['database'] . "<br>";