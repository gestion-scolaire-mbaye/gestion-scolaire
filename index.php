<?php session_start(); ?>
<h1>Gestion Scolaire</h1>

<?php if(!isset($_SESSION['ok'])): ?>
<a href='login.php'>Connexion</a>
<?php else: ?>

<a href='add_student.php'>Ajouter étudiant</a><br>
<a href='list_student.php'>Liste étudiants</a><br>
<a href='add_note.php'>Ajouter note</a><br>
<a href='absences/add_absence.php'>Ajouter absence</a><br>
<a href='absences/list_absence.php'>Liste absences</a><br>
<a href='dashboard.php'>Dashboard</a><br>
<a href='logout.php'>Déconnexion</a>

<?php endif; ?>
