<?php
    try{
        require_once __DIR__ . '/../config/db.php';
        $pdo = db();
        $stm = $pdo->prepare('SELECT * FROM clients ORDER BY nom');
        $stm->execute();
        $clients = $stm->fetchALL(PDO::FETCH_ASSOC);
    }catch(PDOException){
        http_response_code(500);
        exit('Connexion à la base impossible.');
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <link rel="stylesheet" href="../style.css?v=9">
    <title>Kraya</title>
</head>
<body>
    <header>
        <div>
            <p class="logo" href="clients.php">KRAYA</p>
        </div>
        <div class="navigations">
            <a href="/kraya-php/clients/clients.php" class="active">Clients</a>
            <a href="/kraya-php/vehicules/vehicules.php">Véhicules</a>
            <a href="/kraya-php/reservations/reservation.php">Réservations</a>
            <a href="/kraya-php/paiements/paiements.php">Paiements</a>
            <a href="/kraya-php/entretiens/entretiens.php">Entretiens</a>
        </div>
    </header>

    <main>
    <h1>Clients</h1>
    <div class="actions-clients">
        <form action="clients.php" method="get">
            <label for="recherche">Nom du client</label>
            <input type="search" id="recherche" name="recherche" placeholder="Ex. Amrani">
            <button type="submit">Rechercher</button>
        </form>

        <a href="ajouter-clients.php" class="btn-ajouter">+ Ajouter un client</a>
    </div>
    <div class="clients-table-wrap">
    <table class="clients-table">
        <thead>
            <th>Nom</th>
            <th>prenom</th>
            <th>telephone</th>
            <th>email</th>
            <th>ville</th>
            <th>date_permis</th>
            <th>source</th>
            <th>remarque</th>
            <th>action</th>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                  <td><?= htmlspecialchars($client['nom']) ?></td>
                  <td><?= htmlspecialchars($client['prenom']) ?></td>
                  <td><?= htmlspecialchars($client['telephone']) ?></td>
                  <td><?= htmlspecialchars($client['email']) ?></td>
                  <td><?= htmlspecialchars($client['ville']) ?></td>
                  <td><?= htmlspecialchars($client['date_permis']) ?></td>
                  <td><?= htmlspecialchars($client['source']) ?></td>
                  <td><?= htmlspecialchars($client['remarque']) ?></td>
                  <td>          
                    <div class="actions">
                       <a class="mod" href="modifier-client.php?id=<?= (int)$client['id']?>">Edit</a>
                       <a class="sup" href="delete-client.php?id=<?= (int)$client['id']?>">Delete</a>
                    </div>
                  </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>           
</section>
</main>
</body>
</html> 
 