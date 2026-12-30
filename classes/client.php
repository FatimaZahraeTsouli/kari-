<?php
class client 
{
    public string $nom;
    public string $prenom;
    public string $telephone;
    public ?string $email;
    public ?string $ville;
    public ?string $date_permis;
    public ?string $source;
    public ?string $remarque;

    public function __construct(string $nom, string $prenom, string $telephone, ?string $email, ?string $ville, ?string $date_permis, ?string $source, ?string $remarque){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->ville = $ville;
        $this->date_permis = $date_permis;
        $this->source = $source;
        $this->remarque = $remarque;
    }
    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}