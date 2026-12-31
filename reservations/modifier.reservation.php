<?php

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false) {
    http_response_code(400);
    exit('Identifiant réservation invalide.');
}

require_once __DIR__ . '/../config/db.php';

try {
    $pdo = db();
    $stm = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stm->execute(['id' => $id]);
    $reservation = $stm->fetch(PDO::FETCH_ASSOC);
} catch (PDOException) {
    http_response_code(500);
    exit('Impossible de charger la réservation.');
}

if ($reservation === false) {
    http_response_code(404);
    exit('Réservation introuvable.');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = trim($_POST['client_id'] ?? '');
    $vehicule_id = trim($_POST['vehicule_id'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $caution_centimes = trim($_POST['caution_centimes'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    if (filter_var($client_id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]) === false) {
        $erreurs[] = 'Saisissez un identifiant client valide.';
    }

    if (filter_var($vehicule_id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]) === false) {
        $erreurs[] = 'Saisissez un identifiant véhicule valide.';
    }

    if (!filter_var($date_debut, FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/'],
    ]) || !filter_var($date_fin, FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/'],
    ])) {
        $erreurs[] = 'Saisissez les deux dates au format AAAA-MM-JJ.';
    } else {
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $date_debut);
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $date_fin);

        if ($debut === false || $debut->format('Y-m-d') !== $date_debut ||
            $fin === false || $fin->format('Y-m-d') !== $date_fin) {
            $erreurs[] = 'Saisissez deux dates valides.';
        } elseif ($fin <= $debut) {
            $erreurs[] = 'La date de fin doit être postérieure à la date de début.';
        }
    }

    if (filter_var($prix_jour_centimes, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 20000, 'max_range' => 80000],
    ]) === false) {
        $erreurs[] = 'Le prix doit être compris entre 20000 et 80000 centimes.';
    }

    if (filter_var($caution_centimes, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 500000],
    ]) === false) {
        $erreurs[] = 'La caution doit être comprise entre 0 et 500000 centimes.';
    }

    if ($statut !== 'en_attente' && $statut !== 'confirmee' &&
        $statut !== 'en_cours' && $statut !== 'terminee' &&
        $statut !== 'annulee') {
        $erreurs[] = 'Saisissez un statut valide.';
    }

    if ($erreurs === []) {
        try {
            $stm = $pdo->prepare(
                'UPDATE reservations
                 SET client_id = :client_id,
                     vehicule_id = :vehicule_id,
                     date_debut = :date_debut,
                     date_fin = :date_fin,
                     prix_jour_centimes = :prix_jour_centimes,
                     caution_centimes = :caution_centimes,
                     statut = :statut
                 WHERE id = :id'
            );

            $stm->execute([
                'client_id' => $client_id,
                'vehicule_id' => $vehicule_id,
                'date_debut' => $date_debut,
                'date_fin' => $date_fin,
                'prix_jour_centimes' => $prix_jour_centimes,
                'caution_centimes' => $caution_centimes,
                'statut' => $statut,
                'id' => $id,
            ]);

            header('Location: reservation.php', true, 303);
            exit;
        } catch (PDOException) {
            $erreurs[] = 'Impossible de modifier la réservation.';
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
    <title>Modifier une réservation | Kraya</title>
</head>
<body>
    <section class="ajout-client">
        <h1>Modifier une réservation</h1>

        <?php if ($erreurs !== []): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="modifier.reservation.php?id=<?= (int) $id ?>" method="post" novalidate>
            <div>
                <label for="client_id">ID du client</label>
                <input type="number" id="client_id" name="client_id" min="1"
                       value="<?= (int) $reservation['client_id'] ?>" required>
            </div>

            <div>
                <label for="vehicule_id">ID du véhicule</label>
                <input type="number" id="vehicule_id" name="vehicule_id" min="1"
                       value="<?= (int) $reservation['vehicule_id'] ?>" required>
            </div>

            <div>
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut"
                       value="<?= htmlspecialchars($reservation['date_debut']) ?>" required>
            </div>

            <div>
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin"
                       value="<?= htmlspecialchars($reservation['date_fin']) ?>" required>
            </div>

            <div>
                <label for="prix_jour_centimes">Prix par jour (centimes)</label>
                <input type="number" id="prix_jour_centimes" name="prix_jour_centimes"
                       min="20000" max="80000"
                       value="<?= (int) $reservation['prix_jour_centimes'] ?>" required>
            </div>

            <div>
                <label for="caution_centimes">Caution (centimes)</label>
                <input type="number" id="caution_centimes" name="caution_centimes"
                       min="0" max="500000"
                       value="<?= (int) $reservation['caution_centimes'] ?>" required>
            </div>

            <div>
                <label for="statut">Statut</label>
                <input type="text" id="statut" name="statut"
                       value="<?= htmlspecialchars($reservation['statut']) ?>" required>
            </div>

            <button type="submit">Enregistrer</button>
            <a class="anuller" href="reservation.php">Annuler</a>
        </form>
    </section>
</body>
</html>