<?php
class Voiture{
    
  public function __construct(private string $marque, private string $modele , private string $couleur){}
    
    
    
    
    public function demarrer():void {
        
        echo "La voiture démarre !";
        
        
    }
    
    
}
?>