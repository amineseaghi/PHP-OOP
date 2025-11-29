<?php 
require_once 'Voiture.php';
require_once 'Cercle.php';
require_once 'Calcul.php';
require_once 'VoitureSt.php';
require_once './Heritage/Etudiant.php';
require_once './Heritage/Salarie.php';
require_once './Heritage/Directeur.php';
require_once './Interface/Rectengle.php';
require_once './Interface/Cercle1.php';
require_once './Traits/Calcul1.php';
require_once './Banque/Compte.php';
require_once './Banque/CompteEpargne.php';
require_once './Banque/ComptePayant.php';



// instanciation:

$compteEpargne = new CompteEpargne(5000);
$comptePayant = new ComptePayant(500);


$compte = new Compte();
?>


<h5>CompteEpargne</h5>
<?php

$compteEpargne -> deposer(550);
$compteEpargne -> retirer(150);
$compteEpargne -> calculInteret();
print_r($compteEpargne -> __toString());
?>

<h5>ComptePayant</h5>
<?php
$comptePayant -> deposer(100);
$comptePayant -> retirer(400);
print_r($comptePayant -> __toString());



//$forme = new Rectengle();
//$cercle = new Cercle1(5);
//var_dump($cercle ->Surface());

//$cal1 = new Calcul1();
//echo $cal1->CalculAddition(15, 5);


//$farid = new Salarie("Farid", "Faridi", 32, 8500, "Full Stack PHP");
//$walid = new Directeur("walid", "walidi", 32, 25000, "Directeur Finance");

//$etudiant = new Etudiant("Amine", "Seaghi", 32, 19);


//echo "<pre>";
//print_r($walid-> getSalaireTotal());
//echo"</pre>";










?>