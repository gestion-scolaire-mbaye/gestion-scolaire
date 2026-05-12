<?php 
include "db.php"; 
?>

<h2>Liste des étudiants</h2>

<?php
$r = $conn->query("SELECT * FROM etudiants");

if ($r->num_rows > 0) {
    while ($row = $r->fetch_assoc()) {
        echo $row['nom'] . " " . $row['prenom'] . "<br>";
    }
} else {
    echo "Aucun étudiant trouvé.";
}
?>