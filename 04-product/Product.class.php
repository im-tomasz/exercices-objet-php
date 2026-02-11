<?php 

class Product {
    public $description;
    public $quantity;
    public $price;

    public function __construct($description, $quantity, $price)
    {
        if(is_string($description) && is_int($quantity) && is_int($price)){
            $this->description = $description;
            $this->quantity = $quantity;
            $this->price = $price;
        } else {
            echo "non";
        }
    }

    public function getDescription() {
        return $this->description;
    }

    public function getQuantity(){
        return $this->quantity;
    }

    public function getPrice(){
        return $this->price;
    }

    public function setDescription($value){
        $this->description = is_string($value);
    }

    public function setQuantity($quantity){
        $this->quantity = is_int($quantity);
    }

    public function setPrice($price){
        $this->price = is_int($price);
    }

    public function calculatePrice(){
        return $this->quantity * $this->price;
    }

    public function __toString()
    {
        return $this->description . $this->quantity . $this->price;
    }
}