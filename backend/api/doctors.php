<?php
/**
 * Doctors API
 * Handles CRUD operations for doctors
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
 * Get all doctors or specific doctor
 */
function handleGet($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $available = isset($_GET['available']) ? $_GET['available'] : null;
    
    if ($id) {
        // Get specific doctor
        $sql = "SELECT * FROM doctors WHERE id = ?";
        $result = sqlsrv_query($conn, $sql, array($id));
        $doctor = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
        
        if (!$doctor) {
            Response::notFound('Doctor not found');
        }
        
        // Format dates
        if (isset($doctor['created_at']) && is_object($doctor['created_at'])) {
            $doctor['created_at'] = $doctor['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($doctor['updated_at']) && is_object($doctor['updated_at'])) {
            $doctor['updated_at'] = $doctor['updated_at']->format('Y-m-d H:i:s');
        }
        
        Response::success($doctor);
    } else {
        // Get all doctors
        $sql = "SELECT * FROM doctors";
        $params = array();
        
        if ($available !== null) {
            $sql .= " WHERE available = ?";
            $params[] = $available === 'true' ? 1 : 0;
        }
        
        $sql .= " ORDER BY name ASC";
        
        $result = sqlsrv_query($conn, $sql, $params);
        $doctors = array();
        
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Format dates
            if (isset($row['created_at']) && is_object($row['created_at'])) {
                $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
            }
            if (isset($row['updated_at']) && is_object($row['updated_at'])) {
                $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
            }
            
            $doctors[] = $row;
        }
        
        Response::success($doctors);
    }
}

/**
 * Create new doctor
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('name', 'specialty'));
    
    $id = 'doc' . time() . rand(100, 999);
    $name = $input['name'];
    $specialty = $input['specialty'];
    $available = isset($input['available']) ? ($input['available'] ? 1 : 0) : 1;
    
    $sql = "INSERT INTO doctors (id, name, specialty, available) VALUES (?, ?, ?, ?)";
    $params = array($id, $name, $specialty, $available);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create doctor');
    }
    
    Response::success(array('id' => $id), 'Doctor created successfully');
}

/**
 * Update doctor
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Doctor ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    if (isset($input['name'])) {
        $updates[] = "name = ?";
        $params[] = $input['name'];
    }
    
    if (isset($input['specialty'])) {
        $updates[] = "specialty = ?";
        $params[] = $input['specialty'];
    }
    
    if (isset($input['available'])) {
        $updates[] = "available = ?";
        $params[] = $input['available'] ? 1 : 0;
    }
    
    if (empty($updates)) {
        Response::error('No fields to update');
    }
    
    $params[] = $id;
    
    $sql = "UPDATE doctors SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update doctor');
    }
    
    Response::success(null, 'Doctor updated successfully');
}

/**
 * Delete doctor
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Doctor ID is required');
    }
    
    // Check if doctor has appointments
    $checkSql = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = ? AND status NOT IN ('cancelled', 'completed')";
    $checkResult = sqlsrv_query($conn, $checkSql, array($id));
    $row = sqlsrv_fetch_array($checkResult, SQLSRV_FETCH_ASSOC);
    
    if ($row['count'] > 0) {
        Response::error('Cannot delete doctor with active appointments. Please reassign or cancel appointments first.');
    }
    
    $sql = "DELETE FROM doctors WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete doctor');
    }
    
    Response::success(null, 'Doctor deleted successfully');
}
?>

