<link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

<?php
require __DIR__ . '/../src/Controleurs/PageControleur.php';
$controleur = new PageControleur();
$controleur->afficher($_GET['page'] ?? 'accueil');
