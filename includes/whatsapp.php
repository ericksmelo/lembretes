<?php
require_once __DIR__ . '/config.php';

function enviarMensagemWhatsApp($telefone, $mensagem) {
    $url = EVOLUTION_API_URL . '/message/sendText/' . EVOLUTION_INSTANCE;

    $data = [
        'number' => $telefone,
        'text' => $mensagem
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'apikey: ' . EVOLUTION_API_KEY
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        return true;
    } else {
        error_log("Erro ao enviar mensagem WhatsApp: " . $response);
        return false;
    }
}
