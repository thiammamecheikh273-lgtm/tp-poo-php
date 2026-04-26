<?php
require_once "Utilisateur.php";

class Administrateur extends Utilisateur {
    private $niveau;

    public function __construct($nom, $prenom, $age, $login, $motdepasse, $niveau) {
        parent::__construct($nom, $prenom, $age, $login, $motdepasse);
        $this->niveau = $niveau;
    }

    public function getNiveau() {
        return $this->niveau;
    }

    public function setNiveau($niveau) {
        $this->niveau = $niveau;
    }

    public function afficher() {
        return parent::afficher() . " - Niveau : " . $this->niveau;
    }
}
?>