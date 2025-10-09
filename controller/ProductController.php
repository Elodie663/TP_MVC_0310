<?php
require_once './model/Product.php';
require_once './model/dao/ProductDao.php';
class ProductController
{
    public $productDao;
    public function __construct($productDao)
    {
        $this->productDao = $productDao;
    }

    //méthode pour afficher un produit par son ID
    public function AfficherProduct()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $product = $this->productDao->getProductById($id);
            require __DIR__ . '/../view/productView.php';
        }
    }


    //méthode pour afficher tous les produits
    public function AfficherListeProduits()
    {
        $products = $this->productDao->getAllProducts();
        require __DIR__ . '/../view/productListView.php';
    }

    //méthode pour supprimer un produit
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

    //méthode pour ajouter un produit via un formaulaire en méthode POST
    public function AjouterProduitByForm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['titre'];
            $prix = $_POST['prix'];
            $description = $_POST['description'];

            $this->productDao->addProductForm($titre, $prix, $description);
            header('Location: index.php?page=product&action=AfficherListeProduits');
            exit;
        }
    }
}
