<?php
include "connexion.php";

if (!isset($_POST['valider'])) {
    header("Location: terminer_course.php");
    exit();
}

$course_id = (int)($_POST['course_id'] ?? 0);

if ($course_id <= 0) {
    header("Location: terminer_course.php");
    exit();
}

$requete = "UPDATE courses SET statut = 'terminée' WHERE course_id = '$course_id'";

if (mysqli_query($connexion, $requete)) {
    header("Location: index.php?msg=fini");
    exit();
}

echo "Erreur lors de la cloture : " . mysqli_error($connexion);
?>
