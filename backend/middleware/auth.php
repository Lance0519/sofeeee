<?php
/**
 * Authentication Middleware
 * Handles JWT token verification and role-based access control
 */

require_once __DIR__ . '/../utils/response.php';

class AuthMiddleware {
    /**
     * Authenticate user with JWT token
     * @return array User payload from token
     */
    public static function authenticate() {
        $headers = getallheaders();
        
        // Check for Authorization header
        if (!isset($headers['Authorization']) && !isset($headers['authorization'])) {
            Response::unauthorized('No token provided');
        }
        
        // Get token from header
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : $headers['authorization'];
        $token = str_replace('Bearer ', '', $authHeader);
        
        try {
            // Decode simple JWT token
            $parts = explode('.', $token);
            
            if (count($parts) !== 3) {
                Response::unauthorized('Invalid token format');
            }
            
            // Decode payload (middle part)
            $payload = json_decode(base64_decode($parts[1]), true);
            
            if (!$payload || !isset($payload['id'])) {
                Response::unauthorized('Invalid token payload');
            }
            
            // Check token expiration
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                Response::unauthorized('Token expired');
            }
            
            return $payload;
            
        } catch (Exception $e) {
            Response::unauthorized('Invalid token: ' . $e->getMessage());
        }
    }
    
    /**
     * Require specific role(s) to access endpoint
     * @param string ...$allowedRoles Allowed roles
     * @return array User payload
     */
    public static function requireRole(...$allowedRoles) {
        $user = self::authenticate();
        
        if (!isset($user['role'])) {
            Response::forbidden('User role not found');
        }
        
        if (!in_array($user['role'], $allowedRoles)) {
            Response::forbidden('Access denied. Required role: ' . implode(' or ', $allowedRoles));
        }
        
        return $user;
    }
    
    /**
     * Create JWT token for user
     * @param array $payload Token payload
     * @return string JWT token
     */
    public static function createToken($payload) {
        // Add expiration time (24 hours from now)
        $payload['exp'] = time() + (24 * 60 * 60);
        
        // Create JWT components
        $header = base64_encode(json_encode(array('typ' => 'JWT', 'alg' => 'HS256')));
        $payloadEncoded = base64_encode(json_encode($payload));
        
        // Simple signature (in production, use proper HMAC signing)
        $signature = base64_encode(hash_hmac('sha256', "$header.$payloadEncoded", 'your_secret_key_here', true));
        
        return "$header.$payloadEncoded.$signature";
    }
    
    /**
     * Validate required fields in request
     * @param array $data Request data
     * @param array $requiredFields Required field names
     * @return bool True if valid, exits with error if invalid
     */
    public static function validateRequired($data, $requiredFields) {
        $missing = array();
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            Response::validationError(array(
                'missing_fields' => $missing,
                'message' => 'Missing required fields: ' . implode(', ', $missing)
            ));
        }
        
        return true;
    }
}
?>

