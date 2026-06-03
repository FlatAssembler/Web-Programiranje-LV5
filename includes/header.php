<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/functions.php";
$currScript = basename($_SERVER['SCRIPT_NAME']);

if(session_status() === PHP_SESSION_NONE)
{
    session_start();
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= APP_URL ?>/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="<?= APP_URL ?>/js/app.js"></script>
</head>
<body>

<div class="topnav" id="myTopnav">
  <a href="<?= APP_URL ?>index.php" <?= $currScript=='index.php' ? 'class=\'active\'' : ''; ?>>Početna</a>
  <?php if(isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin') : ?>
    <a href="<?= APP_URL ?>admin/dashboard.php" <?= $currScript=='dashboard.php' ? 'class="active"' : '' ?>>Dashboard</a>
<a href="<?= APP_URL ?>admin/korisnici.php" <?= $currScript=='korisnici.php' ? 'class=\'active\'' : ''; ?>>Korisnici</a>
<?php endif; ?>
  <?php if(isset($_SESSION['id_korisnik'])) : ?>
    <a href="moja_videoteka.php" <?= $currScript=='moja_videoteka.php' ? 'class="active"' : '' ?>>Moja videoteka</a>
  <?php endif; ?>

  <?php if(isset($_SESSION['id_korisnik'])) : ?>
  <div class="dropdown">
    <button class="dropbtn">Filmovi 
      <i class="fa fa-caret-down"></i>
    </button>
      <div class="dropdown-content">

      <a href="<?= APP_URL ?>filmovi.php" <?= $currScript=='filmovi.php' ? 'class=\'active\'' : ''; ?>>
          Prikaz filmova
      </a>

      <?php if(isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin') : ?>
          <a href="<?= APP_URL ?>admin/film_dodaj.php">Novi film</a>
      <?php endif; ?>

    </div>
  </div> 
<?php endif; ?>
 <?php if(!isset($_SESSION['id_korisnik'])) : ?>
<a href="<?= APP_URL ?>register.php" <?= $currScript=='register.php' ? 'class="active"' : '' ?>>
Registracija
</a>
<?php endif; ?>
<?php if(isset($_SESSION['id_korisnik'])) : ?>
<a href="<?= APP_URL ?>logout.php">
Odjava
</a>
<?php else: ?>
<a href="<?= APP_URL ?>login.php" <?= $currScript=='login.php' ? 'class="active"' : '' ?>> Prijava </a>
<?php endif; ?>
  <a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myFunction()">&#9776;</a>


</div>
  <?php if(isset($_SESSION['id_korisnik'])) : 
    $ulogaPrikaz =
    $_SESSION['uloga'] == 'admin'
    ? 'administrator'
    : 'korisnik';
    ?>
<div class="login-info">
    Vi ste <strong><?= htmlspecialchars($_SESSION['korisnicko_ime']) ?></strong>,
    uloga <strong><?=  $ulogaPrikaz ?></strong>
</div>
<?php endif; ?>