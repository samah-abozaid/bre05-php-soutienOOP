<?php
class Personne{

    public function __construct(
        private int $age,
        private string $nom
    ){}

  

    public function afficherInformations(): void{
        echo "Nom : " . $this->nom . " Age : " . $this->age;
    }

}

?>