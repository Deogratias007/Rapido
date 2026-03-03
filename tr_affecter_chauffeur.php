<?php
include "connexion.php";

if (!isset($_POST['submit'])) {
    header("Location: affecter_chauffeur.php");
    exit();
}

$course_id = (int)($_POST['course_id'] ?? 0);
$chauffeur_id = (int)($_POST['chauffeur_id'] ?? 0);

if ($course_id <= 0 || $chauffeur_id <= 0) {
    header("Location: affecter_chauffeur.php");
    exit();
}

$requete = "UPDATE courses
            SET chauffeur_id = '$chauffeur_id',
                statut = 'en cours'
            WHERE course_id = '$course_id'";

if (mysqli_query($connexion, $requete)) {
    header("Location: index.php?msg=affecte");
    exit();
}

echo "Erreur lors de l'affectation : " . mysqli_error($connexion);
?>
