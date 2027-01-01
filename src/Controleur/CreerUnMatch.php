<?php

namespace App\Controleur;

class CreerUnMatch extends InterfacePDO {

    public function executer($dateRencontre, $adversaire, $lieu, $resultat) {
        $reqInsertion = $this->linkpdo->prepare('INSERT INTO match_(date_, adversaire, lieu, resultat) VALUES(:dateRencontre, :adversaire, :lieu, :resultat)');
        try {
            $reqInsertion->execute(array('dateRencontre' => $dateRencontre,
                                    'adversaire' => $adversaire,
                                    'lieu' => $lieu,
                                    'resultat' => $resultat));
            echo 'Match ajouté !';
        } catch(\Exception $e) {
            echo 'Ajout impossible<br>';
            die('Erreur : ' . $e->getMessage());
        }
    }

}

?>