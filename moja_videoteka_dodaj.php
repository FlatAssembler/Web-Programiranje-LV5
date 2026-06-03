<?php

require_once "includes/header.php";

if(!isset($_SESSION['id_korisnik']))
{
    header("Location: login.php");
    exit;
}

if(isset($_GET['id']))
{
    $idFilm = (int)$_GET['id'];

    dodajUZeljeneFilmove(
        $idFilm,
        $_SESSION['id_korisnik']
    );

    $prosjek =
        dohvatiProsjecnuOcjenuFilma(
            $idFilm
        );

    if($prosjek <= 5)
    {
        $korisnik =
            dohvatiKorisnikaPoId(
                $_SESSION['id_korisnik']
            );

        $naslovFilma =
            dohvatiNaslovFilma(
                $idFilm
            );

        $tekst = "
<html>
<body>

<p><strong>Upozorenje!</strong></p>

<p>Dodali ste film:</p>

<p>
<strong>\"{$naslovFilma}\"</strong>
</p>

<p>
Prosječna ocjena filma je
<strong>{$prosjek}</strong>.
</p>

<p>
<em>Film ima nisku ocjenu korisnika.</em>
</p>

</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: Videoteka <noreply@videoteka.hr>\r\n";

        mail(
            $korisnik['email'],
            'Upozorenje na nisku ocjenu filma',
            $tekst,
            $headers
        );

        $_SESSION['upozorenje'] =
            "Film ima nisku prosječnu ocjenu ($prosjek). Poslano je upozorenje na email.";
    }
}
header("Location: moja_videoteka.php");
exit;