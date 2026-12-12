<?php
// formDelete.php : formulaire de suppression (Exo 15)
// Envoi de requete HTTP avec POST, slide 91
// Les name/id doivent correspondre exactement a l'enonce
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>
    <form action="deletePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id" required /><br><br>

        <input type="submit" value="Supprimer" />
        <!-- Annuler : retour a index.php -->
        <button type="submit" formaction="index.php" formmethod="GET" formnovalidate>Annuler</button>
    </form>
</body>
</html>
