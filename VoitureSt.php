<?php

class VoitureSt {
    //Attribut de class (static)

    private static $nbVoiture = 0;

    //Attribut de instance 

    private $marque;
    private $couleur;

    //construct

    public function __construct($marque, $couleur)
    {
        $this -> marque = $marque;
        $this -> couleur = $couleur;
        self::$nbVoiture++;
    }
    // Methode d'isistant
    public function afficherInfo() {
        echo " Marque :". $this->marque . " couleur :". $this ->couleur. "<br>" ;
    }

    //Methode de classe 
    public static function afficherNombreVoiture() {
        echo "Nombre total de voitures créées : ". self::$nbVoiture;
    }
}

?>