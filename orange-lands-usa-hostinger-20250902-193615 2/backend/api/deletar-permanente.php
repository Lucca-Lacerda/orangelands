<?php
/**
 * API para Deletar Propriedades Permanentemente
 * Orange Lands USA - Backend
 * 
 * Método: POST
 * Recebe: JSON com ID da propriedade
 * Retorna: JSON com resultado da operação
 */

// Incluir configurações do banco
require_once '../config/db.php';
require_once '../config/roles.php';
require_once '../config/auth_helper.php';

// Verificar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Método não permitido. Use POST.', 405);
}

// Verificar permissões
$headers = getallheaders();
$token = str_replace('Bearer ', '', $headers['Authorization'] ?? '');

if (empty($token) || strlen($token) < 10) {
    jsonError('Token de autenticação é obrigatório', 401);
}

$userRole = getUserRole($token);
if (!hasPermission($userRole, 'properties', 'permanent_delete')) {
    jsonError('Acesso negado. Você não tem permissão para deletar propriedades permanentemente.', 403);
}

// Verificar se é JSON
$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
if ($contentType !== "application/json") {
    jsonError('Content-Type deve ser application/json', 400);
}

// Ler dados JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Verificar se JSON é válido
if (json_last_error() !== JSON_ERROR_NONE) {
    jsonError('JSON inválido: ' . json_last_error_msg(), 400);
}

// Verificar se ID foi fornecido
if (!isset($data['id']) || empty($data['id'])) {
    jsonError('ID da propriedade é obrigatório', 400);
}

// Validar ID
if (!is_numeric($data['id']) || $data['id'] <= 0) {
    jsonError('ID deve ser um número positivo', 400);
}

$id = (int)$data['id'];

try {
    // Obter conexão com o banco
    $db = getDB();
    
    // Verificar se a propriedade existe
    $sqlCheck = "SELECT id, titulo, imagem_url FROM propriedades WHERE id = ?";
    $stmtCheck = $db->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    
    if ($resultCheck->num_rows === 0) {
        jsonError('Propriedade não encontrada', 404);
    }
    
    $propriedade = $resultCheck->fetch_assoc();
    
    // Query para deletar propriedade permanentemente
    $sql = "DELETE FROM propriedades WHERE id = ?";
    
    // Executar query
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        // Fechar statements
        $stmt->close();
        $stmtCheck->close();
        
        // Retornar sucesso
        jsonSuccess(null, 'Propriedade deletada permanentemente com sucesso');
        
    } else {
        jsonError('Erro ao deletar propriedade permanentemente', 500);
    }
    
} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de logs)
    error_log("Erro ao deletar propriedade permanentemente: " . $e->getMessage());
    
    // Retornar erro
    jsonError('Erro interno do servidor ao deletar propriedade permanentemente', 500);
}
?>
