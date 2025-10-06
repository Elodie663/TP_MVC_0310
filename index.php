<?php
require 'controller/UserController.php';
require 'controller/ProductController.php';
require 'database.php';
require 'model/dao/UserDAO.php';

$pdo = Database::getConnection();
$userDao = new UserDao($pdo);
$users = $userDao->getAllUsers();
echo "<br>";



$user = new UserController($userDao);
$user->AfficherUsers();



//var_dump($users);



//tentative avec un switch case comme dans la consigne

$page = htmlspecialchars($_GET["page"]);

switch ($page) { //variable à tester
    case "user":
        //       $controller = new UserController;
        $user->AfficherUsers();
        break;

    case "product":
        $controller = new ProductController;
        $controller->AfficherProduct();
        break;

    case "products":
        $controller = new ProductController;
        $controller->AfficherListeProduits();
        break;
    default:
        echo "Page non trouvée (404)";
}

//if ($_GET["page"] == "user") {
//    echo "Bienvenue {$user->name}";
//} else {
//    echo "Produit {$product->title}";
//}


// if ($_GET["page"] == "user") {
//     $controller = new UserController; //Contrôleurs qui instancient les modèles
//     $controller->AfficherUsers();
// } else if ($_GET["page"] == "product") {
//     $controller = new ProductController;
//     $controller->AfficherProduct();
// } else if ($_GET["page"] == "products") {
//     $controller = new ProductController;
//     $controller->AfficherListeProduits();
// }


// $controller = new UserController; //instancier le controller
// $controller->AfficherUser(); //appeler la méthode

// $controller = new ProductController;
// $controller->AfficherProduct();


//appel à la base de données


// $pdo = new PDO("mysql:host=localhost;dbname=base_test_mcv;", "root", ""); //3 paramètres  : accès BDD, Username, et password

// // try{}catch($e){echo "blabla" $e->getMessage()}

// $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// $query = "SELECT * FROM `USER`"; //`à cause du "s" manquant à user, on lui fait comprendre quue ce n'est pas un mot "réservé"

// $stmt = $pdo->prepare($query);   //prepare = évite les injections sql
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
