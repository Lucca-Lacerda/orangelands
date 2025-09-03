<?php
/**
 * Ponto de Entrada Principal - Orange Lands USA
 * Processa todas as requisições e URLs
 */

// Log de debug
error_log("DEBUG: index.php executado - URI: " . $_SERVER['REQUEST_URI']);

// Verificar se é uma requisição para propriedades (URLs amigáveis)
if (preg_match('/^\/properties\/([^\/]+)\.html$/', $_SERVER['REQUEST_URI'], $matches)) {
    error_log("DEBUG: URL de propriedade detectada: " . $matches[1]);
    
    // Incluir o arquivo de propriedades diretamente
    include __DIR__ . '/properties-direct.php';
    exit;
}

// Verificar se é uma requisição para API
if (strpos($_SERVER['REQUEST_URI'], '/api/') === 0) {
    // Processar requisições da API
    $api_file = __DIR__ . $_SERVER['REQUEST_URI'];
    if (file_exists($api_file)) {
        include $api_file;
        exit;
    }
}

// Verificar se é uma requisição para admin
if (strpos($_SERVER['REQUEST_URI'], '/admin/') === 0) {
    // Processar requisições do admin
    $admin_file = __DIR__ . $_SERVER['REQUEST_URI'];
    if (file_exists($admin_file)) {
        include $admin_file;
        exit;
    }
}

// Verificar se é uma requisição para assets
if (preg_match('/^\/assets\/(.+)$/', $_SERVER['REQUEST_URI'], $matches)) {
    $asset_path = $matches[1];
    $file_path = '../frontend/assets/' . $asset_path;
    
    if (file_exists($file_path)) {
        // Determinar MIME type
        $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        $mime_types = [
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'css' => 'text/css',
            'js' => 'application/javascript'
        ];
        
        $mime_type = $mime_types[$extension] ?? 'application/octet-stream';
        
        header('Content-Type: ' . $mime_type);
        header('Content-Length: ' . filesize($file_path));
        header('Cache-Control: public, max-age=31536000');
        
        readfile($file_path);
        exit;
    }
}

// Verificar se é uma requisição direta para property.php
if (strpos($_SERVER['REQUEST_URI'], '/property.php') === 0) {
    // Incluir o property.php do backend
    include __DIR__ . '/property.php';
    exit;
}

// Se não for nenhuma das rotas acima, incluir o router.php
include __DIR__ . '/router.php';
?>
