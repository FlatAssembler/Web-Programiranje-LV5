<?php

require_once "../includes/header.php";
require_once "../includes/admin_auth.php";

$statistika = dohvatiStatistiku();

?>

<div class="content">

<h2>Administratorska ploča</h2>

<div class="dashboard-cards">

    <div class="card">
        <h3>Filmovi</h3>
        <p><?= $statistika['broj_filmova'] ?></p>
    </div>

    <div class="card">
        <h3>Korisnici</h3>
        <p><?= $statistika['broj_korisnika'] ?></p>
    </div>

    <div class="card">
        <h3>Ocjene</h3>
        <p><?= $statistika['broj_ocjena'] ?></p>
    </div>

</div>

<h3>Brze akcije</h3>

<p>

<a class="btn btn-spremi"
   href="<?= APP_URL ?>admin/film_dodaj.php">
    Novi film
</a>

<a class="btn btn-detalji"
   href="<?= APP_URL ?>filmovi.php">
    Pregled filmova
</a>

<a class="btn btn-uredi"
   href="<?= APP_URL ?>admin/korisnici.php">
    Korisnici
</a>

</p>

</div>

<?php require_once "../includes/footer.php"; ?>