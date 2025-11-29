<?php 

require_once './Abstract/Forme.php';

class Cercle1 extends Forme {

    private $rayon;

    public function __construct($rayon)
    {
        $this -> rayon = $rayon;
    }

    public function Surface()
    {
        $this -> rayon * $this -> rayon * M_PI;
    }
}

?>