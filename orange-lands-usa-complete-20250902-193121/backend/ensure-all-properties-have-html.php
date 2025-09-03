<?php
/**
 * Script para garantir que todas as propriedades tenham arquivos HTML
 * Orange Lands USA - Backend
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
        htmlspecialchars($property['imagem_url'] ?? ''),
        htmlspecialchars($cidade),
        htmlspecialchars($zip)
    ], $template);

    return $html;
}

try {
    $db = getDB();
    
    // Buscar todas as propriedades ativas
    $result = $db->query("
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
    
    $created = 0;
    $skipped = 0;
    $errors = 0;
    
    while ($row = $result->fetch_assoc()) {
        $slug = generateSlug($row['titulo']);
        $html_file = __DIR__ . '/../frontend/properties/' . $slug . '.html';
        
        // Verificar se arquivo já existe
        if (file_exists($html_file)) {
            echo "⏭️  Arquivo já existe: {$slug}.html\n";
            $skipped++;
            continue;
        }
        
        // Gerar HTML
        $html_content = generatePropertyHTML($row);
        
        // Criar arquivo
        if (file_put_contents($html_file, $html_content)) {
            echo "✅ Arquivo criado: {$slug}.html\n";
            $created++;
        } else {
            echo "❌ Erro ao criar: {$slug}.html\n";
            $errors++;
        }
    }
    
    echo "\n🎉 Processo concluído!\n";
    echo "📊 Estatísticas:\n";
    echo "   ✅ Criados: {$created}\n";
    echo "   ⏭️  Já existiam: {$skipped}\n";
    echo "   ❌ Erros: {$errors}\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?>
