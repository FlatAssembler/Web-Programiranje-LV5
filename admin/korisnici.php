<?php

require_once '../includes/header.php';
require_once '../includes/admin_auth.php';

if(isset($_GET['akcija']))
{
    $id = (int)$_GET['id'];

    switch($_GET['akcija'])
    {
        case 'aktiviraj':

            promijeniStatusKorisnika(
                $id,
                1
            );

            break;

        case 'deaktiviraj':

            promijeniStatusKorisnika(
                $id,
                0
            );

            break;

        case 'admin':

            promijeniUloguKorisnika(
                $id,
                'admin'
            );

            break;

        case 'user':

            promijeniUloguKorisnika(
                $id,
                'user'
            );

            break;
    }

    header("Location: korisnici.php");
    exit;
}

$korisnici = dohvatiKorisnike();
?>
<div class="content">
    <h2>Administracija korisnika</h2>

<table id="tablica">

<thead>
<tr>
    <th>Korisničko ime</th>
    <th>Ime i prezime</th>
    <th>Email</th>
    <th>Uloga</th>
    <th>Status</th>
    <th>Registracija</th>
    <th>Zadnja prijava</th>
    <th>Akcije</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($korisnici)) : ?>

<tr>

<td data-label="Korisničko ime:">
<?= htmlspecialchars($row['korisnicko_ime']) ?>
</td>

<td data-label="Ime i prezime:">
<?= htmlspecialchars($row['ime'])." ".htmlspecialchars($row['prezime']) ?>
</td>

<td data-label="Email:">
<?= htmlspecialchars($row['email']) ?>
</td>

<td data-label="Uloga:">
<?= htmlspecialchars($row['uloga']) ?>
</td>

<td data-label="Status:">
<?= $row['status'] ? 'Aktivan' : 'Neaktivan' ?>
</td>

<td data-label="Registracija:">
<?= $row['datum_registracije'] !== null ? date("d.m.Y H:i:s",strtotime($row['datum_registracije'])) : '' ?>
</td>

<td data-label="Zadnja prijava:">
<?= $row['zadnja_prijava'] !== null ? date("d.m.Y H:i:s",strtotime($row['zadnja_prijava'])) : '' ?>
</td>

<td data-label="Akcije:">

<?php if($row['uloga'] == 'user') : 

   if($row['id_korisnik'] == $_SESSION['id_korisnik'])
    {
        echo 'Trenutni korisnik';
        continue;
    } 
?>
<a class="btn btn-uredi"
href="?akcija=admin&id=<?= $row['id_korisnik'] ?>">
Admin
</a>

<?php else : ?>

<a class="btn btn-detalji"
href="?akcija=user&id=<?= $row['id_korisnik'] ?>">
User
</a>

<?php endif; ?>

<?php if($row['status']) : ?>

<a class="btn btn-brisi"
href="?akcija=deaktiviraj&id=<?= $row['id_korisnik'] ?>">
Deaktiviraj
</a>

<?php else : ?>

<a class="btn btn-spremi"
href="?akcija=aktiviraj&id=<?= $row['id_korisnik'] ?>">
Aktiviraj
</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>

<?php require_once "../includes/footer.php"; ?>