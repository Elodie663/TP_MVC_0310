<?php
class UserDao
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllUsers()
    {

        $query = "SELECT * FROM `user`";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        //        $data = $stmt->fetchAll(PDO::FETCH_OBJ);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //    var_dump($data);
        $users = [];
        foreach ($data as $user) {
            //            $user = new User($user->id);
            $user = new User($user["id"], $user["nom"], $user["prenom"]); //pour le fetch tableau associatif
            $users[] = $user;
        }
        return $users;
    }

    //nouvelle méthode pour récupérer les id de mes utilisateurs et afficher après leur profil spécifique
    public function getUserById($id)
    {
        $query = "SELECT * FROM `user` WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) { //si utilisateur crée un objet user
            return new User($data["id"], $data["nom"], $data["prenom"]);
        }
        return null;  // Si aucun user trouvé
    }



    //nouvelle méthode pour supprimer un utilisateur par son ID
    public function deleteUserById($id)
    {
        $query = "DELETE FROM `user` WHERE `id` = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([":id" => $id]);
        //     $dataDelete = $stmt->fetch(PDO::FETCH_ASSOC);

        //     if ($dataDelete) {
        //         return new User($dataDelete["id"], $dataDelete["nom"], $dataDelete["prenom"]);
        //     }
        //     return null;
        // }
    }

    public function UpdateUtilisateur(User $user)
    {
        try {

            $query = 'UPDATE `user` SET `nom` = :nom, `prenom` = :prenom WHERE `id` = :id';
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['id' => $user->id, 'nom' => $user->nom, 'prenom' => $user->prenom]);
        } catch (PDOException $e) {
            echo 'Erreur : ' . $e->getMessage();
        }
    }


    public function AddUser(User $user) //accepte un objet user
    {
        $query = "INSERT INTO `user` (nom, prenom) VALUES (:nom, :prenom)"; //ID auto incrémenté par la BDD
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            ":nom" => $user->nom, //accès à la propriété nom de l'objet user
            ":prenom" => $user->prenom,
        ]);
    }
}


//puis users by id
//delete id
//add id