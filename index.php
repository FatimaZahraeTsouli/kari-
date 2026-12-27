<?php
session_start();

require_once "includes/functions.php";
require_once "config/db.php";

$pdo = db();

// Récupérer les réservations pour le formulaire de paiement
$reservationsPaiement = $pdo->query("
    SELECT ref
    FROM reservation
    ORDER BY ref
")->fetchAll();

$clientAModifier = null;

$vehiculeAModifier = null;

// récupérer le véhicule à modifier
if (isset($_GET["modifier_vehicule"])) {
    $stmt = $pdo->prepare("
        SELECT * FROM vehicule
        WHERE immatriculation = :immatriculation
    ");

    $stmt->execute([
        ":immatriculation" => $_GET["modifier_vehicule"]
    ]);

    $vehiculeAModifier = $stmt->fetch();
}

if (isset($_GET["modifier"])) {
    $stmt = $pdo->prepare("
        SELECT * FROM clients
        WHERE ref_carnet = :ref
    ");

    $stmt->execute([
        ":ref" => $_GET["modifier"]
    ]);

    $clientAModifier = $stmt->fetch();
}

$errors = [];
// supprimer clients
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "supprimer_client"
) {
    $ref_carnet = $_POST["ref_carnet"] ?? "";
    $stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reservation
    WHERE ref_carnet = :ref
");

$stmt->execute([
    ":ref" => $ref_carnet
]);

$nombreReservations = $stmt->fetchColumn();
if ($nombreReservations == 0){
        $stmt = $pdo->prepare("
        DELETE FROM clients
        WHERE ref_carnet = :ref
    ");

    $stmt->execute([
        ":ref" => $ref_carnet
    ]);

    redirect("index.php");   
}else {
    $_SESSION["erreur"] = "Impossible de supprimer ce client : il possède des réservations.";
    redirect("index.php"); 
}
}

// modifier un client 
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "modifier_client"
) {
    $ref_carnet = $_POST["ref_carnet"] ?? "";

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $ville = trim($_POST["ville"] ?? "");
    $date_permis = $_POST["date_permis"] ?? "";
    $source = trim($_POST["source"] ?? "");
    $remarque = trim($_POST["remarque"] ?? "");
    if (!validerNom($nom)) {
        $errors[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }if (!validerNom($prenom)) {
        $errors[] = "Le prénom doit contenir entre 2 et 40 caractères.";
    }if (!validerTelephone($telephone)) {
        $errors[] = "Le téléphone doit contenir 10 chiffres et commencer par 06.";
    }if (empty($errors)) {
        $stmt = $pdo->prepare("
    UPDATE clients SET
        nom = :nom,
        prenom = :prenom,
        telephone = :telephone,
        email = :email,
        ville = :ville,
        date_permis = :date_permis,
        source = :source,
        remarque = :remarque
    WHERE ref_carnet = :ref_carnet");
    $stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":telephone" => $telephone,
    ":email" => $email,
    ":ville" => $ville,
    ":date_permis" => $date_permis ?: null,
    ":source" => $source,
    ":remarque" => $remarque,
    ":ref_carnet" => $ref_carnet
]);

redirect("index.php");
    }

}

// ajouter un client 
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ajouter_client"
) {
    $nom = trim($_POST ["nom"] ?? "");
    $prenom = trim($_POST ["prenom"] ?? "");
    $telephone = trim($_POST ["telephone"] ?? "");
    $email = trim($_POST ["email"] ?? "");
    $ville = trim($_POST ["ville"] ?? "");
    $date_permis = $_POST["date_permis"] ?? "";
    $source = trim($_POST["source"] ?? "");
    $remarque = trim($_POST["remarque"] ?? "");
    if (!validerNom($nom)) {
        $errors[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }if (!validerNom($prenom)){
        $errors[] = "Le prenom doit contenir entre 2 et 40 caractères.";
    }if (!validertelephone($telephone)){
        $errors[] = "le téléphone doit contenir 10 chiffres et commancer par 06.";
    }if (empty($errors)){
        $stmt = $pdo->query("
    SELECT MAX(CAST(SUBSTRING(ref_carnet, 2) AS UNSIGNED))
    FROM clients");
    $dernierNumero = $stmt->fetchColumn();
    $nouveauNumero = ($dernierNumero ?? 0) + 1;
    $ref_carnet = "C" . str_pad($nouveauNumero, 2, "0", STR_PAD_LEFT);
    $stmt = $pdo->prepare("
    INSERT INTO clients ( ref_carnet, nom, prenom, telephone, email, ville, date_permis, source, remarque)
    VALUES 
    (:ref_carnet, :nom, :prenom, :telephone, :email, :ville, :date_permis, :source, :remarque)");
    $stmt->execute([
    ":ref_carnet" => $ref_carnet,
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":telephone" => $telephone,
    ":email" => $email,
    ":ville" => $ville,
    ":date_permis" => $date_permis ?: null,
    ":source" => $source,
    ":remarque" => $remarque
]);
redirect("index.php?success=client_ajoute");
    }
}
// afficher clients 
$stmt = $pdo->query("SELECT * FROM clients");
$clients = $stmt->fetchAll();

// afficher vehicules 
$stmte = $pdo->query("SELECT * FROM vehicule");
$vehicules = $stmte->fetchAll();


// ajouter vehicule
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ajouter_vehicule"
) {
    $immatriculation = strtoupper(trim($_POST["immatriculation"] ?? ""));
    $marque = trim($_POST["marque"] ?? "");
    $modele = trim($_POST["modele"] ?? "");
    $prix_jour = $_POST["prix_jour"] ?? "";
    $annee = $_POST["annee"] ?? "";
    $kilometrage = $_POST["kilometrage"] ?? "";
    $errors_vehicule = [];

if (!preg_match('/^\d{5}-[A-Z]-\d$/', $immatriculation)) {
    $errors_vehicule[] = "L'immatriculation doit respecter le format 12345-A-6.";
}
if (empty($marque)) {
    $errors_vehicule[] = "La marque est obligatoire.";
}

if (empty($modele)) {
    $errors_vehicule[] = "Le modèle est obligatoire.";
}
if (
    filter_var($annee, FILTER_VALIDATE_INT) === false ||
    $annee < 1900 ||
    $annee > date("Y") + 1
) {
    $errors_vehicule[] = "L'année doit être une année valide.";
}

if (
    filter_var($kilometrage, FILTER_VALIDATE_INT) === false ||
    $kilometrage < 0
) {
    $errors_vehicule[] = "Le kilométrage doit être un entier positif ou égal à zéro.";
}
$prixValide = filter_var($prix_jour, FILTER_VALIDATE_INT, [
    "options" => [
        "min_range" => 20000,
        "max_range" => 80000
    ]
]);

if ($prixValide === false) {
    $errors_vehicule[] = "Le prix doit être un nombre entier entre 20000 et 80000 centimes.";
}
if (empty($errors_vehicule)) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM vehicule
        WHERE immatriculation = :immatriculation
    ");

    $stmt->execute([
        ":immatriculation" => $immatriculation
    ]);

    $vehiculeExiste = $stmt->fetchColumn();

    if ($vehiculeExiste > 0) {
        $errors_vehicule[] = "Cette immatriculation existe déjà.";
    }
}
if (empty($errors_vehicule)) {
    $stmt = $pdo->prepare("
INSERT INTO vehicule (
    immatriculation, marque, modele, annee, prix_jour, kilometrage
)
VALUES (
    :immatriculation, :marque, :modele, :annee, :prix_jour, :kilometrage
)
    ");

    $stmt->execute([
        ":immatriculation" => $immatriculation,
        ":marque" => $marque,
        ":modele" => $modele,
        ":prix_jour" => $prixValide,
        ":annee" => $annee,
        ":kilometrage" => $kilometrage
    ]);

    redirect("index.php");
}

}


// modifier véhicule
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "modifier_vehicule"
) {
    $immatriculation = $_POST["immatriculation"] ?? "";
    $marque = trim($_POST["marque"] ?? "");
    $modele = trim($_POST["modele"] ?? "");
    $annee = $_POST["annee"] ?? "";
    $kilometrage = $_POST["kilometrage"] ?? "";
    $prix_jour = $_POST["prix_jour"] ?? "";

    $errors_vehicule = [];

    if (empty($marque)) {
        $errors_vehicule[] = "La marque est obligatoire.";
    }

    if (empty($modele)) {
        $errors_vehicule[] = "Le modèle est obligatoire.";
    }

    if (
        filter_var($annee, FILTER_VALIDATE_INT) === false ||
        $annee < 1900 ||
        $annee > date("Y") + 1
    ) {
        $errors_vehicule[] = "L'année doit être une année valide.";
    }

    if (
        filter_var($kilometrage, FILTER_VALIDATE_INT) === false ||
        $kilometrage < 0
    ) {
        $errors_vehicule[] = "Le kilométrage doit être un entier positif ou égal à zéro.";
    }

    $prixValide = filter_var($prix_jour, FILTER_VALIDATE_INT, [
        "options" => [
            "min_range" => 20000,
            "max_range" => 80000
        ]
    ]);

    if ($prixValide === false) {
        $errors_vehicule[] = "Le prix doit être un nombre entier entre 20000 et 80000 centimes.";
    }

    if (empty($errors_vehicule)) {
        $stmt = $pdo->prepare("
            UPDATE vehicule SET
                marque = :marque,
                modele = :modele,
                annee = :annee,
                prix_jour = :prix_jour,
                kilometrage = :kilometrage
            WHERE immatriculation = :immatriculation
        ");

        $stmt->execute([
            ":marque" => $marque,
            ":modele" => $modele,
            ":annee" => $annee,
            ":prix_jour" => $prixValide,
            ":kilometrage" => $kilometrage,
            ":immatriculation" => $immatriculation
        ]);

        redirect("index.php");
    }

    // récupérer les informations pour réafficher le formulaire
    $stmt = $pdo->prepare("
        SELECT * FROM vehicule
        WHERE immatriculation = :immatriculation
    ");

    $stmt->execute([
        ":immatriculation" => $immatriculation
    ]);

    $vehiculeAModifier = $stmt->fetch();
}


// supprimer vehicule 
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "supprimer_vehicule"
) {
    $immatriculation = $_POST["immatriculation"] ?? "";

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM reservation
        WHERE immatriculation = :immatriculation
    ");

    $stmt->execute([
        ":immatriculation" => $immatriculation
    ]);

    $nombreReservations = $stmt->fetchColumn();

    if ($nombreReservations == 0) {

        $stmt = $pdo->prepare("
            DELETE FROM vehicule
            WHERE immatriculation = :immatriculation
        ");

        $stmt->execute([
            ":immatriculation" => $immatriculation
        ]);

        redirect("index.php");

    } else {
        $_SESSION["erreur_vehicule"] = "Impossible de supprimer ce véhicule : il possède des réservations.";
        redirect("index.php");
    }
}


// ajouter une réservation
$errors_reservation = [];

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ajouter_reservation"
) {
    $ref_carnet = $_POST["ref_carnet"] ?? "";
    $immatriculation = $_POST["immatriculation"] ?? "";
    $date_debut = $_POST["date_debut"] ?? "";
    $date_fin = $_POST["date_fin"] ?? "";
    $prix_jour = $_POST["prix_jour_centimes"] ?? "";
    $caution = $_POST["caution"] ?? "";
    $statut = $_POST["statut"] ?? "";

    // Vérifier les dates
    $dateDebut = DateTime::createFromFormat('!Y-m-d', $date_debut);
$dateFin = DateTime::createFromFormat('!Y-m-d', $date_fin);

if (
    !$dateDebut ||
    !$dateFin ||
    $dateDebut->format('Y-m-d') !== $date_debut ||
    $dateFin->format('Y-m-d') !== $date_fin ||
    $dateFin <= $dateDebut
) {
    $errors_reservation[] = "La date de fin doit être supérieure à la date de début.";
}

    // Vérifier le prix
    if (
        filter_var($prix_jour, FILTER_VALIDATE_INT) === false ||
        $prix_jour <= 0
    ) {
        $errors_reservation[] = "Le prix par jour doit être un entier positif.";
    }

    // Vérifier la caution
    if (
        filter_var($caution, FILTER_VALIDATE_INT) === false ||
        $caution < 0
    ) {
        $errors_reservation[] = "La caution doit être un entier positif ou égal à zéro.";
    }

    // Vérifier le statut
    $statutsAutorises = [
        "en_attente",
        "confirmee",
        "en_cours",
        "terminee",
        "annulee"
    ];

    if (!in_array($statut, $statutsAutorises, true)) {
        $errors_reservation[] = "Le statut sélectionné est invalide.";
    }

    // Vérifier la disponibilité du véhicule
if (!empty($date_debut) && !empty($date_fin) && $date_fin > $date_debut) {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM reservation
        WHERE immatriculation = :immatriculation
        AND statut != 'annulee'
        AND date_debut < :date_fin
        AND date_fin > :date_debut
    ");

    $stmt->execute([
        ":immatriculation" => $immatriculation,
        ":date_debut" => $date_debut,
        ":date_fin" => $date_fin
    ]);

    $reservationExiste = $stmt->fetchColumn();

    if ($reservationExiste > 0) {
        $errors_reservation[] = "Ce véhicule est déjà réservé pendant cette période.";
    }
}

    if (empty($errors_reservation)) {

        // Générer une référence
        $stmt = $pdo->query("
            SELECT MAX(CAST(SUBSTRING(ref, 2) AS UNSIGNED))
            FROM reservation
        ");

        $dernierNumero = $stmt->fetchColumn();
        $nouveauNumero = ($dernierNumero ?? 0) + 1;
        $ref = "R" . str_pad($nouveauNumero, 3, "0", STR_PAD_LEFT);

        // Insérer la réservation
        $stmt = $pdo->prepare("
            INSERT INTO reservation (
                ref,
                ref_carnet,
                immatriculation,
                date_debut,
                date_fin,
                prix_jour_centimes,
                caution_centimes,
                statut
            )
            VALUES (
                :ref,
                :ref_carnet,
                :immatriculation,
                :date_debut,
                :date_fin,
                :prix_jour,
                :caution,
                :statut
            )
        ");

        $stmt->execute([
            ":ref" => $ref,
            ":ref_carnet" => $ref_carnet,
            ":immatriculation" => $immatriculation,
            ":date_debut" => $date_debut,
            ":date_fin" => $date_fin,
            ":prix_jour" => $prix_jour,
            ":caution" => $caution,
            ":statut" => $statut
        ]);

        redirect("index.php");
    }
}




// Ajouter un paiement
$errors_paiement = [];

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ajouter_paiement"
) {
    $reservation_ref = trim($_POST["reservation_ref"] ?? "");
    $montant = $_POST["montant"] ?? "";
    $date_paiement = $_POST["date_paiement"] ?? "";
    $mode = $_POST["mode"] ?? "";

    // Vérifier la réservation
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM reservation
        WHERE ref = :ref
    ");

    $stmt->execute([
        ":ref" => $reservation_ref
    ]);

    if ($stmt->fetchColumn() == 0) {
        $errors_paiement[] = "La réservation sélectionnée n'existe pas.";
    }

    // Vérifier le montant
    if (
        filter_var($montant, FILTER_VALIDATE_INT) === false ||
        $montant <= 0
    ) {
        $errors_paiement[] = "Le montant doit être un entier positif en centimes.";
    }

    // Vérifier la date
    $dateValide = DateTime::createFromFormat('!Y-m-d', $date_paiement);

    if (
        !$dateValide ||
        $dateValide->format('Y-m-d') !== $date_paiement
    ) {
        $errors_paiement[] = "La date du paiement est invalide.";
    }

    // Vérifier le mode de paiement
    $modesAutorises = ["especes", "carte", "virement"];

    if (!in_array($mode, $modesAutorises, true)) {
        $errors_paiement[] = "Le mode de paiement sélectionné est invalide.";
    }

    if (empty($errors_paiement)) {

        // Générer une référence de paiement
        $stmt = $pdo->query("
            SELECT MAX(CAST(SUBSTRING(ref, 2) AS UNSIGNED))
            FROM paiement
        ");

        $dernierNumero = $stmt->fetchColumn();
        $nouveauNumero = ($dernierNumero ?? 0) + 1;

        $ref = "P" . str_pad($nouveauNumero, 3, "0", STR_PAD_LEFT);

        // Insérer le paiement
        $stmt = $pdo->prepare("
            INSERT INTO paiement (
                ref,
                ref_reservation,
                date_paiement,
                montant,
                mode
            )
            VALUES (
                :ref,
                :reservation_ref,
                :date_paiement,
                :montant,
                :mode
            )
        ");

        $stmt->execute([
            ":ref" => $ref,
            ":reservation_ref" => $reservation_ref,
            ":date_paiement" => $date_paiement,
            ":montant" => $montant,
            ":mode" => $mode
        ]);

        redirect("index.php");
    }
}



// afficher reservations 
$stmt = $pdo->query(" SELECT reservation.*, clients.nom, clients.prenom, vehicule.marque, vehicule.modele FROM reservation
    INNER JOIN clients
        ON reservation.ref_carnet = clients.ref_carnet
    INNER JOIN vehicule
        ON reservation.immatriculation = vehicule.immatriculation
");
$reservations = $stmt->fetchAll();

// // afficher paiement 
$stmt = $pdo->query("SELECT ref_reservation, montant, date_paiement, mode FROM paiement");
$paiement = $stmt->fetchAll();

// afficher entretien 
$stmt = $pdo->query("SELECT * from entretien");
$entretien = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Gestion de location</title>
    <link rel="stylesheet" href="assets/css/output.css">
    <script src="assets/index.js" defer></script>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- HEADER -->
    <header class="bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex flex-wrap items-center justify-between gap-5">

                <h1 class="text-2xl font-bold">
                    Kraya<span class="text-blue-400">.</span>
                </h1>

                <nav class="flex flex-wrap gap-5 text-sm">
                    <a href="#clients" class="hover:text-blue-400">Clients</a>
                    <a href="#vehicules" class="hover:text-blue-400">Véhicules</a>
                    <a href="#reservations" class="hover:text-blue-400">Réservations</a>
                    <a href="#paiements" class="hover:text-blue-400">Paiements</a>
                    <a href="#entretiens" class="hover:text-blue-400">Entretiens</a>
                </nav>

            </div>

        </div>
    </header>


    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- INTRODUCTION -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold text-slate-900">
                Gestion de location de voitures
            </h2>

            <p class="text-gray-500 mt-2">
                Gérez vos clients, véhicules, réservations et opérations.
            </p>
        </section>


        <!-- CLIENTS -->
        <section id="clients" class="mb-16 scroll-mt-6">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Clients</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Gestion des informations des clients.
                    </p>
                </div>

                <a href="#form-client" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                    + Ajouter un client
                </a>
            </div>

            <!-- Client table -->

            <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto mb-8">
                <?php if (!empty($_SESSION["erreur"])): ?>
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
        <?= e($_SESSION["erreur"]) ?>
    </div>

    <?php unset($_SESSION["erreur"]); ?>
<?php endif; ?>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4">Référence</th>
                            <th class="p-4">Nom</th>
                            <th class="p-4">Prénom</th>
                            <th class="p-4">Téléphone</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
<!-- affichage de client  -->
<tbody>
    <?php if (empty($clients)): ?>

        <tr>
            <td colspan="6" class="p-6 text-center text-gray-400">
                Aucun client affiché pour le moment.
            </td>
        </tr>

    <?php else: ?>

        <?php foreach ($clients as $client): ?>

            <tr>
    <td class="p-4"><?= e($client['ref_carnet']) ?></td>
    <td class="p-4"><?= e($client['nom']) ?></td>
    <td class="p-4"><?= e($client['prenom']) ?></td>
    <td class="p-4"><?= e($client['telephone']) ?></td>
    <td class="p-4"><?= e($client['email']) ?></td>
    <td class="p-4">

<!-- modifier clients  -->
        <button
            type="button"
            class="modifier-client"
            data-ref="<?= e($client['ref_carnet']) ?>"
            data-nom="<?= e($client['nom']) ?>"
            data-prenom="<?= e($client['prenom']) ?>"
            data-telephone="<?= e($client['telephone']) ?>"
            data-email="<?= e($client['email']) ?>"
            data-ville="<?= e($client['ville']) ?>"
            data-date-permis="<?= e($client['date_permis']) ?>"
            data-source="<?= e($client['source']) ?>"
            data-remarque="<?= e($client['remarque']) ?>">
            Modifier
        </button>

<!-- supprimer clients  -->
        <form action="index.php" method="POST"
              onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?')">

            <input type="hidden" name="action" value="supprimer_client">
            <input type="hidden" name="ref_carnet"
                   value="<?= e($client['ref_carnet']) ?>">

            <button type="submit">Supprimer</button>
        </form>
    </td>
</tr>

        <?php endforeach; ?>

    <?php endif; ?>
</tbody>
                </table>
            </div>

            <!-- Client form -->
            <div id="form-client" class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-lg mb-5">Ajouter un client</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php if (!empty($errors)): ?>
    <div class="md:col-span-2 bg-red-100 text-red-700 p-4 rounded-lg">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
                    <input type="hidden" name="action" value="ajouter_client">

                    <div>
                        <label class="block text-sm font-medium mb-2">Nom</label>
                        <input type="text" name="nom" required placeholder="Nom du client"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prénom</label>
                        <input type="text" name="prenom" required placeholder="Prénom du client"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Téléphone</label>
                        <input type="tel" name="telephone" required placeholder="06XXXXXXXX"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" placeholder="exemple@email.com"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" for="ville">Ville</label>
                        <input type="text" id="ville" name="ville"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                         <label class="block text-sm font-medium mb-2" for="date_permis">Date d'obtention du permis</label>
                         <input type="date" id="date_permis" name="date_permis"
                         class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                         <label class="block text-sm font-medium mb-2" for="source">Source</label>
                        <select id="source" name="source" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir une source</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Bouche à oreille">Bouche à oreille</option>
                            <option value="Site web">Site web</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" for="remarque">Remarque</label>
                        <textarea id="remarque" name="remarque" rows= "3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>


                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer le client
                        </button>
                    </div>

                </form>
            </div>

        </section>


        <!-- VEHICULES -->
        <section id="vehicules" class="mb-16 scroll-mt-6">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Véhicules</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Gestion du parc automobile.
                    </p>
                </div>

                <a href="#form-vehicule" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                    + Ajouter un véhicule
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto mb-8">
                <?php if (!empty($_SESSION["erreur_vehicule"])): ?>
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
        <?= e($_SESSION["erreur_vehicule"]) ?>
    </div>
    <?php unset($_SESSION["erreur_vehicule"]); ?>
<?php endif; ?>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4">Immatriculation</th>
                            <th class="p-4">Marque</th>
                            <th class="p-4">Modèle</th>
                            <th class="p-4">Prix / jour</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

    <?php if (empty($vehicules)): ?>

        <tr>
            <td colspan="5" class="p-6 text-center text-gray-400">
                Aucun véhicule affiché pour le moment.
            </td>
        </tr>

    <?php else: ?>

        <?php foreach ($vehicules as $vehicule): ?>

            <tr class="border-t border-gray-100">
                <td class="p-4"><?= e($vehicule["immatriculation"]) ?></td>
                <td class="p-4"><?= e($vehicule["marque"]) ?></td>
                <td class="p-4"><?= e($vehicule["modele"]) ?></td>
                <td class="p-4"><?= e($vehicule["prix_jour"]) ?> MAD</td>
<td class="p-4">

    <a href="index.php?modifier_vehicule=<?= urlencode($vehicule["immatriculation"]) ?>#form-modifier-vehicule"
       class="text-blue-600 hover:text-blue-800 mr-3">
        Modifier
    </a>

    <form action="index.php" method="POST" class="inline">
        <input type="hidden" name="action" value="supprimer_vehicule">

        <input type="hidden" name="immatriculation"
               value="<?= e($vehicule["immatriculation"]) ?>">

        <button type="submit"
                class="text-red-600 hover:text-red-800"
                onclick="return confirm('Voulez-vous vraiment supprimer ce véhicule ?')">
            Supprimer
        </button>
    </form>

</td>


    </form>
</td>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</tbody>
                </table>
            </div>

            <?php if ($vehiculeAModifier): ?>

<div id="form-modifier-vehicule" class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8">

    <h3 class="font-bold text-lg mb-5">Modifier un véhicule</h3>

    <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <input type="hidden" name="action" value="modifier_vehicule">

        <input type="hidden" name="immatriculation"
               value="<?= e($vehiculeAModifier["immatriculation"]) ?>">

        <?php if (!empty($errors_vehicule)): ?>
            <div class="md:col-span-2 bg-red-100 text-red-700 p-4 rounded-lg">
                <ul>
                    <?php foreach ($errors_vehicule as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div>
            <label class="block text-sm font-medium mb-2">Immatriculation</label>
            <input type="text" readonly
                   value="<?= e($vehiculeAModifier["immatriculation"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-gray-100">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Marque</label>
            <input type="text" name="marque" required
                   value="<?= e($_POST["marque"] ?? $vehiculeAModifier["marque"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Modèle</label>
            <input type="text" name="modele" required
                   value="<?= e($_POST["modele"] ?? $vehiculeAModifier["modele"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Année</label>
            <input type="number" name="annee" required
                   value="<?= e($_POST["annee"] ?? $vehiculeAModifier["annee"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Kilométrage</label>
            <input type="number" name="kilometrage" min="0" required
                   value="<?= e($_POST["kilometrage"] ?? $vehiculeAModifier["kilometrage"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Prix par jour (centimes)</label>
            <input type="number" name="prix_jour" min="20000" max="80000" required
                   value="<?= e($_POST["prix_jour"] ?? $vehiculeAModifier["prix_jour"]) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
        </div>

        <div class="md:col-span-2 flex gap-3">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                Enregistrer les modifications
            </button>

            <a href="index.php#vehicules"
               class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg">
                Annuler
            </a>

        </div>

    </form>
</div>

<?php endif; ?>

            <div id="form-vehicule" class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-lg mb-5">Ajouter un véhicule</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php if (!empty($errors_vehicule)): ?>
    <div class="md:col-span-2 bg-red-100 text-red-700 p-4 rounded-lg">
        <ul>
            <?php foreach ($errors_vehicule as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
                    <input type="hidden" name="action" value="ajouter_vehicule">

                    <div>
                        <label class="block text-sm font-medium mb-2">Immatriculation</label>
                        <input type="text" name="immatriculation" required placeholder="12345-A-6"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Marque</label>
                        <input type="text" name="marque" required placeholder="Exemple : Renault"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Modèle</label>
                        <input type="text" name="modele" required placeholder="Exemple : Clio"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Année</label>
                        <input type="number" name="annee" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Kilométrage</label>
                        <input type="number" name="kilometrage" min="0" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prix par jour (centimes)</label>
                        <input type="number" name="prix_jour" min="20000" max="80000" required
                            placeholder="Exemple : 30000"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer le véhicule
                        </button>
                    </div>

                </form>
            </div>

        </section>


        <!-- RESERVATIONS -->
        <section id="reservations" class="mb-16 scroll-mt-6">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Réservations</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Suivi des locations et des réservations.
                    </p>
                </div>

                <a href="#form-reservation"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                    + Nouvelle réservation
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto mb-8">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4">Référence</th>
                            <th class="p-4">Client</th>
                            <th class="p-4">Véhicule</th>
                            <th class="p-4">Date début</th>
                            <th class="p-4">Date fin</th>
                            <th class="p-4">Statut</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

<tbody>
    <?php if (empty($reservations)): ?>
        <tr>
            <td colspan="7" class="p-6 text-center text-gray-400">
                Aucune réservation affichée pour le moment.
            </td>
        </tr>
    <?php else: ?>
        <?php foreach ($reservations as $reservation): ?>
            <tr class="border-t border-gray-200">
                <td class="p-4">
                    <?= e($reservation['ref']) ?>
                </td>

                <td class="p-4">
                    <?= e($reservation['nom'] . ' ' . $reservation['prenom']) ?>
                </td>

                <td class="p-4">
                    <?= e($reservation['marque'] . ' ' . $reservation['modele']) ?>
                </td>

                <td class="p-4">
                    <?= e($reservation['date_debut']) ?>
                </td>

                <td class="p-4">
                    <?= e($reservation['date_fin']) ?>
                </td>

                <td class="p-4">
                    <?= e($reservation['statut']) ?>
                </td>

                <td class="p-4">
                    —
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
                </table>
            </div>

            <div id="form-reservation" class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-lg mb-5">Créer une réservation</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <input type="hidden" name="action" value="ajouter_reservation">
                    <?php if (!empty($errors_reservation)): ?>
    <div class="md:col-span-2 bg-red-100 text-red-700 p-4 rounded-lg">
        <ul>
            <?php foreach ($errors_reservation as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

                    <div>
                        <label class="block text-sm font-medium mb-2">Client</label>
                        <select name="ref_carnet" required
    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">

    <option value="">Sélectionner un client</option>

    <?php foreach ($clients as $client): ?>
        <option value="<?= e($client["ref_carnet"]) ?>">
            <?= e($client["nom"] . " " . $client["prenom"]) ?>
        </option>
    <?php endforeach; ?>

</select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Véhicule</label>
                        <select name="immatriculation" required
    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">

    <option value="">Sélectionner un véhicule</option>

    <?php foreach ($vehicules as $vehicule): ?>
        <option value="<?= e($vehicule["immatriculation"]) ?>">
            <?= e($vehicule["marque"] . " " . $vehicule["modele"] . " - " . $vehicule["immatriculation"]) ?>
        </option>
    <?php endforeach; ?>

</select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Date de début</label>
                        <input type="date" name="date_debut" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Date de fin</label>
                        <input type="date" name="date_fin" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prix par jour (centimes)</label>
<input type="number" name="prix_jour_centimes" min="1" required
    class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Caution (centimes)</label>
                        <input type="number" name="caution" min="0" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Statut</label>
                        <select name="statut" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">
                            <option value="en_attente">En attente</option>
                            <option value="confirmee">Confirmée</option>
                            <option value="en_cours">En cours</option>
                            <option value="terminee">Terminée</option>
                            <option value="annulee">Annulée</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer la réservation
                        </button>
                    </div>

                </form>
            </div>

        </section>


        <!-- PAIEMENTS -->
        <section id="paiements" class="mb-16 scroll-mt-6">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-900">Paiements</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Enregistrement et suivi des paiements.
                </p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto mb-8">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4">Référence réservation</th>
                            <th class="p-4">Montant</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Mode de paiement</th>
                        </tr>
                    </thead>

<!-- affichage de paiement  -->
                    <tbody>
                        <?php if (empty($paiement)): ?>
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-400">
                                Aucun paiement affiché pour le moment.
                            </td>
                        </tr>

                        <?php else: ?>
                            <?php foreach ($paiement as $paiement): ?>
                                <tr>
                                    <td class="p-4"><?= e($paiement['ref_reservation']) ?></td>
                                    <td class="p-4"><?= e($paiement['montant']) ?></td>
                                    <td class="p-4"><?= e($paiement['date_paiement']) ?></td>
                                    <td class="p-4"><?= e($paiement['mode']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-lg mb-5">Ajouter un paiement</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <input type="hidden" name="action" value="ajouter_paiement">

                    <div>
                        <label class="block text-sm font-medium mb-2">Réservation</label>
                        <select name="reservation_ref" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">
                            <option value="">Sélectionner une réservation</option>

                            <?php foreach ($reservationsPaiement as $reservation): ?>
                            <option value="<?= e($reservation['ref']) ?>">
                            <?= e($reservation['ref']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Montant (centimes)</label>
                        <input type="number" name="montant" min="1" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Date du paiement</label>
                        <input type="date" name="date_paiement" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Mode de paiement</label>
                        <select name="mode" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">
                            <option value="">Sélectionner un mode</option>
                            <option value="especes">Espèces</option>
                            <option value="carte">Carte</option>
                            <option value="virement">Virement</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer le paiement
                        </button>
                    </div>

                </form>
            </div>

        </section>


        <!-- ENTRETIENS -->
        <section id="entretiens" class="mb-16 scroll-mt-6">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-900">Entretiens</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Suivi des opérations de maintenance des véhicules.
                </p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto mb-8">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4">Réference</th>
                            <th class="p-4">Immatriculation</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Date_prévue</th>
                            <th class="p-4">Date_réalisée</th>
                            <th class="p-4">Coût</th>
                            <th class="p-4">Détails</th>
                        </tr>
                    </thead>

<!-- affichage d'entretien  -->
                    <tbody>
                        <?php if (empty($entretien)): ?>

                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-400">
                                Aucun entretien affiché pour le moment.
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($entretien as $ligne): ?>
                                <tr>
                            <td class="p-4"><?= e($ligne['ref']) ?></td>
                            <td class="p-4"><?= e($ligne['immatriculation']) ?></td>
                            <td class="p-4"><?= e($ligne['type']) ?></td>
                            <td class="p-4"><?= e($ligne['date_prevue'] ?? 'Non définie') ?></td>
                            <td class="p-4"><?= e($ligne['date_realisee'] ?? 'Non réalisée') ?></td>
                            <td class="p-4"><?= e($ligne['cout_centimes'] ?? 'Non renseigné') ?></td>
                            <td class="p-4"><?= e($ligne['details'] ?? 'Aucun détail') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-lg mb-5">Ajouter un entretien</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">Véhicule</label>
                        <select name="immatriculation" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-white">
                            <option value="">Sélectionner un véhicule</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Type d'entretien</label>
                        <input type="text" name="type" required placeholder="Exemple : Vidange"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Date</label>
                        <input type="date" name="date_entretien" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Coût (centimes)</label>
                        <input type="number" name="cout" min="0" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer l'entretien
                        </button>
                    </div>

                </form>
            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="bg-slate-900 text-gray-400 text-center py-6 text-sm">
        © 2026 Kraya - Gestion de location de voitures
    </footer>




             <div id="form-modifier" class="hidden fixed inset-0 z-50 items-center justify-center bg-white/100 p-4">
                <h3 class="font-bold text-lg mb-5">Modifier un client</h3>

                <form action="index.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <input type="hidden" name="action" value="modifier_client">
                    <input type="hidden" name="ref_carnet" id="ref-modification">

                    <div>
                        <label class="block text-sm font-medium mb-2">Nom</label>
                        <input type="text" name="nom" id="nom-modification" required placeholder="Nom du client"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prénom</label>
                        <input type="text" name="prenom" id="prenom-modification" required placeholder="Prénom du client"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Téléphone</label>
                        <input type="tel" name="telephone" id="telephone-modification" required placeholder="06XXXXXXXX"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" id="email-modification" placeholder="exemple@email.com"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" for="ville">Ville</label>
                        <input type="text" id="ville-modification" name="ville"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                         <label class="block text-sm font-medium mb-2" for="date_permis">Date d'obtention du permis</label>
                         <input type="date" id="date_permis-modification" name="date_permis"
                         class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                         <label class="block text-sm font-medium mb-2" for="source">Source</label>
                        <select id="source-modification" name="source" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir une source</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Bouche à oreille">Bouche à oreille</option>
                            <option value="Site web">Site web</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" for="remarque">Remarque</label>
                        <textarea id="remarque-modification" name="remarque" rows= "3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>


                    <div class="md:col-span-2">
                        <button id="ajouter-modification" type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700">
                            Enregistrer les modifications
                        </button>
                        <button id="annuler-modification" Type="button" class="bg-amber-100 text-black px-6 py-2.5 rounded-lg">
                                Annuler
                        </button>
                    </div>

                </form>
            </div>










</body>

</html>