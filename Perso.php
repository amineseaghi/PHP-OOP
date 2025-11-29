<?php 

class Perso {
    // Attributs
    private $nom;
    private $hp;
    private $puissance;

    //Methodes
    public function __construct($nom, $hp, $puissance) 
    {
        $this -> nom = $nom;
        $this -> hp = $hp;
        $this -> puissance = $puissance;
    }

    // GET 
    public function getNom() {
        return $this -> nom;
    }
    public function getHp() {
        return $this -> hp;
    }
    public function getPuissance() {
        return $this -> puissance;
    }

    // SET

    public function setNom($nom) {
        $this -> nom = $nom;
    }
    public function setHp($hp) {
        $this -> hp = $hp;
    }
    public function setPuissance($puissance) {
        $this -> puissance = $puissance;
    }

    public function hit(){       // had hit hia bach kaytna9soo 3adad da9at f hp 
        $this->hp -= rand(0, 20);
    }

    public function __toString()
    {
        return "Nom : " . $this -> nom . ", HP : ". $this -> hp. "%" . ", Puissance : ". $this -> puissance;
    }

}






?>