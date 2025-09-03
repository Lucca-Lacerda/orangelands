<?php
/**
 * Instalador para Hostinger
 * Orange Lands USA
 */

// Verificar se está sendo executado via web
if (php_sapi_name() !== 'cli' && !isset($_GET['install'])) {
    die('Acesse: ' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . '?install=1');
}

echo "<h1>🏠 Orange Lands USA - Instalador Hostinger</h1>";

// Verificar requisitos
echo "<h2>📋 Verificando Requisitos</h2>";

$requirements = [
    'PHP Version' => version_compare(PHP_VERSION, '8.1.0', '>='),
    'PDO Extension' => extension_loaded('pdo'),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'JSON Extension' => extension_loaded('json'),
    'FileInfo Extension' => extension_loaded('fileinfo'),
    'GD Extension' => extension_loaded('gd'),
];

foreach ($requirements as $req => $status) {
    echo $status ? "✅ $req" : "❌ $req";
    echo "<br>";
}

// Verificar permissões de escrita
echo "<h2>📁 Verificando Permissões</h2>";

$directories = [
    'backend/assets/uploads',
    'frontend/assets/uploads',
    'backend/logs'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    $writable = is_writable($dir);
    echo $writable ? "✅ $dir (gravável)" : "❌ $dir (não gravável)";
    echo "<br>";
}

echo "<h2>🗄️ Configuração do Banco de Dados</h2>";
echo "<p>Para configurar o banco de dados:</p>";
echo "<ol>";
echo "<li>Acesse o painel do Hostinger</li>";
echo "<li>Vá em 'Bancos de Dados MySQL'</li>";
echo "<li>Crie um novo banco de dados</li>";
echo "<li>Edite o arquivo <code>backend/config/db-hostinger.php</code></li>";
echo "<li>Substitua as credenciais pelos seus dados</li>";
echo "</ol>";

echo "<h2>📊 Importar Banco de Dados</h2>";
echo "<p>Importe o arquivo <code>backend/config/database.sql</code> no seu banco de dados.</p>";

echo "<h2>🎉 Instalação Concluída!</h2>";
echo "<p>Seu sistema Orange Lands USA está pronto para uso!</p>";
echo "<p><a href='frontend/index.html'>🏠 Acessar Site</a> | <a href='backend/admin/login.php'>⚙️ Admin Panel</a></p>";
?>
