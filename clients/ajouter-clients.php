<?php
$erreurs = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');
    $source = trim($_POST['source'] ?? '');
    $remarque = trim($_POST['remarque'] ?? '');

    if(mb_strlen($nom) < 2 || mb_strlen($nom) > 40){
        $erreurs[] = 'Le nom doit contenir entre 2 et 40 caractères.';
    }
    if(empty($prenom) || mb_strlen($prenom) > 50){
        $erreurs[] = 'Le prénom est obligatoire et limité à 50 caractères.';
    }
    if(!filter_var($telephone, FILTER_VALIDATE_REGEXP,[
        'options' => ['regexp' => '/\A06[0-9]{8}\z/']   
    ])){
        $erreurs[] = 'Le téléphone doit commencer par 06 et contenir 10 chiffres.';
    }
    if(!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) === false){
        $erreurs[] = 'Saisissez une adresse email valide.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Kraya</title>
</head>
<body>
    <header>
        <div>
            <p class="logo" href="clients.php">KRAYA</p>
        </div>
        <div class="navigations">
            <a href="clients.php">clients</a>
            <a href="vehicules.php">Vehicules</a>
            <a href="reservations.php">Reservations</a>
            <a href="paiments.php">Paiments</a>
            <a href="entretiens.php">Entretiens</a>
        </div>
    </header>
<body>

<section class="ajout-client">
    <h1>Ajouter un client</h1>
    <?php if($erreurs !== []): ?>
          <ul class="errors">
            <?php foreach($erreurs as $erreur): ?>
                <li><?= $erreur?></li>
            <?php endforeach; ?>
          </ul>         
          <?php endif; ?>

    <form action="ajouter-clients.php" method="post" novalidate>
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" minlength="2" maxlength="40" required>
        </div>

        <div>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" maxlength="50" required>
        </div>

        <div>
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone"
                   pattern="06[0-9]{8}" maxlength="10" placeholder="06XXXXXXXX" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150">
        </div>

        <div>
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" maxlength="50">
        </div>

        <div>
            <label for="date_permis">Date du permis</label>
            <input type="date" id="date_permis" name="date_permis">
        </div>

        <div>
            <label for="source">Source</label>
            <input type="text" id="source" name="source" maxlength="50">
        </div>

        <div>
            <label for="remarque">Remarque</label>
            <textarea id="remarque" name="remarque" rows="3"></textarea>
        </div>

        <button type="submit">Ajouter</button>
    </form>
    <?php if(empty($erreurs)){
        try{
           require_once __DIR__ . '/../config/db.php';
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $ville = trim($_POST['ville'] ?? '');
        $date_permis = trim($_POST['date_permis'] ?? '');
        $source = trim($_POST['source'] ?? '');
        $remarque = trim($_POST['remarque'] ?? '');

        $pdo = db();
        $sql = 'INSERT into clients (nom, prenom, telephone, email, ville, date_permis, source, remarque)
        VALUES(:nom, :prenom, :telephone, :email, :ville, :date_permis, :source, :remarque)';
        $stm = $pdo->prepare($sql);
        $stm->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email === '' ? null : $email,
            'ville' => $ville === '' ? null : $ville,
            'date_permis' => $date_permis === '' ? null : $date_permis,
            'source' => $source === '' ? null : $source, 
            'remarque' => $remarque === '' ? null : $remarque,
            
        ]);
        echo "client add correctly";
        header ("location: clients.php");
        exit;      
        }catch(PDOException){
            $erreurs[] = 'Impossible d’ajouter le client.';
        }
    }
    ?>  

</body>
</html> 