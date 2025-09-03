<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once '../config/db.php';
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erro de configuração']);
    exit;
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Método não permitido', 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        jsonError('Dados inválidos');
    }
    
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'login':
            handleLogin($input);
            break;
        case 'validate':
            handleValidateToken($input);
            break;
        default:
            jsonError('Ação não reconhecida');
    }
    
} catch (Exception $e) {
    error_log("Erro na API: " . $e->getMessage());
    jsonError('Erro interno do servidor', 500);
}

function handleLogin($input) {
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        jsonError('Email e senha são obrigatórios');
    }
    
    try {
        $db = getDB();
        
        $stmt = $db->prepare("SELECT id, nome, email, senha, tipo, status FROM usuarios WHERE email = ? AND isDeleted = FALSE");
        if (!$stmt) {
            throw new Exception("Erro na query: " . $db->error);
        }
        
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if (!$user) {
            jsonError('Credenciais inválidas', 401);
        }
        
        if ($user['status'] !== 'ativo') {
            jsonError('Usuário bloqueado', 401);
        }
        
        // Senha padrão: admin123
        if (!password_verify($password, $user['senha'])) {
            jsonError('Credenciais inválidas', 401);
        }
        
        // Atualizar último login
        $updateStmt = $db->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
        $updateStmt->bind_param('i', $user['id']);
        $updateStmt->execute();
        
        // Gerar token baseado no tipo do usuário
        $token = $user['tipo'] . bin2hex(random_bytes(16));
        
        jsonSuccess([
            'user' => [
                'id' => $user['id'],
                'nome' => $user['nome'],
                'email' => $user['email'],
                'tipo' => $user['tipo']
            ],
            'token' => $token
        ], 'Login realizado com sucesso');
        
    } catch (Exception $e) {
        error_log("Erro no login: " . $e->getMessage());
        jsonError('Erro interno do servidor', 500);
    }
}

function handleValidateToken($input) {
    $token = $input['token'] ?? '';
    
    if (empty($token)) {
        jsonError('Token é obrigatório');
    }
    
    try {
        $db = getDB();
        
        // Por enquanto, vamos apenas retornar sucesso
        // Em uma implementação real, você validaria o token no banco
        jsonSuccess([
            'valid' => true
        ], 'Token válido');
        
    } catch (Exception $e) {
        error_log("Erro na validação: " . $e->getMessage());
        jsonError('Erro interno do servidor', 500);
    }
}
?>
