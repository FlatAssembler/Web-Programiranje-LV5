<?php 
require_once "includes/header.php";
if(!isset($_GET['id']))
{
    die('Film nije pronađen.');
}
$idFilm = (int)$_GET['id'];

$film = dohvatiFilm($idFilm);

$mojaOcjena = null;

if(isset($_SESSION['id_korisnik']))
{
    $mojaOcjena = dohvatiOcjenuKorisnika($_GET['id'], $_SESSION['id_korisnik']);
}

$slika = APP_URL . 'images/nophoto.jpg';

if(!empty($film['slika']))
{
    $putanja = __DIR__ . '/uploads/filmovi/' . $film['slika'];

    if(file_exists($putanja))
    {
        $slika = APP_URL . 'uploads/filmovi/' . $film['slika'];
    }
}

$porukaOcjena = '';
$greskeOcjena = [];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['spremi_ocjenu']))
{
    if(!isset($_SESSION['id_korisnik']))
    {
        $greskeOcjena[] = "Morate biti prijavljeni za ocjenjivanje filma.";
    }
    else
    {
        $ocjena = $_POST['ocjena'];

        if(!is_numeric($ocjena) || $ocjena < 1 || $ocjena > 10)
        {
            $greskeOcjena[] = "Ocjena mora biti između 1 i 10.";
        }

        if(empty($greskeOcjena))
        {
            $uspjeh = spremiOcjenuFilma($idFilm, $_SESSION['id_korisnik'], $ocjena);

            if($uspjeh)
            {
                $porukaOcjena = "Ocjena je uspješno spremljena.";

                $film = dohvatiFilm($idFilm);

                $mojaOcjena = dohvatiOcjenuKorisnika(
                    $idFilm,
                    $_SESSION['id_korisnik']
                );
            }
            else
            {
                $greskeOcjena[] = "Greška kod spremanja ocjene.";
            }
        }
    }
}

?>
<div class="content">


<h2 class="podcrtano">Detalji filma "<?= htmlspecialchars($film['naslov']) ?>:"</h2>
<hr>

<div class="film-detalji">

    <div class="film-slika">
        <img
            src="<?= $slika ?>"
            alt="<?= htmlspecialchars($film['naslov']) ?>"
        >
    </div>

    <div class="film-podaci">

        <p>
            <strong>Godina:</strong>
            <?= $film['godina'] ?>
        </p>

        <p>
            <strong>Trajanje:</strong>
            <?= $film['trajanje'] ?> min
        </p>

        <p>
            <strong>Ocjena:</strong>
            <?= $film['ocjena'] ?>
        </p>

        <p>
            <strong>Žanr:</strong>
            <?= htmlspecialchars($film['zanr']) ?>
        </p>

        <p>
            <strong>Režiser:</strong>
            <?= htmlspecialchars($film['reziser']) ?>
        </p>

        <p>
            <strong>Zemlja:</strong>
            <?= htmlspecialchars($film['zemlja']) ?>
        </p>

    </div>

</div>

<h3>Opis filma</h3>

<div class="film-opis">
    <?= nl2br(htmlspecialchars($film['opis'])) ?>
</div>
<?php if(isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin') : ?>
<p>
    <a class="btn btn-uredi"
       href="admin/film_uredi.php?id=<?= $film['id_film'] ?>">
       Uredi film
    </a>

    <a class="btn btn-brisi"
       href="admin/film_brisi.php?id=<?= $film['id_film'] ?>">
       Briši film
    </a>
</p>
<?php endif; ?>
<hr>


<h3>Ocijeni film</h3>

<?php if(!empty($greskeOcjena)) : ?>
<div class="error-message">
    <ul>
        <?php foreach($greskeOcjena as $greska) : ?>
            <li><?= htmlspecialchars($greska) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if(!empty($porukaOcjena)) : ?>
<div class="success-message">
    <?= htmlspecialchars($porukaOcjena) ?>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['id_korisnik'])) : ?>

<form id="ocjenaForma" method="post" class="forma-ocjena">

    <?php
    $trenutnaOcjena =
        isset($mojaOcjena['ocjena'])
        ? (int)$mojaOcjena['ocjena']
        : 0;
    ?>

    <?php if($trenutnaOcjena > 0) : ?>
    <p>Vaša trenutna ocjena: <?= $trenutnaOcjena ?>/10</p>
    <?php endif; ?>

    <input type="hidden" id="ocjena" name="ocjena">

    <input type="hidden" name="spremi_ocjenu" value="1">

    <div class="rating">

        <?php for($i = 1; $i <= 10; $i++) : ?>

            <span
                class="star <?= $i <= $trenutnaOcjena ? 'active' : '' ?>"
                data-ocjena="<?= $i ?>">
                ★
            </span>

        <?php endfor; ?>

    </div>

</form>

<?php else : ?>

<p>Za ocjenjivanje filma morate biti prijavljeni.</p>

<a href="<?= APP_URL ?>login.php" class="btn btn-detalji">Prijava</a>

<?php endif; ?>
</div>
<script>

const stars = document.querySelectorAll('.star');

stars.forEach(function(star){

    star.addEventListener('mouseenter', function(){

        let ocjena = parseInt(this.dataset.ocjena);

        stars.forEach(function(s){

            if(parseInt(s.dataset.ocjena) <= ocjena)
            {
                s.classList.add('hover');
            }
            else
            {
                s.classList.remove('hover');
            }

        });

    });

    star.addEventListener('click', function(){

        document.getElementById('ocjena').value =
            this.dataset.ocjena;

        document.getElementById('ocjenaForma').submit();

    });

});

document.querySelector('.rating')
    .addEventListener('mouseleave', function(){

        stars.forEach(function(s){

            s.classList.remove('hover');

        });

});

</script>
<?php require_once "includes/footer.php"?>