<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <h1>Liste des produits : </h1><!--cherche le paramètre $title-->
    <?php foreach ($products as $product) { ?> <!--je dois refermer la balise PHP après la boucle... -->
        <p>Prix : <?= htmlspecialchars($product->title) ?></p> <!--j'affiche ici du HTML -->
        <p>Prix : <?= htmlspecialchars($product->price) ?></p>
    <?php    } ?><!-- et en rouvrir une pour l'accolade -->

</body>

</html>