<?php
/**
 * Configuração de Produção - Orange Lands USA
 * Configurações específicas para ambiente de produção
 */

// Desabilitar exibição de erros em produção
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/apache2/orangelands_errors.log');

// Headers CORS para produção
if (isset($_SERVER['REQUEST_METHOD'])) {
    header('Access-Control-Allow-Origin: https://seu-dominio.com');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Content-Type: application/json; charset=utf-8');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

// Configurações do banco de dados para produção
define('DB_HOST', 'localhost');
define('DB_NAME', 'imobiliaria');
define('DB_USER', 'orangelands');
define('DB_PASS', 'OrangeLands2024!');
define('DB_CHARSET', 'utf8mb4');

// Configurações de upload para produção
define('UPLOAD_PATH', '/var/www/orangelands/backend/assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB máximo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Configurações de segurança
define('JWT_SECRET', 'OrangeLands2024_SecretKey_Production');
define('SESSION_TIMEOUT', 3600); // 1 hora
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutos

// Configurações de cache
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 hora

// Configurações de email (para notificações)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu-email@gmail.com');
define('SMTP_PASSWORD', 'sua-senha-app');
define('SMTP_FROM_EMAIL', 'noreply@seu-dominio.com');
define('SMTP_FROM_NAME', 'Orange Lands USA');

// Configurações de backup
define('BACKUP_ENABLED', true);
define('BACKUP_PATH', '/var/backups/orangelands/');
define('BACKUP_RETENTION_DAYS', 30);

// Configurações de monitoramento
define('MONITORING_ENABLED', true);
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE', '/var/log/apache2/orangelands_app.log');

// Configurações de rate limiting
define('RATE_LIMIT_ENABLED', true);
define('RATE_LIMIT_REQUESTS', 100); // 100 requests por hora
define('RATE_LIMIT_WINDOW', 3600); // 1 hora

// Configurações de compressão
define('GZIP_ENABLED', true);
define('GZIP_LEVEL', 6);

// Configurações de CDN (se usar)
define('CDN_ENABLED', false);
define('CDN_URL', 'https://cdn.seu-dominio.com');

// Configurações de analytics
define('ANALYTICS_ENABLED', true);
define('GOOGLE_ANALYTICS_ID', 'GA-XXXXXXXXX');

// Configurações de SEO
define('SITE_NAME', 'Orange Lands USA');
define('SITE_DESCRIPTION', 'Propriedades e terrenos nos Estados Unidos');
define('SITE_KEYWORDS', 'propriedades, terrenos, imóveis, Estados Unidos, investimento');
define('SITE_URL', 'https://seu-dominio.com');

// Configurações de manutenção
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'Site em manutenção. Volte em breve!');

// Configurações de debug (desabilitado em produção)
define('DEBUG_MODE', false);
define('DEBUG_SHOW_QUERIES', false);
define('DEBUG_SHOW_ERRORS', false);

// Configurações de timezone
date_default_timezone_set('America/New_York');

// Configurações de locale
setlocale(LC_ALL, 'pt_BR.UTF-8');

// Configurações de memória
ini_set('memory_limit', '256M');
ini_set('max_execution_time', 30);
ini_set('max_input_time', 30);

// Configurações de upload
ini_set('upload_max_filesize', '5M');
ini_set('post_max_size', '5M');
ini_set('max_file_uploads', 20);

// Configurações de sessão
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Configurações de segurança adicional
ini_set('expose_php', 0);
ini_set('allow_url_fopen', 0);
ini_set('allow_url_include', 0);

// Função para obter conexão com o banco
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $db = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Erro de conexão com o banco: " . $e->getMessage());
            http_response_code(500);
            die('Erro interno do servidor');
        }
    }
    
    return $db;
}

// Função para log de segurança
function logSecurity($message, $level = 'INFO') {
    if (MONITORING_ENABLED) {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
        file_put_contents(LOG_FILE, $logMessage, FILE_APPEND | LOCK_EX);
    }
}

// Função para verificar se está em manutenção
function checkMaintenanceMode() {
    if (MAINTENANCE_MODE) {
        http_response_code(503);
        die(MAINTENANCE_MESSAGE);
    }
}

// Função para verificar rate limiting
function checkRateLimit($ip) {
    if (!RATE_LIMIT_ENABLED) {
        return true;
    }
    
    $cacheFile = sys_get_temp_dir() . '/rate_limit_' . md5($ip);
    $currentTime = time();
    
    if (file_exists($cacheFile)) {
        $data = json_decode(file_get_contents($cacheFile), true);
        
        if ($currentTime - $data['timestamp'] < RATE_LIMIT_WINDOW) {
            if ($data['count'] >= RATE_LIMIT_REQUESTS) {
                logSecurity("Rate limit excedido para IP: $ip", 'WARNING');
                return false;
            }
            $data['count']++;
        } else {
            $data = ['count' => 1, 'timestamp' => $currentTime];
        }
    } else {
        $data = ['count' => 1, 'timestamp' => $currentTime];
    }
    
    file_put_contents($cacheFile, json_encode($data));
    return true;
}

// Função para sanitizar entrada
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    
    return $input;
}

// Função para gerar token seguro
function generateSecureToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Função para hash de senha
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

// Função para verificar senha
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Função para resposta JSON
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    
    if (GZIP_ENABLED && extension_loaded('zlib')) {
        ob_start('ob_gzhandler');
    }
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    
    if (GZIP_ENABLED && extension_loaded('zlib')) {
        ob_end_flush();
    }
    
    exit();
}

// Função para resposta de sucesso
function jsonSuccess($data = null, $message = 'Sucesso') {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => time()
    ]);
}

// Função para resposta de erro
function jsonError($message = 'Erro interno do servidor', $status = 500) {
    jsonResponse([
        'success' => false,
        'error' => $message,
        'timestamp' => time()
    ], $status);
}

// Verificar manutenção
checkMaintenanceMode();

// Verificar rate limiting
if (!checkRateLimit($_SERVER['REMOTE_ADDR'] ?? 'unknown')) {
    jsonError('Muitas requisições. Tente novamente mais tarde.', 429);
}

// Log de acesso
logSecurity("Acesso de IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . " para: " . ($_SERVER['REQUEST_URI'] ?? 'unknown'));

?>
