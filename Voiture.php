<?php

class Voiture {
    private $marque;
    private $couleur;
    private $vitesseMax;


    public function getMarque() {
        return $this -> marque;
    }
    public function getCouleur() {
        return $this -> couleur;
    }
    public function getVitesseMax() {
        return $this -> vitesseMax;
    }

    public function setMarque($marque) {
        $this -> marque = $marque;
    }
    public function setCouleur($couleur) {
        $this -> couleur = $couleur;
    }
    public function setVitesseMax($vitesseMax) {
        $this -> vitesseMax = $vitesseMax;
    }


    public function afficheInfo() {
        return "Marque :". $this->marque. " ";
                "Couleur :". $this->couleur. " ";
                "VitesseMax :". $this->vitesseMax. " KM/H";
    }
}


?>