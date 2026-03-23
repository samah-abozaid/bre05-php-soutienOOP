<?php

class Vehicule {

    protected int $vitesse;

    public function __construct(int $vitesse){
        $this->vitesse = $vitesse;
    }

    public function accelerer(): void{
        $this->vitesse += 10;
    }

}

?>