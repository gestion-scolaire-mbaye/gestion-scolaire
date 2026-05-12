<?php include "../db.php"; ?>

<h2>Ajouter absence</h2>

<form method="POST">

Étudiant :
<select name="etudiant_id" required>
<?php
$res = $conn->query("SELECT * FROM etudiants");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['nom']} {$row['prenom']}</option>";
}
?>
</select>
<br><br>

Date :
<input type="date" name="date_absence" required><br><br>

Motif :
<input type="text" name="motif" required><br><br>

<button type="submit">Ajouter</button>

</form>

<?php
if($_POST){

    $etudiant_id = $_POST['etudiant_id'];
    $date_absence = $_POST['date_absence'];
    $motif = $_POST['motif'];

    $sql = "INSERT INTO absences (etudiant_id, date_absence, motif)
            VALUES ('$etudiant_id', '$date_absence', '$motif')";

    if($conn->query($sql)){
        echo "Absence ajoutée ✔️";
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>