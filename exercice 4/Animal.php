<?php

class Animal {

    protected string $nom;

    public function __construct(string $nom) {
        $this->nom = $nom;
    }

    public function emettreSon(): void {
        echo "Un son générique d'animal<br>";
    }
}

?>