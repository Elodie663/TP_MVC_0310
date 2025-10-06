DAO = > séparation du modèle de la récupération des données (data access object)
Chaque entité(table) = dao
Dans la classe DAO tout ce qui implique l'utilisateur (créer etc.)
== Isoler le "model" du controller, le model tape dans le DAO
dans le modèle définit les accès public private
puis ajout d'un getter mais pas setter selon la visibilté que l'on veut !

\Models\
--\DAO\
