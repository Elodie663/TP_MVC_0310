<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <!-- page spécifique à la vue en liste de tous les produits avec le formulaire en méthode POST pour l'ajout d'un produit -->
    <h1>Liste des produits : </h1>
    <?php foreach ($products as $product): ?>

        <p>Id : <?= htmlspecialchars($product->id) ?></p>
        <p>Titre : <?= htmlspecialchars($product->titre) ?></p>
        <p>Prix : <?= htmlspecialchars($product->prix) ?></p>
        <p>Description : <?= htmlspecialchars($product->description) ?></p>
        <a href="index.php?page=product&action=AfficherProduct&id=<?= htmlspecialchars($product->id) ?>">Voir le produit</a>
    <?php endforeach; ?>


    <h2>Ajouter un produit</h2>
    <form action="index.php?page=product&action=AjouterProduitByForm" method="post">
        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" required><br>

        <label for="prix">Prix :</label>
        <input type="number" id="prix" name="prix" required><br>

        <label for="description">Description :</label>
        <textarea id="description" name="description" required></textarea><br>

        <input type="submit" value="Ajouter le produit">
    </form>
    <a href="index.php?page=user&action=AfficherUsers">Retourner à la liste des utilisateurs</a>

</body>

</html>