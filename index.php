<?php
require 'controller/UserController.php';
require 'controller/ProductController.php';

//if ($_GET["page"] == "user") {
//    echo "Bienvenue {$user->name}";
//} else {
//    echo "Produit {$product->title}";
//}


// if ($_GET["page"] == "user") {
//     $controller = new UserController; //Contrôleurs qui instancient les modèles
//     $controller->AfficherUser();
// } else if ($_GET["page"] == "product") {
//     $controller = new ProductController;
//     $controller->AfficherProduct();
// } else if ($_GET["page"] == "products") {
//     $controller = new ProductController;
//     $controller->AfficherListeProduits();
// }

//tentative avec un switch case comme dans la consigne


switch ($_GET["page"]) { //variable à tester
    case "user":
        $controller = new UserController;
        $controller->AfficherUser();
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


//$controller = new UserController; //instancier le controller
//$controller->AfficherUser(); //appeler la méthode

//$controller = new ProductController;
//$controller->AfficherProduct();
