<?php require_once "HasInfo.class.php";
require_once "Phone.class.php";
require_once "Address.class.php";

class User implements HasInfo {
    protected string $name;
    protected string $surname;
    protected string $username;
    private Address $address;
    private Phone $phone;
    protected $is_admin ;

    public static $MAJORITY = 18;

    public function __construct($name, $surname, $username, Address $address, Phone $phone)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->username = $username;
        $this->address = $address;
        $this->phone = $phone;
        $this->is_admin = false;
    }


    public function setAdmin(){
        $this->is_admin = !$this->is_admin;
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
        return $this->name .' '. $this->surname .' '. $this->address->getInfo() .' '. $this->phone->getInfo() ;
    }


    public static function tvaForAllUser() {
        return 20.0;
    }
}