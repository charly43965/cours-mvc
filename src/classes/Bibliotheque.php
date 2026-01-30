<?php

namespace App\Classes;

class Bibliotheque
{
    private array $livres = [];

    public function ajouterLivre(Livre $livre): void
    {
        $this->livres[] = $livre;
    }

    public function afficherLivres(): void
    {
        foreach ($this->livres as $livre) {
            echo $livre->getInfos() . "<br>";
        }
    }
}
