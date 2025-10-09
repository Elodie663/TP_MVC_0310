NOTES DE COURS

DAO = > séparation du modèle de la récupération des données (data access object)
Chaque entité(table) = dao
Dans la classe DAO tout ce qui implique l'utilisateur (créer etc.)
== Isoler le "model" du controller, le model tape dans le DAO
dans le modèle définit les accès public private
puis ajout d'un getter mais pas setter selon la visibilté que l'on veut !

\Models\
--\DAO\

//appel à la base de données

// $pdo = new PDO("mysql:host=localhost;dbname=base_test_mcv;", "root", ""); //3 paramètres : accès BDD, Username, et password

// // try{}catch($e){echo "blabla" $e->getMessage()}

// $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// $query = "SELECT \* FROM `USER`"; //`à cause du "s" manquant à user, on lui fait comprendre quue ce n'est pas un mot "réservé"

// $stmt = $pdo->prepare($query); //prepare = évite les injections sql
// $stmt->execute(); //méthode "execute" sans paramètres ici la valeur entrée de la requête sql 'prepare'
// //$data = $stmt->FetchAll(PDO::FETCH_ASSOC);   //valeur retournée par la requête fetchAll = tout, par défaut() un tableau associatif
// $data = $stmt->FetchAll(PDO::FETCH_OBJ);
// var_dump($data);

// requête avec un ID

// $id = 1;
// $pdo = new PDO("mysql:host=localhost;dbname=base_test_mcv;", "root", "");
// $query = "SELECT * FROM `USER` WHERE id=:id"; // éviter les injections malveillantes avec un "placeholder"
// $stmt = $pdo->prepare($query);
// $stmt->execute([":id" => $id]);
// $data = $stmt->fetch(PDO::FETCH_OBJ); // 'f' minuscule
// var_dump($data);

// $pdo = new PDO("mysql:host=localhost;dbname=base_test_mcv;", "root", "");
// $query = "SELECT id FROM `USER`";
// $stmt = $pdo->prepare($query);
// $stmt->execute();
// $data = $stmt->fetchAll(PDO::FETCH_OBJ);
// var_dump($data);
