-- =====================================
-- Projet KARI
-- Création de la base de données
-- =====================================

CREATE DATABASE IF NOT EXISTS kari;

USE kari;

CREATE TABLE IF NOT EXISTS clients (
    ref_carnet VARCHAR(10) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) UNIQUE,
    ville VARCHAR(100),
    date_permis DATE,
    source VARCHAR(50),
    remarque TEXT
);

CREATE TABLE IF NOT EXISTS vehicule (
    immatriculation VARCHAR(20) PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    annee INT NOT NULL,
    carburant VARCHAR(50),
    couleur VARCHAR(50),
    prix_jour INT NOT NULL,
    kilometrage INT NOT NULL
);

CREATE TABLE IF NOT EXISTS reservation (
    ref VARCHAR(10) PRIMARY KEY,
    ref_carnet VARCHAR(10) NOT NULL,
    immatriculation VARCHAR(20) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_jour_centimes INT NOT NULL,
    caution_centimes INT NOT NULL,
    statut VARCHAR(20) NOT NULL,
    note VARCHAR(100),

    FOREIGN KEY (ref_carnet)
        REFERENCES clients(ref_carnet),

    FOREIGN key (immatriculation)
        REFERENCES vehicule(immatriculation),

    CHECK (date_fin > date_debut)

);

CREATE TABLE IF NOT EXISTS paiement (
    ref VARCHAR(20) PRIMARY KEY,
    ref_reservation VARCHAR(10) NOT NULL,
    date_paiement DATE NOT NULL,
    montant INT NOT NULL,
    mode VARCHAR(30) NOT NULL,

    FOREIGN KEY(ref_reservation)
        REFERENCES reservation(ref)
);

CREATE TABLE IF NOT EXISTS entretien(
    ref VARCHAR(20) PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL,
    type VARCHAR(10) NOT NULL,
    date_prevue DATE NOT NULL,
    date_realisee DATE,
    cout_centimes INT NOT NULL,
    details TEXT,

    FOREIGN KEY(immatriculation)
        REFERENCES vehicule(immatriculation)
);
