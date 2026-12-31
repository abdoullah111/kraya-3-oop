<?php

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false) {
    http_response_code(400);
    exit('Identifiant véhicule invalide.');
}

require_once __DIR__ . '/../config/db.php';

try {
    $pdo = db();
    $stm = $pdo->prepare('SELECT * FROM vehicules WHERE id = :id');
    $stm->execute(['id' => $id]);
    $vehicule = $stm->fetch(PDO::FETCH_ASSOC);
} catch (PDOException) {
    http_response_code(500);
    exit('Impossible de charger le véhicule.');
}

if ($vehicule === false) {
    http_response_code(404);
    exit('Véhicule introuvable.');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $immatriculation = trim((string) filter_input(INPUT_POST, 'immatriculation'));
    $marque = trim((string) filter_input(INPUT_POST, 'marque'));
    $modele = trim((string) filter_input(INPUT_POST, 'modele'));
    $annee = trim((string) filter_input(INPUT_POST, 'annee'));
    $carburant = trim((string) filter_input(INPUT_POST, 'carburant'));
    $couleur = trim((string) filter_input(INPUT_POST, 'couleur'));
    $prix_jour_centimes = trim((string) filter_input(INPUT_POST, 'prix_jour_centimes'));
    $kilometrage = trim((string) filter_input(INPUT_POST, 'kilometrage'));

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
        try {
            $stm = $pdo->prepare(
                'UPDATE vehicules
                 SET immatriculation = :immatriculation,
                     marque = :marque,
                     modele = :modele,
                     annee = :annee,
                     carburant = :carburant,
                     couleur = :couleur,
                     prix_jour_centimes = :prix_jour_centimes,
                     kilometrage = :kilometrage
                 WHERE id = :id'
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
                'id' => $id,
            ]);

            header('Location: vehicules.php', true, 303);
            exit;
        } catch (PDOException) {
            $erreurs[] = 'Impossible de modifier le véhicule.';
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
    <title>Modifier un véhicule | Kraya</title>
</head>
<body>
    <section class="ajout-client">
        <h1>Modifier un véhicule</h1>

        <?php if ($erreurs !== []): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="modifier-vehicule.php?id=<?= (int) $id ?>" method="post" novalidate>
            <div>
                <label for="immatriculation">Immatriculation</label>
                <input type="text" id="immatriculation" name="immatriculation"
                       maxlength="9" required
                       value="<?= htmlspecialchars($vehicule['immatriculation']) ?>">
            </div>

            <div>
                <label for="marque">Marque</label>
                <input type="text" id="marque" name="marque" maxlength="50" required
                       value="<?= htmlspecialchars($vehicule['marque']) ?>">
            </div>

            <div>
                <label for="modele">Modèle</label>
                <input type="text" id="modele" name="modele" maxlength="50" required
                       value="<?= htmlspecialchars($vehicule['modele']) ?>">
            </div>

            <div>
                <label for="annee">Année</label>
                <input type="number" id="annee" name="annee" required
                       value="<?= (int) $vehicule['annee'] ?>">
            </div>

            <div>
                <label for="carburant">Carburant</label>
                <input type="text" id="carburant" name="carburant" maxlength="20"
                       value="<?= htmlspecialchars($vehicule['carburant'] ?? '') ?>">
            </div>

            <div>
                <label for="couleur">Couleur</label>
                <input type="text" id="couleur" name="couleur" maxlength="30"
                       value="<?= htmlspecialchars($vehicule['couleur'] ?? '') ?>">
            </div>

            <div>
                <label for="prix_jour_centimes">Prix par jour (centimes)</label>
                <input type="number" id="prix_jour_centimes" name="prix_jour_centimes"
                       min="20000" max="80000" required
                       value="<?= (int) $vehicule['prix_jour_centimes'] ?>">
            </div>

            <div>
                <label for="kilometrage">Kilométrage</label>
                <input type="number" id="kilometrage" name="kilometrage" min="0" required
                       value="<?= (int) $vehicule['kilometrage'] ?>">
            </div>

            <button type="submit">Enregistrer</button>
            <a class="anuller" href="vehicules.php">Annuler</a>
        </form>
    </section>
</body>
</html>             