<?php
/**
 * Services API
 * Handles CRUD operations for dental services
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
            // Only admin and staff can create
            AuthMiddleware::requireRole('admin', 'staff');
            handleCreate($conn, $input);
            break;
        case 'PUT':
            // Only admin and staff can update
            AuthMiddleware::requireRole('admin', 'staff');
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
 * Get all services or specific service
 */
function handleGet($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if ($id) {
        // Get specific service
        $sql = "SELECT * FROM services WHERE id = ?";
        $result = sqlsrv_query($conn, $sql, array($id));
        $service = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
        
        if (!$service) {
            Response::notFound('Service not found');
        }
        
        // Format dates
        if (isset($service['created_at']) && is_object($service['created_at'])) {
            $service['created_at'] = $service['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($service['updated_at']) && is_object($service['updated_at'])) {
            $service['updated_at'] = $service['updated_at']->format('Y-m-d H:i:s');
        }
        
        Response::success($service);
    } else {
        // Get all services
        $sql = "SELECT * FROM services ORDER BY name ASC";
        $result = sqlsrv_query($conn, $sql);
        $services = array();
        
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Format dates
            if (isset($row['created_at']) && is_object($row['created_at'])) {
                $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
            }
            if (isset($row['updated_at']) && is_object($row['updated_at'])) {
                $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
            }
            
            $services[] = $row;
        }
        
        Response::success($services);
    }
}

/**
 * Create new service
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('name', 'duration', 'price'));
    
    $id = 'srv' . time() . rand(100, 999);
    $name = $input['name'];
    $description = isset($input['description']) ? $input['description'] : null;
    $duration = $input['duration'];
    $price = $input['price'];
    
    $sql = "INSERT INTO services (id, name, description, duration, price) VALUES (?, ?, ?, ?, ?)";
    $params = array($id, $name, $description, $duration, $price);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create service');
    }
    
    Response::success(array('id' => $id), 'Service created successfully');
}

/**
 * Update service
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Service ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    $allowedFields = array('name', 'description', 'duration', 'price');
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updates[] = "$field = ?";
            $params[] = $input[$field];
        }
    }
    
    if (empty($updates)) {
        Response::error('No fields to update');
    }
    
    $params[] = $id;
    
    $sql = "UPDATE services SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update service');
    }
    
    Response::success(null, 'Service updated successfully');
}

/**
 * Delete service
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Service ID is required');
    }
    
    // Check if service has appointments
    $checkSql = "SELECT COUNT(*) as count FROM appointments WHERE service_id = ? AND status NOT IN ('cancelled', 'completed')";
    $checkResult = sqlsrv_query($conn, $checkSql, array($id));
    $row = sqlsrv_fetch_array($checkResult, SQLSRV_FETCH_ASSOC);
    
    if ($row['count'] > 0) {
        Response::error('Cannot delete service with active appointments');
    }
    
    $sql = "DELETE FROM services WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete service');
    }
    
    Response::success(null, 'Service deleted successfully');
}
?>

