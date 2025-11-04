<?php
/**
 * Response Utility Class
 * Standardized API response format
 */

class Response {
    /**
     * Send success response
     * @param mixed $data Response data
     * @param string $message Optional message
     */
    public static function success($data = null, $message = null) {
        $response = array(
            'success' => true
        );
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        if ($message !== null) {
            $response['message'] = $message;
        }
        
        echo json_encode($response);
        exit();
    }
    
    /**
     * Send error response
     * @param string $message Error message
     * @param int $code HTTP status code
     */
    public static function error($message, $code = 400) {
        http_response_code($code);
        echo json_encode(array(
            'success' => false,
            'error' => $message
        ));
        exit();
    }
    
    /**
     * Send unauthorized response
     * @param string $message Error message
     */
    public static function unauthorized($message = 'Unauthorized') {
        self::error($message, 401);
    }
    
    /**
     * Send forbidden response
     * @param string $message Error message
     */
    public static function forbidden($message = 'Access denied') {
        self::error($message, 403);
    }
    
    /**
     * Send not found response
     * @param string $message Error message
     */
    public static function notFound($message = 'Resource not found') {
        self::error($message, 404);
    }
    
    /**
     * Send server error response
     * @param string $message Error message
     */
    public static function serverError($message = 'Internal server error') {
        self::error($message, 500);
    }
    
    /**
     * Send validation error response
     * @param array $errors Array of validation errors
     */
    public static function validationError($errors) {
        http_response_code(422);
        echo json_encode(array(
            'success' => false,
            'error' => 'Validation failed',
            'errors' => $errors
        ));
        exit();
    }
}
?>

