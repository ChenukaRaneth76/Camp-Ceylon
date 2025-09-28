<?php
/**
 * Simple JWT implementation for PHP
 */
class JWT {
    private static $secret_key = 'your-secret-key-change-this-in-production';
    private static $algorithm = 'HS256';
    
    /**
     * Set the secret key for JWT signing
     */
    public static function setSecretKey($key) {
        self::$secret_key = $key;
    }
    
    /**
     * Encode a JWT token
     */
    public static function encode($payload, $key = null, $algorithm = null) {
        $key = $key ?: self::$secret_key;
        $algorithm = $algorithm ?: self::$algorithm;
        
        $header = json_encode(['typ' => 'JWT', 'alg' => $algorithm]);
        $payload = json_encode($payload);  /**
        *token that carries the actual information.
        */
        
        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, $key, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }
    
    /**
     * Decode a JWT token
     */
    public static function decode($jwt, $key = null, $verify = true) {
        $key = $key ?: self::$secret_key;
        
        $tks = explode('.', $jwt);
        if (count($tks) != 3) {
            throw new Exception('Wrong number of segments');
        }
        
        list($headb64, $bodyb64, $cryptob64) = $tks;
        
        if (null === ($header = self::jsonDecode(base64_decode(str_replace(['-', '_'], ['+', '/'], $headb64))))) {
            throw new Exception('Invalid header encoding');
        }
        
        if (null === $payload = self::jsonDecode(base64_decode(str_replace(['-', '_'], ['+', '/'], $bodyb64)))) {
            throw new Exception('Invalid payload encoding');
        }
        
        $sig = base64_decode(str_replace(['-', '_'], ['+', '/'], $cryptob64));
        
        if ($verify) {
            if (empty($header->alg)) {
                throw new Exception('Empty algorithm');
            }
            
            $expected = hash_hmac('sha256', $headb64 . "." . $bodyb64, $key, true);
            if (!hash_equals($sig, $expected)) {
                throw new Exception('Signature verification failed');
            }
        }
        
        return $payload;
    }
    
    /**
     * Verify if token is valid and not expired
     */
    public static function verify($jwt, $key = null) {
        try {
            $payload = self::decode($jwt, $key);
            
            // Check if token is expired
            if (isset($payload->exp) && $payload->exp < time()) {
                return false;
            }
            
            return $payload;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get token from Authorization header
     */
    public static function getTokenFromHeader() {
        // Try different methods to get headers
        $headers = null;
        
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
        } elseif (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
        } else {
            // Fallback method
            $headers = [];
            foreach ($_SERVER as $key => $value) {
                if (strpos($key, 'HTTP_') === 0) {
                    $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                    $headers[$header] = $value;
                }
            }
        }
        
        if (isset($headers['Authorization'])) {
            $auth = $headers['Authorization'];
            if (preg_match('/Bearer\s+(.*)$/i', $auth, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
    
    /**
     * Get token from cookie
     */
    public static function getTokenFromCookie($name = 'jwt_token') {
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : null;
    }
    
    /**
     * Set token as HTTP-only cookie
     */
    public static function setTokenCookie($token, $name = 'jwt_token', $expire = 86400) {
        setcookie($name, $token, time() + $expire, '/', '', false, true);
    }
    
    /**
     * Clear token cookie
     */
    public static function clearTokenCookie($name = 'jwt_token') {
        setcookie($name, '', time() - 3600, '/', '', false, true);
    }
    
    /**
     * Helper function for JSON decode
     */
    private static function jsonDecode($input) {
        $obj = json_decode($input);
        if (function_exists('json_last_error') && $errno = json_last_error()) {
            self::handleJsonError($errno);
        } elseif ($obj === null && $input !== 'null') {
            throw new Exception('Null result with non-null input');
        }
        return $obj;
    }
    
    /**
     * Handle JSON errors
     */
    private static function handleJsonError($errno) {
        $messages = array(
            JSON_ERROR_DEPTH => 'Maximum stack depth exceeded',
            JSON_ERROR_STATE_MISMATCH => 'Invalid or malformed JSON',
            JSON_ERROR_CTRL_CHAR => 'Unexpected control character found',
            JSON_ERROR_SYNTAX => 'Syntax error, malformed JSON',
            JSON_ERROR_UTF8 => 'Malformed UTF-8 characters'
        );
        throw new Exception(isset($messages[$errno]) ? $messages[$errno] : 'Unknown JSON error: ' . $errno);
    }
}
?>
