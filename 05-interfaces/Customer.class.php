<?php require_once "User.class.php";
require_once "Address.class.php";
require_once "HasInfo.class.php";
require_once "Phone.class.php";

class Customer extends User implements HasInfo {

    private string $city;
    private string $state;
    private string $country;
    private Address $address;
    private Phone $phone;

    public function __construct($name, $surname, $username, Address $address, Phone $phone)
    {
        parent::__construct($name, $surname, $username, $address, $phone);
        $this->address = $address;
        $this->phone = $phone;
    }

    public function getCity(){
        return $this->city;
    }

    public function getState(){
        return $this->state;
    }

    public function getCountry(){
        return $this->country;
    }

    public function setCity($city){
        $this->city = $city;
    }

    public function setState($state){
        $this->state = $state;
    }

    public function setCountry($country){
        $this->country = $country;
    }

    public function location(){
        return $this->country . ' ' . $this->state . ' ' . $this->city;
    }

    public function isUserAdmin() {
        if($this->is_admin == true){
            return $this->name . ' ' . $this->surname . 'est un administrateur';
        } else {
            return $this->name .' ' . $this->surname . ' n"est pas un administrateur';
        }
    }

    public function getInfo()
    {
        return parent::getInfo();
    }
}