<?php
require_once "Personne.php";
require_once "Utilisateur.php";
require_once "Client.php";
require_once "Employe.php";
require_once "Administrateur.php";

$client = new Client("Diop", "Aliou", 25, "aliou25", "1234", "C001");
$employe = new Employe("Fall", "Moussa", 30, "moussa30", "abcd", "Comptable");
$admin = new Administrateur("Ndiaye", "Fatou", 35, "fatou35", "admin", "Super Admin");

echo $client->afficher() . "<br><br>";
echo $employe->afficher() . "<br><br>";
echo $admin->afficher();
?>
