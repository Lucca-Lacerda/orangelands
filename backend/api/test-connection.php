<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    require_once '../config/db.php';
    
    $db = getDB();
    
    // Testar conexão
    if ($db->ping()) {
        echo json_encode([
            'success' => true,
            'message' => 'Conexão com MySQL estabelecida com sucesso',
            'server_info' => $db->server_info,
            'host_info' => $db->host_info
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Falha na conexão com MySQL'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Erro de conexão: ' . $e->getMessage()
    ]);
}
?>
