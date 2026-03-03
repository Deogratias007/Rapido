<?php include "connexion.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAPIDO - Terminer une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/luxe.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <main class="page-wrap">
        <h1 class="hero-title">Cloture de Course</h1>
        <p class="hero-sub">Finalise rapidement les courses en statut "en cours".</p>

        <section class="surface p-3 p-md-4 mx-auto" style="max-width: 780px;">
            <form action="tr_terminer_course.php" method="POST">
                <div class="mb-4">
                    <label class="form-label">Choisir la course a terminer</label>
                    <select name="course_id" class="form-select form-select-lg" required>
                        <option value="">-- Selectionnez la course arrivee --</option>
                        <?php
                        $query = "SELECT * FROM courses WHERE statut = 'en cours'";
                        $res = mysqli_query($connexion, $query);

                        if (mysqli_num_rows($res) > 0) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                echo "<option value='" . (int)$row['course_id'] . "'>
                                        Course #" . (int)$row['course_id'] . " - " . htmlspecialchars($row['point_depart']) . " vers " . htmlspecialchars($row['point_arrivee']) . "
                                      </option>";
                            }
                        } else {
                            echo "<option disabled>Aucune course n'est en cours actuellement</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="valider" class="btn btn-lux btn-lg px-4">Marquer comme terminee</button>
            </form>
        </section>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
