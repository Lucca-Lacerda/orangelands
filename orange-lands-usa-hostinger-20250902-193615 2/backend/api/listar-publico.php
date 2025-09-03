<?php
/**
 * API Pública para Listar Propriedades - Orange Lands USA
 * Esta API não requer autenticação e é usada pelo frontend público
 */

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
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError('Método não permitido', 405);
}

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

try {
    $db = getDB();
    
    // Buscar apenas propriedades ativas (não deletadas)
    $stmt = $db->prepare("
        SELECT 
            id,
            titulo,
            endereco,
            acres,
            parcel,
            preco,
            descricao,
            imagem_url,
            isDeleted
        FROM propriedades 
        WHERE isDeleted = FALSE 
        ORDER BY id DESC
    ");
    
    if (!$stmt) {
        throw new Exception("Erro na query: " . $db->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $propriedades = [];
    while ($row = $result->fetch_assoc()) {
        // Formatar preço
        $preco_formatado = '$' . number_format($row['preco'], 0, '.', ',');
        
        // Gerar slug para a propriedade
        $slug = generateSlug($row['titulo']);
        
        // Adicionar propriedade formatada
        $propriedades[] = [
            'id' => $row['id'],
            'titulo' => $row['titulo'],
            'endereco' => $row['endereco'],
            'acres' => $row['acres'],
            'parcel' => $row['parcel'],
            'preco' => $row['preco'],
            'preco_formatado' => $preco_formatado,
            'descricao' => $row['descricao'],
            'imagem_url' => $row['imagem_url'],
            'slug' => $slug,
            'isDeleted' => (bool)$row['isDeleted']
        ];
    }
    
    jsonSuccess([
        'propriedades' => $propriedades,
        'total' => count($propriedades)
    ], 'Propriedades carregadas com sucesso');
    
} catch (Exception $e) {
    error_log("Erro na API pública: " . $e->getMessage());
    jsonError('Erro interno do servidor', 500);
}
?>
