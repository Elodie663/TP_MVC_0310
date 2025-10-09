Utilisateur tape l'URL
↓
index.php reçoit la requête
↓
Routeur (switch) oriente vers la page demandée
↓
Crée ProductController
↓
ProductController dit donne les produits
↓
ProductDao interroge MySQL : "SELECT \* FROM product"
↓
MySQL renvoie les lignes brutes
↓
ProductDao transforme en objets Product
↓
ProductDao renvoie les objets au ProductController
↓
ProductController charge la vue productListView.php
↓
La vue affiche le HTML avec les données
↓
Le navigateur affiche la page à l'utilisateur

POINTS CLES =

index.php = le routeur qui reçoit les demandes et distribue
Controller = coordonne entre DAO et Vue
DAO = fait UNIQUEMENT les requêtes SQL
Model = structure de données (classe simple)
View = affiche UNIQUEMENT du HTML
