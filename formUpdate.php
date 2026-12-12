<?php
// formUpdate.php : formulaire de mise a jour (Exo 14)
// Envoi de requete HTTP avec POST, slide 91
// Les name/id doivent correspondre exactement a l'enonce
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>
    <form action="updatePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id" required /><br><br>

        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required /><br><br>

        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required /><br><br>

        <label for="form_points">Points:</label>
        <input type="number" step="any" name="valPoints" id="form_points" required /><br><br>

        <input type="submit" value="Modifier" />
        <!-- Annuler : retour a index.php -->
        <button type="submit" formaction="index.php" formmethod="GET" formnovalidate>Annuler</button>
    </form>
</body>
</html>
