<<?php include "db.php"; ?>

<h2>Dashboard</h2>

<?php
$e = $conn->query("SELECT COUNT(*) as t FROM etudiants")->fetch_assoc();
$n = $conn->query("SELECT COUNT(*) as t FROM notes")->fetch_assoc();
$a = $conn->query("SELECT COUNT(*) as t FROM absences")->fetch_assoc();

echo "Étudiants: " . $e['t'] . "<br>";
echo "Notes: " . $n['t'] . "<br>";
echo "Absences: " . $a['t'] . "<br>";
?>