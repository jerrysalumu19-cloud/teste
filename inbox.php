<?php
declare(strict_types=1);

  @var PDO $pdo
$pdo = require_once __DIR__ . '/config.php';

$items = [];

$stmtTickets = $pdo->query("
    SELECT
        ref_ticket AS ref,
        CONCAT(nom, ' ', postnom, ' ', prenom) AS client,
        email,
        '' AS tel,
        ticket_type AS detail,
        ville_depart AS dep,
        ville_arrivee AS arr,
        id_transaction AS extra,
        '' AS passagers,
        '' AS date_debut,
        'Réservation' AS type,
        created_at
    FROM tiket
    ORDER BY created_at DESC
    LIMIT 20
");
foreach ($stmtTickets->fetchAll() as $row) {
    $items[] = $row;
}

$stmtContrats = $pdo->query("
    SELECT
        reference AS ref,
        nom_raison_sociale AS client,
        email,
        telephone AS tel,
        type_contrat AS detail,
        ville_depart AS dep,
        ville_destination AS arr,
        'Doc Client : Requis' AS extra,
        COALESCE(CAST(nombre_passagers AS CHAR), '') AS passagers,
        COALESCE(CAST(date_debut AS CHAR), '') AS date_debut,
        CASE
            WHEN LOWER(type_client) LIKE '%entreprise%'
              OR LOWER(type_client) LIKE '%soci%'
              OR LOWER(type_client) LIKE '%sarl%'
              OR LOWER(type_contrat) LIKE '%entreprise%'
              OR LOWER(type_contrat) LIKE '%abonnement%'
            THEN 'Entreprise'
            ELSE 'Contrat'
        END AS type,
        created_at
    FROM reservation
    ORDER BY created_at DESC
    LIMIT 20
");
foreach ($stmtContrats->fetchAll() as $row) {
    $items[] = $row;
}

usort($items, fn(array $a, array $b): int => strcmp((string)$b['created_at'], (string)$a['created_at']));

header('Content-Type: text/html; charset=utf-8');

function escJsAttr(string $value): string
{
    $escaped = str_replace(
        ['\\', "'", '"', "\r", "\n"],
        ['\\\\', "\\'", '&quot;', ' ', ' '],
        $value
    );
    return htmlspecialchars($escaped, ENT_QUOTES, 'UTF-8');
}

foreach ($items as $index => $item) {
    $rawRef       = (string)($item['ref'] ?? '');
    $rawClient    = (string)($item['client'] ?? '');
    $rawEmail     = (string)($item['email'] ?? '');
    $rawTel       = (string)($item['tel'] ?? '');
    $rawDetail    = (string)($item['detail'] ?? '');
    $rawDep       = (string)($item['dep'] ?? '');
    $rawArr       = (string)($item['arr'] ?? '');
    $rawExtra     = (string)($item['extra'] ?? '');
    $rawPassagers = (string)($item['passagers'] ?? '');
    $rawDateDebut = (string)($item['date_debut'] ?? '');
    $type         = (string)($item['type'] ?? 'Réservation');

    $ref    = htmlspecialchars($rawRef, ENT_QUOTES, 'UTF-8');
    $client = htmlspecialchars($rawClient, ENT_QUOTES, 'UTF-8');
    $detail = htmlspecialchars($rawDetail, ENT_QUOTES, 'UTF-8');
    $dep    = htmlspecialchars($rawDep, ENT_QUOTES, 'UTF-8');
    $arr    = htmlspecialchars($rawArr, ENT_QUOTES, 'UTF-8');
    $extra  = htmlspecialchars($rawExtra, ENT_QUOTES, 'UTF-8');

    $badgeClass = match ($type) {
        'Entreprise' => 'badge-entreprise',
        'Contrat'    => 'badge-contrat',
        default      => 'badge-reservation',
    };

    $activeClass = ($index === 0) ? ' active' : '';

    if ($type === 'Entreprise') {
        $paxInfo  = $rawPassagers !== '' ? ' | ' . htmlspecialchars($rawPassagers, ENT_QUOTES, 'UTF-8') . ' pax' : '';
        $dateInfo = $rawDateDebut !== '' ? ' | Début: ' . htmlspecialchars($rawDateDebut, ENT_QUOTES, 'UTF-8') : '';
        $subText  = "Entreprise : {$detail} ({$dep} ➔ {$arr}){$paxInfo}{$dateInfo}";
        $refLine  = "Ref: {$ref} | {$extra}";
    } elseif ($type === 'Contrat') {
        $subText = "Location / Contrat de Transport ({$dep} ➔ {$arr})";
        $refLine = "Ref: {$ref} | {$extra}";
    } else {
        $subText = "Trajet: {$dep} ➔ {$arr}";
        $refLine = "Ref: {$ref} | TX: {$extra}";
    }

    $jsRef    = escJsAttr($rawRef);
    $jsClient = escJsAttr($rawClient);
    $jsEmail  = escJsAttr($rawEmail);
    $jsTel    = escJsAttr($rawTel);
    $jsDetail = escJsAttr($rawDetail);
    $jsDep    = escJsAttr($rawDep);
    $jsArr    = escJsAttr($rawArr);
    $jsType   = escJsAttr($type);

    echo "<li class='inbox-item{$activeClass}' onclick=\"loadClientData('{$jsRef}', '{$jsClient}', '{$jsEmail}', '{$jsTel}', '{$jsDetail}', '{$jsDep}', '{$jsArr}', '{$jsType}', event)\">";
    echo "  <span class='badge {$badgeClass}'>{$type}</span>";
    echo "  <h4>{$client}</h4>";
    echo "  <p>{$subText}</p>";
    echo "  <p><small>{$refLine}</small></p>";
    echo "</li>";
}