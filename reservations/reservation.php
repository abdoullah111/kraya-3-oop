<?php

try {
    require_once __DIR__ . '/../config/db.php';

    $pdo = db();
    $stm = $pdo->prepare(
        'SELECT r.id, r.date_debut, r.date_fin, r.statut,
                r.caution_centimes,
                DATEDIFF(r.date_fin, r.date_debut) * r.prix_jour_centimes AS total_centimes,
                c.nom, c.prenom, v.modele, v.immatriculation
         FROM reservations AS r
         JOIN clients AS c ON c.id = r.client_id
         JOIN vehicules AS v ON v.id = r.vehicule_id
         ORDER BY r.date_debut DESC, r.id DESC'
    );

    $stm->execute();
    $reservations = $stm->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException) {
    http_response_code(500);
    exit('Impossible de charger les réservations.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css?v=8">
    <title>Réservations | Kraya</title>
</head>
<body>
    <header>
        <a class="logo" href="../clients/clients.php">KRAYA</a>

        <nav class="navigations">
            <a href="/kraya-php/clients/clients.php">Clients</a>
            <a href="/kraya-php/vehicules/vehicules.php">Véhicules</a>
            <a href="/kraya-php/reservations/reservation.php"  class="active">Réservations</a>
            <a href="/kraya-php/paiements/paiements.php">Paiements</a>
            <a href="/kraya-php/entretiens/entretiens.php">Entretiens</a>
        </nav>
    </header>

    <main>
        <h1>Réservations</h1>

        <div class="actions-clients">
            <a href="ajouter-reservation.php" class="btn-ajouter">
                + Ajouter une réservation
            </a>
        </div>

        <div class="clients-table-wrap">
            <table class="clients-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Immatriculation</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Total (DH)</th>
                        <th>Caution (DH)</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= htmlspecialchars($reservation['nom'] . ' ' . $reservation['prenom']) ?></td>
                            <td><?= htmlspecialchars($reservation['modele'] ?? '') ?></td>
                            <td><?= htmlspecialchars($reservation['immatriculation']) ?></td>
                            <td><?= htmlspecialchars($reservation['date_debut']) ?></td>
                            <td><?= htmlspecialchars($reservation['date_fin']) ?></td>
                            <td><?= number_format($reservation['total_centimes'] / 100, 2, ',', ' ') ?></td>
                            <td><?= number_format($reservation['caution_centimes'] / 100, 2, ',', ' ') ?></td>
                            <td><?= htmlspecialchars($reservation['statut']) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="mod" href="modifier.reservation.php?id=<?= (int) $reservation['id'] ?>">Edit</a>
                                    <a class="sup" href="delete-reservation.php?id=<?= (int) $reservation['id'] ?>">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if ($reservations === []): ?>
                        <tr><td colspan="9">Aucune réservation enregistrée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>