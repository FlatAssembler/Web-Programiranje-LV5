<?php

require_once 'includes/header.php';
require_once 'includes/functions.php';

$greske = [];
$poruka = '';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $greske = validirajRegistraciju(

        $_POST['ime'],
        $_POST['prezime'],
        $_POST['korisnicko_ime'],
        $_POST['email'],
        $_POST['lozinka'],
        $_POST['potvrda_lozinke']

    );

    if(empty($greske))
    {
        $kod = registrirajKorisnika(

            $_POST['ime'],
            $_POST['prezime'],
            $_POST['korisnicko_ime'],
            $_POST['email'],
            $_POST['lozinka']

        );

        if($kod)
        {
                    $link = 'http://localhost' . APP_URL . 'admin/aktivacija.php?kod=' . $kod;

                $tekst = "
                Poštovani,

                uspješno ste registrirali korisnički račun.

                Za aktivaciju računa kliknite na poveznicu:

                $link

                Lp
                Videoteka filmova
                ";

                mail(
                    $_POST['email'],
                    'Aktivacija korisničkog računa',
                    $tekst
                );
             $poruka =
                'Registracija uspješna. Provjerite email i aktivirajte račun.';
        }
        else
        {
            $greske[] =
                'Dogodila se greška kod registracije.';
        }
    }
}
?>

<div class="content">

    <h2>Registracija korisnika</h2>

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

    <?php if(!empty($poruka)) : ?>

        <div class="success-message">

            <?= htmlspecialchars($poruka) ?>

        </div>

    <?php endif; ?>

    <form method="post" class="forma">

        <div class="form-group">

            <label for="ime">
                Ime
            </label>

            <input
                type="text"
                id="ime"
                name="ime"
                value="<?= htmlspecialchars($_POST['ime'] ?? '') ?>"
            >

        </div>

        <div class="form-group">

            <label for="prezime">
                Prezime
            </label>

            <input
                type="text"
                id="prezime"
                name="prezime"
                value="<?= htmlspecialchars($_POST['prezime'] ?? '') ?>"
            >

        </div>
        <div class="form-group">

            <label for="korisnicko_ime">
                Korisničko ime
            </label>

            <input
                type="text"
                id="korisnicko_ime"
                name="korisnicko_ime"
                value="<?= htmlspecialchars($_POST['korisnicko_ime'] ?? '') ?>"
            >

        </div>
        <div class="form-group">

            <label for="email">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            >

        </div>

        <div class="form-group">

            <label for="lozinka">
                Lozinka
            </label>

            <input
                type="password"
                id="lozinka"
                name="lozinka"
            >

        </div>

        <div class="form-group">

            <label for="potvrda_lozinke">
                Potvrda lozinke
            </label>

            <input
                type="password"
                id="potvrda_lozinke"
                name="potvrda_lozinke"
            >

        </div>

        <button type="submit" class="btn-spremi">
            Registriraj se
        </button>

    </form>

</div>

<?php require_once 'includes/footer.php'; ?>