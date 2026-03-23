<?php
require './CompteBancaire.php';

$compte = new CompteBancaire(200);

$compte->afficherSolde();

$compte->deposer(200);

$compte->retirer(100);

$compte->retirer(700);

$compte->afficherSolde();

?>