<?php session_start(); ?>
<form method="POST">
<h2>Connexion</h2>
User: <input name="user"><br>
Pass: <input name="pass"><br>
<button>Login</button>
</form>

<?php
if($_POST){
if($_POST['user']=="admin" && $_POST['pass']=="1234"){
$_SESSION['ok']=1;
header("Location: index.php");
}else{
echo "Erreur login";
}
}
?>