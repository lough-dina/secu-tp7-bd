<?php
// dataJson.php : "Console Tableau", affiche le contenu de person en JSON

// Parametres de connexion MySQL (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = "3306";
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

// Connexion PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Lecture de la table (voir slide 78-88)
$persons = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id")
               ->fetchAll(PDO::FETCH_ASSOC);

// Encodage json, slide 132
$json = json_encode(["data" => $persons], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        echo "<pre>" . htmlspecialchars($json) . "</pre>";   // echo slide 58, concatenation slide 60
    ?>
    <!-- Retour vers index.php -->
    <form action="index.php" method="GET">
        <input type="submit" value="Retour">
    </form>
</body>
</html>
