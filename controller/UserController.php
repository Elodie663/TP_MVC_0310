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
        require __DIR__ . '/../view/userView.php'; //__DIR__ permet de naviguer dans le répertoire
    }



    //   j'affiche un user par son ID
    public function AfficherUser()
    {
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
            $user = $this->userDao->getUserById($id);  // Récupère le user
            require __DIR__ . '/../view/userDetailsView.php';  // Charge la vue
        }
    }
    // public function AfficherUser()
    // {
    //     echo "DEBUG : Début de AfficherUser<br>";
    //     var_dump($_GET);  // Affiche tous les paramètres GET

    //     if (isset($_GET["id"])) {
    //         $id = $_GET["id"];
    //         echo "DEBUG : ID trouvé = $id<br>";

    //         $user = $this->userDao->getUserById($id);
    //         echo "DEBUG : User récupéré :<br>";
    //         var_dump($user);  // Affiche l'utilisateur

    //         require __DIR__ . '/../view/userDetailsView.php';
    //     } else {
    //         echo "DEBUG : Pas d'ID dans l'URL !<br>";
    //         header('Location: index.php?page=user&action=AfficherUsers');
    //         exit;
    //     }
    // }


    //méthode pour supprimer un produit par son ID
    public function SupprimerUtilisateur()
    {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $this->userDao->deleteUserById($id);
            header('Location: index.php?page=user&action=AfficherUsers');
            exit;
        }
    }
    // public function SupprimerUtilisateur()
    // {
    //     if (isset($_GET['id'])) {
    //         $id = $_GET['id'];
    //         //       var_dump($id);
    //         $this->userDao->deleteUserById($id);
    //         header('Location: index.php?page=user&action=AfficherUsers');
    //         exit;
    //     }
    // }

    //         public function UpdateUser()
    //         {
    //         {
    //             if (isset($_POST[''])) {
    //                 $id = $_POST[''];
    //                 $user = $this->userDao->getUserById($id);
    //                 header('Location: index.php?page=user&action=AfficherUsers');
    //                 exit;
    //             }
    //     }
    //     }
    // }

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
            } else {
                echo 'Tous les champs sont requis';
            }
        } else {
            echo 'Données manquantes';
        }
    }

    public function AjouterUtilisateur()
    {
        // je vérifie que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // je vérifie que nom et prénom existent
            if (isset($_POST['nom']) && isset($_POST['prenom'])) {
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];

                // je vérifie que nom et prénom ne sont pas vides
                if (!empty($nom) && !empty($prenom)) {
                    try {
                        $this->userDao->AddUser(new User(null, $nom, $prenom));
                        //$this = objet actuel, accès à la proprité userDao du controler, appel de la méthode AddUSer puis insertion d'un new user avec les paramètres ID (auto incrémenté), nom prenom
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
