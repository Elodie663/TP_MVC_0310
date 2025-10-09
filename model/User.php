<?php
class User
{
    public ?int $id; //accepte un entier ou un null, important au moment de la création de l'user via le form
    public string $nom;
    public string $prenom;

    public function __construct(?int $id, string $nom, string $prenom)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
}
