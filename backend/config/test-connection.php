<?php
/**
 * Teste de Conexão com Banco de Dados
 * Orange Lands USA - Hostinger
 */

// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Teste de Conexão com Banco de Dados</h1>";

// Incluir configuração
try {
    require_once 'db-hostinger.php';
    echo "✅ Arquivo de configuração carregado<br>";
} catch (Exception $e) {
    echo "❌ Erro ao carregar configuração: " . $e->getMessage() . "<br>";
    exit;
}

// Mostrar configurações (sem senha)
echo "<h2>📋 Configurações:</h2>";
echo "Host: " . DB_HOST . "<br>";
echo "Banco: " . DB_NAME . "<br>";
echo "Usuário: " . DB_USER . "<br>";
echo "Senha: " . (DB_PASS ? "***configurada***" : "❌ NÃO CONFIGURADA") . "<br>";

// Testar conexão
echo "<h2>🔌 Teste de Conexão:</h2>";
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    echo "DSN: " . $dsn . "<br>";
    
    $db = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "✅ Conexão com banco estabelecida com sucesso!<br>";
    
    // Testar query simples
    $stmt = $db->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "✅ Query de teste executada: " . $result['test'] . "<br>";
    
    // Verificar se as tabelas existem
    echo "<h2>📊 Verificação de Tabelas:</h2>";
    $tables = ['usuarios', 'propriedades', 'sessoes', 'blogs'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
            $result = $stmt->fetch();
            echo "✅ Tabela '$table': " . $result['count'] . " registros<br>";
        } catch (Exception $e) {
            echo "❌ Tabela '$table': NÃO EXISTE<br>";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
    echo "Código do erro: " . $e->getCode() . "<br>";
    
    // Diagnóstico específico
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<br>🔍 <strong>DIAGNÓSTICO:</strong> Credenciais incorretas ou usuário sem permissão<br>";
    } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "<br>🔍 <strong>DIAGNÓSTICO:</strong> Banco de dados não existe<br>";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "<br>🔍 <strong>DIAGNÓSTICO:</strong> Host incorreto ou servidor MySQL não está rodando<br>";
    }
}

echo "<h2>🎯 Próximos Passos:</h2>";
echo "<p>Se houver erros, corrija as configurações no arquivo <code>db-hostinger.php</code></p>";
echo "<p>Se as tabelas não existem, importe o arquivo SQL no phpMyAdmin</p>";
?>
