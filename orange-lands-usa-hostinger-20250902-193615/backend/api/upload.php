<?php
/**
 * API para Upload de Imagens
 * Orange Lands USA - Backend
 * 
 * Método: POST
 * Recebe: FormData com arquivo de imagem
 * Retorna: JSON com URL da imagem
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
if (!hasPermission($userRole, 'properties', 'create') && !hasPermission($userRole, 'properties', 'edit')) {
    jsonError('Acesso negado. Você não tem permissão para fazer upload de imagens.', 403);
}

// Verificar se foi enviado um arquivo
if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
    $error = $_FILES['imagem']['error'] ?? 'Arquivo não enviado';
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => 'Arquivo muito grande (excede limite do servidor)',
        UPLOAD_ERR_FORM_SIZE => 'Arquivo muito grande (excede limite do formulário)',
        UPLOAD_ERR_PARTIAL => 'Upload parcial do arquivo',
        UPLOAD_ERR_NO_FILE => 'Nenhum arquivo enviado',
        UPLOAD_ERR_NO_TMP_DIR => 'Diretório temporário não encontrado',
        UPLOAD_ERR_CANT_WRITE => 'Falha ao escrever arquivo no disco',
        UPLOAD_ERR_EXTENSION => 'Upload interrompido por extensão'
    ];
    
    $errorMessage = $errorMessages[$error] ?? 'Erro desconhecido no upload';
    jsonError('Erro no upload: ' . $errorMessage, 400);
}

$arquivo = $_FILES['imagem'];

// Validar tamanho do arquivo
if ($arquivo['size'] > MAX_FILE_SIZE) {
    jsonError('Arquivo muito grande. Máximo permitido: ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB', 400);
}

// Validar extensão do arquivo
$extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
if (!in_array($extensao, ALLOWED_EXTENSIONS)) {
    jsonError('Tipo de arquivo não permitido. Extensões aceitas: ' . implode(', ', ALLOWED_EXTENSIONS), 400);
}

// Validar tipo MIME
$tiposMimePermitidos = [
    'image/jpeg',
    'image/jpg', 
    'image/png',
    'image/webp'
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$tipoMime = finfo_file($finfo, $arquivo['tmp_name']);
finfo_close($finfo);

if (!in_array($tipoMime, $tiposMimePermitidos)) {
    jsonError('Tipo de arquivo inválido detectado', 400);
}

try {
    // Criar diretório de uploads se não existir
    if (!is_dir(UPLOAD_PATH)) {
        if (!mkdir(UPLOAD_PATH, 0755, true)) {
            throw new Exception('Não foi possível criar diretório de uploads');
        }
    }
    
    // Gerar nome único para o arquivo
    $nomeArquivo = uniqid('propriedade_') . '_' . time() . '.' . $extensao;
    $caminhoCompleto = UPLOAD_PATH . $nomeArquivo;
    
    // Mover arquivo para diretório de uploads
    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        throw new Exception('Falha ao mover arquivo enviado');
    }
    
    // Verificar se arquivo foi criado
    if (!file_exists($caminhoCompleto)) {
        throw new Exception('Arquivo não foi criado no servidor');
    }
    
    // Gerar URL relativa para o frontend
    $urlRelativa = 'serve-image.php?path=uploads/' . $nomeArquivo;
    
    // Retornar sucesso com URL da imagem
    jsonSuccess([
        'url' => $urlRelativa,
        'nome_arquivo' => $nomeArquivo,
        'tamanho' => $arquivo['size'],
        'tipo' => $tipoMime
    ], 'Imagem enviada com sucesso');
    
} catch (Exception $e) {
    // Log do erro
    error_log("Erro no upload de imagem: " . $e->getMessage());
    
    // Tentar remover arquivo se foi criado
    if (isset($caminhoCompleto) && file_exists($caminhoCompleto)) {
        unlink($caminhoCompleto);
    }
    
    // Retornar erro
    jsonError('Erro interno do servidor no upload: ' . $e->getMessage(), 500);
}
?>
