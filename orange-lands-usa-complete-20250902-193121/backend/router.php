<?php
/**
 * Sistema de Roteamento - Orange Lands USA
 * Mapeia URLs amigáveis para arquivos dinâmicos e APIs
 */

// Verificar se é uma requisição para propriedades (URLs amigáveis)
if (preg_match('/^\/properties\/([^\/]+)\.html$/', $_SERVER['REQUEST_URI'], $matches)) {
    // Usar o arquivo properties-direct.php
    include __DIR__ . '/properties-direct.php';
    exit;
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
    // Deixar que o property.php seja tratado diretamente
    return false;
}

// Se não for nenhuma das rotas acima, continuar com o fluxo normal
// (será tratado pelo index.php ou retornará 404)
?>
