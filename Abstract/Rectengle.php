<?php 

require_once './Abstract/Forme.php';

class Rectengle extends Forme {

    private $heuteur;
    private $largeur;

    public function Surface () {
    
        return $this -> largeur * $this -> heuteur;
    }
}


?>