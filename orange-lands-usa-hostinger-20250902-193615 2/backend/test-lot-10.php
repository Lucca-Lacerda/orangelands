<?php
/**
 * Teste Específico para Lot 10 - Orange Lands USA
 * Verifica se a propriedade está sendo encontrada corretamente
 */

// Forçar Content-Type correto
header('Content-Type: text/html; charset=utf-8');

echo "<h1>🧪 Teste Específico para Lot 10</h1>";

// Incluir configuração do banco
require_once 'config/db-properties.php';

try {
    $db = getDBProperties();
    
    echo "<h2>📊 Teste de Conexão</h2>";
    echo "<p>✅ Conexão com banco estabelecida</p>";
    
    // Testar busca por ID 10
    echo "<h2>🔍 Busca por ID 10</h2>";
    $property_id = 10;
    $stmt = $db->prepare("SELECT * FROM propriedades WHERE id = ?");
    $stmt->bind_param("i", $property_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo "<p>❌ Propriedade com ID 10 não encontrada</p>";
    } else {
        $property = $result->fetch_assoc();
        echo "<p>✅ Propriedade encontrada:</p>";
        echo "<ul>";
        echo "<li><strong>ID:</strong> " . $property['id'] . "</li>";
        echo "<li><strong>Título:</strong> " . htmlspecialchars($property['titulo']) . "</li>";
        echo "<li><strong>Endereço:</strong> " . htmlspecialchars($property['endereco']) . "</li>";
        echo "<li><strong>Acres:</strong> " . $property['acres'] . "</li>";
        echo "<li><strong>Preço:</strong> $" . number_format($property['preco'], 0, ',', '.') . "</li>";
        echo "</ul>";
    }
    $stmt->close();
    
    // Testar busca por título "lot 10"
    echo "<h2>🔍 Busca por Título 'lot 10'</h2>";
    $search_term = "%lot 10%";
    $stmt = $db->prepare("SELECT * FROM propriedades WHERE titulo LIKE ?");
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo "<p>❌ Propriedade com título 'lot 10' não encontrada</p>";
    } else {
        echo "<p>✅ Propriedades encontradas com título 'lot 10':</p>";
        while ($row = $result->fetch_assoc()) {
            echo "<ul>";
            echo "<li><strong>ID:</strong> " . $row['id'] . "</li>";
            echo "<li><strong>Título:</strong> " . htmlspecialchars($row['titulo']) . "</li>";
            echo "<li><strong>Endereço:</strong> " . htmlspecialchars($row['endereco']) . "</li>";
            echo "</ul>";
        }
    }
    $stmt->close();
    
    // Listar todas as propriedades
    echo "<h2>📋 Todas as Propriedades</h2>";
    $result = $db->query("SELECT id, titulo, endereco, acres FROM propriedades ORDER BY id");
    
    if ($result->num_rows === 0) {
        echo "<p>❌ Nenhuma propriedade encontrada</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Título</th><th>Endereço</th><th>Acres</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['titulo']) . "</td>";
            echo "<td>" . htmlspecialchars($row['endereco']) . "</td>";
            echo "<td>" . $row['acres'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}

echo "<h2>🧪 Teste de URLs</h2>";
echo "<p><a href='/properties/lot-10.html'>Teste: /properties/lot-10.html</a></p>";
echo "<p><a href='/properties-direct.php?slug=lot-10'>Teste: properties-direct.php?slug=lot-10</a></p>";
echo "<p><a href='/property.php?id=10'>Teste: property.php?id=10</a></p>";

echo "<h2>🔗 Voltar</h2>";
echo "<p><a href='/test-final.html'>← Voltar ao Teste Final</a></p>";
echo "<p><a href='/'>← Voltar ao Início</a></p>";
?>
