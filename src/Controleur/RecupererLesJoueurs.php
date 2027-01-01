<?php

namespace App\Controleur;

use App\Modele\Joueur;

class RecupererLesJoueurs extends InterfacePDO {

    public function executer() {
        $reqSelection = $this->linkpdo->prepare('SELECT * FROM joueur');
        $reqSelection->execute();

        $joueurs = [];
        while ($j = $reqSelection->fetch()) {
            $joueurs[] = new Joueur(
                $j['NumLicence'],
                $j['Nom'],
                $j['Prenom'],
                $j['DateNaissance'],
                $j['Poids'],
                $j['Taille'],
                $j['Statut'],
                $j['NotePersonnelle']
            );
        }
        return $joueurs;
    }
}

?>