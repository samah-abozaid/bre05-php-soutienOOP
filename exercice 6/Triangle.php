<?php

require_once "Forme.php";

class Triangle extends Forme {

    private float $base;
    private float $hauteur;

    public function __construct(float $base, float $hauteur){
        $this->base = $base;
        $this->hauteur = $hauteur;
    }

    public function calculerAire(): float{
        return ($this->base * $this->hauteur) / 2;
    }

}

?>