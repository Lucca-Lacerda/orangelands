<?php
/**
 * Servidor de Arquivos Estáticos - Orange Lands USA
 * Serve arquivos HTML, CSS, JS e imagens
 */

// Verificar se foi passado um caminho
$file_path = $_GET['path'] ?? '';

if (empty($file_path)) {
    http_response_code(400);
    echo 'Caminho do arquivo não fornecido';
    exit;
}

// Caminhos base para diferentes tipos de arquivos
$base_paths = [
    'properties' => __DIR__ . '/../frontend/properties/',
    'assets' => __DIR__ . '/../frontend/assets/',
    'css' => __DIR__ . '/../frontend/',
    'js' => __DIR__ . '/../frontend/',
    'images' => __DIR__ . '/assets/uploads/'
];

// Determinar o tipo de arquivo baseado no caminho
$file_type = '';
$full_path = '';

if (strpos($file_path, 'properties/') === 0) {
    $file_type = 'properties';
    $full_path = $base_paths['properties'] . substr($file_path, 11); // Remove 'properties/'
} elseif (strpos($file_path, 'assets/') === 0) {
    $file_type = 'assets';
    $full_path = $base_paths['assets'] . substr($file_path, 7); // Remove 'assets/'
} elseif (strpos($file_path, 'css/') === 0) {
    $file_type = 'css';
    $full_path = $base_paths['css'] . $file_path;
} elseif (strpos($file_path, 'js/') === 0) {
    $file_type = 'js';
    $full_path = $base_paths['js'] . $file_path;
} elseif (strpos($file_path, 'images/') === 0) {
    $file_type = 'images';
    $full_path = $base_paths['images'] . substr($file_path, 7); // Remove 'images/'
} else {
    // Tentar caminho direto
    $full_path = __DIR__ . '/../frontend/' . $file_path;
}

// Verificar se o arquivo existe
if (!file_exists($full_path)) {
    http_response_code(404);
    echo 'Arquivo não encontrado: ' . $file_path;
    exit;
}

// Obter informações do arquivo
$file_info = pathinfo($full_path);
$file_extension = strtolower($file_info['extension']);

// Definir MIME type baseado na extensão
$mime_types = [
    'html' => 'text/html',
    'css' => 'text/css',
    'js' => 'application/javascript',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'ico' => 'image/x-icon',
    'svg' => 'image/svg+xml',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf' => 'font/ttf',
    'eot' => 'application/vnd.ms-fontobject'
];

$mime_type = $mime_types[$file_extension] ?? 'application/octet-stream';

// Definir headers
header('Content-Type: ' . $mime_type);
header('Content-Length: ' . filesize($full_path));

// Cache para arquivos estáticos (exceto HTML)
if ($file_extension !== 'html') {
    header('Cache-Control: public, max-age=31536000'); // Cache por 1 ano
    header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 31536000));
}

// Servir o arquivo
readfile($full_path);
?>
