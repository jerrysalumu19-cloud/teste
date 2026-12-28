<?php
$dbHost = 'localhost';
$dbName = 'shaerka';
$table  = 'acceuil';
$dbUser = 'root';
$dbPass = '';

function respondScript(bool $success, string $message, ?string $reference = null, int $statusCode = 200): void
{
    http_response_code($statusCode);

    $jsSuccess = $success ? 'true' : 'false';
    $jsRef = $reference !== null
        ? "'" . addslashes($reference) . "'"
        : 'null';
    $jsMessage = "'" . addslashes(str_replace(["\r", "\n"], [' ', ' '], $message)) . "'";

    echo '<script>';
    echo 'window.contractSuccess = ' . $jsSuccess . ';';
    echo 'window.contractReference = ' . $jsRef . ';';
    echo 'window.contractMessage = ' . $jsMessage . ';';
    echo 'console.log({ success: ' . $jsSuccess . ', reference: ' . $jsRef . ', message: ' . $jsMessage . ' });';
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

$nomRaisonSociale = trim((string)($data['nom_raison_sociale'] ?? ''));
$typeClient       = trim((string)($data['type_client'] ?? ''));
$email            = filter_var(trim((string)($data['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$telephone        = trim((string)($data['telephone'] ?? ''));
$typeContrat      = trim((string)($data['type_contrat'] ?? ''));
$nombrePassagers  = isset($data['nombre_passagers']) && $data['nombre_passagers'] !== ''
    ? (int)$data['nombre_passagers']
    : null;
$villeDepart      = trim((string)($data['ville_depart'] ?? ''));
$villeDestination = trim((string)($data['ville_destination'] ?? ''));
$dateDebut        = trim((string)($data['date_debut'] ?? ''));
$dateFin          = !empty($data['date_fin']) ? trim((string)$data['date_fin']) : null;
$exigences        = trim((string)($data['exigences'] ?? ''));
$signatureData    = trim((string)($data['signatureData'] ?? ''));
$acceptTerms      = !empty($data['accept_terms']);

if (
    $nomRaisonSociale === '' ||
    $typeClient === '' ||
    !$email ||
    $telephone === '' ||
    $typeContrat === '' ||
    $villeDepart === '' ||
    $villeDestination === '' ||
    $dateDebut === '' ||
    !$acceptTerms
) {
    respondScript(false, 'Veuillez remplir tous les champs obligatoires.', null, 422);
}

$signaturePath = null;
if ($signatureData !== '' && preg_match('/^data:image\/(png|jpeg|jpg);base64,(.+)$/i', $signatureData, $matches)) {
    $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
    $binary = base64_decode($matches[2], true);

    if ($binary !== false && strlen($binary) <= 2 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/uploads/signatures';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = 'sig_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $fullPath = $uploadDir . '/' . $filename;
        if (file_put_contents($fullPath, $binary) !== false) {
            $signaturePath = 'uploads/signatures/' . $filename;
        }
    }
}

$refContrat = 'CTR-' . random_int(100000, 999999);

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $sql = "INSERT INTO `{$table}` (
        reference,
        nom_raison_sociale,
        type_client,
        email,
        telephone,
        type_contrat,
        nombre_passagers,
        ville_depart,
        ville_destination,
        date_debut,
        date_fin,
        exigences,
        signature_path,
        created_at
    ) VALUES (
        :reference,
        :nom_raison_sociale,
        :type_client,
        :email,
        :telephone,
        :type_contrat,
        :nombre_passagers,
        :ville_depart,
        :ville_destination,
        :date_debut,
        :date_fin,
        :exigences,
        :signature_path,
        NOW()
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':reference'          => $refContrat,
        ':nom_raison_sociale' => $nomRaisonSociale,
        ':type_client'        => $typeClient,
        ':email'              => $email,
        ':telephone'          => $telephone,
        ':type_contrat'       => $typeContrat,
        ':nombre_passagers'   => $nombrePassagers,
        ':ville_depart'       => $villeDepart,
        ':ville_destination'  => $villeDestination,
        ':date_debut'         => $dateDebut,
        ':date_fin'           => $dateFin,
        ':exigences'          => $exigences !== '' ? $exigences : null,
        ':signature_path'     => $signaturePath,
    ]);

    respondScript(true, 'Contrat enregistré avec succès.', $refContrat, 200);
} catch (Throwable $e) {
    error_log('Erreur réservation : ' . $e->getMessage());
    respondScript(false, 'Erreur serveur lors de l’enregistrement.', null, 500);
}
