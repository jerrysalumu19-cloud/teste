<?php
$host = 'localhost';
$dbname = 'shaerka';
$username = 'root';
$password = '';

header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo = new PDO("mysql:host=$host;dbname=shaerka;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur de connexion BDD.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Méthode non autorisée.';
    exit;
}

$nom = trim((string)($_POST['nom'] ?? ''));
$postnom = trim((string)($_POST['postnom'] ?? ''));
$prenom = trim((string)($_POST['prenom'] ?? ''));
$email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$telephone = trim((string)($_POST['telephone'] ?? ''));
$price = filter_var($_POST['ticket_type'] ?? '', FILTER_VALIDATE_FLOAT);
$momo_operator = trim((string)($_POST['momo_operator'] ?? ''));
$transaction_id = trim((string)($_POST['transaction_id'] ?? ''));
$ref_ticket = trim((string)($_POST['reference_ticket'] ?? ''));
$signature = trim((string)($_POST['signature_data'] ?? ''));

$ticket_types = [
    100 => 'VIP',
    50  => 'Standard',
    25  => 'Économique'
];

$price_int = ($price !== false) ? (int)$price : 0;

if (
    $nom === '' ||
    $postnom === '' ||
    $prenom === '' ||
    !$email ||
    $telephone === '' ||
    !isset($ticket_types[$price_int]) ||
    $momo_operator === '' ||
    $transaction_id === '' ||
    $ref_ticket === '' ||
    $signature === ''
) {
    http_response_code(400);
    echo 'Veuillez remplir tous les champs correctement.';
    exit;
}

$ticket_label = $ticket_types[$price_int];

try {
    $stmt = $pdo->prepare(
        "INSERT INTO reservations (ref_ticket, nom, postnom, prenom, email, telephone, ticket_type, prix, momo_operator, transaction_id, signature)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $ref_ticket,
        $nom,
        $postnom,
        $prenom,
        $email,
        $telephone,
        $ticket_label,
        $price_int,
        $momo_operator,
        $transaction_id,
        $signature
    ]);

    echo 'Réservation enregistrée avec succès !';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur lors de l\'enregistrement de la réservation.';
}