<?php require_once "User.class.php";
require_once "Address.class.php";
require_once "Phone.class.php";

class Admin extends User implements HasInfo {
    
    public function __construct($name, $surname, $username, Address $address, Phone $phone){
        parent::__construct($name, $surname, $username, $address, $phone);
        $this->is_admin = true;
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