<?php
/**
 * Sistema de Controle de Acesso por Roles - Orange Lands USA
 * Define permissões para diferentes tipos de usuários
 */

// =====================================================
// CONFIGURAÇÕES DE ROLES
// =====================================================

// Definir roles e suas permissões
define('ROLES', [
    'admin' => [
        'name' => 'Administrador',
        'permissions' => [
            'dashboard' => true,
            'users' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => true,
                'manage_roles' => true
            ],
            'properties' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => true,
                'restore' => true,
                'permanent_delete' => true
            ],
            'settings' => [
                'view' => true,
                'edit' => true
            ],
            'reports' => [
                'view' => true,
                'export' => true
            ]
        ]
    ],
    'editor' => [
        'name' => 'Editor',
        'permissions' => [
            'dashboard' => true,
            'users' => [
                'view' => true,
                'create' => false,
                'edit' => false,
                'delete' => false,
                'manage_roles' => false
            ],
            'properties' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => true,
                'restore' => false,
                'permanent_delete' => false
            ],
            'settings' => [
                'view' => true,
                'edit' => false
            ],
            'reports' => [
                'view' => true,
                'export' => false
            ]
        ]
    ],
    'viewer' => [
        'name' => 'Visualizador',
        'permissions' => [
            'dashboard' => true,
            'users' => [
                'view' => false,
                'create' => false,
                'edit' => false,
                'delete' => false,
                'manage_roles' => false
            ],
            'properties' => [
                'view' => true,
                'create' => false,
                'edit' => false,
                'delete' => false,
                'restore' => false,
                'permanent_delete' => false
            ],
            'settings' => [
                'view' => false,
                'edit' => false
            ],
            'reports' => [
                'view' => false,
                'export' => false
            ]
        ]
    ]
]);

// =====================================================
// FUNÇÕES HELPER DE PERMISSÕES
// =====================================================

/**
 * Verificar se usuário tem permissão específica
 */
function hasPermission($userRole, $module, $action = null) {
    if (!isset(ROLES[$userRole])) {
        return false;
    }
    
    $role = ROLES[$userRole];
    
    if (!isset($role['permissions'][$module])) {
        return false;
    }
    
    $modulePermissions = $role['permissions'][$module];
    
    // Se não especificou ação, verificar se tem acesso ao módulo
    if ($action === null) {
        return $modulePermissions === true || is_array($modulePermissions);
    }
    
    // Se módulo é boolean, retornar o valor
    if (is_bool($modulePermissions)) {
        return $modulePermissions;
    }
    
    // Se módulo é array, verificar ação específica
    if (is_array($modulePermissions)) {
        return isset($modulePermissions[$action]) && $modulePermissions[$action] === true;
    }
    
    return false;
}

/**
 * Verificar se usuário é administrador
 */
function isAdmin($userRole) {
    return $userRole === 'admin';
}

/**
 * Verificar se usuário pode editar
 */
function canEdit($userRole) {
    return in_array($userRole, ['admin', 'editor']);
}

/**
 * Verificar se usuário pode deletar
 */
function canDelete($userRole) {
    return in_array($userRole, ['admin', 'editor']);
}

/**
 * Verificar se usuário pode criar
 */
function canCreate($userRole) {
    return in_array($userRole, ['admin', 'editor']);
}

/**
 * Obter nome do role
 */
function getRoleName($userRole) {
    return isset(ROLES[$userRole]) ? ROLES[$userRole]['name'] : 'Desconhecido';
}

/**
 * Obter todas as permissões de um role
 */
function getRolePermissions($userRole) {
    return isset(ROLES[$userRole]) ? ROLES[$userRole]['permissions'] : [];
}

/**
 * Verificar se usuário pode acessar página
 */
function canAccessPage($userRole, $page) {
    switch ($page) {
        case 'dashboard':
            return hasPermission($userRole, 'dashboard');
        case 'usuarios':
            return hasPermission($userRole, 'users', 'view');
        case 'propriedades':
            return hasPermission($userRole, 'properties', 'view');
        case 'configuracoes':
            return hasPermission($userRole, 'settings', 'view');
        default:
            return false;
    }
}

/**
 * Redirecionar se não tiver permissão
 */
function requirePermission($userRole, $module, $action = null) {
    if (!hasPermission($userRole, $module, $action)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Você não tem permissão para esta ação.',
            'code' => 'ACCESS_DENIED'
        ]);
        exit;
    }
}

/**
 * Redirecionar se não for admin
 */
function requireAdmin($userRole) {
    if (!isAdmin($userRole)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Apenas administradores podem realizar esta ação.',
            'code' => 'ADMIN_REQUIRED'
        ]);
        exit;
    }
}

/**
 * Redirecionar se não puder editar
 */
function requireEditPermission($userRole) {
    if (!canEdit($userRole)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Você não tem permissão para editar.',
            'code' => 'EDIT_DENIED'
        ]);
        exit;
    }
}

/**
 * Redirecionar se não puder deletar
 */
function requireDeletePermission($userRole) {
    if (!canDelete($userRole)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Você não tem permissão para deletar.',
            'code' => 'DELETE_DENIED'
        ]);
        exit;
    }
}

/**
 * Redirecionar se não puder criar
 */
function requireCreatePermission($userRole) {
    if (!canCreate($userRole)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Acesso negado. Você não tem permissão para criar.',
            'code' => 'CREATE_DENIED'
        ]);
        exit;
    }
}
?>
