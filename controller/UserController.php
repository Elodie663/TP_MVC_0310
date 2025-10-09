<?php
require_once './model/User.php';
class UserController
{
    public $userDao;
    public function __construct($userDao)
    {
        $this->userDao = $userDao;
    }
    public function AfficherUsers()
    {
        $users = $this->userDao->getAllUsers();
        require __DIR__ . '/../view/userView.php';
    }


    // méthode pour afficher un user par son ID
    public function AfficherUser()
    {
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
            $user = $this->userDao->getUserById($id);
            require __DIR__ . '/../view/userDetailsView.php';
        }
    }


    //méthode pour supprimer un user par son ID
    public function SupprimerUtilisateur()
    {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $this->userDao->deleteUserById($id);
            header('Location: index.php?page=user&action=AfficherUsers');
            exit;
        }
    }

    //méthode pour mettre à jour les données de l'utilisateur via un FORM en méthode POST
    public function MiseAJourUtilisateur()
    {
        if (isset($_POST['id']) && isset($_POST['nom']) && isset($_POST['prenom'])) {
            $id = $_POST['id'];
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];

            // Vérification que les valeurs ne sont pas vides
            if (!empty($id) && !empty($nom) && !empty($prenom)) {
                try {
                    $this->userDao->UpdateUtilisateur(new User(id: $id, nom: $nom, prenom: $prenom));
                    header('Location: index.php?page=user&action=AfficherUsers');
                    exit;
                } catch (Exception $e) {
                    echo 'Erreur lors de la mise à jour : ' . $e->getMessage();
                }
            }
        }
    }
    //méthode pour ajouter un utitilisateur via un FORM en méthode POST
    public function AjouterUtilisateur()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['nom']) && isset($_POST['prenom'])) {
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];

                if (!empty($nom) && !empty($prenom)) {
                    try {
                        $this->userDao->AddUser(new User(null, $nom, $prenom));
                        header('Location: index.php?page=user&action=AfficherUsers');
                        exit;
                    } catch (Exception $e) {
                        echo "Erreur lors de la création de l'utilisateur : " . $e->getMessage();
                    }
                }
            }
        }
    }
}
