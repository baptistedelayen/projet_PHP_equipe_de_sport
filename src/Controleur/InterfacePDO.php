<?php
namespace App\Controleur;
use PDO;

class InterfacePDO {

    protected $linkpdo;

    public function __construct() {
        try {
            $this->linkpdo = new PDO('mysql:host='.$_ENV['DB_HOST'].';dbname='.$_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
        }
        catch (\Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

}
?>