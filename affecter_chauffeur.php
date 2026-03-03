<?php include "connexion.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAPIDO - Affecter un Chauffeur</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/luxe.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <main class="page-wrap">
        <h1 class="hero-title">Affectation Chauffeur</h1>
        <p class="hero-sub">Associe chaque course a un chauffeur disponible en 2 selections.</p>

        <section class="surface p-3 p-md-4 mx-auto" style="max-width: 780px;">
            <form action="tr_affecter_chauffeur.php" method="POST">
                <div class="mb-4">
                    <label class="form-label">Choisir la course (en attente)</label>
                    <select name="course_id" class="form-select form-select-lg" required>
                        <option value="">-- Selectionnez une course --</option>
                        <?php
                        $query = "SELECT * FROM courses WHERE statut = 'en attente'";
                        $res = mysqli_query($connexion, $query);

                        if (mysqli_num_rows($res) > 0) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                echo "<option value='" . (int)$row['course_id'] . "'>
                                        ID #" . (int)$row['course_id'] . " - " . htmlspecialchars($row['point_depart']) . " -> " . htmlspecialchars($row['point_arrivee']) . "
                                      </option>";
                            }
                        } else {
                            echo "<option disabled>Aucune course en attente de chauffeur</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Choisir le chauffeur</label>
                    <select name="chauffeur_id" class="form-select form-select-lg" required>
                        <option value="">-- Selectionnez un chauffeur --</option>
                        <?php
                        $res_ch = mysqli_query($connexion, "SELECT * FROM chauffeurs");

                        if (mysqli_num_rows($res_ch) > 0) {
                            while ($row_ch = mysqli_fetch_assoc($res_ch)) {
                                echo "<option value='" . (int)$row_ch['chauffeur_id'] . "'>
                                        " . htmlspecialchars($row_ch['prenoms'] . " " . $row_ch['nom']) . "
                                      </option>";
                            }
                        } else {
                            echo "<option disabled>Aucun chauffeur enregistre</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-lux btn-lg px-4">Demarrer la course</button>
            </form>
        </section>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
