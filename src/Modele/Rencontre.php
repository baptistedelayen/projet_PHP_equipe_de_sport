<?php

namespace App\Modele;

class Rencontre {
    private $idMatch;
    private $date;
    private $adversaire;
    private $lieu;
    private $resultat;

    public function __construct($idMatch, $date, $adversaire, $lieu, $resultat) {
        $this->idMatch = $idMatch;
        $this->date = $date;
        $this->adversaire = $adversaire;
        $this->lieu = $lieu;
        $this->resultat = $resultat;
    }

    public function getIdMatch() {
        return $this->idMatch;
    }

    public function getDate() {
        return $this->date;
    }

    public function getAdversaire() {
        return $this->adversaire;
    }
    public function getLieu() {
        return $this->lieu;

    }
    public function getResultat() {
        return $this->resultat;

    }

}

?>