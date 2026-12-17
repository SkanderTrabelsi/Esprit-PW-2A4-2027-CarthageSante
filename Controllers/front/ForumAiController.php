<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

if (empty($_SESSION['id_utilisateur'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentification requise.']);
    exit;
}

$payload  = json_decode(file_get_contents('php://input'), true);
$texte    = trim((string) ($payload['texte'] ?? ''));
$contexte = ($payload['contexte'] ?? 'post') === 'reponse' ? 'reponse' : 'post';

if ($texte === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Le texte vocal est vide.']);
    exit;
}

// 1. Alerte préventive (sans diagnostic médical)
$alertePrudence = null;
if (preg_match('/\b(douleur thoracique|étouffement|inconscient|convulsion|hémorragie|urgence|suicidaire)\b/iu', $texte)) {
    $alertePrudence = "Rappel : ce forum ne remplace pas un avis médical. En cas de symptôme grave ou d'urgence, contactez immédiatement un médecin ou les services d'urgence.";
}

// 2. Détection du type de post ('question' ou 'information')
$typeSuggere = preg_match('/\?|(\b(comment|pourquoi|quel|quelle|quels|quelles|est-ce que|combien|puis-je|faut-il)\b)/iu', $texte)
    ? 'question'
    : 'information';

// 3. Nettoyage / structuration locale (fonctionne même sans clé API externe)
$nettoye = preg_replace('/\b(euh+|hum+|ben+|genre|du coup)\b/iu', ' ', $texte);
$nettoye = preg_replace('/\s+/', ' ', trim($nettoye));
$nettoye = preg_replace('/\s+([?.!,;:])/u', '$1', $nettoye);

$texteFormate = mb_strtoupper(mb_substr($nettoye, 0, 1, 'UTF-8'), 'UTF-8')
              . mb_substr($nettoye, 1, null, 'UTF-8');

if ($texteFormate !== '' && !preg_match('/[.!?]$/u', $texteFormate)) {
    $texteFormate .= ($contexte === 'post' && $typeSuggere === 'question') ? ' ?' : '.';
}

echo json_encode([
    'success'         => true,
    'texte_formate'   => $texteFormate,
    'type_suggere'    => $typeSuggere,
    'alerte_prudence' => $alertePrudence,
]);