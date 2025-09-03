<?php
/**
 * Configuração JWT para Orange Lands USA
 * Sistema de autenticação e sessões
 */

// =====================================================
// CONFIGURAÇÕES JWT
// =====================================================

// Chave secreta para assinatura dos tokens (ALTERAR EM PRODUÇÃO!)
define('JWT_SECRET_KEY', 'orangelands_jwt_secret_key_2025_very_long_and_secure');
define('JWT_REFRESH_SECRET_KEY', 'orangelands_refresh_secret_key_2025_very_long_and_secure');

// Tempo de expiração dos tokens (em segundos)
define('JWT_ACCESS_TOKEN_EXPIRY', 3600);        // 1 hora
define('JWT_REFRESH_TOKEN_EXPIRY', 604800);     // 7 dias

// Algoritmo de assinatura
define('JWT_ALGORITHM', 'HS256');

// =====================================================
// CONFIGURAÇÕES DE SEGURANÇA
// =====================================================

// Número máximo de sessões ativas por usuário
define('MAX_ACTIVE_SESSIONS_PER_USER', 5);

// Tempo de inatividade para expirar sessão (em segundos)
define('SESSION_INACTIVITY_TIMEOUT', 1800); // 30 minutos

// IPs permitidos para acesso admin (vazio = todos)
define('ADMIN_ALLOWED_IPS', []);

// =====================================================
// CONFIGURAÇÕES DE LOG
// =====================================================

// Habilitar logs de autenticação
define('LOG_AUTH_ATTEMPTS', true);
define('LOG_LOGIN_SUCCESS', true);
define('LOG_LOGIN_FAILURE', true);
define('LOG_LOGOUT', true);
define('LOG_TOKEN_REFRESH', true);

// Arquivo de log
define('AUTH_LOG_FILE', __DIR__ . '/../logs/auth.log');

// =====================================================
// FUNÇÕES HELPER JWT
// =====================================================

/**
 * Gerar token JWT
 */
function generateJWT($payload, $secret = JWT_SECRET_KEY, $expiry = JWT_ACCESS_TOKEN_EXPIRY) {
    $header = json_encode(['typ' => 'JWT', 'alg' => JWT_ALGORITHM]);
    $payload['iat'] = time();
    $payload['exp'] = time() + $expiry;
    $payload['jti'] = uniqid();
    
    $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($payload)));
    
    $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, $secret, true);
    $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
    
    return $base64Header . "." . $base64Payload . "." . $base64Signature;
}

/**
 * Verificar token JWT
 */
function verifyJWT($token, $secret = JWT_SECRET_KEY) {
    $parts = explode('.', $token);
    
    if (count($parts) !== 3) {
        return false;
    }
    
    list($header, $payload, $signature) = $parts;
    
    $validSignature = hash_hmac('sha256', $header . "." . $payload, $secret, true);
    $validSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($validSignature));
    
    if ($signature !== $validSignature) {
        return false;
    }
    
    $payloadData = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload)), true);
    
    if (!$payloadData || !isset($payloadData['exp']) || $payloadData['exp'] < time()) {
        return false;
    }
    
    return $payloadData;
}

/**
 * Gerar refresh token
 */
function generateRefreshToken($userId) {
    $payload = [
        'user_id' => $userId,
        'type' => 'refresh',
        'session_id' => uniqid()
    ];
    
    return generateJWT($payload, JWT_REFRESH_SECRET_KEY, JWT_REFRESH_TOKEN_EXPIRY);
}

/**
 * Obter IP do usuário
 */
function getUserIP() {
    $ipKeys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'HTTP_CLIENT_IP', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Obter User Agent
 */
function getUserAgent() {
    return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
}

/**
 * Log de autenticação
 */
function logAuth($message, $level = 'INFO') {
    if (!LOG_AUTH_ATTEMPTS) {
        return;
    }
    
    $logDir = dirname(AUTH_LOG_FILE);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip = getUserIP();
    $userAgent = getUserAgent();
    
    $logEntry = "[{$timestamp}] [{$level}] [IP: {$ip}] [UA: {$userAgent}] {$message}" . PHP_EOL;
    
    file_put_contents(AUTH_LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Validar IP para acesso admin
 */
function isIPAllowedForAdmin() {
    if (empty(ADMIN_ALLOWED_IPS)) {
        return true; // Todos os IPs são permitidos
    }
    
    $currentIP = getUserIP();
    return in_array($currentIP, ADMIN_ALLOWED_IPS);
}

/**
 * Sanitizar dados de entrada
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

/**
 * Validar email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validar força da senha
 */
function validatePasswordStrength($password) {
    // Mínimo 8 caracteres, pelo menos 1 letra maiúscula, 1 minúscula, 1 número
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

/**
 * Hash da senha
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verificar senha
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Gerar senha aleatória
 */
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    
    return $password;
}
?>
