<?php
class Rectangle{
    
    public function __construct(private float $longueur, private float $largeur ){}
    
    public function calculerAire() : float {
        return $this->longueur * $this->largeur;
        
    }
}

?>