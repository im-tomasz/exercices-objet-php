<?php

/**
 * Classe représentant une Ville.
 */
class City {
    public $name;
    public $departmentName;

    public function __construct(string $name, string $departmentName) {
        $this->name = $name;
        $this->departmentName = $departmentName;
    }

    public function __toString(): string {
        return 'la ville de ' . $this->name . ' est dans le département ' . $this->departmentName ;
    }
}

