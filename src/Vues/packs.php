<link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

<p>
    <a class="bouton" href="index.php?page=testPack">Quel pack ou kit est fait pour toi ?</a>
</p>
<?php foreach ($packs as $categorie => $liste): ?>
    <h1><?= htmlspecialchars($categorie) ?> (<?= count($liste) ?>)</h1>
    <ul class="grille">
        <?php foreach ($liste as [$nom, $annee]): ?>
            <li><strong><?= htmlspecialchars($nom) ?></strong><br><?= $annee ?></li>
        <?php endforeach; ?>
    </ul>
<?php endforeach; ?>
