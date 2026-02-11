<?php


class Bicycle {
    public $brand;
    public $model;
    public $year;
    public $description;
    public $weight;

    public function __construct($brand, $model, $year, $weight){
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->weight = $weight;
        $this->description = 'Vélo qui roule';
    }

    public function getInfo() {
        return 'marque : ' . $this->brand . ' modèle ; ' . $this->model . ' ( ' . $this->year . ' ) ';
    }

    public function getWeight($unitIsKg = false) {
        if ($unitIsKg == true) {
            return $this->weight / 1000 . ' kg';
        } else {
            return $this->weight . ' g';
        }
    }

    public function setWeight($unit){
        $this->weight = $unit;
    }


    public function __toString(){
        return $this->brand . ' ' . $this->model . ' ' . $this->year . ' ' . $this->weight . ' ' . $this->description;
    }
}