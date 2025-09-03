<?php
/**
 * API de Gerenciamento de Usuários - Orange Lands USA
 * CRUD completo para usuários (apenas para administradores)
 */

require_once '../config/db.php';
require_once '../config/roles.php';
require_once '../config/auth_helper.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Verificar autenticação (sistema simplificado)
$headers = getallheaders();
$token = $headers['Authorization'] ?? '';

if (empty($token)) {
    jsonError('Token de autenticação é obrigatório', 401);
}

// Remover "Bearer " do token
$token = str_replace('Bearer ', '', $token);

// Verificar autenticação básica
if (empty($token) || strlen($token) < 10) {
    jsonError('Token de autenticação é obrigatório', 401);
}

// Obter role do usuário
$userRole = getUserRole($token);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Para GET requests, pegar parâmetros da URL
if ($method === 'GET') {
    $input = $_GET;
}

try {
    switch ($method) {
        case 'GET':
            // Verificar se pode visualizar usuários
            if (!hasPermission($userRole, 'users', 'view')) {
                jsonError('Acesso negado. Você não tem permissão para visualizar usuários.', 403);
            }
            handleGet($input);
            break;
        case 'POST':
            // Verificar se pode criar usuários
            if (!hasPermission($userRole, 'users', 'create')) {
                jsonError('Acesso negado. Você não tem permissão para criar usuários.', 403);
            }
            handlePost($input);
            break;
        case 'PUT':
            // Verificar se pode editar usuários
            if (!hasPermission($userRole, 'users', 'edit')) {
                jsonError('Acesso negado. Você não tem permissão para editar usuários.', 403);
            }
            handlePut($input);
            break;
        case 'DELETE':
            // Verificar se pode deletar usuários
            if (!hasPermission($userRole, 'users', 'delete')) {
                jsonError('Acesso negado. Você não tem permissão para deletar usuários.', 403);
            }
            handleDelete($input);
            break;
        default:
            jsonError('Método não permitido', 405);
    }
} catch (Exception $e) {
    error_log("Erro na API de usuários: " . $e->getMessage());
    jsonError('Erro interno do servidor', 500);
}

function handleGet($input) {
    $id = $input['id'] ?? null;
    
    if ($id) {
        // Buscar usuário específico
        $db = getDB();
        $stmt = $db->prepare("SELECT id, nome, email, tipo, status, ultimo_login, ip_ultimo_login, criado_em, atualizado_em FROM usuarios WHERE id = ? AND isDeleted = FALSE");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if (!$user) {
            jsonError('Usuário não encontrado', 404);
        }
        
        jsonSuccess($user, 'Usuário encontrado com sucesso');
    } else {
        // Listar todos os usuários
        $db = getDB();
        $result = $db->query(
            "SELECT id, nome, email, tipo, status, ultimo_login, ip_ultimo_login, criado_em, atualizado_em FROM usuarios WHERE isDeleted = FALSE ORDER BY criado_em DESC"
        );
        
        $users = [];
        
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        jsonSuccess(['usuarios' => $users, 'total' => count($users)], 'Usuários listados com sucesso');
    }
}

function handlePost($input) {
    $nome = sanitizeInput($input['nome'] ?? '');
    $email = sanitizeInput($input['email'] ?? '');
    $senha = $input['senha'] ?? '';
    $tipo = sanitizeInput($input['tipo'] ?? 'viewer');
    $status = sanitizeInput($input['status'] ?? 'ativo');
    
    // Validações
    if (empty($nome) || empty($email) || empty($senha)) {
        jsonError('Nome, email e senha são obrigatórios', 400);
    }
    
    if (!validateEmail($email)) {
        jsonError('Email inválido', 400);
    }
    
    if (!validatePasswordStrength($senha)) {
        jsonError('Senha deve ter pelo menos 8 caracteres, incluindo maiúscula, minúscula e número', 400);
    }
    
    if (!in_array($tipo, ['admin', 'editor', 'viewer'])) {
        jsonError('Tipo de usuário inválido', 400);
    }
    
    if (!in_array($status, ['ativo', 'bloqueado', 'inativo'])) {
        jsonError('Status inválido', 400);
    }
    
    // Verificar se email já existe
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND isDeleted = FALSE");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        jsonError('Email já está em uso', 400);
    }
    
    // Hash da senha
    $senhaHash = password_hash($senha, PASSWORD_BCRYPT);
    
    // Inserir usuário
    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, tipo, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $email, $senhaHash, $tipo, $status);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao criar usuário: ' . $db->error);
    }
    
    $userId = $db->insert_id;
    
    // Log: Usuário criado com sucesso
    
    jsonSuccess(['id' => $userId], 'Usuário criado com sucesso');
}

