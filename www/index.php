<?php

use App\Controleur\RecupererLesJoueurs;

require_once __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();
$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'])->notEmpty();
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gestion d'une équipe de sport</title>
    </head>
    <body>
        <?php
        $selection = new RecupererLesJoueurs();
        $listeJoueurs = $selection->executer();
        foreach ($listeJoueurs as $joueur) {
            echo var_dump($joueur) . '<br>';
        }
        ?>
            
    </body>

</html>

