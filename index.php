<?php
// ---------------------------------------------------------------
// index.php : page principale (Exo 12 + Exo 16)
// Affiche le contenu de la table person depuis MySQL
// ---------------------------------------------------------------

// Parametres de connexion MySQL imposes par le TP (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = "3306";

// Construction du DSN (voir slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

$persons = [];     // lignes de la table person
$erreur  = "";

try {
    // Connexion PDO, les erreurs SQL levent des exceptions (voir slide 82)
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Requete de selection (voir slide 83)
    $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

    // Recuperer toutes les lignes en tableau associatif (voir slide 84-86)
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = "Erreur de connexion a la base de donnees.";
}

// Total des points : somme de la colonne points (fonctions de tableau, voir slide 65)
$total_points = array_sum(array_column($persons, "points"));
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Gestion Persons</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div id="table_container">
        <?php if ($erreur !== "") { echo "<p>" . $erreur . "</p>"; } // echo, slide 58 ?>

        <table border="1">
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>
<?php
    // Parcours des lignes retournees par la base (boucle foreach, voir slide 84-86)
    foreach ($persons as $row) {
        echo "<tr>";                                              // echo, slide 58
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";      // N° = id en base (utile pour Modifier/Supprimer)
        echo "<td>" . htmlspecialchars($row["nom"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["prenom"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["points"]) . "</td>";
        echo "</tr>";
    }
?>
        </table>

        <div id="container_summary">
            <p id="p1"><?php echo count($persons); ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $total_points; ?></p>
        </div>

        <div id="container_btn">

            <form action="dataJson.php" method="GET">
                <button class="btn-consol" type="submit">Console Tableau</button>
            </form>

            <form action="formDelete.php" method="GET">
                <button class="btn-del" type="submit">Supprimer</button>
            </form>

            <form action="formUpdate.php" method="GET">
                <button class="btn-upd" type="submit">Modifier</button>
            </form>

            <form action="formAdd.php" method="GET">
                <button class="btn-add" type="submit">Ajouter</button>
            </form>

        </div>
    </div>
</body>

</html>
