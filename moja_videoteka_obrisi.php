<?php

require_once "includes/header.php";

if(!isset($_SESSION['id_korisnik']))
{
    header("Location: login.php");
    exit;
}

if(isset($_GET['id']))
{
    obrisiIzVideoteke(
        (int)$_GET['id'],
        $_SESSION['id_korisnik']
    );
}

header("Location: moja_videoteka.php");
exit;