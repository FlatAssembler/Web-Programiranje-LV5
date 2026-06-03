<?php

require_once '../includes/header.php';

$poruka = '';

if(!isset($_GET['kod']))
{
    $poruka =
        'Aktivacijski kod nije poslan.';
}
else
{
    $uspjeh =
        aktivirajRacun(
            $_GET['kod']
        );

    if($uspjeh)
    {
        $poruka =
            'Račun je uspješno aktiviran.';
    }
    else
    {
        $poruka =
            'Aktivacija nije uspjela.';
    }
}
?>
<div class="content">

    <h2>Aktivacija računa</h2>

    <div class="success-message">
        <?= htmlspecialchars($poruka) ?>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>