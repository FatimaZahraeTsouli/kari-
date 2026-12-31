<?php
class client 
{
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private ?string $ville;
    private ?string $date_permis;
    private ?string $source;
    private ?string $remarque;

    public function __construct(string $nom, string $prenom, string $telephone, ?string $email, ?string $ville, ?string $date_permis, ?string $source, ?string $remarque){
        if (trim($nom) === ''){
            throw new InvalidArgumentException('Le nom est obligatoire.');
        }

        if (!preg_match('/^0[567][0-9]{8}$/' ,$telephone)) {
            throw new InvalidArgumentException('Telephone invalide.');
        }
    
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

    public function getNom(): string 
    {
        return $this->nom;
    }

    public function getPrenom(): string 
    {
        return $this->prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function getDatePermis(): ?string
    {
        return $this->date_permis;
    }

    public function getSource(): ?string 
    {
        return $this->source;
    }

    public function getRemarque(): ?string
    {
        return $this->remarque;
    }
}