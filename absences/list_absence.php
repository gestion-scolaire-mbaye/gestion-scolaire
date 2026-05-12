<?php 
include "../db.php"; 
?>

<h2>Liste des absences</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Étudiant</th>
    <th>Date absence</th>
    <th>Motif</th>
</tr>

<?php
$sql = "SELECT absences.*, etudiants.nom, etudiants.prenom
        FROM absences
        JOIN etudiants ON absences.etudiant_id = etudiants.id";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['nom']." ".$row['prenom']."</td>
                <td>".$row['date_absence']."</td>
                <td>".$row['motif']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>Aucune absence trouvée</td></tr>";
}
?>

</table>