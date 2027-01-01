<?php

namespace App\Modele;

class Participation {
    private $joueur;
    private $match;
    private $note;
    private $poste;
    private $role;

    public function __construct($joueur, $match, $note, $poste, $role) {
        $this->joueur = $joueur;
        $this->match = $match;
        $this->note = $note;
        $this->poste = $poste;
        $this->role = $role;
    }

    public function getJoueur() {
        return $this->joueur;
    }

    public function getMatch() {
        return $this->match;
    }

    public function getNote() {
        return $this->note;
    }
    public function getPoste() {
        return $this->poste;

    }
    public function getRole() {
        return $this->role;

    }

}

?>