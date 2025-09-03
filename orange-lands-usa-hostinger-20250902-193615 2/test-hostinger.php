<?php
/**
 * Teste de Funcionamento - Hostinger
 * Orange Lands USA
 */

echo "<h1>🧪 Teste de Funcionamento - Hostinger</h1>";

// Teste 1: PHP Version
echo "<h2>📋 Teste 1: Versão do PHP</h2>";
echo "Versão atual: " . PHP_VERSION . "<br>";
if (version_compare(PHP_VERSION, '8.1.0', '>=')) {
    echo "✅ PHP 8.1+ OK<br>";
} else {
    echo "❌ PHP 8.1+ necessário<br>";
}

// Teste 2: Extensões
echo "<h2>📋 Teste 2: Extensões PHP</h2>";
$extensions = ['pdo', 'pdo_mysql', 'json', 'fileinfo', 'gd'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext OK<br>";
    } else {
        echo "❌ $ext não encontrada<br>";
    }
}

// Teste 3: Conexão com Banco
echo "<h2>📋 Teste 3: Conexão com Banco</h2>";
try {
    require_once 'backend/config/db.php';
    $db = getDB();
    echo "✅ Conexão com banco OK<br>";
    
    // Testar query
    $stmt = $db->query("SELECT COUNT(*) as total FROM propriedades");
    $result = $stmt->fetch();
    echo "✅ Query de teste OK - Propriedades: " . $result['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
}

// Teste 4: Permissões
echo "<h2>📋 Teste 4: Permissões de Escrita</h2>";
$dirs = ['backend/assets/uploads', 'frontend/assets/uploads', 'backend/logs'];
foreach ($dirs as $dir) {
    if (is_writable($dir)) {
        echo "✅ $dir gravável<br>";
    } else {
        echo "❌ $dir não gravável<br>";
    }
}

// Teste 5: URLs
echo "<h2>📋 Teste 5: URLs de Teste</h2>";
$base_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
echo "Base URL: $base_url<br>";
echo "<a href='$base_url/frontend/index.html' target='_blank'>🏠 Frontend</a><br>";
echo "<a href='$base_url/backend/admin/login.php' target='_blank'>⚙️ Admin Panel</a><br>";

echo "<h2>🎉 Teste Concluído!</h2>";
echo "<p>Se todos os testes estão OK, seu sistema está funcionando!</p>";
?>
