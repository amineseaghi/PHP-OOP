<?php 

require_once './Interface/Forme.php';

class Cercle1 implements Forme {

    private $rayon;

    public function __construct($rayon)
    {
        $this -> rayon = $rayon;
    }
    public function gettype() {

    }

    public function Surface()
    {
        $this -> rayon * $this -> rayon * M_PI;
    }
}

?>