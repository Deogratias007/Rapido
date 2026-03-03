<?php
$connexion = mysqli_connect("localhost", "root", "", "rapido");
if (!$connexion) { die("Erreur de connexion : " . mysqli_connect_error()); }
mysqli_set_charset($connexion, "utf8");
?>