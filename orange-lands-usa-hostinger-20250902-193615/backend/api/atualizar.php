<?php
/**
 * API para Atualizar Propriedades
 * Orange Lands USA - Backend
 * 
 * Método: POST
 * Retorna: JSON com resultado da operação
 */

// Incluir configurações do banco
require_once '../config/db.php';
require_once '../config/roles.php';
require_once '../config/auth_helper.php';

// Função para validar e sanitizar entrada
function validateInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Função para gerar arquivo HTML automaticamente
function generatePropertyHTMLFile($property_id) {
    try {
        $db = getDB();
        
        $stmt = $db->prepare("
            SELECT 
                id,
                titulo,
                endereco,
                acres,
                parcel,
                preco,
                descricao,
                imagem_url
            FROM propriedades 
            WHERE id = ?
        ");
        
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $slug = generateSlug($row['titulo']);
            $html_file = __DIR__ . '/../../frontend/properties/' . $slug . '.html';
            
            $html_content = generatePropertyHTML($row);
            
            if (file_put_contents($html_file, $html_content)) {
                return ['success' => true, 'message' => "Arquivo HTML regenerado: $slug.html"];
            } else {
                return ['success' => false, 'message' => "Erro ao regenerar arquivo HTML"];
            }
        } else {
            return ['success' => false, 'message' => "Propriedade não encontrada"];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => "Erro: " . $e->getMessage()];
    }
}

