<?php

require_once './Banque/Compte.php';

class CompteEpargne extends Compte {

    private static $tauxInteret = 6;

    public function calculInteret() {
        $this->solde += ($this->solde * static::$tauxInteret / 100);
    }
}



?>