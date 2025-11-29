<?php 

class Personnage {
    protected $name;
    protected $prenom;
    private $age;

    public function getName() {
        return $this-> name;
    }
    public function setName($name) {
        $this -> name = $name;
    }

    public function getPrenom() {
        return $this -> prenom;
    }
    public function setPrenom($prenom) {
        $this -> prenom = $prenom;
    }

    public function getAge() {
        return $this -> age;
    }
    public function setAge($age) {
        $this -> age = $age;
    }

    public function __construct($name, $prenom, $age)
        {
            $this -> name = $name;
            $this -> prenom = $prenom;
            $this -> $age = $age;
        }


}



?>