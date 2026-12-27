
<link rel="stylesheet" href="css/style.css?v=<?= time() ?>">


<h1>Codes de triche</h1>

<img src="../Public/Images/bebequiprendsfeu.jpg" class="image"><img/>
<h2>Pour ouvrir la console</h2>
<p>Sur PC : <kbd>Ctrl + Maj + C</kbd><br>Mac : <kbd>Cmd + Maj + C</kbd><br>Sur manette : les 4 gâchettes en même temps.</p>

<?php foreach ($codes as $categorie => $liste): ?>
    <h2><?= htmlspecialchars($categorie) ?></h2>
    <table>
        <?php foreach ($liste as $code => $effet): ?>
            <tr>
                <td><code><?= htmlspecialchars($code) ?></code></td>
                <td><?= htmlspecialchars($effet) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endforeach; ?>
