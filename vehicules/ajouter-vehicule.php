<?php

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');

    if (!filter_var($immatriculation, FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/\A[0-9]{5}-[A-Z]-[0-9]\z/'],
    ])) {
        $erreurs[] = 'L’immatriculation doit suivre le format 12345-A-6.';
    }

    if ($marque === '' || mb_strlen($marque) > 50) {
        $erreurs[] = 'La marque est obligatoire et limitée à 50 caractères.';
    }

    if ($modele === '' || mb_strlen($modele) > 50) {
        $erreurs[] = 'Le modèle est obligatoire et limité à 50 caractères.';
    }

    if (filter_var($annee, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => (int) date('Y')],
    ]) === false) {
        $erreurs[] = 'Saisissez une année valide.';
    }

    if (mb_strlen($carburant) > 20) {
        $erreurs[] = 'Le carburant est limité à 20 caractères.';
    }

    if (mb_strlen($couleur) > 30) {
        $erreurs[] = 'La couleur est limitée à 30 caractères.';
    }

    if (filter_var($prix_jour_centimes, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 20000, 'max_range' => 80000],
    ]) === false) {
        $erreurs[] = 'Le prix doit être compris entre 20000 et 80000 centimes.';
    }

    if (filter_var($kilometrage, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 2147483647],
    ]) === false) {
        $erreurs[] = 'Saisissez un kilométrage entier supérieur ou égal à zéro.';
    }

    if ($erreurs === []) {
        require_once __DIR__ . '/../config/db.php';

        try {
            $pdo = db();
            $stm = $pdo->prepare(
                'INSERT INTO vehicules
                 (immatriculation, marque, modele, annee, carburant, couleur, prix_jour_centimes, kilometrage)
                 VALUES
                 (:immatriculation, :marque, :modele, :annee, :carburant, :couleur, :prix_jour_centimes, :kilometrage)'
            );

            $stm->execute([
                'immatriculation' => $immatriculation,
                'marque' => $marque,
                'modele' => $modele,
                'annee' => $annee,
                'carburant' => $carburant === '' ? null : $carburant,
                'couleur' => $couleur === '' ? null : $couleur,
                'prix_jour_centimes' => $prix_jour_centimes,
                'kilometrage' => $kilometrage,
            ]);

            header('Location: vehicules.php');
            exit;
        } catch (PDOException) {
            $erreurs[] = 'Impossible d’ajouter le véhicule.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css?v=8">
    <title>Ajouter un véhicule | Kraya</title>
</head>
<body>
    <header>
        <div>
            <p class="logo" href="clients.php">KRAYA</p>
        </div>
        <div class="navigations">
            <a href="/kraya-php/clients/clients.php">Clients</a>
            <a href="/kraya-php/vehicules/vehicules.php" class="active">Véhicules</a>
            <a href="/kraya-php/reservations/reservation.php">Réservations</a>
            <a href="/kraya-php/paiements/paiements.php">Paiements</a>
            <a href="/kraya-php/entretiens/entretiens.php">Entretiens</a>
        </div>
    </header>
    <section class="ajout-client">
        <h1>Ajouter un véhicule</h1>

        <?php if ($erreurs !== []): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="ajouter-vehicule.php" method="post" novalidate>
            <div>
                <label for="immatriculation">Immatriculation</label>
                <input type="text" id="immatriculation" name="immatriculation"
                       placeholder="12345-A-6" maxlength="9" required>
            </div>

            <div>
                <label for="marque">Marque</label>
                <input type="text" id="marque" name="marque" maxlength="50" required>
            </div>

            <div>
                <label for="modele">Modèle</label>
                <input type="text" id="modele" name="modele" maxlength="50" required>
            </div>

            <div>
                <label for="annee">Année</label>
                <input type="number" id="annee" name="annee" required>
            </div>

            <div>
                <label for="carburant">Carburant</label>
                <input type="text" id="carburant" name="carburant" maxlength="20">
            </div>

            <div>
                <label for="couleur">Couleur</label>
                <input type="text" id="couleur" name="couleur" maxlength="30">
            </div>

            <div>
                <label for="prix_jour_centimes">Prix par jour (centimes)</label>
                <input type="number" id="prix_jour_centimes" name="prix_jour_centimes"
                       min="20000" max="80000" placeholder="25000" required>
            </div>

            <div>
                <label for="kilometrage">Kilométrage</label>
                <input type="number" id="kilometrage" name="kilometrage" min="0" required>
            </div>

            <button type="submit">Ajouter</button>
            <a class="anuller" href="vehicules.php">Annuler</a>
        </form>
    </section>
</body>
</html>