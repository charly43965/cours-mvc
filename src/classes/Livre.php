<?php

namespace App\Classes;

class Livre
{
    private string $titre;
    private string $auteur;
    private int $anneePublication;

    public function __construct(string $titre, string $auteur, int $anneePublication)
    {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->anneePublication = $anneePublication;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getInfos(): string
    {
        return "{$this->titre} ({$this->anneePublication}) par {$this->auteur}";
    }
}
