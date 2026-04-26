<?php
require_once "Personne.php";

class Utilisateur extends Personne {
    protected $login;
    protected $motdepasse;

    public function __construct($nom, $prenom, $age, $login, $motdepasse) {
        parent::__construct($nom, $prenom, $age);
        $this->login = $login;
        $this->motdepasse = $motdepasse;
    }

    public function getLogin() {
        return $this->login;
    }

    public function setLogin($login) {
        $this->login = $login;
    }

    public function getMotdepasse() {
        return $this->motdepasse;
    }

    public function setMotdepasse($motdepasse) {
        $this->motdepasse = $motdepasse;
    }

    public function afficher() {
        return parent::afficher() . " - Login : " . $this->login;
    }
}
?>