<?php

require_once "Personne.php";

class Employe extends Personne {

    private float $salaire;

    public function __construct(int $age, string $nom, float $salaire){

        parent::__construct($age, $nom);

        $this->salaire = $salaire;
    }

    public function afficherInformations(): void{

        parent::afficherInformations(); 

        echo " Salaire : " . $this->salaire;
    }

}

?>