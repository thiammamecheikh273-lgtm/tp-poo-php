<?php
require_once "Utilisateur.php";

class Client extends Utilisateur {
    private $codeClient;

    public function __construct($nom, $prenom, $age, $login, $motdepasse, $codeClient) {
        parent::__construct($nom, $prenom, $age, $login, $motdepasse);
        $this->codeClient = $codeClient;
    }

    public function getCodeClient() {
        return $this->codeClient;
    }

    public function setCodeClient($codeClient) {
        $this->codeClient = $codeClient;
    }

    public function afficher() {
        return parent::afficher() . " - Code Client : " . $this->codeClient;
    }
}
?>