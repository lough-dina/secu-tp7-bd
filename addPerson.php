<?php
// addPerson.php : insertion d'une personne dans la table person (Exo 13)
// Aucun affichage ici (sinon header() echoue), on redirige a la fin.

// Recuperer les parametres de requete HTTP POST, slide 92
$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Verification simple des donnees recues : sinon retour au formulaire
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formAdd.php");   // redirection, methode vue en fiche TP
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

// La colonne id est PRIMARY KEY (Exo 6) : on calcule le prochain id
// (fonctionne que la colonne soit AUTO_INCREMENT ou non)
$id = (int) $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

// Requete preparee avec parametres nommes (voir slide 92)
$sql  = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

// Redirection vers la page principale
header("Location: index.php");
exit;
