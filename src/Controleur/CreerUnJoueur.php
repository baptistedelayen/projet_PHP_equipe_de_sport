<?php

namespace App\Controleur;

use App\Modele\Joueur;

class CreerUnJoueur extends InterfacePDO {

    public function executer($licence, $nom, $prenom, $dateDeNaissance, $poids, $taille, $statut, $note) {
        $reqInsertion = $this->linkpdo->prepare('INSERT INTO joueur(NumLicence, Nom, Prenom, DateNaissance, Poids, Taille, Statut, NotePersonnelle) VALUES(:licence, :nom, :prenom, :dateNaissance, :poids, :taille, :statut, :note)');
        try {
            $reqInsertion->execute(array('licence' => $licence,
                                    'nom' => $nom,
                                    'prenom' => $prenom,
                                    'dateNaissance' => $dateDeNaissance,
                                    'poids' => $poids,
                                    'taille' => $taille,
                                    'statut' => $statut,
                                    'note' => $note));
            echo 'Joueur ajouté !';
        } catch(Exception $e) {
            echo 'Ajout impossible<br>';
            die('Erreur : ' . $e->getMessage());
        }
    }

}


?>