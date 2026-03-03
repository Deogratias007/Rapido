<?php
include "connexion.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$sql = "DELETE FROM courses WHERE course_id = $id";

if (mysqli_query($connexion, $sql)) {
    header("Location: index.php");
    exit();
}

echo "Erreur lors de la suppression : " . mysqli_error($connexion);
?>
