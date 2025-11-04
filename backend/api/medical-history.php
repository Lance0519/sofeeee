<?php
/**
 * Medical History API
 * Handles CRUD operations for patient medical history records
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
            // Only admin and staff can update
            AuthMiddleware::requireRole('admin', 'staff');
            handleUpdate($conn, $input);
            break;
        case 'DELETE':
            // Only admin and staff can delete
            AuthMiddleware::requireRole('admin', 'staff');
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
 * Get medical history records
 */
function handleGet($conn, $user) {
    $patientId = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;
    
    // Patients can only view their own records
    if ($user['role'] === 'patient') {
        $patientId = $user['id'];
    }
    
    if (!$patientId) {
        Response::error('Patient ID is required');
    }
    
    $sql = "SELECT * FROM medical_history WHERE patient_id = ? ORDER BY record_date DESC, record_time DESC";
    $result = sqlsrv_query($conn, $sql, array($patientId));
    $records = array();
    
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        // Format dates
        if (isset($row['record_date']) && is_object($row['record_date'])) {
            $row['record_date'] = $row['record_date']->format('Y-m-d');
        }
        if (isset($row['record_time']) && is_object($row['record_time'])) {
            $row['record_time'] = $row['record_time']->format('H:i:s');
        }
        if (isset($row['created_at']) && is_object($row['created_at'])) {
            $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($row['updated_at']) && is_object($row['updated_at'])) {
            $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
        }
        
        $records[] = $row;
    }
    
    Response::success($records);
}

/**
 * Create new medical history record
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('patientId', 'date', 'time', 'treatment'));
    
    $id = 'med' . time() . rand(100, 999);
    $patientId = $input['patientId'];
    $serviceId = isset($input['serviceId']) ? $input['serviceId'] : null;
    $doctorId = isset($input['doctorId']) ? $input['doctorId'] : null;
    $serviceName = isset($input['serviceName']) ? $input['serviceName'] : null;
    $doctorName = isset($input['doctorName']) ? $input['doctorName'] : null;
    $date = $input['date'];
    $time = $input['time'];
    $treatment = $input['treatment'];
    $remarks = isset($input['remarks']) ? $input['remarks'] : null;
    
    $sql = "INSERT INTO medical_history 
            (id, patient_id, service_id, doctor_id, service_name, doctor_name, record_date, record_time, treatment, remarks)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = array($id, $patientId, $serviceId, $doctorId, $serviceName, $doctorName, $date, $time, $treatment, $remarks);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create medical history record');
    }
    
    Response::success(array('id' => $id), 'Medical history record created successfully');
}

/**
 * Update medical history record
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Record ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    $allowedFields = array('treatment', 'remarks');
    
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
    
    $sql = "UPDATE medical_history SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update medical history record');
    }
    
    Response::success(null, 'Medical history record updated successfully');
}

/**
 * Delete medical history record
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Record ID is required');
    }
    
    $sql = "DELETE FROM medical_history WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete medical history record');
    }
    
    Response::success(null, 'Medical history record deleted successfully');
}
?>

