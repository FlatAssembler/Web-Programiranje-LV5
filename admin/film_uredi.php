<?php
require_once '../includes/header.php';
require_once '../includes/admin_auth.php';
if(!isset($_GET['id']))
{
    die('Film nije pronađen.');
}

$idFilm = (int)$_GET['id'];

$film = dohvatiFilmPoId($idFilm);

$zanroviFilma = dohvatiZanroveFilma($idFilm);

$reziseri = dohvatiRezisere();
$zemlje = dohvatiZemlje();
$zanrovi = dohvatiZanrove();

$odabraniZanrovi =
    $_POST['zanrovi']
    ?? $zanroviFilma;


$poruka = '';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{

     $greske = validirajFilm(

        $_POST['naslov'],
        $_POST['godina'],
        $_POST['trajanje'],

        $_POST['reziser'],
        $_POST['novi_reziser'] ?? '',

        $_POST['zemlja'],
        $_POST['nova_zemlja'] ?? '',

        $_POST['zanrovi'] ?? []

    );

    if(empty($greske))
    {

    $uspjeh = azurirajFilmTran(
        $idFilm,

        $_POST['naslov'],
        $_POST['godina'],
        $_POST['trajanje'],
        $_POST['opis'],

        $_POST['reziser'],
        $_POST['novi_reziser'] ?? '',

        $_POST['zemlja'],
        $_POST['nova_zemlja'] ?? '',

        $_POST['zanrovi'] ?? []
    );

        if($uspjeh)
        {
            header(
                "Location: ../filmovi.php?azurirano=1"
            );

            exit;
        }
    }
    $poruka = "Greška kod spremanja izmjena.";
}

?>

<div class="content">

    <?php if(!empty($greske)) : ?>

<div class="error-message">

    <ul>

    <?php foreach($greske as $greska) : ?>

        <li><?= htmlspecialchars($greska) ?></li>

    <?php endforeach; ?>

    </ul>

</div>

<?php endif; ?>

    <h2>Ažuriranje filma</h2>

    <form method="post" action="<?= APP_URL ?>admin/film_uredi.php?id=<?= $idFilm ?>" class="forma">

        <div class="form-group">
            <label for="naslov">Naslov filma</label>
            <input type="text" id="naslov" name="naslov" value="<?= htmlspecialchars( $_POST['naslov'] ?? $film['naslov']) ?>">
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="godina">Godina</label>
                <input type="number" id="godina" name="godina" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($_POST['godina'] ?? $film['godina']) ?>">
            </div>

            <div class="form-group">
                <label for="trajanje">Trajanje (min)</label>
                <input type="number" id="trajanje" name="trajanje" min="1" value="<?= htmlspecialchars($_POST['trajanje'] ?? $film['trajanje']) ?>">
            </div>

        </div>

        <div class="form-group">
            <label for="reziser">Režiser</label>
            <select id="reziser" name="reziser">

                <option value="">
                    Odaberite režisera
                </option>

                <?php while($reziser = mysqli_fetch_assoc($reziseri)) : ?>

                    <option value="<?= $reziser['id_reziser'] ?>"
                            <?= (
                                ($_POST['reziser']
                                    ?? $film['id_reziser']
                                )
                                == $reziser['id_reziser']
                            )
                            ? 'selected'
                            : ''
                            ?>
                        >
                        <?= htmlspecialchars($reziser['ime_prezime']) ?>
                    </option>

                <?php endwhile; ?>
                    <option value="novo">
                        + Novi režiser
                    </option>
            </select>
            <div id="noviReziserDiv" style="display:none;">
                <label for="novi_reziser" style="margin-top: 10px;">
                    Novi režiser
                </label>

                <input
                    type="text"
                    id="novi_reziser"
                    name="novi_reziser"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="zemlja">Zemlja podrijetla</label>
            <select id="zemlja" name="zemlja">

                <option value="">
                    Odaberite zemlju
                </option>

                <?php while($zemlja = mysqli_fetch_assoc($zemlje)) : ?>

                    <option
                        value="<?= $zemlja['id_zemlja'] ?>"
                        <?= (
                            ($_POST['zemlja']
                                ?? $film['id_zemlja']
                            )
                            == $zemlja['id_zemlja']
                        )
                        ? 'selected'
                        : ''
                        ?>
                    >
                        <?= htmlspecialchars($zemlja['naziv']) ?>
                    </option>

                <?php endwhile; ?>
                    
                <option value="novo">
                        + Nova zemlja
                    </option>                

            </select>
            <div id="novaZemljaDiv" style="display:none;">
                <label for="nova_zemlja" style="margin-top: 10px;">
                    Nova zemlja
                </label>

                <input
                    type="text"
                    id="nova_zemlja"
                    name="nova_zemlja"
                >
            </div>
        </div>

        <div class="form-group">
            <label>Žanrovi</label>

            <div class="checkbox-group">

                <?php while($zanr = mysqli_fetch_assoc($zanrovi)) : ?>

                <label>

                    <input
                        type="checkbox"
                        name="zanrovi[]"
                        value="<?= $zanr['id_zanr'] ?>"
                        <?= in_array(
                            $zanr['id_zanr'],
                            $odabraniZanrovi
                        )
                        ? 'checked'
                        : ''
                        ?>
                    >

                    <?= htmlspecialchars($zanr['naziv']) ?>

                </label>

            <?php endwhile; ?>

            </div>
        </div>

        <div class="form-group">
            <label for="opis">Opis filma</label>
            <textarea
                id="opis"
                name="opis"
                rows="6"
            ><?= htmlspecialchars($_POST['opis'] ?? $film['opis']) ?></textarea>
        </div>

        <div class="form-buttons">

            <button type="submit" class="btn btn-spremi">
                Spremi film
            </button>

            <a href="<?= APP_URL ?>filmovi.php" class="btn btn-odustani">
                Odustani
            </a>

        </div>

    </form>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>