# 🚗 Kraya – Application de gestion de location de voitures

## 1. Présentation du projet

**Kraya** est une application web de gestion d'une agence de location de voitures située à Nador, au Maroc.

L'objectif est de faciliter la gestion quotidienne de l'agence en centralisant les informations relatives aux clients, aux véhicules, aux réservations, aux paiements et aux entretiens.

L'application remplace la gestion manuelle sur papier par une interface web simple et organisée.

## 2. Objectifs

- Gérer les informations des clients.
- Enregistrer et suivre les réservations.
- Suivre les paiements associés aux réservations.
- Enregistrer les opérations d'entretien des véhicules.
- Garantir la cohérence et la sécurité des données.

## 3. Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| Tailwind CSS 4 | Interface utilisateur |
| PHP procédural | Traitement des données |
| MySQL 8 | Gestion de la base de données |
| PDO | Connexion et interaction avec MySQL |
| XAMPP | Environnement local |
| JavaScript | manupilation |
| Git & GitHub | Gestion de versions |

## 4. Structure de la base de données

La base de données utilisée est `kari`.

Elle contient cinq tables principales :

- **clients** : informations des clients.
- **vehicule** : informations des véhicules disponibles.
- **reservation** : réservations effectuées.
- **paiement** : paiements associés aux réservations.
- **entretien** : historique des opérations d'entretien.

Les relations entre les tables sont assurées par des clés primaires et étrangères afin de préserver l'intégrité référentielle.

## 5. Fonctionnalités

### Gestion des clients
- Ajouter un client.
- Afficher la liste des clients.
- Modifier les informations d'un client.
- Supprimer un client sous réserve des contraintes de réservation.

### Gestion des véhicules
- Consulter les vehicules.

### Gestion des réservations
- Consulter les réservations.
- Associer une réservation à un client et à un véhicule.
- Suivre les dates et les statuts des réservations.

### Gestion des paiements
- Consulter les paiements associés aux réservations.
- Suivre les montants et les dates de paiement.

### Gestion des entretiens
- Consulter l'historique des entretiens.
- Associer les opérations d'entretien aux véhicules.

## 6. Sécurité et validation

L'application utilise plusieurs mécanismes pour protéger les données :

- Requêtes préparées avec PDO pour limiter les risques d'injection SQL.
- Échappement des données affichées avec `htmlspecialchars()` pour prévenir les attaques XSS.
- Validation des données envoyées par les formulaires.
- Gestion des erreurs avec `try/catch`.
- Vérification des relations entre les enregistrements avant leur suppression.

## 7. Installation et configuration

### Prérequis

- PHP 8.x
- MySQL 8.x
- XAMPP
- Navigateur web

### Étape 1 : Récupérer le projet

Cloner le dépôt GitHub :

```bash
git clone https://github.com/FatimaZahraeTsouli/kari-.git
```

### Étape 2 : Démarrer XAMPP

Lancer Apache et MySQL depuis le panneau de contrôle XAMPP.

### Étape 3 : Configurer la base de données

Créer la base de données `kari` et importer les fichiers SQL du projet :

- `schema.sql` : création des tables et des contraintes.
- `seed.sql` : insertion des données de test.

Vérifier ensuite la configuration de connexion PDO dans le fichier de configuration de la base de données.

### Étape 4 : Lancer l'application

Ouvrir le navigateur et accéder à :

```text
http://localhost/kari-/
```

## 8. Lancer Tailwind CSS

Pour compiler les styles pendant le développement :

```bash
npm.cmd install
```

Puis :

```bash
npx.cmd @tailwindcss/cli -i ./assets/css/input.css -o ./assets/css/output.css --watch
```

## 9. Architecture du projet

L'application est développée en PHP procédural avec une connexion MySQL via PDO.

Le projet utilise une organisation simple qui sépare les fichiers de configuration, les ressources CSS et les pages de l'application.

## 10. Auteur

**Fatima Zahrae Tsouli**

GitHub : [FatimaZahraeTsouli](https://github.com/FatimaZahraeTsouli)

---

*Projet réalisé dans le cadre d'un travail de formation et de mise en pratique du développement web avec PHP et MySQL.*