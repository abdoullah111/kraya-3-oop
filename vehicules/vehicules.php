<?php

require_once __DIR__ . '/../config/db.php';

try {
    $pdo = db();
    $stm = $pdo->prepare('SELECT * FROM vehicules ORDER BY marque, modele');
    $stm->execute();
    $vehicules = $stm->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException) {
    http_response_code(500);
    exit('Impossible de charger les véhicules.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css?v=8">
    <title>Véhicules | Kraya</title>
</head>
<body>
    <header>
        <a class="logo" href="../clients/clients.php">KRAYA</a>

        <nav class="navigations">
            <a href="/kraya-php/clients/clients.php">Clients</a>
            <a href="/kraya-php/vehicules/vehicules.php" class="active">Véhicules</a>
            <a href="/kraya-php/reservations/reservation.php">Réservations</a>
            <a href="/kraya-php/paiements/paiements.php">Paiements</a>
            <a href="/kraya-php/entretiens/entretiens.php">Entretiens</a>
        </nav>
    </header>

    <main>
        <h1>Véhicules</h1>

        <div class="actions-clients">
            <a class="btn-ajouter" href="ajouter-vehicule.php">+ Ajouter un véhicule</a>
        </div>

        <div class="clients-table-wrap">
            <table class="clients-table">
                <thead>
                    <tr>
                        <th>Immatriculation</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                        <th>Année</th>
                        <th>Carburant</th>
                        <th>Couleur</th>
                        <th>Prix / jour (DH)</th>
                        <th>Kilométrage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicules as $vehicule): ?>
                        <tr>
                            <td><?= $vehicule['immatriculation'] ?></td>
                            <td><?= $vehicule['marque'] ?></td>
                            <td><?= $vehicule['modele'] ?></td>
                            <td><?= (int) $vehicule['annee'] ?></td>
                            <td><?= $vehicule['carburant'] ?></td>
                            <td><?= $vehicule['couleur'] ?></td>
                            <td><?= number_format($vehicule['prix_jour_centimes'] / 100, 2, ',', ' ') ?></td>
                            <td><?= (int) $vehicule['kilometrage'] ?> km</td>
                            <td>
                                <div class="actions">
                                    <a class="mod" href="modifier-vehicule.php?id=<?= (int) $vehicule['id'] ?>">Edit</a>
                                    <a class="sup" href="delete-vehicule.php?id=<?= (int) $vehicule['id'] ?>">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if ($vehicules === []): ?>
                        <tr><td colspan="9">Aucun véhicule enregistré.</td></tr>
                    <?php endif; ?> 
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>