<?php 

require_once './Heritage/Personnage.php';

class Etudiant extends Personnage {

    protected $note;

    public function __construct($name, $prenom, $age, $note)
        {
            parent::__construct($name, $prenom, $age);
            $this->note = $note;
        }

}



?>