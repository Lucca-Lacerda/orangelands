<?php
/**
 * Logout - Orange Lands USA
 * Remove tokens e redireciona para login
 */

// Incluir configurações
require_once '../config/db.php';

// Verificar se é uma requisição POST (para logout via JavaScript)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retornar JSON para logout via JavaScript
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Logout realizado com sucesso'
    ]);
    exit;
}

// Se for GET, redirecionar para login (fallback)
header('Location: login.php');
exit;
?>
