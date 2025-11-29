<?php 

require_once './Banque/Compte.php';

class ComptePayant extends Compte {

    public function moin5() {
        $this->solde -= 5;
    }
   
    public function deposer($argent)
    {
        parent::deposer($argent);
        $this->moin5();
    }

    public function retirer($argent)
    {
        parent::retirer($argent);
        $this->moin5();
    }
}

?>