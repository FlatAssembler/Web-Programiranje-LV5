<?php

require_once "includes/header.php";

if(!isset($_SESSION['id_korisnik']))
{
    header("Location: login.php");
    exit;
}

$filmovi =
    dohvatiMojuVideoteku(
        $_SESSION['id_korisnik']
    );

$brojFilmova = mysqli_num_rows($filmovi);



?>

<div class="content">

<h2>Moja videoteka</h2>

<?php if(isset($_SESSION['upozorenje'])) : ?>

<div class="error-message">
    <?= htmlspecialchars($_SESSION['upozorenje']) ?>
</div>

<?php unset($_SESSION['upozorenje']); ?>

<?php endif; ?>

<?php if($brojFilmova == 0) : ?>

<div class="info-message">
    Trenutno nemate nijedan film u svojoj videoteci.
</div>

<?php else : ?>
<table id="tablica">

<thead>
<tr>
    <th>Naslov</th>
    <th>Žanr</th>
    <th>Godina</th>
    <th>Trajanje</th>
    <th>Ocjena</th>
    <th>Režiser</th>
    <th>Zemlja</th>
    <th>Akcije</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($filmovi)) : ?>

<tr>

<td data-label="Naslov:">
<?= htmlspecialchars($row['naslov']) ?>
</td>

<td data-label="Žanr:">
<?= htmlspecialchars($row['zanr']) ?>
</td>

<td data-label="Godina:">
<?= $row['godina'] ?>
</td>

<td data-label="Trajanje:">
<?= $row['trajanje'] ?>
</td>

<td data-label="Ocjena:">
<?= $row['ocjena'] !== null ? $row['ocjena'] : 0.0 ?>
</td>

<td data-label="Režiser:">
<?= htmlspecialchars($row['reziser']) ?>
</td>

<td data-label="Zemlja:">
<?= htmlspecialchars($row['zemlja']) ?>
</td>

<td data-label="Akcije:">

<a class="btn btn-detalji"
href="film.php?id=<?= $row['id_film'] ?>">
Detalji
</a>

<a class="btn btn-brisi"
href="moja_videoteka_obrisi.php?id=<?= $row['id_film'] ?>">
Ukloni
</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
<?php endif; ?>
<?php require_once "includes/footer.php"; ?>