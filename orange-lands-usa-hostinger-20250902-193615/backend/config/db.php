<?php
/**
 * Configuração de Banco de Dados
 * Orange Lands USA - Hostinger
 */

// Incluir configuração específica para Hostinger
require_once __DIR__ . '/db-hostinger.php';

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

// Configurações de upload
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
?>
