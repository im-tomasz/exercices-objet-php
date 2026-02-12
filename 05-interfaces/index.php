<?php 

require_once "User.class.php";
require_once "Customer.class.php";
require_once "Admin.class.php";

$thePhone = new Phone (33, 778675634);
$thePhone2 = new Phone (55, 98675483);
$theAdress = new Address('Baker street', '221B', 'London');
$theAdress2 = new Address('Quai de la Seine', 33, 'Paris');
$user = new User("Bobby", "Bob", "BobbyBoba", $theAdress2, $thePhone);
$admin1 = new Admin('Jacques', 'Brown', "Jacqueau", $theAdress, $thePhone);
$customer1 = new Customer('Cavill', 'Henry', 'Geralt', $theAdress, $thePhone2);

$admin1Info = $admin1->getInfo();
$userInfo = $user->getInfo();
$customerInfo = $customer1->getInfo();

$adminIsAdmin = $admin1->isUserAdmin();
$userIsAdmin = $user->isUserAdmin();
$customerIsAdmin = $customer1->isUserAdmin(); 
?>
<section>
    <p>(instance de classe admin) <?= $admin1Info ?></p>
    <p>(instance de classe user) <?= $userInfo ?></p>
    <p>(instance de classe customer) <?= $customerInfo ?></p>
    <p>(instance de classe admin) <?= $adminIsAdmin ?></p>
    <p>(instance de classe user) <?= $userIsAdmin ?></p>
    <p>(instance de classe customer) <?= $customerIsAdmin ?></p>
</section>