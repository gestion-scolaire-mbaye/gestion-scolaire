<?php
$conn = new mysqli("localhost","root","","gestion_scolaire");
if($conn->connect_error){
die("Erreur connexion");
}
?>