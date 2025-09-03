<?php
/**
 * API para Buscar Propriedade por ID
 * Orange Lands USA - Backend
 * 
 * Método: GET
 * Parâmetros: id (query string)
 * Retorna: JSON com dados da propriedade
 */

// Incluir configurações do banco
require_once '../config/db.php';
require_once '../config/roles.php';
require_once '../config/auth_helper.php';

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Verificar método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError('Método não permitido. Use GET.', 405);
}

// Verificar permissões
$headers = getallheaders();
$token = str_replace('Bearer ', '', $headers['Authorization'] ?? '');

if (empty($token) || strlen($token) < 10) {
    jsonError('Token de autenticação é obrigatório', 401);
}

$userRole = getUserRole($token);
if (!hasPermission($userRole, 'properties', 'view')) {
    jsonError('Acesso negado. Você não tem permissão para visualizar propriedades.', 403);
}

// Verificar se ID foi fornecido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    jsonError('ID da propriedade é obrigatório', 400);
}

// Validar ID
$id = $_GET['id'];
if (!is_numeric($id) || $id <= 0) {
    jsonError('ID deve ser um número positivo', 400);
}

$id = (int)$id;

try {
    // Obter conexão com o banco
    $db = getDB();
    
    // Query para buscar propriedade por ID
    $sql = "SELECT 
                id,
                titulo,
                endereco,
                acres,
                parcel,
                preco,
                descricao,
                imagem_url,
                criado_em,
                atualizado_em
            FROM propriedades 
            WHERE id = ?";
    
    // Preparar e executar query
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Verificar se encontrou a propriedade
    if ($result->num_rows === 0) {
        jsonError('Propriedade não encontrada', 404);
    }
    
    // Obter dados da propriedade
    $propriedade = $result->fetch_assoc();
    
    // Formatar dados de retorno
    $propriedadeRetorno = [
        'id' => (int)$propriedade['id'],
        'titulo' => $propriedade['titulo'],
        'endereco' => $propriedade['endereco'],
        'acres' => (float)$propriedade['acres'],
        'parcel' => $propriedade['parcel'],
        'preco' => (float)$propriedade['preco'],
        'descricao' => $propriedade['descricao'],
        'imagem_url' => $propriedade['imagem_url'],
        'criado_em' => $propriedade['criado_em'],
        'atualizado_em' => $propriedade['atualizado_em'],
        'preco_formatado' => '$' . number_format($propriedade['preco'], 0, ',', ','),
        'acres_formatado' => $propriedade['acres'] . ' acres',
        'slug' => generateSlug($propriedade['titulo'])
    ];
    
    // Fechar statement
    $stmt->close();
    
    // Retornar sucesso com dados da propriedade
    jsonSuccess($propriedadeRetorno, 'Propriedade encontrada com sucesso');
    
} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de logs)
    error_log("Erro ao buscar propriedade: " . $e->getMessage());
    
    // Retornar erro
    jsonError('Erro interno do servidor ao buscar propriedade', 500);
}
?>


