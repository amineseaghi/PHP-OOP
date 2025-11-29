<?php

class Compte {
    protected $solde;
    protected $code;
    private static $lastCode = 1;

    public function getSolde() {
        return $this -> solde;
    }
    public function getCode() {
        return $this -> code;
    }

    public function __construct($solde = NULL)
    {
        $this -> solde = $solde;
        $this -> code = static::$lastCode++;
    }

    public function __toString()
    {
        $solde = $this->solde ;
        if($solde == NULL){
            $solde = 0;
        }
        return $solde ." MAD";
    }

    public function deposer($argent){

        $this->solde = $this->solde + $argent;
    }

    public function retirer($argent){

        $this->solde = $this->solde - $argent;
    }


}



?>