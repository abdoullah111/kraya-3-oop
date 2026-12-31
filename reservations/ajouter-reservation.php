<?php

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

    if ($date_debut === '' || $date_fin === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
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
        require_once __DIR__ . '/../config/db.php';

        try {
            $pdo = db();
            $stm = $pdo->prepare(
                'INSERT INTO reservations
                 (client_id, vehicule_id, date_debut, date_fin,
                  prix_jour_centimes, caution_centimes, statut)
                 VALUES
                 (:client_id, :vehicule_id, :date_debut, :date_fin,
                  :prix_jour_centimes, :caution_centimes, :statut)'
            );

            $stm->execute([
                'client_id' => $client_id,
                'vehicule_id' => $vehicule_id,
                'date_debut' => $date_debut,
                'date_fin' => $date_fin,
                'prix_jour_centimes' => $prix_jour_centimes,
                'caution_centimes' => $caution_centimes,
                'statut' => $statut,
            ]);

            header('Location: reservation.php', true, 303);
            exit;
        } catch (PDOException) {
            $erreurs[] = 'Impossible d’ajouter la réservation.';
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
    <title>Ajouter une réservation | Kraya</title>
</head>
<body>
    <header>
        <a class="logo" href="../clients/clients.php">KRAYA</a>

        <nav class="navigations">
            <a href="/kraya-php/clients/clients.php">Clients</a>
            <a href="/kraya-php/vehicules/vehicules.php">Véhicules</a>
            <a href="/kraya-php/reservations/reservation.php">Réservations</a>
            <a href="/kraya-php/paiements/paiements.php">Paiements</a>
            <a href="/kraya-php/entretiens/entretiens.php">Entretiens</a>
        </nav>
    </header>
    <section class="ajout-client">
        <h1>Ajouter une réservation</h1>

        <?php if ($erreurs !== []): ?>
            <ul class="erreurs">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="ajouter-reservation.php" method="post" novalidate>
            <div>
                <label for="client_id">ID du client</label>
                <input type="number" id="client_id" name="client_id" min="1" required>
            </div>

            <div>
                <label for="vehicule_id">ID du véhicule</label>
                <input type="number" id="vehicule_id" name="vehicule_id" min="1" required>
            </div>

            <div>
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut" required>
            </div>

            <div>
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin" required>
            </div>

            <div>
                <label for="prix_jour_centimes">Prix par jour (centimes)</label>
                <input type="number" id="prix_jour_centimes" name="prix_jour_centimes"
                       min="20000" max="80000" required>
            </div>

            <div>
                <label for="caution_centimes">Caution (centimes)</label>
                <input type="number" id="caution_centimes" name="caution_centimes"
                       min="0" max="500000" required>
            </div>

            <div>
                <label for="statut">Statut</label>
                <input type="text" id="statut" name="statut" placeholder="en_attente" required>
            </div>

            <button type="submit">Ajouter</button>
            <a class="anuller" href="reservation.php">Annuler</a>
        </form>
    </section>
</body>
</html>