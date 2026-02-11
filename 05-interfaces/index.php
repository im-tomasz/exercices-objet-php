<?php 

require_once "User.class.php";
require_once "Customer.class.php";
require_once "Admin.class.php";

$thePhone = new Phone (33, 778675634);
$theAdress = new Address('Baker street', '221B', 'London');
$user = new User("Bobby", "Bob", "BobbyBoba", $theAdress, $thePhone);
$admin1 = new Admin('jacques', 'jak', "jacquesJAK");

echo $admin1->echoAdmin();

echo $user->getInfo();
echo $user->isUserAdmin();