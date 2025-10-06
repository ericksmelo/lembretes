<?php
session_start();

// Configurar fuso horário para Manaus
date_default_timezone_set('America/Manaus');

// Configurações do banco de dados
define('DB_HOST', 'easypanel.melosistemas.com.br');
define('DB_PORT', '9000');
define('DB_NAME', 'lembretes');
define('DB_USER', 'lembretes');
define('DB_PASS', 'Edom@252810');

// Configurações da Evolution API
define('EVOLUTION_API_URL', 'https://evolutionapi.melosistemas.com.br/manager');
define('EVOLUTION_INSTANCE', 'erick');
define('EVOLUTION_API_KEY', '33CC82602F89-4ABF-8999-5A29A7798117');

// Login fixo
define('LOGIN_EMAIL', 'erickmello16@gmail.com');
define('LOGIN_PASSWORD', 'Edom@252810');

// Conexão com o banco de dados
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}

// Verificar se está logado
function checkLogin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: /login.php');
        exit;
    }
}