// Funções helper
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePasswordStrength($password) {
    // Mínimo 8 caracteres, pelo menos 1 letra maiúscula, 1 minúscula, 1 número
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

function handlePut($input) {
    $id = $input['id'] ?? null;
    
    if (!$id) {
        jsonError('ID do usuário é obrigatório', 400);
    }
    
    $nome = sanitizeInput($input['nome'] ?? '');
    $email = sanitizeInput($input['email'] ?? '');
    $tipo = sanitizeInput($input['tipo'] ?? '');
    $status = sanitizeInput($input['status'] ?? '');
    $novaSenha = $input['nova_senha'] ?? '';
    
    // Verificar se usuário existe
    $db = getDB();
    $stmt = $db->prepare("SELECT id, email FROM usuarios WHERE id = ? AND isDeleted = FALSE");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existingUser = $result->fetch_assoc();
    
    if (!$existingUser) {
        jsonError('Usuário não encontrado', 404);
    }
    
    // Construir query de atualização
    $updates = [];
    $params = [];
    
    if (!empty($nome)) {
        $updates[] = "nome = ?";
        $params[] = $nome;
    }
    
    if (!empty($email)) {
        if (!validateEmail($email)) {
            jsonError('Email inválido', 400);
        }
        
        // Verificar se novo email já existe (exceto o usuário atual)
        $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ? AND isDeleted = FALSE");
        $stmt->bind_param("si", $email, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            jsonError('Email já está em uso', 400);
        }
        
        $updates[] = "email = ?";
        $params[] = $email;
    }
    
    if (!empty($tipo)) {
        if (!in_array($tipo, ['admin', 'editor', 'viewer'])) {
            jsonError('Tipo de usuário inválido', 400);
        }
        $updates[] = "tipo = ?";
        $params[] = $tipo;
    }
    
    if (!empty($status)) {
        if (!in_array($status, ['ativo', 'bloqueado', 'inativo'])) {
            jsonError('Status inválido', 400);
        }
        $updates[] = "status = ?";
        $params[] = $status;
    }
    
    if (!empty($novaSenha)) {
        if (!validatePasswordStrength($novaSenha)) {
            jsonError('Nova senha deve ter pelo menos 8 caracteres, incluindo maiúscula, minúscula e número', 400);
        }
        $updates[] = "senha = ?";
        $params[] = hashPassword($novaSenha);
    }
    
    if (empty($updates)) {
        jsonError('Nenhum campo para atualizar', 400);
    }
    
    $updates[] = "atualizado_em = NOW()";
    $params[] = $id;
    
    $sql = "UPDATE usuarios SET " . implode(', ', $updates) . " WHERE id = ?";
    
    $stmt = $db->prepare($sql);
    
    // Criar string de tipos para bind_param
    $types = str_repeat('s', count($params) - 1) . 'i'; // Todos string exceto o último (id) que é int
    
    $stmt->bind_param($types, ...$params);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao atualizar usuário: ' . $db->error);
    }
    
    // Log: Usuário atualizado com sucesso
    
    jsonSuccess(null, 'Usuário atualizado com sucesso');
}

function handleDelete($input) {
    $id = $input['id'] ?? null;
    
    if (!$id) {
        jsonError('ID do usuário é obrigatório', 400);
    }
    
    // Verificar se usuário existe
    $db = getDB();
    $stmt = $db->prepare("SELECT id, email, tipo FROM usuarios WHERE id = ? AND isDeleted = FALSE");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!$user) {
        jsonError('Usuário não encontrado', 404);
    }
    
    // Não permitir deletar o próprio usuário (comentado por enquanto)
    // if ($id == $GLOBALS['payload']['user_id']) {
    //     jsonError('Não é possível deletar seu próprio usuário', 400);
    // }
    
    // Não permitir deletar outros administradores (apenas o super admin pode)
    if ($user['tipo'] === 'admin') {
        jsonError('Não é possível deletar outros administradores', 403);
    }
    
    // Exclusão lógica
    $stmt = $db->prepare("UPDATE usuarios SET isDeleted = TRUE, atualizado_em = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao deletar usuário');
    }
    
    // Revogar todas as sessões do usuário (se a tabela existir)
    try {
        $stmt2 = $db->prepare("UPDATE sessoes SET status = 'revogado', atualizado_em = NOW() WHERE usuario_id = ? AND isDeleted = FALSE");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
    } catch (Exception $e) {
        // Tabela sessoes pode não existir, ignorar erro
    }
    
    // Log: Usuário deletado com sucesso
    
    jsonSuccess(null, 'Usuário deletado com sucesso');
}

// Sistema de autenticação implementado
?>
