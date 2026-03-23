<?php

class CompteBancaire {

    private float $solde;

    public function __construct(float $soldeInitial) {
        $this->solde = $soldeInitial;
    }

    public function deposer(float $montant): void {
        $this->solde += $montant;
        echo "Dépôt de $montant € effectué.<br>";
    }

    public function retirer(float $montant): void {
        if ($montant <= $this->solde) {
            $this->solde -= $montant;
            echo "Retrait de $montant € effectué.<br>";
        } else {
            echo "Erreur : solde insuffisant.<br>";
        }
    }

    public function afficherSolde(): void {
        echo "Solde actuel : " . $this->solde . " €<br>";
    }

}

?>