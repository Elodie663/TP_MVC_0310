<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <h1>Mon profil utilisateur </h1>
    <p>Id : <?= htmlspecialchars($user->id) ?></p>
    <p>Nom : <?= htmlspecialchars($user->nom) ?></p>
    <p>Prenom : <?= htmlspecialchars($user->prenom) ?></p>



    <!-- <h2>Supprimer un utilisateur</h2>

    <form action="index.php?page=user&action=SupprimerUtilisateur" method="post">
        <input type="text" id="nom" name="prenom"><br>
        <input type="text" id="prenom" name="prenom"><br>
        <input type="submit" value="Supprimer l'utilisateur">
    </form> -->


    <h2>Supprimer mon compte</h2>
    <form action="index.php?page=user&action=SupprimerUtilisateur" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user->id) ?>">
        <input type="submit" value="Supprimer l'utilisateur">
    </form>




    <!-- <h2>Mise à jour utilisateur</h2>
    <form action="index.php?page=user&action=MiseAJourUtilisateur" method="post">
        <input type="hidden" id="id" name="id" value="Mise à jour">

        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value=" " required><br>

        <label for="prenom">Prenom :</label>
        <input type="text" id="prenom" name="prenom" value=" " required><br>
        <input type="submit" value="Mise à jour">
    </form> -->


    <h2>Mise à jour utilisateur</h2>
    <form action="index.php?page=user&action=MiseAJourUtilisateur" method="post">
        <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($user->id) ?>">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user->nom) ?>" required><br>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user->prenom) ?>" required><br>
        <input type="submit" value="Mise à jour">
    </form>

    <a href="index.php?page=user&action=AfficherUsers">Retourner à la liste des utilisateurs</a>

</body>

</html>