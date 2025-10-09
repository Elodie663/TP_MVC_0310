<?php
require_once './model/Product.php';
require_once './model/dao/ProductDao.php';
class ProductController
{


    public $productDao; //stocke le ProductDAO
    public function __construct($productDao)
    //le constructeur reçoit le paramètre DAO
    {
        $this->productDao = $productDao;
    }

    //afficher un produit par son ID
    public function AfficherProduct() // le paramètre ID est passé à la méthode
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $product = $this->productDao->getProductById($id); //récupère le produit
            require __DIR__ . '/../view/productView.php'; //__DIR__ permet de naviguer dans le répertoire et charge la vue qui va afficher le produit
        }
    }


    //afficher tous les produits
    public function AfficherListeProduits()
    {
        $products = $this->productDao->getAllProducts();
        require __DIR__ . '/../view/productListView.php';
    }

    public function SupprimerProduit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                $id = $_POST['id'];
                $this->productDao->deleteProductById($id);
                header('Location: index.php?page=product&action=AfficherListeProduits');
                exit;
            }
        } else {
            echo 'Erreur au moment de la suppression';
        }
    }

    //méthode pour ajouter un produit via un formaulaire
    public function AjouterProduitByForm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { //$_SERVER est une superglobale qui contient des informations sur les en-têtes, les chemins et les emplacements de script
            //vérifie si le formulaire a été soumis en utilisant la méthode POST https://www.php.net/manual/fr/reserved.variables.server.php
            $titre = $_POST['titre'];
            $prix = $_POST['prix'];
            $description = $_POST['description'];

            $this->productDao->addProductForm($titre, $prix, $description);
            header('Location: index.php?page=product&action=AfficherListeProduits');
            exit;
            //require __DIR__ . '/../view/addProduct.php'; // Vue pour le formulaire d'ajout
            //  require __DIR__ . '/../view/productListView.php';

        }
    }
}
