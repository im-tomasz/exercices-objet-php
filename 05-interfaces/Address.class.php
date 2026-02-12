<?php require_once "HasInfo.class.php";

class Address implements HasInfo{
    public $street;
    public $number;
    public $city;

    public function __construct($street, $number, $city)
    {
        $this->street = $street;
        $this->number = $number;
        $this->city = $city;
    }

    public function getInfo()
    {
        return 'Adresse : ' . $this->number . ' ' . $this->street . ' ' . $this->city;
    }
}