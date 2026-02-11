<?php require_once "Student.class.php";

class PartTimeStudent extends Student {

    public function helloParent() {
        return parent::helloFamily();
    }
}