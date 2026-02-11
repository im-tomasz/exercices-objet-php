<?php require_once "Product.class.php";
$telephone = new Product('Smartphone de récente génération', 3, 780); 
$prix = $telephone->calculatePrice() ?>

<p>description : <?= $telephone->description ?></p>
<p>quantité : <?= $telephone->quantity ?></p>
<p>prix : <?= $telephone->price ?></p>
<p>total : <?= $prix ?></p>