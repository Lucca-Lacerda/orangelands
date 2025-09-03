<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurações do banco (apenas se não estiverem definidas)
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'imobiliaria');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Função para conectar ao banco (sem conflito)
function getDBProperties() {
    static $mysqli = null;
    
    if ($mysqli === null) {
        try {
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($mysqli->connect_error) {
                throw new Exception("Conexão falhou: " . $mysqli->connect_error);
            }
            
            $mysqli->set_charset(DB_CHARSET);
            
        } catch (Exception $e) {
            error_log("Erro de conexão: " . $e->getMessage());
            throw $e;
        }
    }
    
    return $mysqli;
}
?>
