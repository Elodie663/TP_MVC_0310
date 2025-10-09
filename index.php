<?php
require_once 'database.php';
require_once 'controller/UserController.php';
require_once 'controller/ProductController.php';
require_once 'model/dao/UserDAO.php';
require_once 'model/dao/ProductDao.php';


// //connexion à la BDD
$pdo = Database::getConnection();

// //création de l'userDAO
$userDao = new UserDao($pdo);
//$users = $userDao->getAllUsers();
//echo "<br>";

// //créatiion du UserController avec le userDao
//$user = new UserController($userDao);
//$user->AfficherUsers();
//var_dump($users);


//création du ProductDao
$productDao = new ProductDao($pdo);
$productController = new ProductController($productDao);

$page = $_GET["page"] ?? "product";

$action = $_GET["action"] ?? "AfficherListeProduits";


switch ($page) {

    case "user":
        //j'instancie une seule fois
        $controller = new UserController($userDao);

        switch ($action) {
            case "AfficherUsers":
                $controller->AfficherUsers();
                break;

            case "AfficherUser":
                $controller->AfficherUser();
                break;

            case "SupprimerUtilisateur":
                $controller->SupprimerUtilisateur();
                break;

            case "MiseAJourUtilisateur":
                $controller->MiseAJourUtilisateur();
                break;

            case "AjouterUtilisateur":
                $controller->AjouterUtilisateur();
                break;

            default:
                echo "Erreur";
        }
        break;

    case "product":

        $controller = new ProductController($productDao);


        switch ($action) {
            case "AfficherListeProduits":
                $controller->AfficherListeProduits();
                break;

            case "AfficherProduct":
                $controller->AfficherProduct();
                break;

            case "SupprimerProduit":
                $controller->SupprimerProduit();
                break;

            case "AjouterProduitByForm":
                $controller->AjouterProduitByForm();

            default:
                echo "Erreur";
        }
        break;

    default:
        echo "Page non trouvée (404)";
}











//tentative avec un switch case comme dans la consigne

// Vérification si $_GET["page"] existe, sinon on met une valeur par défaut
// if (isset($_GET["page"])) {
//     $page = htmlspecialchars($_GET["page"]);
// } else {
//     $page = "default"; // ou "" pour afficher directement le message 404
// }

// switch ($page) { //variable à tester
//     case "user": //j'ajouter une case à ma boucle pour gérér l'affichage d'un seul ID comme pour mes prouits
//         //       $id = $_GET["id"];
//         $controller = new UserController($userDao);
//         $controller->AfficherUser();
//         break;

//     case "users":
//         $controller = new UserController($userDao); // CORRECTION : passage de $userDao au constructeur
//         $controller->AfficherUsers(); // attention j'ai modifié mon AfficherUsers() avec un 's'
//         break;
//     case "product":
//         //        $id = $_GET["id"]; //je stocke dans ma variable $id l'id du produit récupéré par la méthode GET (via URL)
//         $controller = new ProductController($productDao);
//         $controller->AfficherProduct();
//         break;
//     case "products":
//         $controller = new ProductController($productDao);
//         $controller->AfficherListeProduits();
//         break;
//     default:
//         echo "Page non trouvée (404)";
// }
