<?php require_once "Student.class.php";
require_once "PartTimeStudent.class.php";

$enfant = new PartTimeStudent('Kendrick', 'Lamar', 'Japon');
$parent = new Student('Comote', 'Llama', 'Espagne');

echo $enfant->helloParent();
echo $parent->getName();