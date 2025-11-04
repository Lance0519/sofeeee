<?php
/**
 * Promotions API
 * Handles CRUD operations for promotional offers
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../utils/response.php';

// Authenticate user
$user = AuthMiddleware::authenticate();

// Get request method and input
$method = $_SERVER['REQUEST_METHOD'];
$db = new Database();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);

// Route to appropriate function
try {
    switch($method) {
        case 'GET':
            handleGet($conn);
            break;
        case 'POST':
            // Only admin can create
            AuthMiddleware::requireRole('admin');
            handleCreate($conn, $input);
            break;
        case 'PUT':
            // Only admin can update
            AuthMiddleware::requireRole('admin');
            handleUpdate($conn, $input);
            break;
        case 'DELETE':
            // Only admin can delete
            AuthMiddleware::requireRole('admin');
            handleDelete($conn);
            break;
        default:
            Response::error('Method not allowed', 405);
    }
} catch (Exception $e) {
    Response::serverError($e->getMessage());
} finally {
    $db->closeConnection();
}

/**
 * Get all promotions or specific promotion
 */
function handleGet($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $activeOnly = isset($_GET['active']) && $_GET['active'] === 'true';
    
    if ($id) {
        // Get specific promotion
        $sql = "SELECT * FROM promotions WHERE id = ?";
        $result = sqlsrv_query($conn, $sql, array($id));
        $promo = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
        
        if (!$promo) {
            Response::notFound('Promotion not found');
        }
        
        // Format dates
        if (isset($promo['valid_until']) && is_object($promo['valid_until'])) {
            $promo['valid_until'] = $promo['valid_until']->format('Y-m-d');
        }
        if (isset($promo['created_at']) && is_object($promo['created_at'])) {
            $promo['created_at'] = $promo['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($promo['updated_at']) && is_object($promo['updated_at'])) {
            $promo['updated_at'] = $promo['updated_at']->format('Y-m-d H:i:s');
        }
        
        Response::success($promo);
    } else {
        // Get all promotions
        $sql = "SELECT * FROM promotions";
        
        if ($activeOnly) {
            $sql .= " WHERE valid_until IS NULL OR valid_until >= CAST(GETDATE() AS DATE)";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $result = sqlsrv_query($conn, $sql);
        $promotions = array();
        
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Format dates
            if (isset($row['valid_until']) && is_object($row['valid_until'])) {
                $row['valid_until'] = $row['valid_until']->format('Y-m-d');
            }
            if (isset($row['created_at']) && is_object($row['created_at'])) {
                $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
            }
            if (isset($row['updated_at']) && is_object($row['updated_at'])) {
                $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
            }
            
            $promotions[] = $row;
        }
        
        Response::success($promotions);
    }
}

/**
 * Create new promotion
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('title', 'description'));
    
    $id = 'promo' . time() . rand(100, 999);
    $title = $input['title'];
    $description = $input['description'];
    $discount = isset($input['discount']) ? $input['discount'] : null;
    $originalPrice = isset($input['originalPrice']) ? $input['originalPrice'] : null;
    $promoPrice = isset($input['promoPrice']) ? $input['promoPrice'] : null;
    $validUntil = isset($input['validUntil']) ? $input['validUntil'] : null;
    
    $sql = "INSERT INTO promotions (id, title, description, discount, original_price, promo_price, valid_until)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = array($id, $title, $description, $discount, $originalPrice, $promoPrice, $validUntil);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create promotion');
    }
    
    Response::success(array('id' => $id), 'Promotion created successfully');
}

/**
 * Update promotion
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Promotion ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    $allowedFields = array(
        'title',
        'description',
        'discount',
        'originalPrice' => 'original_price',
        'promoPrice' => 'promo_price',
        'validUntil' => 'valid_until'
    );
    
    foreach ($allowedFields as $inputKey => $dbKey) {
        if (is_numeric($inputKey)) {
            $inputKey = $dbKey;
        }
        
        if (isset($input[$inputKey])) {
            $updates[] = "$dbKey = ?";
            $params[] = $input[$inputKey];
        }
    }
    
    if (empty($updates)) {
        Response::error('No fields to update');
    }
    
    $params[] = $id;
    
    $sql = "UPDATE promotions SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update promotion');
    }
    
    Response::success(null, 'Promotion updated successfully');
}

/**
 * Delete promotion
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Promotion ID is required');
    }
    
    $sql = "DELETE FROM promotions WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete promotion');
    }
    
    Response::success(null, 'Promotion deleted successfully');
}
?>

