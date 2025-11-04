<?php
/**
 * Patients API
 * Handles CRUD operations for patients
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
            handleGet($conn, $user);
            break;
        case 'POST':
            // Only admin and staff can create
            AuthMiddleware::requireRole('admin', 'staff');
            handleCreate($conn, $input);
            break;
        case 'PUT':
            handleUpdate($conn, $input, $user);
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
 * Get all patients or specific patient
 */
function handleGet($conn, $user) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if ($id) {
        // Patients can only view their own data
        if ($user['role'] === 'patient' && $user['id'] !== $id) {
            Response::forbidden('You can only access your own data');
        }
        
        // Get specific patient
        $sql = "SELECT id, username, email, full_name, phone, date_of_birth, address, created_at, updated_at FROM patients WHERE id = ?";
        $result = sqlsrv_query($conn, $sql, array($id));
        $patient = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
        
        if (!$patient) {
            Response::notFound('Patient not found');
        }
        
        // Format dates
        if (isset($patient['date_of_birth']) && is_object($patient['date_of_birth'])) {
            $patient['date_of_birth'] = $patient['date_of_birth']->format('Y-m-d');
        }
        if (isset($patient['created_at']) && is_object($patient['created_at'])) {
            $patient['created_at'] = $patient['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($patient['updated_at']) && is_object($patient['updated_at'])) {
            $patient['updated_at'] = $patient['updated_at']->format('Y-m-d H:i:s');
        }
        
        Response::success($patient);
    } else {
        // Only admin and staff can view all patients
        AuthMiddleware::requireRole('admin', 'staff');
        
        // Get all patients
        $sql = "SELECT id, username, email, full_name, phone, date_of_birth, address, created_at, updated_at FROM patients ORDER BY full_name ASC";
        $result = sqlsrv_query($conn, $sql);
        $patients = array();
        
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Format dates
            if (isset($row['date_of_birth']) && is_object($row['date_of_birth'])) {
                $row['date_of_birth'] = $row['date_of_birth']->format('Y-m-d');
            }
            if (isset($row['created_at']) && is_object($row['created_at'])) {
                $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
            }
            if (isset($row['updated_at']) && is_object($row['updated_at'])) {
                $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
            }
            
            $patients[] = $row;
        }
        
        Response::success($patients);
    }
}

/**
 * Create new patient
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('fullName', 'username', 'email', 'password'));
    
    $fullName = $input['fullName'];
    $username = $input['username'];
    $email = $input['email'];
    $phone = isset($input['phone']) ? $input['phone'] : null;
    $dateOfBirth = isset($input['dateOfBirth']) ? $input['dateOfBirth'] : null;
    $address = isset($input['address']) ? $input['address'] : null;
    $password = $input['password'];
    
    // Check if username exists
    $checkSql = "SELECT username FROM users WHERE username = ? UNION SELECT username FROM patients WHERE username = ?";
    $checkResult = sqlsrv_query($conn, $checkSql, array($username, $username));
    
    if (sqlsrv_fetch_array($checkResult)) {
        Response::error('Username already exists');
    }
    
    // Check if email exists
    $checkSql = "SELECT email FROM users WHERE email = ? UNION SELECT email FROM patients WHERE email = ?";
    $checkResult = sqlsrv_query($conn, $checkSql, array($email, $email));
    
    if (sqlsrv_fetch_array($checkResult)) {
        Response::error('Email already exists');
    }
    
    $id = 'pat' . time() . rand(100, 999);
    
    $sql = "INSERT INTO patients (id, username, password, email, full_name, phone, date_of_birth, address, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'patient')";
    $params = array($id, $username, $password, $email, $fullName, $phone, $dateOfBirth, $address);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create patient');
    }
    
    Response::success(array('id' => $id), 'Patient created successfully');
}

/**
 * Update patient
 */
function handleUpdate($conn, $input, $user) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Patient ID is required');
    }
    
    // Patients can only update their own data
    if ($user['role'] === 'patient' && $user['id'] !== $id) {
        Response::forbidden('You can only update your own data');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    $allowedFields = array('full_name' => 'fullName', 'email', 'phone', 'date_of_birth' => 'dateOfBirth', 'address');
    
    foreach ($allowedFields as $dbField => $inputField) {
        if (is_numeric($dbField)) {
            $dbField = $inputField;
        }
        
        if (isset($input[$inputField])) {
            $updates[] = "$dbField = ?";
            $params[] = $input[$inputField];
        }
    }
    
    // Allow password update if provided
    if (isset($input['password']) && !empty($input['password'])) {
        $updates[] = "password = ?";
        $params[] = $input['password'];
    }
    
    if (empty($updates)) {
        Response::error('No fields to update');
    }
    
    $params[] = $id;
    
    $sql = "UPDATE patients SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update patient');
    }
    
    Response::success(null, 'Patient updated successfully');
}

/**
 * Delete patient
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Patient ID is required');
    }
    
    // Check if patient has future appointments
    $checkSql = "SELECT COUNT(*) as count FROM appointments WHERE patient_id = ? AND appointment_date >= CAST(GETDATE() AS DATE) AND status NOT IN ('cancelled', 'completed')";
    $checkResult = sqlsrv_query($conn, $checkSql, array($id));
    $row = sqlsrv_fetch_array($checkResult, SQLSRV_FETCH_ASSOC);
    
    if ($row['count'] > 0) {
        Response::error('Cannot delete patient with future appointments');
    }
    
    $sql = "DELETE FROM patients WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete patient');
    }
    
    Response::success(null, 'Patient deleted successfully');
}
?>

