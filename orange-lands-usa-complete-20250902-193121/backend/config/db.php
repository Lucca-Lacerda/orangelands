<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Headers CORS
if (isset($_SERVER['REQUEST_METHOD'])) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Content-Type: application/json; charset=utf-8');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

// Configurações do banco
define('DB_HOST', 'localhost');
define('DB_NAME', 'imobiliaria');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações de upload
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');  // Caminho para uploads
define('MAX_FILE_SIZE', 5 * 1024 * 1024);               // 5MB máximo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']); // Tipos permitidos

function getDB() {
    static $mysqli = null;
    
    if ($mysqli === null) {
        try {
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($mysqli->connect_error) {
                throw new Exception("Conexão falhou: " . $mysqli->connect_error);
            }
            
            $mysqli->set_charset(DB_CHARSET);
            
        } catch (Exception $e) {
            error_log("Erro de conexão: " . $e->getMessage());
            throw $e;
        }
    }
    
    return $mysqli;
}

function jsonResponse($data, $status = 200) {
    if (isset($_SERVER['REQUEST_METHOD'])) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
    }
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError($message, $status = 400) {
    jsonResponse([
        'success' => false,
        'error' => $message
    ], $status);
}

function jsonSuccess($data = null, $message = 'Sucesso') {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}
?>
