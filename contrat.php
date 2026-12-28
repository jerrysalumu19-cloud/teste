<?php
declare(strict_types=1);

$table = 'contrat';

function escapeJsString(string $value): string
{
    $escaped = str_replace(
        ['\\', "'", "\r", "\n", '</script>'],
        ['\\\\', "\\'", ' ', ' ', '<\\/script>'],
        $value
    );
    return "'" . $escaped . "'";
}
function respondScript(bool $success, string $message, ?string $reference = null, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: text/html; charset=utf-8');
    $jsSuccess = $success ? 'true' : 'false';
    $jsRef     = $reference !== null ? escapeJsString($reference) : 'null';
    $jsMessage = escapeJsString($message);

    echo '<script>';
    echo 'window.contractResponse = { success: ' . $jsSuccess . ', reference: ' . $jsRef . ', message: ' . $jsMessage . ' };';
    echo 'console.log(window.contractResponse);';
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
$nombrePassagers  = (isset($data['nombre_passagers']) && $data['nombre_passagers'] !== '')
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
        $uploadDir = __DIR__ . '/uploads/signatures_contrats';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = 'sig_ctr_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (file_put_contents($uploadDir . '/' . $filename, $binary) !== false) {
            $signaturePath = 'uploads/signatures_contrats/' . $filename;
        }
    }
}

$refContrat = trim((string)($data['reference_contrat'] ?? ''));
if ($refContrat === '') {
    $refContrat = 'CTR-' . random_int(100000, 999999);
}

try {
    /** @var PDO $pdo */
    $pdo = require_once __DIR__ . '/config.php';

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
        accept_terms,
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
        :accept_terms,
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
        ':accept_terms'       => 1,
    ]);

    respondScript(true, 'Contrat enregistré avec succès.', $refContrat, 200);
} catch (Throwable $e) {
    error_log('Erreur enregistrement contrat : ' . $e->getMessage());
    respondScript(false, 'Erreur serveur lors de l’enregistrement du contrat.', null, 500);
}