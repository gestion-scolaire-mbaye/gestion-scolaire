<?php
include "db.php";

if (isset($_POST['submit'])) {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $filiere = $_POST['filiere'];
    $date_naissance = $_POST['date_naissance'];

    $sql = "INSERT INTO etudiants (nom, prenom, email, filiere, date_naissance)
            VALUES ('$nom', '$prenom', '$email', '$filiere', '$date_naissance')";

    if ($conn->query($sql) === TRUE) {
        echo "Étudiant ajouté avec succès ✔️";
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter étudiant</title>
</head>
<body>

<h2>Ajouter un étudiant</h2>

<form method="POST">

    Nom: <input type="text" name="nom" required><br><br>

    Prénom: <input type="text" name="prenom" required><br><br>

    Email: <input type="email" name="email"><br><br>

    Filière: <input type="text" name="filiere"><br><br>

    Date de naissance: <input type="date" name="date_naissance"><br><br>

    <button type="submit" name="submit">Ajouter</button>

</form>

</body>
</html>