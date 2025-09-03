<?php
/**
 * Servidor de Imagens para Frontend
 * Orange Lands USA
 */

// Configurar headers para imagens
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Pegar o caminho da imagem da URL
$imagePath = $_GET['path'] ?? '';

if (empty($imagePath)) {
    http_response_code(400);
    echo 'Caminho da imagem não especificado';
    exit;
}

// Construir caminho completo
$fullPath = __DIR__ . '/assets/' . $imagePath;

// Verificar se o arquivo existe
if (!file_exists($fullPath)) {
    http_response_code(404);
    echo 'Imagem não encontrada';
    exit;
}

// Verificar se é uma imagem válida
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions)) {
    http_response_code(400);
    echo 'Tipo de arquivo não permitido';
    exit;
}

// Pegar informações do arquivo
$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($fileInfo, $fullPath);
finfo_close($fileInfo);

// Configurar headers da imagem
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($fullPath));
header('Cache-Control: public, max-age=31536000'); // Cache por 1 ano

// Servir a imagem
readfile($fullPath);
exit;
?>
