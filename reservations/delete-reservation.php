<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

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

    $stm = $pdo->prepare(
        'SELECT COUNT(*) FROM paiements WHERE reservation_id = :id'
    );
    $stm->execute(['id' => $id]);

    if ((int) $stm->fetchColumn() > 0) {
        http_response_code(409);
        exit('Suppression impossible : cette réservation a des paiements.');
    }

    $stm = $pdo->prepare('DELETE FROM reservations WHERE id = :id');
    $stm->execute(['id' => $id]);

    header('Location: reservation.php');
    exit;
} catch (PDOException) {
    http_response_code(500);
    exit('Impossible de supprimer la réservation.');
}