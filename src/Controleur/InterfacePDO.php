<?php
namespace App\Controleur;
class InterfacePDO {

    private $linkpdo;

    public function __construct() {
        try {
            $this->linkpdo = new PDO('mysql:host=localhost;dbname=delayencastex_projetphp', 'userProjetPHP', 'SuperMotDePasse');
        }
        catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

}
?>