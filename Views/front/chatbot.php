<?php 
require_once '../../Controllers/front/chatbotC.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['intention' => 'erreur', 'texte' => 'Requête invalide.', 'liens' => []]);
    exit;
}
$question = trim($_POST['question'] ?? '');
if ($question === '') {
    echo json_encode(['intention' => 'erreur', 'texte' => 'Écrivez votre question.', 'liens' => []]);
    exit;
}

if (mb_strlen($question) > 300) {
    $question = mb_substr($question, 0, 300);
}

$bot = new chatbotC();
echo json_encode($bot->repondre($question), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

?>