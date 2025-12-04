<?php

$user = "Gabriel";
$pagbati = "Hello, " . $user . "!";

$offer = [
    "Canton Noodles",
    5,
    15,
    10
];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>

<?php include "includes/header.php"; ?>

<h2><?= $pagbati ?></h2>

<p>
    Save ₱<?= $saving ?>
    .Buy <?= $offer[1] ?> packs of <strong><?= $offer[0] ?></strong>  
    and get them for only <strong>₱<?= $offer_price ?></strong>  
    instead of the regular <strong>₱<?= $reg_price ?></strong>!
</p>

<?php include "includes/footer.php"; ?>
