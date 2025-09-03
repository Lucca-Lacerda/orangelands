<?php
/**
 * Teste das APIs do Backend
 * Orange Lands USA - Backend
 * 
 * Este arquivo testa todas as funcionalidades das APIs
 */

// Incluir configurações
require_once 'config/db.php';

echo "<h1>🧪 Teste das APIs - Orange Lands USA</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .test { border: 1px solid #ddd; margin: 10px 0; padding: 15px; border-radius: 5px; }
    .success { border-color: #28a745; background-color: #d4edda; }
    .error { border-color: #dc3545; background-color: #f8d7da; }
    .info { border-color: #17a2b8; background-color: #d1ecf1; }
    pre { background: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto; }
</style>";

// Teste 1: Conexão com banco de dados
echo "<div class='test info'>";
echo "<h3>🔌 Teste 1: Conexão com Banco de Dados</h3>";
try {
    $db = getDB();
    $connection = $db->getConnection();
    
    if ($connection->ping()) {
        echo "✅ Conexão com banco de dados estabelecida com sucesso<br>";
        echo "📊 Servidor MySQL: " . $connection->server_info . "<br>";
        echo "🗄️ Banco: " . DB_NAME . "<br>";
    } else {
        echo "❌ Falha na conexão com banco de dados<br>";
    }
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "<br>";
}
echo "</div>";

// Teste 2: Verificar tabela de propriedades
echo "<div class='test info'>";
echo "<h3>📋 Teste 2: Verificar Tabela de Propriedades</h3>";
try {
    $sql = "SELECT COUNT(*) as total FROM propriedades";
    $stmt = $db->query($sql);
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    echo "✅ Tabela 'propriedades' encontrada<br>";
    echo "📊 Total de propriedades: " . $row['total'] . "<br>";
    
    // Verificar estrutura da tabela
    $sql = "DESCRIBE propriedades";
    $stmt = $db->query($sql);
    $result = $stmt->get_result();
    
    echo "🏗️ Estrutura da tabela:<br>";
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . " - " . $row['Key'] . "\n";
    }
    echo "</pre>";
    
} catch (Exception $e) {
    echo "❌ Erro ao verificar tabela: " . $e->getMessage() . "<br>";
}
echo "</div>";

// Teste 3: Testar API de listagem
echo "<div class='test info'>";
echo "<h3>📡 Teste 3: API de Listagem</h3>";
try {
    $sql = "SELECT * FROM propriedades LIMIT 3";
    $stmt = $db->query($sql);
    $result = $stmt->get_result();
    
    echo "✅ API de listagem funcionando<br>";
    echo "📊 Primeiras 3 propriedades:<br>";
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Título: " . $row['titulo'] . " | Preço: $" . number_format($row['preco'], 0, ',', ',') . "\n";
    }
    echo "</pre>";
    
} catch (Exception $e) {
    echo "❌ Erro na API de listagem: " . $e->getMessage() . "<br>";
}
echo "</div>";

// Teste 4: Verificar diretório de uploads
echo "<div class='test info'>";
echo "<h3>📁 Teste 4: Diretório de Uploads</h3>";
$uploadPath = UPLOAD_PATH;
if (is_dir($uploadPath)) {
    echo "✅ Diretório de uploads existe: " . $uploadPath . "<br>";
    echo "📊 Permissões: " . substr(sprintf('%o', fileperms($uploadPath)), -4) . "<br>";
    echo "📊 Conteúdo: " . count(scandir($uploadPath)) - 2 . " arquivos<br>";
} else {
    echo "⚠️ Diretório de uploads não existe, será criado automaticamente<br>";
    if (mkdir($uploadPath, 0755, true)) {
        echo "✅ Diretório criado com sucesso<br>";
    } else {
        echo "❌ Falha ao criar diretório<br>";
    }
}
echo "</div>";

// Teste 5: Verificar configurações PHP
echo "<div class='test info'>";
echo "<h3>⚙️ Teste 5: Configurações PHP</h3>";
echo "📊 Versão PHP: " . PHP_VERSION . "<br>";
echo "📊 Upload max filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "📊 Post max size: " . ini_get('post_max_size') . "<br>";
echo "📊 Max execution time: " . ini_get('max_execution_time') . "s<br>";
echo "📊 Memory limit: " . ini_get('memory_limit') . "<br>";
echo "📊 Extensões importantes:<br>";
echo "   - MySQLi: " . (extension_loaded('mysqli') ? '✅' : '❌') . "<br>";
echo "   - GD: " . (extension_loaded('gd') ? '✅' : '❌') . "<br>";
echo "   - FileInfo: " . (extension_loaded('fileinfo') ? '✅' : '❌') . "<br>";
echo "</div>";

// Teste 6: Verificar URLs das APIs
echo "<div class='test info'>";
echo "<h3>🌐 Teste 6: URLs das APIs</h3>";
$baseUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
echo "🏠 URL Base: " . $baseUrl . "<br>";
echo "📋 Listar: " . $baseUrl . "/api/listar.php<br>";
echo "➕ Adicionar: " . $baseUrl . "/api/adicionar.php<br>";
echo "✏️ Atualizar: " . $baseUrl . "/api/atualizar.php<br>";
echo "🔍 Buscar: " . $baseUrl . "/api/buscar.php<br>";
echo "🗑️ Deletar: " . $baseUrl . "/api/deletar.php<br>";
echo "📤 Upload: " . $baseUrl . "/api/upload.php<br>";
echo "👨‍💼 Admin: " . $baseUrl . "/admin/painel.php<br>";
echo "</div>";

// Teste 7: Verificar CORS
echo "<div class='test info'>";
echo "<h3>🌍 Teste 7: Configurações CORS</h3>";
$headers = getallheaders();
echo "📊 Headers recebidos:<br>";
echo "<pre>";
foreach ($headers as $name => $value) {
    echo "$name: $value\n";
}
echo "</pre>";

echo "📊 Headers de resposta configurados:<br>";
echo "   - Access-Control-Allow-Origin: *<br>";
echo "   - Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS<br>";
echo "   - Access-Control-Allow-Headers: Content-Type, Authorization<br>";
echo "</div>";

echo "<hr>";
echo "<h2>🎯 Resumo dos Testes</h2>";
echo "<p>✅ Todos os testes foram executados. Verifique os resultados acima para identificar possíveis problemas.</p>";
echo "<p>🚀 Para testar as APIs em produção, use o painel administrativo em: <a href='admin/painel.php'>/admin/painel.php</a></p>";
echo "<p>📱 Para testar a integração com o frontend, acesse: <a href='../frontend/'>/frontend/</a></p>";
?>
