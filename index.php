<?php
include "connexion.php";

$requete = "SELECT c.course_id, c.point_depart, c.point_arrivee, c.date_heure, c.image_vehicule, c.statut,
            ch.nom, ch.prenoms
            FROM courses c
            LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id
            ORDER BY c.date_heure DESC";
$execution = mysqli_query($connexion, $requete);
$numero = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAPIDO - Liste des Courses</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/luxe.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <main class="page-wrap">
        <h1 class="hero-title">Tableau des Courses</h1>
        <p class="hero-sub">Vue operationnelle premium des trajets RAPIDO.</p>

        <section class="surface p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-lux align-middle text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Depart</th>
                            <th>Arrivee</th>
                            <th>Date</th>
                            <th>Chauffeur</th>
                            <th>Statut</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($course = mysqli_fetch_assoc($execution)): ?>
                        <tr>
                            <td><?php echo $numero++; ?></td>
                            <td><?php echo htmlspecialchars($course['point_depart']); ?></td>
                            <td><?php echo htmlspecialchars($course['point_arrivee']); ?></td>
                            <td><?php echo htmlspecialchars($course['date_heure']); ?></td>
                            <td><?php echo $course['nom'] ? htmlspecialchars($course['prenoms'] . " " . $course['nom']) : "Non affecte"; ?></td>
                            <td>
                                <?php
                                $cls = "badge bg-secondary";
                                if ($course['statut'] === 'en attente') $cls = "badge badge-wait";
                                if ($course['statut'] === 'en cours') $cls = "badge badge-run";
                                if ($course['statut'] === 'terminée') $cls = "badge badge-done";
                                ?>
                                <span class="<?php echo $cls; ?>"><?php echo htmlspecialchars($course['statut']); ?></span>
                            </td>
                            <td>
                                <?php if (!empty($course['image_vehicule'])): ?>
                                    <img src="<?php echo htmlspecialchars($course['image_vehicule']); ?>" class="img-thumb" alt="vehicule">
                                <?php else: ?>
                                    <small class="text-light-emphasis">Aucune image</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="supprimer_course.php?id=<?php echo (int)$course['course_id']; ?>"
                                   class="btn btn-sm btn-danger-soft"
                                   onclick="return confirm('Voulez-vous vraiment supprimer cette course ?')">
                                   Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
