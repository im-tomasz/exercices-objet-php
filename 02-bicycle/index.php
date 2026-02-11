<?php require_once "Bicycle.class.php";

$velo1 = new Bicycle('decathlon', 'raptor', 2021, 8500 );
$velo2 = new Bicycle('SuperMarqueVelo', 'ModelDeOuf', 2026, 26000);

$velo1->setWeight(250);

$poids = $velo1->getWeight(true);

echo $poids;
echo $velo1;
