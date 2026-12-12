<?php
// deletePerson.php : suppression d'une personne (Exo 15)

// Recuperer le parametre de requete HTTP POST, slide 92
$id = (int) ($_POST["valId"] ?? 0);   // cast, slide 62

// Id invalide : retour au formulaire
if ($id <= 0) {
    header("Location: formDelete.php");
    exit;
}

// Parametres de connexion MySQL (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = "3306";
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

// Connexion PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Requete DELETE preparee (voir slide 103)
$stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
$stmt->execute(["id" => $id]);

// Redirection vers la page principale
header("Location: index.php");
exit;
