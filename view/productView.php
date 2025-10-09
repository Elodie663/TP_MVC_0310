<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <!--page spécifique à la vue d'un produit -->

    <h2>Supprimer le produit</h2>
    <form action="index.php?page=product&action=SupprimerProduit&id=" method="post">
        <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($product->id) ?>">
        <label for="nom">Titre : </label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($product->titre) ?>" required>
        <label for="prenom">Description</label>
        <input type="text" id="description" name="description" value="<?= htmlspecialchars($product->description) ?>" required>
        <label for="prenom">Prix : </label>
        <input type="text" id="prix" name="prix" value="<?= htmlspecialchars($product->prix) ?>" required>
        <input type="submit" value="Supprimer">
    </form>

    <a href="index.php?page=product&action=AfficherListeProduits">Retourner à la liste des produits</a>

</body>

</html>