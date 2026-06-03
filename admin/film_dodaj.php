<?php
require_once '../includes/header.php';
require_once '../includes/admin_auth.php';
$reziseri = dohvatiRezisere();
$zemlje = dohvatiZemlje();
$zanrovi = dohvatiZanrove();


$poruka = '';
$greske = [];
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
        $nazivSlike = uploadSlikeFilma($_FILES['slika'] ?? null);

        if($nazivSlike === false)
        {
            $greske[] = "Slika nije ispravna. Dozvoljeni formati su JPG, PNG i WEBP.";
        }
    $uspjeh = dodajFilmTran(
    $_POST['naslov'],
    $_POST['godina'],
    $_POST['trajanje'],
    $_POST['opis'],
    $nazivSlike,
    $_POST['reziser'],
    $_POST['novi_reziser'] ?? '',

    $_POST['zemlja'],
    $_POST['nova_zemlja'] ?? '',

    $_POST['zanrovi'] ?? []
);


    if($uspjeh)
    {
        header("Location: ../filmovi.php?dodano=1");
        exit;
    }
}
    else
    {
        $poruka = "Greška kod spremanja filma.";
    }
}

?>

    <div class="content">

    <?php if(!empty($greske)) : ?>

    <div class="error-message">

        <ul>

        <?php foreach($greske as $greska) : ?>

            <li>
                <?= htmlspecialchars($greska) ?>
            </li>

        <?php endforeach; ?>

        </ul>

    </div>

    <?php endif; ?>

    <h2>Unos novog filma</h2>

    <form method="post" action="film_dodaj.php" class="forma" enctype="multipart/form-data">

        <div class="form-group">
            <label for="naslov">Naslov filma</label>
            <input type="text" id="naslov" name="naslov" value="<?= htmlspecialchars($_POST['naslov'] ?? '') ?>">
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="godina">Godina</label>
                <input type="number" id="godina" name="godina" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($_POST['godina'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="trajanje">Trajanje (min)</label>
                <input type="number" id="trajanje" name="trajanje" min="1" value="<?= htmlspecialchars($_POST['trajanje'] ?? '') ?>">
            </div>

        </div>

        <div class="form-group">
            <label for="reziser">Režiser</label>
            <select id="reziser" name="reziser">

                <option value="">
                    Odaberite režisera
                </option>

                <?php while($reziser = mysqli_fetch_assoc($reziseri)) : ?>

                    <option
                    value="<?= $reziser['id_reziser'] ?>"
                    <?= (($_POST['reziser'] ?? '') == $reziser['id_reziser'])
                        ? 'selected'
                        : '' ?>
                    ><?= $reziser['ime_prezime']?></option>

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
                        <?= (($_POST['zemlja'] ?? '') == $zemlja['id_zemlja'])
                            ? 'selected'
                            : '' ?>
                    ><?= $zemlja['naziv']?></option>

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
                    >

                    <?= htmlspecialchars($zanr['naziv']) ?>

                </label>

            <?php endwhile; ?>

            </div>
        </div>
        <div class="form-group">
            <label for="slika">Slika filma</label>
            <input type="file" id="slika" name="slika" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-group">
            <label for="opis">Opis filma</label>
            <textarea
                id="opis"
                name="opis"
                rows="6"
            ><?= htmlspecialchars($_POST['opis'] ?? '') ?></textarea>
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