<?php

require_once __DIR__ . '/../includes/functions.php';
require_once '../includes/admin_auth.php';

if(!isset($_GET['id']))
{
    die('Film nije pronađen.');
}

$idFilm = (int)$_GET['id'];

$uspjeh = obrisiFilm($idFilm);

if($uspjeh)
{
    header(
        "Location: ../filmovi.php?obrisano=1"
    );

    exit;
}

die('Greška kod brisanja filma.');