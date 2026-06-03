<?php

if(!isset($_SESSION['id_korisnik']))
{
    header('Location: ../login.php');
    exit;
}

if($_SESSION['uloga'] != 'admin')
{
    die('Nemate pravo pristupa ovoj stranici.');
}