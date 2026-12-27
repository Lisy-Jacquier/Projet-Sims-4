<?php

class PageControleur {

    private array $pages = [
        'accueil' => 'Accueil',
        'codes' => 'Codes de triche',
        'packs' => 'Packs',
        'testPack' => 'Trouve ton pack',
        'simlish' => 'Le Simlish',
    ];

    public function afficher(mixed $page): void {
        if (!is_string($page) || !isset($this->pages[$page])) {
            $page = 'accueil';
        }
        $pages = $this->pages;
        $titre = $pages[$page];

        if ($page === 'codes') {
            $codes = require __DIR__ . '/../Donnees/codes.php';
        }
        if ($page === 'packs') {
            $packs = require __DIR__ . '/../Donnees/packs.php';
        }
        if ($page === 'simlish') {
            $simlish = require __DIR__ . '/../Donnees/simlish.php';
        }

        require __DIR__ . '/../Vues/entete.php';
        require __DIR__ . "/../Vues/$page.php";
        require __DIR__ . '/../Vues/pied.php';
    }
}
