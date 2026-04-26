<?php
require_once "Utilisateur.php";

class Employe extends Utilisateur {
    private $poste;

    public function __construct($nom, $prenom, $age, $login, $motdepasse, $poste) {
        parent::__construct($nom, $prenom, $age, $login, $motdepasse);
        $this->poste = $poste;
    }

    public function getPoste() {
        return $this->poste;
    }

    public function setPoste($poste) {
        $this->poste = $poste;
    }

    public function afficher() {
        return parent::afficher() . " - Poste : " . $this->poste;
    }
}
?>