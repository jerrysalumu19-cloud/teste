<?php
declare(strict_types=1);

$table = 'tiket';

function escapeJsString(string $value): string
{
    $escaped = str_replace(
        ['\\', "'", "\r", "\n", '</script>'],
        ['\\\\', "\\'", ' ', ' ', '<\\/script>'],
        $value
    );
    return "'" . $escaped . "'";
}

function respondScript(bool $success, string $message, ?string $refTicket = null, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: text/html; charset=utf-8');

    $jsSuccess = $success ? 'true' : 'false';
    $jsRef     = $refTicket !== null ? escapeJsString($refTicket) : 'null';
    $jsMessage = escapeJsString($message);

    echo '<script>';
    echo 'window.ticketResponse = { success: ' . $jsSuccess . ', ref_ticket: ' . $jsRef . ', message: ' . $jsMessage . ' };';
    echo 'console.log(window.ticketResponse);';
    echo 'alert(' . $jsMessage . ');';
    echo '</script>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondScript(false, 'Méthode non autorisée.', null, 405);
}

$data = $_POST;
if (empty($data)) {
    $rawInput = file_get_contents('php://input');
    if (is_string($rawInput) && $rawInput !== '') {
        parse_str($rawInput, $parsed);
        if (is_array($parsed)) {
            $data = $parsed;
        }
    }
}

$nom                 = trim((string)($data['nom'] ?? ''));
$postnom             = trim((string)($data['postnom'] ?? ''));
$prenom              = trim((string)($data['prenom'] ?? ''));
$email               = filter_var(trim((string)($data['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$villeDepart         = trim((string)($data['villeDepart'] ?? ''));
$villeArrivee        = trim((string)($data['villeArrivee'] ?? ''));
$ticketType          = trim((string)($data['ticketType'] ?? ''));
$selectedOperator    = trim((string)($data['selectedOperator'] ?? ''));
$selectedOperatorNum = trim((string)($data['selectedOperatorNum'] ?? ''));
$idTransaction       = trim((string)($data['idTransaction'] ?? ''));
$signatureData       = trim((string)($data['signatureData'] ?? ''));

if (
    $nom === '' ||
    $postnom === '' ||
    $prenom === '' ||
    !$email ||
    $villeDepart === '' ||
    $villeArrivee === '' ||
    $ticketType === '' ||
    $selectedOperator === '' ||
    $idTransaction === ''
) {
    respondScript(false, 'Veuillez remplir tous les champs obligatoires.', null, 422);
}

if ($villeDepart === $villeArrivee) {
    respondScript(false, 'La ville de départ et la ville d’arrivée doivent être différentes.', null, 422);
}

$signaturePath = null;
if ($signatureData !== '' && preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/i', $signatureData, $matches)) {
    $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
    $binary = base64_decode($matches[2], true);

    if ($binary !== false && strlen($binary) <= 2 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/uploads/signatures_tickets';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = 'sig_tck_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (file_put_contents($uploadDir . '/' . $filename, $binary) !== false) {
            $signaturePath = 'uploads/signatures_tickets/' . $filename;
        }
    }
}

$refTicket = 'TCK-' . random_int(100000, 999999);

try {
    /** @var PDO $pdo */
    $pdo = require_once __DIR__ . '/config.php';

    $sql = "INSERT INTO `{$table}` (
        ref_ticket,
        nom,
        postnom,
        prenom,
        email,
        ville_depart,
        ville_arrivee,
        ticket_type,
        operateur,
        numero_operateur,
        id_transaction,
        statut_paiement,
        signature_path,
        created_at
    ) VALUES (
        :ref_ticket,
        :nom,
        :postnom,
        :prenom,
        :email,
        :ville_depart,
        :ville_arrivee,
        :ticket_type,
        :operateur,
        :numero_operateur,
        :id_transaction,
        :statut_paiement,
        :signature_path,
        NOW()
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ref_ticket'       => $refTicket,
        ':nom'              => $nom,
        ':postnom'          => $postnom,
        ':prenom'           => $prenom,
        ':email'            => $email,
        ':ville_depart'     => $villeDepart,
        ':ville_arrivee'    => $villeArrivee,
        ':ticket_type'      => $ticketType,
        ':operateur'        => $selectedOperator,
        ':numero_operateur' => $selectedOperatorNum !== '' ? $selectedOperatorNum : null,
        ':id_transaction'   => $idTransaction,
        ':statut_paiement'  => 'EN_COURS_VALIDATION',
        ':signature_path'   => $signaturePath,
    ]);

    respondScript(true, 'Réservation enregistrée avec succès.', $refTicket, 200);
} catch (Throwable $e) {
    error_log('Erreur ticket : ' . $e->getMessage());
    respondScript(false, 'Erreur serveur lors de l’enregistrement.', null, 500);
}