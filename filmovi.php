<?php 
require_once "includes/header.php";

$zanrovi = dohvatiZanrove();
$filmovi = dohvatiFilmoveFiltrirano(
    $_GET['godina_od'] ?? null,
    $_GET['godina_do'] ?? null,
    $_GET['ocjena'] ?? null,
    $_GET['zanr'] ?? null
);

$mojiFilmovi = [];

if(isset($_SESSION['id_korisnik']))
{
    $mojiFilmovi =
        dohvatiFilmoveKorisnika(
            $_SESSION['id_korisnik']
        );
}

?>
<div class="content">

<form method="get" action="filmovi.php" id="filter-form">

    <fieldset>

        <legend>Filtriranje filmova</legend>

        <label for="godina_od">
            Godina od:
        </label>

        <input
            type="number"
            id="godina_od"
            name="godina_od"
            min="1900"
            max="<?= date('Y') ?>"
            value="<?= htmlspecialchars($_GET['godina_od'] ?? '') ?>"
        >

        <label for="godina_do">
            Godina do:
        </label>

        <input
            type="number"
            id="godina_do"
            name="godina_do"
            min="1900"
            max="<?= date('Y') ?>"
            value="<?= htmlspecialchars($_GET['godina_do'] ?? '') ?>"
        >

        <br><br>

        <label for="ocjena">
            Minimalna ocjena:
        </label>

        <input
            type="range"
            id="ocjena"
            name="ocjena"
            min="0"
            max="10"
            step="0.1"
            value="<?= htmlspecialchars($_GET['ocjena'] ?? '0') ?>"
            oninput="ocjenaLabel.innerHTML=this.value"
        >

        <span id="ocjenaLabel">
            <?= htmlspecialchars($_GET['ocjena'] ?? '0') ?>
        </span>

        <br><br>

        <label for="zanr">
            Žanr:
        </label>

        <select id="zanr" name="zanr">

            <option value="">
                Svi žanrovi
            </option>

            <?php while($zanr = mysqli_fetch_assoc($zanrovi)) : ?>

                <option
                    value="<?= $zanr['id_zanr'] ?>"
                    <?= (($zanr['id_zanr'] == ($_GET['zanr'] ?? '')) ? 'selected' : '') ?>
                >
                    <?= htmlspecialchars($zanr['naziv']) ?>
                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <button type="submit">
            Primijeni filter
        </button>

        <button type="reset" onclick="window.location.href = 'filmovi.php'">
            Očisti filter
        </button>

    </fieldset>

</form>

<br>

  <h2>Pregled filmova</h2>
<?php if(isset($_GET['dodano'])) : ?>

<div class="success-message">
    Film je uspješno dodan.
</div>

<?php endif; ?>
<?php if(isset($_GET['azurirano'])) : ?>

<div class="success-message">
    Film je uspješno ažuriran.
</div>

<?php endif; ?>
<?php if(isset($_GET['obrisano'])) : ?>

<div class="success-message">
    Film je uspješno obrisan.
</div>

<?php endif; ?>
<table id="tablica">
    <thead>
        <tr>
            <th scope="col">Naslov</th>
            <th scope="col">Žanr</th>
            <th scope="col">Godina</th>
            <th scope="col">Trajanje (min)</th>
            <th scope="col">Ocjena</th>
            <th scope="col">Režiser</th>
            <th scope="col">Zemlja podrijetla</th>
            <th scope="col">Tipke</th>
            <th scope="col">Akcije</th>
        </tr>
    </thead>
<tbody>

<?php while($row = mysqli_fetch_assoc($filmovi)) : ?>
<tr>
    <td scope="row" data-label="Naslov:"><?= htmlspecialchars($row['naslov']) ?></td>
    <td data-label="Žanr:"><?= htmlspecialchars($row['zanr']) ?></td>
    <td data-label="Godina:"><?= $row['godina'] ?></td>
    <td data-label="Trajanje:"><?= $row['trajanje'] ?></td>
    <td data-label="Ocjena:"><?= $row['ocjena'] ?></td>
    <td data-label="Režiser:"><?= htmlspecialchars($row['reziser']) ?></td>
    <td data-label="Zemlja:"> <?= htmlspecialchars($row['zemlja']) ?></td>
    <td data-label="Akcija:">
        <?php if(isset($_SESSION['id_korisnik'])) : ?>
        <?php if(in_array($row['id_film'], $mojiFilmovi)) : ?>

        <span class="btn btn-disabled">
            Dodan u videoteku
        </span>

        <?php else : ?>

        <a class="btn btn-spremi"
        href="moja_videoteka_dodaj.php?id=<?= $row['id_film'] ?>"
        onclick="return potvrdiDodavanje(<?= $row['ocjena'] ?>)">
            Dodaj u videoteku
        </a>

        <?php endif; ?>
                <?php endif; ?>
    </td>
    <td data-label="Akcija:">

    <a class="btn btn-detalji"
       href="film.php?id=<?= $row['id_film'] ?>">
       Detalji
    </a>

    <a class="btn btn-uredi"
       href="<?= APP_URL ?>admin/film_uredi.php?id=<?= $row['id_film'] ?>">
       Uredi
    </a>

    <a class="btn btn-brisi"
       href="<?= APP_URL ?>admin/film_obrisi.php?id=<?= $row['id_film'] ?>"
       onclick="return confirm('Jeste li sigurni da želite obrisati film?');">
       Briši
    </a>

</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
<div class="broj-rezultata">
    Ukupno prikazano filmova:
    <strong><?= mysqli_num_rows($filmovi); ?></strong>
</div>
</div>
<?php require_once "includes/footer.php"?>