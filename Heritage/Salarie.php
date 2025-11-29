<?php 

require_once './Heritage/Personnage.php';

class Salarie extends Personnage {

    protected $salaire;
    protected $poste;

    public function getSalaire() {
        return $this -> salaire;
    }
    public function setSalaire($salaire) {
        $this -> salaire = $salaire;
    }

    public function getPoste() {
        return $this -> poste;
    }
    public function setPoste($poste) {
        $this -> poste = $poste;
    }

    public function getAge()
    {
        parent::getAge();
    }
    public function setAge($age)
    {
        parent::setAge($age);
    }

    public function __construct($name, $prenom, $age, $salaire, $poste)
    {
        parent::__construct($name, $prenom, $age);
        $this -> salaire = $salaire;
        $this -> poste = $poste;
    }

    public function getPrime() {
        $salaire = $this-> salaire /3;
        return round($salaire, 2);
        
    }

    public function getSalaireTotal() {
        return $this->salaire + $this -> getPrime();
    }

}


?>