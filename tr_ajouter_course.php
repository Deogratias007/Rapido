<?php
include "connexion.php";

if (!isset($_POST['submit'])) {
    header("Location: ajouter_course.php");
    exit();
}

$depart = mysqli_real_escape_string($connexion, $_POST['point_depart'] ?? '');
$arrivee = mysqli_real_escape_string($connexion, $_POST['point_arrivee'] ?? '');
$date = mysqli_real_escape_string($connexion, $_POST['date_heure'] ?? '');
$statut = mysqli_real_escape_string($connexion, $_POST['statut'] ?? 'en attente');

if ($depart === '' || $arrivee === '' || $date === '') {
    header("Location: ajouter_course.php");
    exit();
}

$destination = '';
if (!empty($_FILES['image_vehicule']['name'])) {
    $nom_image = basename($_FILES['image_vehicule']['name']);
    $destination = "image/vehicule_" . time() . "_" . $nom_image;
    if (!move_uploaded_file($_FILES['image_vehicule']['tmp_name'], $destination)) {
        echo "Erreur lors de l'upload de l'image.";
        exit();
    }
}

$requete = "INSERT INTO courses (point_depart, point_arrivee, date_heure, statut, image_vehicule)
            VALUES ('$depart', '$arrivee', '$date', '$statut', '$destination')";

if (mysqli_query($connexion, $requete)) {
    header("Location: ajouter_course.php?success=1");
    exit();
}

echo "Erreur SQL : " . mysqli_error($connexion);
?>
