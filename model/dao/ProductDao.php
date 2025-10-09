<?php
require_once __DIR__ . '/../Product.php';
class ProductDao
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllProducts()
    {

        $query = "SELECT * FROM `product`";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);


        $products = [];
        foreach ($data as $row) { //crée un objet produit poru chaque ligne avec ROW
            $product = new Product($row["id"], $row["titre"], $row["prix"], $row["description"]);
            $products[] = $product;
        }

        return $products;
    }


    //méthode pour récupérer un produit par son ID 
    public function getProductById($id)
    {
        $query = "SELECT * FROM `product` WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new Product($data["id"], $data["titre"], $data["prix"], $data["description"]);
        }
        return null;
    }


    //méthode pour supprimer un produit par son ID
    public function deleteProductById($id)
    {
        $query = "DELETE FROM `product` WHERE `id` = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]);
    }


    public function addProductForm(string $titre, float $prix, string $description)
    {
        $query = "INSERT INTO `product` (titre, prix, description) VALUES (:titre, :prix, :description)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            ":titre" => $titre,
            ":prix" => $prix,
            ":description" => $description,
        ]);
    }
}
