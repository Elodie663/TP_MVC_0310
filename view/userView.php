<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    foreach ($users as $user) : ?>
        <p>Nom : <?= htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Prenom : <?= htmlspecialchars($user->prenom, ENT_QUOTES, 'UTF-8') ?></p>

        <a href="index.php?page=user&action=AfficherUser&id=<?= htmlspecialchars($user->id) ?>">Voir le profil utilisateur</a>


        <!--Formulaire en méthode POST pour ajouter un nouvel utilisateur -->
    <?php endforeach ?>
    <h2>Formulaire d'enregistrement</h2>
    <form action="index.php?page=user&action=AjouterUtilisateur" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required><br>

        <label for="prenom">Prenom :</label>
        <input type="text" id="prenom" name="prenom" required><br>

        <input type="submit" value="Ajouter l'utilisateur">
    </form>
    <a href="index.php?page=product&action=AfficherListeProduits">Retourner à la liste des produits</a>

</body>

</html>