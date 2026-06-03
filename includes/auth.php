<?php

if(!isset($_SESSION['id_korisnik']))
{
    header('Location: ../login.php');
    exit;
}