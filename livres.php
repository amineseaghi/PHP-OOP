<?php

class Livres {
    private $titre;
    private $auteurs;
    private $prix;

    public function __construct($titre, $auteurs, $prix){
        $this -> titre = $titre;
        $this -> auteurs = $auteurs;
        $this -> prix = $prix;
    }

    // GETTER
    public function getTitre() {
        return $this -> titre;
    }

    public function getPrix() {
        return $this -> prix;
    }

    // SETTER 
    public function setPrix($prix) {
        $this -> prix = $prix;
    }

    //public function setAuteurs($auteurs) {
       // $this -> auteurs = $auteurs;
    //}    
}



?>