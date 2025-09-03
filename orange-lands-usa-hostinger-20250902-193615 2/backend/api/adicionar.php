<?php
/**
 * API para Adicionar Propriedades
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
    if (empty($input) || $input === null) {
        return '';
    }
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
            WHERE id = ? AND isDeleted = FALSE
        ");
        
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $slug = generateSlug($row['titulo']);
            $html_file = __DIR__ . '/../../frontend/properties/' . $slug . '.html';
            
            $html_content = generatePropertyHTML($row);
            
            if (file_put_contents($html_file, $html_content)) {
                return ['success' => true, 'message' => "Arquivo HTML criado: $slug.html"];
            } else {
                return ['success' => false, 'message' => "Erro ao criar arquivo HTML"];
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
if (!hasPermission($userRole, 'properties', 'create')) {
    jsonError('Acesso negado. Você não tem permissão para criar propriedades.', 403);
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
$camposObrigatorios = ['titulo', 'endereco', 'acres', 'parcel', 'preco', 'descricao'];
foreach ($camposObrigatorios as $campo) {
    if (!isset($data[$campo]) || empty(trim($data[$campo]))) {
        jsonError("Campo obrigatório não informado: {$campo}", 400);
    }
}

// Validar tipos de dados
if (!is_numeric($data['acres']) || $data['acres'] <= 0) {
    jsonError('Acres deve ser um número positivo', 400);
}

if (!is_numeric($data['preco']) || $data['preco'] <= 0) {
    jsonError('Preço deve ser um número positivo', 400);
}

// Sanitizar dados
$titulo = validateInput($data['titulo']);
$endereco = validateInput($data['endereco']);
$acres = (float)$data['acres'];
$parcel = validateInput($data['parcel']);
$preco = (float)$data['preco'];
$descricao = validateInput($data['descricao']);
$imagem_url = isset($data['imagem_url']) ? validateInput($data['imagem_url']) : null;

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
    
    // Verificar se já existe propriedade com mesmo parcel (apenas se parcel não estiver vazio)
    if (!empty($parcel)) {
        $sqlCheck = "SELECT id FROM propriedades WHERE parcel = ? AND isDeleted = FALSE";
        $stmtCheck = $db->prepare($sqlCheck);
        $stmtCheck->bind_param("s", $parcel);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        
        if ($resultCheck->num_rows > 0) {
            jsonError('Já existe uma propriedade ativa com este parcel', 409);
        }
    }
    
    // Query para inserir nova propriedade
    $sql = "INSERT INTO propriedades (titulo, endereco, acres, parcel, preco, descricao, imagem_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    // Executar query
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ssdssss", $titulo, $endereco, $acres, $parcel, $preco, $descricao, $imagem_url);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $novoId = $db->insert_id;
        
        // Buscar propriedade inserida para retornar
        $sqlSelect = "SELECT * FROM propriedades WHERE id = ?";
        $stmtSelect = $db->prepare($sqlSelect);
        $stmtSelect->bind_param("i", $novoId);
        $stmtSelect->execute();
        $resultSelect = $stmtSelect->get_result();
        $propriedade = $resultSelect->fetch_assoc();
        
        // Gerar arquivo HTML automaticamente (não falhar se houver erro)
        $generateResult = ['success' => false, 'message' => 'Não gerado'];
        try {
            $generateResult = generatePropertyHTMLFile($novoId);
        } catch (Exception $e) {
            error_log("Erro ao gerar HTML: " . $e->getMessage());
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
            'html_generated' => $generateResult['success'],
            'html_message' => $generateResult['message']
        ];
        
        // Fechar statements
        $stmt->close();
        $stmtSelect->close();
        
        // Retornar sucesso
        jsonSuccess($propriedadeRetorno, 'Propriedade adicionada com sucesso');
        
    } else {
        jsonError('Erro ao inserir propriedade no banco de dados', 500);
    }
    
} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de logs)
    error_log("Erro ao adicionar propriedade: " . $e->getMessage());
    
    // Retornar erro
    jsonError('Erro interno do servidor ao adicionar propriedade', 500);
}
?>


