<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAPIDO - Ajouter une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/luxe.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <main class="page-wrap">
        <h1 class="hero-title">Nouvelle Course</h1>
        <p class="hero-sub">Cree un trajet avec une presentation premium et claire.</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-lux alert-dismissible fade show mb-3" role="alert">
                Course ajoutee avec succes.
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <section class="surface p-3 p-md-4 mx-auto" style="max-width: 780px;">
            <form action="tr_ajouter_course.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Point de depart</label>
                    <input type="text" name="point_depart" class="form-control form-control-lg" placeholder="Ex: Cotonou" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Point d'arrivee</label>
                    <input type="text" name="point_arrivee" class="form-control form-control-lg" placeholder="Ex: Porto-Novo" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date et heure prevues</label>
                    <input type="datetime-local" name="date_heure" class="form-control form-control-lg" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select form-select-lg">
                        <option value="en attente" selected>en attente</option>
                        <option value="en cours">en cours</option>
                        <option value="terminée">terminee</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Image vehicule</label>
                    <input type="file" name="image_vehicule" class="form-control form-control-lg" accept="image/*" required>
                </div>

                <button type="submit" name="submit" class="btn btn-lux btn-lg px-4">Ajouter la course</button>
            </form>
        </section>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
