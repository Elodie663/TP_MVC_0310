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
}
