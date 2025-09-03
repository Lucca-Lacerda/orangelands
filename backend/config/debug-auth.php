<?php
/**
 * Debug de Autenticação
 * Orange Lands USA - Hostinger
 */

// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Debug de Autenticação</h1>";

// Teste 1: Verificar se arquivos existem
echo "<h2>📁 Verificação de Arquivos:</h2>";
$files = [
    'db-hostinger.php',
    'db.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file NÃO EXISTE<br>";
    }
}

// Teste 2: Tentar incluir db-hostinger.php
echo "<h2>🔌 Teste de Inclusão:</h2>";
try {
    require_once __DIR__ . '/db-hostinger.php';
    echo "✅ db-hostinger.php carregado com sucesso<br>";
    
    // Verificar se as constantes foram definidas
    if (defined('DB_HOST')) {
        echo "✅ DB_HOST definido: " . DB_HOST . "<br>";
    } else {
        echo "❌ DB_HOST não definido<br>";
    }
    
    if (defined('DB_NAME')) {
        echo "✅ DB_NAME definido: " . DB_NAME . "<br>";
    } else {
        echo "❌ DB_NAME não definido<br>";
    }
    
    if (defined('DB_USER')) {
        echo "✅ DB_USER definido: " . DB_USER . "<br>";
    } else {
        echo "❌ DB_USER não definido<br>";
    }
    
    if (defined('DB_PASS')) {
        echo "✅ DB_PASS definido: " . (DB_PASS ? "***configurada***" : "❌ VAZIA") . "<br>";
    } else {
        echo "❌ DB_PASS não definido<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erro ao carregar db-hostinger.php: " . $e->getMessage() . "<br>";
}

// Teste 3: Tentar incluir db.php
echo "<h2>🔌 Teste de db.php:</h2>";
try {
    require_once __DIR__ . '/db.php';
    echo "✅ db.php carregado com sucesso<br>";
} catch (Exception $e) {
    echo "❌ Erro ao carregar db.php: " . $e->getMessage() . "<br>";
}

// Teste 4: Testar conexão
echo "<h2>🔌 Teste de Conexão:</h2>";
try {
    if (function_exists('getDB')) {
        $db = getDB();
        echo "✅ Conexão estabelecida com sucesso!<br>";
        
        // Testar query
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();
        echo "✅ Query de teste: " . $result['test'] . "<br>";
    } else {
        echo "❌ Função getDB não existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
}

echo "<h2>🎯 Próximos Passos:</h2>";
echo "<p>Se houver erros, corrija o arquivo <code>db-hostinger.php</code></p>";
?>
