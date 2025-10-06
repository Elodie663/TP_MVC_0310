<?php
require_once './model/User.php';
class UserController
{

    public function AfficherUser()
    {
        $user = new User("elodie"); //instancier un nouvel utilisateur
        require __DIR__ . '/../view/userView.php'; //__DIR__ permet de naviguer dans le répertoire
    }
}
