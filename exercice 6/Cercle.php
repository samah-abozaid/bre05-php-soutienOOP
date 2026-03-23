<?php

require_once "Forme.php";

class Cercle extends Forme {

    private float $rayon;

    public function __construct(float $rayon){
        $this->rayon = $rayon;
    }

    public function calculerAire(): float{
        return pi() * $this->rayon * $this->rayon; 
    }

}

?>