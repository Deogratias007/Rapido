<?php
$current = basename($_SERVER['PHP_SELF'] ?? '');
?>
<nav class="navbar navbar-expand-lg lux-nav">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand brand-title fw-bold text-light" href="index.php">RAPIDO</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto gap-2 mt-3 mt-lg-0">
                <a class="nav-link px-3 <?php echo $current === 'index.php' ? 'active' : ''; ?>" href="index.php">Liste</a>
                <a class="nav-link px-3 <?php echo $current === 'ajouter_course.php' ? 'active' : ''; ?>" href="ajouter_course.php">Ajouter</a>
                <a class="nav-link px-3 <?php echo $current === 'affecter_chauffeur.php' ? 'active' : ''; ?>" href="affecter_chauffeur.php">Affecter</a>
                <a class="nav-link px-3 <?php echo $current === 'terminer_course.php' ? 'active' : ''; ?>" href="terminer_course.php">Terminer</a>
            </div>
        </div>
    </div>
</nav>