// Função para gerar HTML da propriedade usando template EXATO das propriedades antigas
function generatePropertyHTML($property) {
    $slug = generateSlug($property['titulo']);
    $preco_formatado = '$' . number_format($property['preco'], 0, '.', ',');
    $preco_numerico = $property['preco'];
    
    // Extrair cidade e CEP do endereço
    $endereco_parts = explode(',', $property['endereco']);
    $cidade = isset($endereco_parts[1]) ? trim($endereco_parts[1]) : 'Flórida';
    $zip = isset($endereco_parts[2]) ? trim($endereco_parts[2]) : '32139';
    
    // Carregar template EXATO
    $template = file_get_contents(__DIR__ . '/../template-property-exact.html');
    
    // Substituir placeholders
    $html = str_replace([
        '{{PROPERTY_TITLE}}',
        '{{PROPERTY_ADDRESS}}',
        '{{PROPERTY_PRICE}}',
        '{{PROPERTY_PRICE_NUMERIC}}',
        '{{PROPERTY_PARCEL}}',
        '{{PROPERTY_ACRES}}',
        '{{PROPERTY_IMAGE}}',
        '{{PROPERTY_CITY}}',
        '{{PROPERTY_ZIP}}'
    ], [
        htmlspecialchars($property['titulo']),
        htmlspecialchars($property['endereco']),
        $preco_formatado,
        $preco_numerico,
        htmlspecialchars($property['parcel']),
        htmlspecialchars($property['acres']),
        htmlspecialchars($property['imagem_url'] ?? ''),
        htmlspecialchars($cidade),
        htmlspecialchars($zip)
    ], $template);

    return $html;
}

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
if (!hasPermission($userRole, 'properties', 'edit')) {
    jsonError('Acesso negado. Você não tem permissão para editar propriedades.', 403);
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

// Validar dados obrigatórios
$camposObrigatorios = ['id', 'titulo', 'endereco', 'acres', 'parcel', 'preco', 'descricao'];
foreach ($camposObrigatorios as $campo) {
    if (!isset($data[$campo]) || empty(trim($data[$campo]))) {
        jsonError("Campo obrigatório não informado: {$campo}", 400);
    }
}

// Validar ID
if (!is_numeric($data['id']) || $data['id'] <= 0) {
    jsonError('ID deve ser um número positivo', 400);
}

// Validar tipos de dados
if (!is_numeric($data['acres']) || $data['acres'] <= 0) {
    jsonError('Acres deve ser um número positivo', 400);
}

if (!is_numeric($data['preco']) || $data['preco'] <= 0) {
    jsonError('Preço deve ser um número positivo', 400);
}

// Sanitizar dados
$id = (int)$data['id'];
$titulo = validateInput($data['titulo']);
$endereco = validateInput($data['endereco']);
$acres = (float)$data['acres'];
$parcel = validateInput($data['parcel']);
$preco = (float)$data['preco'];
$descricao = validateInput($data['descricao']);
$imagem_url = isset($data['imagem_url']) ? validateInput($data['imagem_url']) : null;

// Se imagem_url não foi fornecido, buscar o valor existente
if ($imagem_url === null) {
    $db = getDB();
    $stmt = $db->prepare("SELECT imagem_url FROM propriedades WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $imagem_url = $row['imagem_url'];
    }
    $stmt->close();
}

// Validar tamanhos
if (strlen($titulo) > 255) {
    jsonError('Título muito longo (máximo 255 caracteres)', 400);
}

if (strlen($endereco) > 500) {
    jsonError('Endereço muito longo (máximo 500 caracteres)', 400);
}

if (strlen($parcel) > 100) {
    jsonError('Parcel muito longo (máximo 100 caracteres)', 400);
}

try {
    // Obter conexão com o banco
    $db = getDB();
    
    // Verificar se a propriedade existe
    $sqlCheck = "SELECT id FROM propriedades WHERE id = ?";
    $stmtCheck = $db->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    
    if ($resultCheck->num_rows === 0) {
        jsonError('Propriedade não encontrada', 404);
    }
    
    // Verificar se já existe outra propriedade com mesmo parcel (excluindo a atual)
    $sqlCheckParcel = "SELECT id FROM propriedades WHERE parcel = ? AND id != ?";
    $stmtCheckParcel = $db->prepare($sqlCheckParcel);
    $stmtCheckParcel->bind_param("si", $parcel, $id);
    $stmtCheckParcel->execute();
    $resultCheckParcel = $stmtCheckParcel->get_result();
    
    if ($resultCheckParcel->num_rows > 0) {
        jsonError('Já existe outra propriedade com este parcel', 409);
    }
    
    // Query para atualizar propriedade
    $sql = "UPDATE propriedades 
            SET titulo = ?, endereco = ?, acres = ?, parcel = ?, preco = ?, descricao = ?, imagem_url = ?, atualizado_em = CURRENT_TIMESTAMP
            WHERE id = ?";
    
    // Executar query
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ssdssssi", $titulo, $endereco, $acres, $parcel, $preco, $descricao, $imagem_url, $id);
    $stmt->execute();
    
    if ($stmt->affected_rows >= 0) {
        // Buscar propriedade atualizada para retornar
        $sqlSelect = "SELECT * FROM propriedades WHERE id = ?";
        $stmtSelect = $db->prepare($sqlSelect);
        $stmtSelect->bind_param("i", $id);
        $stmtSelect->execute();
        $resultSelect = $stmtSelect->get_result();
        $propriedade = $resultSelect->fetch_assoc();
        
        // Regenerar arquivo HTML com dados atualizados
        $generateResult = ['success' => false, 'message' => 'Não gerado'];
        try {
            $generateResult = generatePropertyHTMLFile($id);
        } catch (Exception $e) {
            error_log("Erro ao regenerar HTML: " . $e->getMessage());
        }
        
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
            'slug' => generateSlug($propriedade['titulo']),
            'html_regenerated' => $generateResult['success'],
            'html_message' => $generateResult['message']
        ];
        
        // Fechar statements
        $stmt->close();
        $stmtSelect->close();
        $stmtCheck->close();
        $stmtCheckParcel->close();
        
        // Retornar sucesso
        jsonSuccess($propriedadeRetorno, 'Propriedade atualizada com sucesso');
        
    } else {
        jsonError('Erro ao atualizar propriedade no banco de dados', 500);
    }
    
} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de logs)
    error_log("Erro ao atualizar propriedade: " . $e->getMessage());
    
    // Retornar erro
    jsonError('Erro interno do servidor ao atualizar propriedade', 500);
}
?>


