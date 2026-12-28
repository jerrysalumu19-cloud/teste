<?php
declare(strict_types=1);

$table = 'reservation';

function escapeJsString(string $value): string
{
    $escaped = str_replace(
        ['\\', "'", "\r", "\n", '</script>'],
        ['\\\\', "\\'", ' ', ' ', '<\\/script>'],
        $value
    );
    return "'" . $escaped . "'";
}

function respondScript(bool $success, string $message, ?string $ticketRef = null, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: text/html; charset=utf-8');

    $jsSuccess = $success ? 'true' : 'false';
    $jsRef     = $ticketRef !== null ? escapeJsString($ticketRef) : 'null';
    $jsMessage = escapeJsString($message);

    echo '<script>';
    echo 'window.reservationResponse = { success: ' . $jsSuccess . ', ticket_ref: ' . $jsRef . ', message: ' . $jsMessage . ' };';
    echo 'console.log(window.reservationResponse);';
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

$dossierRef    = trim((string)($data['dossier_ref'] ?? ''));
$clientName    = trim((string)($data['client_name'] ?? ''));
$clientPhone   = trim((string)($data['client_phone'] ?? ''));
$departureCity = trim((string)($data['departure_city'] ?? ''));
$arrivalCity   = trim((string)($data['arrival_city'] ?? ''));
$departureDate = trim((string)($data['departure_date'] ?? ''));
$departureTime = trim((string)($data['departure_time'] ?? ''));
$seatNumber    = trim((string)($data['seat_number'] ?? ''));
$gateNumber    = trim((string)($data['gate_number'] ?? ''));
$signatureData = trim((string)($data['signature_data'] ?? ''));

if (
    $clientName === '' ||
    $clientPhone === '' ||
    $departureCity === '' ||
    $arrivalCity === '' ||
    $departureDate === '' ||
    $departureTime === '' ||
    $seatNumber === '' ||
    $gateNumber === ''
) {
    respondScript(false, 'Veuillez remplir tous les champs obligatoires.', null, 422);
}

$uploadBaseDir = __DIR__ . '/uploads/confirmations';
if (!is_dir($uploadBaseDir)) {
    mkdir($uploadBaseDir, 0755, true);
}

$agencySignaturePath = null;
if ($signatureData !== '' && preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/i', $signatureData, $matches)) {
    $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
    $binary = base64_decode($matches[2], true);
    if ($binary !== false && strlen($binary) <= 2 * 1024 * 1024) {
        $sigName = 'sig_agent_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (file_put_contents($uploadBaseDir . '/' . $sigName, $binary) !== false) {
            $agencySignaturePath = 'uploads/confirmations/' . $sigName;
        }
    }
}

$documentPath = null;
$documentMime = null;
if (!empty($_FILES['client_document']) && $_FILES['client_document']['error'] === UPLOAD_ERR_OK) {
    $tmpPath = $_FILES['client_document']['tmp_name'];
    $size = (int)$_FILES['client_document']['size'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowedMimes = [
        'application/pdf' => 'pdf',
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
    ];
    if (isset($allowedMimes[$mime]) && $size > 0 && $size <= 10 * 1024 * 1024) {
        $ext = $allowedMimes[$mime];
        $docName = 'doc_client_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (move_uploaded_file($tmpPath, $uploadBaseDir . '/' . $docName)) {
            $documentPath = 'uploads/confirmations/' . $docName;
            $documentMime = $mime;
        }
    } else {
        respondScript(false, 'Format ou taille de document non autorisé.', null, 415);
    }
}

$ticketRef = 'CONF-' . random_int(100000, 999999);

try {
    /** @var PDO $pdo */
    $pdo = require_once __DIR__ . '/config.php';

    $sql = "INSERT INTO `{$table}` (
        ticket_ref,
        dossier_ref,
        client_name,
        client_phone,
        departure_city,
        arrival_city,
        departure_date,
        departure_time,
        seat_number,
        gate_number,
        document_path,
        document_mime,
        agency_signature_path,
        created_at
    ) VALUES (
        :ticket_ref,
        :dossier_ref,
        :client_name,
        :client_phone,
        :departure_city,
        :arrival_city,
        :departure_date,
        :departure_time,
        :seat_number,
        :gate_number,
        :document_path,
        :document_mime,
        :agency_signature_path,
        NOW()
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ticket_ref'            => $ticketRef,
        ':dossier_ref'           => $dossierRef !== '' ? $dossierRef : null,
        ':client_name'           => $clientName,
        ':client_phone'          => $clientPhone,
        ':departure_city'        => $departureCity,
        ':arrival_city'          => $arrivalCity,
        ':departure_date'        => $departureDate,
        ':departure_time'        => $departureTime,
        ':seat_number'           => $seatNumber,
        ':gate_number'           => $gateNumber,
        ':document_path'         => $documentPath,
        ':document_mime'         => $documentMime,
        ':agency_signature_path' => $agencySignaturePath,
    ]);

    respondScript(true, 'Confirmation de départ enregistrée avec succès.', $ticketRef, 200);
} catch (Throwable $e) {
    error_log('Erreur confirmation départ : ' . $e->getMessage());
    respondScript(false, 'Erreur serveur lors de l’enregistrement.', null, 500);
}