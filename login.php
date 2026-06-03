<?php

require_once 'includes/header.php';

$greske = [];

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $korisnik = prijavaKorisnika(

        $_POST['korisnicko_ime'],
        $_POST['lozinka']

    );

    if(is_array($korisnik))
    {
        $_SESSION['id_korisnik'] =
            $korisnik['id_korisnik'];

        $_SESSION['korisnicko_ime'] =
            $korisnik['korisnicko_ime'];

        $_SESSION['uloga'] =
            $korisnik['uloga'];

        azurirajZadnjuPrijavu(
            $korisnik['id_korisnik']
        );

        header('Location: index.php');
        exit;
    }
    elseif($korisnik == 'DEAKTIVIRAN')
    {
        $greske[] =
            'Korisnički račun je privremeno deaktiviran.';
    }
    else
    {
        $greske[] =
            'Neispravno korisničko ime ili lozinka.';
    }
}
?>

<div class="content">

<h2>Prijava</h2>

<?php if(!empty($greske)) : ?>
<div class="error-message">
<ul>
<?php foreach($greske as $greska) : ?>
<li><?= htmlspecialchars($greska) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="post" class="forma">

<div class="form-group">
<label>Korisničko ime</label>
<input type="text" name="korisnicko_ime"
value="<?= htmlspecialchars($_POST['korisnicko_ime'] ?? '') ?>">
</div>

<div class="form-group">
<label>Lozinka</label>
<input type="password" name="lozinka">
</div>

<button type="submit" class="btn-spremi">
Prijava
</button>

</form>

</div>

<?php require_once 'includes/footer.php'; ?>