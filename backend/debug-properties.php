<?php
/**
 * Debug de URLs de Propriedades - Orange Lands USA
 * Verifica o que está acontecendo com as requisições
 */

// Forçar Content-Type correto
header('Content-Type: text/html; charset=utf-8');

echo "<h1>🔍 Debug de URLs de Propriedades</h1>";

echo "<h2>📊 Informações da Requisição</h2>";
echo "<p><strong>REQUEST_URI:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>";
echo "<p><strong>REQUEST_METHOD:</strong> " . htmlspecialchars($_SERVER['REQUEST_METHOD']) . "</p>";
echo "<p><strong>HTTP_HOST:</strong> " . htmlspecialchars($_SERVER['HTTP_HOST']) . "</p>";
echo "<p><strong>QUERY_STRING:</strong> " . htmlspecialchars($_SERVER['QUERY_STRING'] ?? '') . "</p>";

echo "<h2>🔗 Parâmetros GET</h2>";
echo "<pre>" . print_r($_GET, true) . "</pre>";

echo "<h2>📁 Mapeamento de Propriedades</h2>";
$property_mapping = [
    'lot-10' => '10',
    '324-sandpiper-st' => '1',
    '123-roebuck-st' => '2',
    '408-mourning-dove-rd' => '3',
    '5142-pueblo-ave' => '4',
    'adrian-ave-interlachen' => '5',
    'caribbean-st-interlachen' => '6',
    'delta-ct-interlachen' => '7',
    'easy-ln' => '8',
    'lake-lucy-cir-interlachen' => '9'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Slug</th><th>ID</th></tr>";
foreach ($property_mapping as $slug => $id) {
    echo "<tr><td>$slug</td><td>$id</td></tr>";
}
echo "</table>";

echo "<h2>🔍 Extração da URL</h2>";
$request_uri = $_SERVER['REQUEST_URI'];
$property_name = '';

if (preg_match('/\/properties\/([^\/]+)\.html$/', $request_uri, $matches)) {
    $property_name = $matches[1];
    echo "<p><strong>✅ Regex funcionou:</strong> " . htmlspecialchars($property_name) . "</p>";
} else {
    echo "<p><strong>❌ Regex não funcionou</strong></p>";
}

echo "<p><strong>Nome da propriedade extraído:</strong> " . htmlspecialchars($property_name) . "</p>";

if (!empty($property_name)) {
    if (isset($property_mapping[$property_name])) {
        $property_id = $property_mapping[$property_name];
        echo "<p><strong>✅ ID encontrado:</strong> $property_id</p>";
    } else {
        echo "<p><strong>❌ ID não encontrado para:</strong> " . htmlspecialchars($property_name) . "</p>";
    }
}

echo "<h2>🧪 Teste de URLs</h2>";
echo "<p><a href='/properties/lot-10.html'>Teste: /properties/lot-10.html</a></p>";
echo "<p><a href='/properties/324-sandpiper-st.html'>Teste: /properties/324-sandpiper-st.html</a></p>";
echo "<p><a href='/properties/123-roebuck-st.html'>Teste: /properties/123-roebuck-st.html</a></p>";

echo "<h2>📱 Teste Direto</h2>";
echo "<p><a href='/properties-direct.php?slug=lot-10'>Teste: properties-direct.php?slug=lot-10</a></p>";
echo "<p><a href='/properties-direct.php?slug=324-sandpiper-st'>Teste: properties-direct.php?slug=324-sandpiper-st</a></p>";

echo "<h2>🔗 Voltar</h2>";
echo "<p><a href='/test-final.html'>← Voltar ao Teste Final</a></p>";
echo "<p><a href='/'>← Voltar ao Início</a></p>";
?>
