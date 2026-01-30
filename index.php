<?php

require __DIR__ . '/vendor/autoload.php';

use App\Classes\Livre;
use App\Classes\Bibliotheque;

$livre1 = new Livre("1984", "George Orwell", 1949);
$livre2 = new Livre("Fahrenheit 451", "Ray Bradbury", 1953);
$livre3 = new Livre("Le Meilleur des mondes", "Aldous Huxley", 1932);

$bibliotheque = new Bibliotheque();
$bibliotheque->ajouterLivre($livre1);
$bibliotheque->ajouterLivre($livre2);
$bibliotheque->ajouterLivre($livre3);
$bibliotheque->afficherLivres();
