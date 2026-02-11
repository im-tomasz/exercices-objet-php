<?php require_once "User.class.php";

class Customer extends User {

    private string $city;
    private string $state;
    private string $country;

    public function __construct($name, $surname, $username, $city, $state, $country)
    {
        parent::__construct($name, $surname, $username);
        $this->city = $city;
        $this->state = $state;
        $this->country = $country;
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
}