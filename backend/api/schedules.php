<?php
/**
 * Schedules API
 * Handles CRUD operations for doctor schedules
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
 * Get schedules
 */
function handleGet($conn) {
    $doctorId = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : null;
    $day = isset($_GET['day']) ? $_GET['day'] : null;
    
    $sql = "SELECT * FROM schedules WHERE 1=1";
    $params = array();
    
    if ($doctorId) {
        $sql .= " AND doctor_id = ?";
        $params[] = $doctorId;
    }
    
    if ($day) {
        $sql .= " AND day_of_week = ?";
        $params[] = $day;
    }
    
    $sql .= " ORDER BY CASE day_of_week
                WHEN 'Monday' THEN 1
                WHEN 'Tuesday' THEN 2
                WHEN 'Wednesday' THEN 3
                WHEN 'Thursday' THEN 4
                WHEN 'Friday' THEN 5
                WHEN 'Saturday' THEN 6
                WHEN 'Sunday' THEN 7
            END, start_time";
    
    $result = sqlsrv_query($conn, $sql, $params);
    $schedules = array();
    
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        // Format times
        if (isset($row['start_time']) && is_object($row['start_time'])) {
            $row['start_time'] = $row['start_time']->format('H:i:s');
        }
        if (isset($row['end_time']) && is_object($row['end_time'])) {
            $row['end_time'] = $row['end_time']->format('H:i:s');
        }
        if (isset($row['created_at']) && is_object($row['created_at'])) {
            $row['created_at'] = $row['created_at']->format('Y-m-d H:i:s');
        }
        if (isset($row['updated_at']) && is_object($row['updated_at'])) {
            $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
        }
        
        $schedules[] = $row;
    }
    
    Response::success($schedules);
}

/**
 * Create new schedule
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('doctorId', 'day', 'startTime', 'endTime'));
    
    $id = 'sch' . time() . rand(100, 999);
    $doctorId = $input['doctorId'];
    $day = $input['day'];
    $startTime = $input['startTime'];
    $endTime = $input['endTime'];
    
    // Validate day
    $validDays = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    if (!in_array($day, $validDays)) {
        Response::error('Invalid day of week');
    }
    
    // Validate times
    if ($startTime >= $endTime) {
        Response::error('End time must be after start time');
    }
    
    // Check for overlapping schedules
    $checkSql = "SELECT * FROM schedules 
                 WHERE doctor_id = ? AND day_of_week = ? 
                 AND ((start_time < ? AND end_time > ?) 
                      OR (start_time < ? AND end_time > ?)
                      OR (start_time >= ? AND end_time <= ?))";
    $checkParams = array($doctorId, $day, $endTime, $startTime, $endTime, $startTime, $startTime, $endTime);
    $checkResult = sqlsrv_query($conn, $checkSql, $checkParams);
    
    if (sqlsrv_fetch_array($checkResult)) {
        Response::error('This schedule overlaps with an existing schedule for this doctor');
    }
    
    $sql = "INSERT INTO schedules (id, doctor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?, ?)";
    $params = array($id, $doctorId, $day, $startTime, $endTime);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to create schedule');
    }
    
    Response::success(array('id' => $id), 'Schedule created successfully');
}

/**
 * Update schedule
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Schedule ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    if (isset($input['day'])) {
        $validDays = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
        if (!in_array($input['day'], $validDays)) {
            Response::error('Invalid day of week');
        }
        $updates[] = "day_of_week = ?";
        $params[] = $input['day'];
    }
    
    if (isset($input['startTime'])) {
        $updates[] = "start_time = ?";
        $params[] = $input['startTime'];
    }
    
    if (isset($input['endTime'])) {
        $updates[] = "end_time = ?";
        $params[] = $input['endTime'];
    }
    
    if (empty($updates)) {
        Response::error('No fields to update');
    }
    
    $params[] = $id;
    
    $sql = "UPDATE schedules SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update schedule');
    }
    
    Response::success(null, 'Schedule updated successfully');
}

/**
 * Delete schedule
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Schedule ID is required');
    }
    
    $sql = "DELETE FROM schedules WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete schedule');
    }
    
    Response::success(null, 'Schedule deleted successfully');
}
?>

