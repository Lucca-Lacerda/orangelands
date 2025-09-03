<?php
/**
 * Gerador de Arquivos HTML para Propriedades Novas - Orange Lands USA
 * Este script cria arquivos HTML para propriedades que não têm arquivos físicos
 */

require_once 'config/db.php';

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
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
    $template = file_get_contents(__DIR__ . '/template-property-exact.html');
    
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
        htmlspecialchars($property['imagem_url']),
        htmlspecialchars($cidade),
        htmlspecialchars($zip)
    ], $template);

    return $html;
}

try {
    $db = getDB();
    
    // Buscar propriedades que não têm arquivos HTML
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
        WHERE isDeleted = FALSE 
        ORDER BY id DESC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $properties_dir = '../frontend/properties/';
    $generated_count = 0;
    
    while ($row = $result->fetch_assoc()) {
        $slug = generateSlug($row['titulo']);
        $html_file = $properties_dir . $slug . '.html';
        
        // Verificar se o arquivo já existe
        if (!file_exists($html_file)) {
            $html_content = generatePropertyHTML($row);
            
            if (file_put_contents($html_file, $html_content)) {
                echo "✅ Arquivo criado: $slug.html\n";
                $generated_count++;
            } else {
                echo "❌ Erro ao criar: $slug.html\n";
            }
        } else {
            echo "⏭️  Arquivo já existe: $slug.html\n";
        }
    }
    
    echo "\n🎉 Processo concluído! $generated_count arquivos HTML criados.\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?>
