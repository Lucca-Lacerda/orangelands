<?php
echo "Teste PHP funcionando!<br>";

// Teste 1: Verificar se arquivo existe
if (file_exists('db-hostinger.php')) {
    echo "✅ Arquivo db-hostinger.php existe<br>";
} else {
    echo "❌ Arquivo db-hostinger.php NÃO existe<br>";
}

// Teste 2: Tentar ler o arquivo
if (file_exists('db-hostinger.php')) {
    $content = file_get_contents('db-hostinger.php');
    if (strpos($content, 'DB_HOST') !== false) {
        echo "✅ Arquivo contém DB_HOST<br>";
    } else {
        echo "❌ Arquivo NÃO contém DB_HOST<br>";
    }
    
    if (strpos($content, 'getDB') !== false) {
        echo "✅ Arquivo contém função getDB<br>";
    } else {
        echo "❌ Arquivo NÃO contém função getDB<br>";
    }
}

echo "Fim do teste!";
?>
