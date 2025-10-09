<?php
//chaque classe déclare ses dépendances = bonnne pratique

require_once __DIR__ . '/../Product.php';
class ProductDao
{

    private PDO $pdo;

    public function __construct(PDO $pdo) //le constructeur reçoit la connexion PDO
    {
        $this->pdo = $pdo;
    }

    public function getAllProducts()
    {

        $query = "SELECT * FROM `product`";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        //        $data = $stmt->fetchAll(PDO::FETCH_OBJ);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //  var_dump($data);


        $products = [];
        foreach ($data as $row) { //crée un objet produit poru chaque ligne avec ROW
            $product = new Product($row["id"], $row["titre"], $row["prix"], $row["description"]); //pour le fetch tableau associatif
            $products[] = $product;
        }

        return $products;
    }


    //récupérer un produit par son ID (comme dans l'exercice précédent)
    public function getProductById($id)
    {
        $query = "SELECT * FROM `product` WHERE id = :id"; //placeholder
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]); //je passe l'id en paramètre 
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new Product($data["id"], $data["titre"], $data["prix"], $data["description"]);
        }
        return null; //si pas de produit trouvé
    }


    public function deleteProductById($id)
    {
        $query = "DELETE FROM `product` WHERE `id` = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]);
        //         $dataDelete = $stmt->fetch(PDO::FETCH_ASSOC);

        //         if ($dataDelete) {
        //             return new Product($dataDelete["id"], $dataDelete["titre"], $dataDelete["prix"], $dataDelete["description"]);
        //         }
        //         return null;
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
