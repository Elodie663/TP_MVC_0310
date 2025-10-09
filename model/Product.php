<?php
class Product
{
    public $id;
    public $titre;
    public $prix;
    public $description;

    public function __construct($id, $titre, $prix, $description)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->prix = $prix;
        $this->description = $description;
    }
}
