<?php

// Token que tu vas définir dans Meta
$verify_token = "mon_token_secret";

// ========================
// Vérification (Meta)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['hub_verify_token']) && $_GET['hub_verify_token'] === $verify_token) {
        echo $_GET['hub_challenge'];
        exit;
    } else {
        echo "Token invalide";
        exit;
    }
}

// ========================
// Réception des messages WhatsApp
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Extraire message
$message = $data['entry'][0]['changes'][0]['value']['messages'][0]['text']['body'] ?? null;

if ($message) {

    $sender = $data['entry'][0]['changes'][0]['value']['messages'][0]['from'];

    // Réponse simple du bot
    $response = "Salut 👋 je suis ton bot WhatsApp";

    // Ici on affichera juste pour test local
    file_put_contents("log.txt", $sender . " : " . $message . PHP_EOL, FILE_APPEND);

    echo "OK";
}

?>