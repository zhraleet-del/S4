<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titre) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($titre) ?></h1>
    <p><?= $nbProduits ?> produits</p>

    <?php if ($nbProduits === 0): ?>
        <p>Aucun produit à afficher.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($produits as $p): ?>
            <li class="<?= $p["stock"] === 0 ? "indispo" : "" ?>">
                <strong><?= htmlspecialchars($p["nom"]) ?></strong>
                – <?= number_format($p["prix"], 2, ",", " ") ?> €
                (<?= $p["statut"] ?>)
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>