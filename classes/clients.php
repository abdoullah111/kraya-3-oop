<?php
class Client {
    public $nom;
    public $prenom;
    public $telephone;
    

    public function __construct($nom, $prenom, $telephone){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
    }
    public function nomComplete(){
        return $this->nom . ' ' . $this->prenom;
    }
}
