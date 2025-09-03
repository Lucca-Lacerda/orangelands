<?php
/**
 * Arquivo de Exemplo para Configuração do Banco de Dados
 * Orange Lands USA - Backend
 * 
 * Copie este arquivo para db.php e configure suas credenciais
 */

// Headers CORS para permitir acesso do frontend
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Se for uma requisição OPTIONS (preflight), retornar apenas os headers
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/**
 * Configuração de Conexão com Banco de Dados MySQL
 * Orange Lands USA - Backend
 */

// =====================================================
// CONFIGURAÇÕES DO BANCO DE DADOS
// =====================================================

// Configurações do banco de dados
define('DB_HOST', 'localhost');        // Host do banco (geralmente localhost)
define('DB_NAME', 'imobiliaria');      // Nome do banco de dados
define('DB_USER', 'root');             // Usuário do banco
define('DB_PASS', '');                 // Senha do banco (vazia para desenvolvimento)
define('DB_CHARSET', 'utf8mb4');       // Charset do banco

// =====================================================
// CONFIGURAÇÕES DA APLICAÇÃO
// =====================================================

define('APP_NAME', 'Orange Lands USA');
define('APP_VERSION', '1.0.0');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');  // Caminho para uploads
define('MAX_FILE_SIZE', 5 * 1024 * 1024);               // 5MB máximo

// Tipos de arquivo permitidos para upload
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// =====================================================
// CONFIGURAÇÕES DE SEGURANÇA (PRODUÇÃO)
// =====================================================

// Para produção, recomenda-se:
// - Usar usuário específico do banco (não root)
// - Definir senha forte
// - Limitar acesso por IP
// - Usar SSL para conexão com banco

// Exemplo para produção:
// define('DB_USER', 'orangelands_user');
// define('DB_PASS', 'senha_super_forte_aqui_123!@#');
// define('DB_HOST', '127.0.0.1');  // IP específico

// =====================================================
// INSTRUÇÕES DE INSTALAÇÃO
// =====================================================

/*
1. Copie este arquivo para db.php:
   cp db.example.php db.php

2. Edite db.php com suas credenciais:
   - DB_HOST: Host do seu banco MySQL
   - DB_NAME: Nome do banco (imobiliaria)
   - DB_USER: Usuário do banco
   - DB_PASS: Senha do banco

3. Crie o banco de dados:
   mysql -u root -p
   CREATE DATABASE imobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

4. Execute o script de criação:
   mysql -u root -p imobiliaria < config/database.sql

5. Teste a conexão:
   php test-api.php
*/

// =====================================================
// CLASSE DE CONEXÃO COM O BANCO DE DADOS
// =====================================================

/**
 * Classe de conexão com o banco de dados
 */
class Database {
    private $connection;
    private static $instance = null;

    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                throw new Exception("Falha na conexão: " . $this->connection->connect_error);
            }

            // Configurar charset
            $this->connection->set_charset(DB_CHARSET);
            
            // Configurar timezone
            $this->connection->query("SET time_zone = '-03:00'");
            
        } catch (Exception $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }

    /**
     * Singleton pattern para conexão
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obter conexão mysqli
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Executar query com prepared statement
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Erro na preparação da query: " . $this->connection->error);
            }

            if (!empty($params)) {
                $types = str_repeat('s', count($params)); // Assume todos como string
                $stmt->bind_param($types, ...$params);
            }

            $stmt->execute();
            return $stmt;
            
        } catch (Exception $e) {
            throw new Exception("Erro na execução da query: " . $e->getMessage());
        }
    }

    /**
     * Fechar conexão
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    /**
     * Destrutor
     */
    public function __destruct() {
        $this->close();
    }
}

/**
 * Função helper para obter conexão
 */
function getDB() {
    return Database::getInstance();
}

/**
 * Função helper para resposta JSON
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Função helper para resposta de erro
 */
function jsonError($message, $status = 400) {
    jsonResponse([
        'success' => false,
        'error' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], $status);
}

/**
 * Função helper para resposta de sucesso
 */
function jsonSuccess($data = null, $message = 'Operação realizada com sucesso') {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

/**
 * Função helper para validar dados de entrada
 */
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Função helper para gerar slug
 */
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}
?>
