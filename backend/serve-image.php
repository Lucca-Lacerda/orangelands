<?php
/**
 * Servidor de Imagens - Orange Lands USA
 * Serve imagens com caminhos corretos
 */

// Verificar se foi passado um caminho de imagem
$image_path = $_GET['path'] ?? '';

if (empty($image_path)) {
    http_response_code(400);
    echo 'Caminho da imagem não fornecido';
    exit;
}

// Caminho base para as imagens
$base_path = __DIR__ . '/assets/';

// Construir caminho completo
$full_path = $base_path . $image_path;

// Verificar se o arquivo existe
if (!file_exists($full_path)) {
    // Tentar caminho alternativo no frontend
    $frontend_path = __DIR__ . '/../frontend/assets/' . $image_path;
    
    if (!file_exists($frontend_path)) {
        // Tentar caminho relativo ao backend
        $backend_path = __DIR__ . '/' . $image_path;
        
        if (!file_exists($backend_path)) {
            // Tentar caminho direto no frontend (sem assets/)
            $direct_frontend_path = __DIR__ . '/../frontend/' . $image_path;
            
            if (!file_exists($direct_frontend_path)) {
                // Tentar caminho no frontend/assets/ (removendo prefixo assets/ se existir)
                $clean_path = str_replace('assets/', '', $image_path);
                $clean_frontend_path = __DIR__ . '/../frontend/assets/' . $clean_path;
                
                if (!file_exists($clean_frontend_path)) {
                    http_response_code(404);
                    echo 'Imagem não encontrada: ' . $image_path;
                    exit;
                }
                
                $full_path = $clean_frontend_path;
            } else {
                $full_path = $direct_frontend_path;
            }
        } else {
            $full_path = $backend_path;
        }
    } else {
        $full_path = $frontend_path;
    }
}

// Verificar se é realmente um arquivo de imagem
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$file_extension = strtolower(pathinfo($full_path, PATHINFO_EXTENSION));

if (!in_array($file_extension, $allowed_extensions)) {
    http_response_code(400);
    echo 'Tipo de arquivo não permitido';
    exit;
}

// Obter informações do arquivo
$file_info = pathinfo($full_path);
$mime_type = '';

// Definir MIME type baseado na extensão
switch ($file_extension) {
    case 'jpg':
    case 'jpeg':
        $mime_type = 'image/jpeg';
        break;
    case 'png':
        $mime_type = 'image/png';
        break;
    case 'gif':
        $mime_type = 'image/gif';
        break;
    case 'webp':
        $mime_type = 'image/webp';
        break;
    default:
        $mime_type = 'application/octet-stream';
}

// Definir headers
header('Content-Type: ' . $mime_type);
header('Content-Length: ' . filesize($full_path));
header('Cache-Control: public, max-age=31536000'); // Cache por 1 ano
header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 31536000));

// Servir o arquivo
readfile($full_path);
?>
