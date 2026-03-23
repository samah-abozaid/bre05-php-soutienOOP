<?php

require_once "Vehicule.php";

class Voiture extends Vehicule {

    public function __construct(int $vitesse){
        parent::__construct($vitesse);
    }

    public function afficherVitesse(): void{
        echo $this->vitesse;
    }

}

?>