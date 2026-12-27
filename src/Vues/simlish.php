<h1>Découvre le simlish</h1>

<?php foreach ($simlish as $categorie => $liste): ?>
    <h2><?= htmlspecialchars($categorie) ?></h2>
    <table>
        <?php foreach ($liste as $mot => $traduction): ?>
            <tr>
                <td><code><?= htmlspecialchars($mot) ?></code></td>
                <td><?= htmlspecialchars($traduction) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endforeach; ?>