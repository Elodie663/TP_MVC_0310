<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <p>Nom du produit : <?= htmlspecialchars($product->title) ?></p><!--cherche le paramètre $title-->
    <p>Prix : <?= htmlspecialchars($product->price) ?></p><!--cherche le paramètre $price-->
</body>

</html>