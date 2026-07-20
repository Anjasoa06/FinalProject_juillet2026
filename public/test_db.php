<?php
// Tester la connexion a la base de donnees

echo "=== TEST CONNEXION DATABASE ===\n\n";

// Chemin du fichier
$dbPath = __DIR__ . '/../writable/base.db';
echo "1. Chemin: $dbPath\n";

if (file_exists($dbPath)) {
    echo "   ✅ Fichier existe\n";
    echo "   📊 Taille: " . filesize($dbPath) . " octets\n";
    echo "   🔑 Permissions: " . substr(sprintf('%o', fileperms($dbPath)), -4) . "\n";
} else {
    echo "   ❌ Fichier n'existe pas\n";
    echo "   📁 Fichiers dans writable: " . implode(", ", scandir(__DIR__ . '/../writable/')) . "\n";
}

echo "\n2. Test PDO:\n";

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "   ✅ Connexion reussie\n";
    
    // Lister les tables
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    echo "   📊 Tables: " . implode(", ", $tables) . "\n";
    
    // Compter les clients
    $clients = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
    echo "   👥 Clients: $clients\n";
    
    // Afficher les clients
    $result = $pdo->query("SELECT id, nom, prenom, numero, solde FROM clients");
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "      - " . $row['id'] . ": " . $row['nom'] . " " . $row['prenom'] . " (" . $row['numero'] . ") Solde: " . $row['solde'] . "\n";
    }
    
} catch (PDOException $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n3. Test avec CodeIgniter:\n";

try {
    // Charger CodeIgniter
    require_once __DIR__ . '/../app/Config/Paths.php';
    $paths = new Config\Paths();
    
    // Verifier WRITEPATH
    echo "   WRITEPATH: " . WRITEPATH . "\n";
    echo "   Chemin complet: " . WRITEPATH . "base.db\n";
    
    if (file_exists(WRITEPATH . "base.db")) {
        echo "   ✅ Fichier trouve via WRITEPATH\n";
    } else {
        echo "   ❌ Fichier non trouve via WRITEPATH\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n";
}