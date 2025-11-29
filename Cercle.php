<?php

class Cercle {

    private $rayon;
    //private static $pi = 3.1415;
    const pi = 3.14;

    public function getRayon(){
        return $this -> rayon ;
    }
    
    public function setRayon($rayon) {
        $this -> rayon = $rayon;
    }

    public function __construct($rayon)
    {
        $this -> rayon = $rayon;
    }

    public function surface() {
        return static::pi * $this -> rayon * $this -> rayon;
        
    }
}



?>