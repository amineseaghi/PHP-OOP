<?php 

require_once './Interface/Forme.php';

class Rectengle implements Forme {

    private $heuteur;
    private $largeur;

    public function Surface () {
    
        return $this -> largeur * $this -> heuteur;
    }
}


?>