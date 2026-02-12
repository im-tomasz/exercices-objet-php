<?php require_once "HasInfo.class.php";

class Phone implements HasInfo {
    public $prefix;
    public $number;

    public function __construct($prefix, $number)
    {
       $this->prefix = $prefix;
       $this->number = $number;
    }

    public function getInfo()
    {
        return 'Number : ' . $this->prefix . ' ' . $this->number;
    }
}