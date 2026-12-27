<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?> Guide Sims 4</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

</head>
<body>
<header>
    <img src="Images/logoSims.png" class="logo"/>
    <strong>Guide Sims 4</strong>
    <nav>
        <?php foreach ($pages as $cle => $nom): ?>
            <a href="index.php?page=<?= $cle ?>" <?= $cle === $page ? 'class="actif"' : '' ?>><?= $nom ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
