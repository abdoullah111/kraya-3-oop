 <link rel="stylesheet" href="style.css?v=5">
<?php
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if($id === false){
    exit('Identifiant client invalide.');
}

require_once __DIR__ . '/config/db.php';
try{
    $pdo = db();
    $stm = $pdo->prepare('SELECT * FROM clients WHERE id = :id');
    $stm->execute(['id' => $id]);
    $client = $stm->fetch(PDO::FETCH_ASSOC);
}catch(PDOException){
    http_response_code(500);
    exit('Impossible de charger le client.');
}
if($client === false){
    http_response_code(404);
    exit('client Introuvable');
}
 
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


    if($erreurs === []){
        try{
            $pdo = db();
            $stm = $pdo->prepare('UPDATE clients SET nom = :nom, prenom = :prenom, telephone = :telephone, email = :email, ville = :ville, 
            date_permis = :date_permis, source = :source, remarque = :remarque WHERE id = :id');
            $stm->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email === '' ? null : $email,
            'ville' => $ville === '' ? null : $ville,
            'date_permis' => $date_permis === '' ? null : $date_permis,
            'source' => $source === '' ? null : $source,
            'remarque' => $remarque === '' ? null : $remarque,
            'id' => $id,
        ]);
        header("location: clients.php");
        exit;
        }catch(PDOException){
            $erreurs[] = 'Impossible de modifier le client.';
        }
    }
}

?>

<section class="ajout-client">
    <h1>Modifier un client</h1>
     <?php if($erreurs !== []): ?>
        <ul class="errors">
            <?php foreach($erreurs AS $erreur): ?>
                <li><?= $erreur ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="modifier-client.php?id=<?= (int) $id ?>" method="post">
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" minlength="2" maxlength="40"
                   value="<?= htmlspecialchars($client['nom']) ?>" required>
        </div>

        <div>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" maxlength="50"
                   value="<?= htmlspecialchars($client['prenom']) ?>" required>
        </div>

        <div>
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone"
                   pattern="06[0-9]{8}" maxlength="10"
                   value="<?= htmlspecialchars($client['telephone']) ?>" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150"
                   value="<?= htmlspecialchars($client['email'] ?? '') ?>">
        </div>

        <div>
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" maxlength="50"
                   value="<?= htmlspecialchars($client['ville'] ?? '') ?>">
        </div>

        <div>
            <label for="date_permis">Date du permis</label>
            <input type="date" id="date_permis" name="date_permis"
                   value="<?= htmlspecialchars($client['date_permis'] ?? '') ?>">
        </div>

        <div>
            <label for="source">Source</label>
            <input type="text" id="source" name="source" maxlength="50"
                   value="<?= htmlspecialchars($client['source'] ?? '') ?>">
        </div>

        <div>
            <label for="remarque">Remarque</label>
            <textarea id="remarque" name="remarque" rows="3"><?= htmlspecialchars($client['remarque'] ?? '')?></textarea>
        </div>

        <button type="submit">Enregistrer</button>
    </form>
</section>