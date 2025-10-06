<?php
require_once './model/Product.php';
class ProductController
{

    public function AfficherProduct()
    {
        $product = new Product("Tome 3 Astérix", 15); //instancier un nouveau produit
        require __DIR__ . '/../view/productView.php'; //__DIR__ permet de naviguer dans le répertoire
    }

    public function AfficherListeProduits() //nouvelle méthode pour afficher les produits de la liste
    {
        $products = [
            new Product("Astérix : tome 3", 15),
            new Product("Tintin et les Picaros", 12),
            new Product("Mortelle Adelle : tome 12", 6)
        ];
        require __DIR__ . '/../view/productListView.php';
    }
}
