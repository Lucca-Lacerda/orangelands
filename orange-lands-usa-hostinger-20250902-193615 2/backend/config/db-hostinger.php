<?php
/**
 * Configuração de Banco de Dados para Hostinger
 * Orange Lands USA
 */

// Configurações do banco de dados Hostinger
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_orangelands'); // Substitua pelo seu nome de banco
define('DB_USER', 'u123456789_admin');       // Substitua pelo seu usuário
define('DB_PASS', 'sua_senha_aqui');         // Substitua pela sua senha
define('DB_CHARSET', 'utf8mb4');

// Função para conectar ao banco
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log("Erro de conexão com banco: " . $e->getMessage());
            die("Erro de conexão com banco de dados");
        }
    }
    
    return $db;
}

// Função para retornar erro JSON
function jsonError($message, $code = 400) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => $message]);
    exit;
}

// Função para retornar sucesso JSON
function jsonSuccess($data = null, $message = 'Sucesso') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'message' => $message, 'data' => $data]);
    exit;
}
?>
