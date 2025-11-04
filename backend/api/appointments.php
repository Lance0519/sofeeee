<?php
/**
 * Appointments API
 * Handles CRUD operations for appointments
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
            handleCreate($conn, $input, $user);
            break;
        case 'PUT':
            handleUpdate($conn, $input);
            break;
        case 'DELETE':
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
 * Get appointments
 */
function handleGet($conn, $user) {
    $patientId = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;
    $doctorId = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : null;
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    $date = isset($_GET['date']) ? $_GET['date'] : null;
    
    $sql = "SELECT * FROM appointments WHERE 1=1";
    $params = array();
    
    // Filter by patient (or restrict to patient's own appointments)
    if ($user['role'] === 'patient') {
        $sql .= " AND patient_id = ?";
        $params[] = $user['id'];
    } elseif ($patientId) {
        $sql .= " AND patient_id = ?";
        $params[] = $patientId;
    }
    
    // Filter by doctor
    if ($doctorId) {
        $sql .= " AND doctor_id = ?";
        $params[] = $doctorId;
    }
    
    // Filter by status
    if ($status) {
        $sql .= " AND status = ?";
        $params[] = $status;
    }
    
    // Filter by date
    if ($date) {
        $sql .= " AND appointment_date = ?";
        $params[] = $date;
    }
    
    $sql .= " ORDER BY appointment_date DESC, appointment_time DESC";
    
    $result = sqlsrv_query($conn, $sql, $params);
    $appointments = array();
    
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        // Format dates
        if (isset($row['appointment_date']) && is_object($row['appointment_date'])) {
            $row['appointment_date'] = $row['appointment_date']->format('Y-m-d');
        }
        if (isset($row['appointment_time']) && is_object($row['appointment_time'])) {
            $row['appointment_time'] = $row['appointment_time']->format('H:i:s');
        }
        if (isset($row['created_at']) && is_object($row['created_at'])) {
            $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($row['updated_at']) && is_object($row['updated_at'])) {
            $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
        }
        
        $appointments[] = $row;
    }
    
    Response::success($appointments);
}

/**
 * Create new appointment
 */
function handleCreate($conn, $input, $user) {
    AuthMiddleware::validateRequired($input, array('patientId', 'doctorId', 'serviceId', 'date', 'time'));
    
    $id = 'apt' . time() . rand(100, 999);
    $patientId = $input['patientId'];
    $doctorId = $input['doctorId'];
    $serviceId = $input['serviceId'];
    $date = $input['date'];
    $time = $input['time'];
    $notes = isset($input['notes']) ? $input['notes'] : null;
    $status = isset($input['status']) ? $input['status'] : 'pending';
    $createdBy = $user['id'];
    
    // Check for conflicting appointments
    $checkSql = "SELECT * FROM appointments 
                 WHERE doctor_id = ? 
                 AND appointment_date = ? 
                 AND appointment_time = ? 
                 AND status NOT IN ('cancelled')";
    $checkResult = sqlsrv_query($conn, $checkSql, array($doctorId, $date, $time));
    
    if (sqlsrv_fetch_array($checkResult)) {
        Response::error('This time slot is already booked for the selected doctor');
    }
    
    // Insert appointment
    $sql = "INSERT INTO appointments 
            (id, patient_id, doctor_id, service_id, appointment_date, appointment_time, status, notes, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = array($id, $patientId, $doctorId, $serviceId, $date, $time, $status, $notes, $createdBy);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create appointment');
    }
    
    Response::success(array('id' => $id), 'Appointment created successfully');
}

/**
 * Update appointment
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Appointment ID is required');
    }
    
    // Build update query dynamically
    $updates = array();
    $params = array();
    
    $allowedFields = array(
        'status', 'date' => 'appointment_date', 'time' => 'appointment_time',
        'notes', 'doctorId' => 'doctor_id', 'treatment', 'remarks'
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
    
    $sql = "UPDATE appointments SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update appointment');
    }
    
    Response::success(null, 'Appointment updated successfully');
}

/**
 * Delete appointment
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Appointment ID is required');
    }
    
    $sql = "DELETE FROM appointments WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete appointment');
    }
    
    Response::success(null, 'Appointment deleted successfully');
}
?>

