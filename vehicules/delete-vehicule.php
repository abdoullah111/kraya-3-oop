<?php
$id = filter_var($_GET['id']  ?? '', FILTER_VALIDATE_INT,[
    'options' => ['min_range' => 1],
]);

if($id === false){
    exit('Identifiant client invalide.');
}

require_once __DIR__ . '/../config/db.php';
try{
    $pdo = db();
    $stm = $pdo->prepare('SELECT COUNT(*) FROM reservations WHERE id = :id');
    $stm->execute(['id' => $id]);
    if($stm->fetchColumn() > 0){
        http_response_code(409);
        exit('Suppression impossible : ce client a des réservations.');
    }

    $stm = $pdo->prepare('DELETE FROM vehicules  WHERE id = :id');
    $stm->execute(['id' => $id]);
    header('location: vehicules.php');
    exit;
}catch(PDOException){
    http_response_code(500);
    exit('Impossible de supprimer le client.');
}
