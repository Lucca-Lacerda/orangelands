<?php
/**
 * API para Listar Propriedades
 * Orange Lands USA - Backend
 * 
 * Método: GET
 * Retorna: JSON com todas as propriedades
 */

// Incluir configurações do banco
require_once '../config/db.php';
require_once '../config/roles.php';

// Verificar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError('Método não permitido. Use GET.', 405);
}

// Verificar permissões
require_once '../config/auth_helper.php';

$headers = getallheaders();
$token = str_replace('Bearer ', '', $headers['Authorization'] ?? '');

if (empty($token) || strlen($token) < 10) {
    jsonError('Token de autenticação é obrigatório', 401);
}

$userRole = getUserRole($token);
if (!hasPermission($userRole, 'properties', 'view')) {
    jsonError('Acesso negado. Você não tem permissão para visualizar propriedades.', 403);
}

try {
    // Obter conexão com o banco
    $db = getDB();
    
    // Query para buscar todas as propriedades (ativas e deletadas)
    $sql = "SELECT 
                id,
                titulo,
                endereco,
                acres,
                parcel,
                preco,
                descricao,
                imagem_url,
                isDeleted,
                criado_em,
                atualizado_em
            FROM propriedades 
            ORDER BY isDeleted ASC, criado_em DESC";
    
    // Executar query
    $result = $db->query($sql);
    
    if (!$result) {
        throw new Exception("Erro na query: " . $db->error);
    }
    
    // Array para armazenar as propriedades
    $propriedades = [];
    
    // Processar resultados
    while ($row = $result->fetch_assoc()) {
        // Formatar dados
        $propriedades[] = [
            'id' => (int)$row['id'],
            'titulo' => $row['titulo'],
            'endereco' => $row['endereco'],
            'acres' => (float)$row['acres'],
            'parcel' => $row['parcel'],
            'preco' => (float)$row['preco'],
            'descricao' => $row['descricao'],
            'imagem_url' => $row['imagem_url'],
            'isDeleted' => (bool)$row['isDeleted'],
            'criado_em' => $row['criado_em'],
            'atualizado_em' => $row['atualizado_em'],
            // Campos calculados para compatibilidade com frontend
            'preco_formatado' => '$' . number_format($row['preco'], 0, ',', ','),
            'acres_formatado' => $row['acres'] . ' acres'
        ];
    }
    
    // Fechar resultado
    $result->free();
    
    // Retornar sucesso com dados
    jsonSuccess([
        'total' => count($propriedades),
        'propriedades' => $propriedades
    ], 'Propriedades listadas com sucesso');
    
} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de logs)
    error_log("Erro ao listar propriedades: " . $e->getMessage());
    
    // Retornar erro
    jsonError('Erro interno do servidor ao listar propriedades', 500);
}
?>


