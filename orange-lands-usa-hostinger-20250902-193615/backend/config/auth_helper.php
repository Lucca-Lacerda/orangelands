<?php
/**
 * Helper de Autenticação - Orange Lands USA
 * Funções para gerenciar autenticação e roles
 */

require_once 'db.php';
require_once 'roles.php';

/**
 * Obter dados do usuário baseado no token
 */
function getUserFromToken($token) {
    // Em produção, você deveria validar o token contra uma tabela de sessões
    // Por enquanto, vamos simular baseado no token
    
    // Se o token contém "admin", retornar admin
    if (strpos($token, 'admin') !== false) {
        return [
            'id' => 1,
            'nome' => 'Administrador',
            'email' => 'admin@orangelands.com',
            'tipo' => 'admin'
        ];
    }
    
    // Se o token contém "editor", retornar editor
    if (strpos($token, 'editor') !== false) {
        return [
            'id' => 2,
            'nome' => 'Editor',
            'email' => 'editor@orangelands.com',
            'tipo' => 'editor'
        ];
    }
    
    // Se o token contém "viewer", retornar viewer
    if (strpos($token, 'viewer') !== false) {
        return [
            'id' => 3,
            'nome' => 'Visualizador',
            'email' => 'viewer@orangelands.com',
            'tipo' => 'viewer'
        ];
    }
    
    // Por padrão, retornar admin para compatibilidade
    return [
        'id' => 1,
        'nome' => 'Administrador',
        'email' => 'admin@orangelands.com',
        'tipo' => 'admin'
    ];
}

/**
 * Verificar se usuário está autenticado
 */
function isAuthenticated($token) {
    return !empty($token) && strlen($token) >= 10;
}

/**
 * Obter role do usuário
 */
function getUserRole($token) {
    $user = getUserFromToken($token);
    return $user['tipo'];
}

/**
 * Verificar permissões e retornar erro se não tiver
 */
function checkPermission($token, $module, $action = null) {
    if (!isAuthenticated($token)) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Token de autenticação é obrigatório',
            'code' => 'AUTH_REQUIRED'
        ]);
        exit;
    }
    
    $userRole = getUserRole($token);
    
    if (!hasPermission($userRole, $module, $action)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Você não tem permissão para esta ação.',
            'code' => 'ACCESS_DENIED'
        ]);
        exit;
    }
    
    return $userRole;
}

/**
 * Verificar se é admin
 */
function checkAdmin($token) {
    if (!isAuthenticated($token)) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Token de autenticação é obrigatório',
            'code' => 'AUTH_REQUIRED'
        ]);
        exit;
    }
    
    $userRole = getUserRole($token);
    
    if (!isAdmin($userRole)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Apenas administradores podem realizar esta ação.',
            'code' => 'ADMIN_REQUIRED'
        ]);
        exit;
    }
    
    return $userRole;
}
?>
