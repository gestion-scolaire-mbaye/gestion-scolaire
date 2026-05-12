<?php include "db.php"; ?>

<h2>Ajouter une note</h2>

<form method="POST">

ID étudiant:
<select name="etudiant_id" required>
<?php
$res = $conn->query("SELECT * FROM etudiants");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['nom']} {$row['prenom']}</option>";
}
?>
</select>
<br><br>

Matière: <input type="text" name="matiere" required><br><br>

Note: <input type="text" name="note" required><br><br>

Semestre: <input type="text" name="semestre" required><br><br>

<button type="submit">Ajouter</button>

</form>

<?php
if($_POST){

    $etudiant_id = $_POST['etudiant_id'];
    $matiere = $_POST['matiere'];
    $note = $_POST['note'];
    $semestre = $_POST['semestre'];

    $sql = "INSERT INTO notes (etudiant_id, matiere, note, semestre)
            VALUES ('$etudiant_id', '$matiere', '$note', '$semestre')";

    if($conn->query($sql)){
        echo "Note ajoutée ✔️";
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>