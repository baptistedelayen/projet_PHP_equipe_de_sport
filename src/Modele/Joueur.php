<?php

namespace App/Modele;

class Joueur {
    private $licence;
    private $nom;
    private $prenom;
    private $dateDeNaissance;
    private $poids;
    private $taille;
    private $statut;
    private $note;

    public function __construct($licence, $nom, $prenom, $dateDeNaissance, $poids, $taille, $statut, $note) {
        $this->licence = $licence;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateDeNaissance = $dateDeNaissance;
        $this->poids = $poids;
        $this->taille = $taille;
        $this->statut = $statut;
        $this->note = $note;
    }

    public function getLicence() {
        return $this->licence;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrenom() {
        return $this->prenom;
    }
    public function getDateDeNaissance() {
        return $this->dateDeNaissance;

    }
    public function getPoids() {
        return $this->poids;

    }
    public function getTaille() {
        return $this->taille;

    }
    public function getStatut() {
        return $this->statut;
    }
    public function getNote() {
        return $this->note;

    }
}

?>