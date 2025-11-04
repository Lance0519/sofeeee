<?php
/**
 * Clinic Schedule API
 * Handles clinic operating hours management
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
        case 'PUT':
            // Only admin and staff can update
            AuthMiddleware::requireRole('admin', 'staff');
            handleUpdate($conn, $input);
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
 * Get clinic schedule
 */
function handleGet($conn) {
    $day = isset($_GET['day']) ? $_GET['day'] : null;
    
    if ($day) {
        // Get specific day
        $sql = "SELECT * FROM clinic_schedule WHERE day_of_week = ?";
        $result = sqlsrv_query($conn, $sql, array($day));
        $schedule = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
        
        if (!$schedule) {
            Response::notFound('Schedule for this day not found');
        }
        
        // Format times
        if (isset($schedule['start_time']) && is_object($schedule['start_time'])) {
            $schedule['start_time'] = $schedule['start_time']->format('H:i:s');
        }
        if (isset($schedule['end_time']) && is_object($schedule['end_time'])) {
            $schedule['end_time'] = $schedule['end_time']->format('H:i:s');
        }
        if (isset($schedule['updated_at']) && is_object($schedule['updated_at'])) {
            $schedule['updated_at'] = $schedule['updated_at']->format('Y-m-d H:i:s');
        }
        
        Response::success($schedule);
    } else {
        // Get all days
        $sql = "SELECT * FROM clinic_schedule 
                ORDER BY CASE day_of_week
                    WHEN 'Monday' THEN 1
                    WHEN 'Tuesday' THEN 2
                    WHEN 'Wednesday' THEN 3
                    WHEN 'Thursday' THEN 4
                    WHEN 'Friday' THEN 5
                    WHEN 'Saturday' THEN 6
                    WHEN 'Sunday' THEN 7
                END";
        
        $result = sqlsrv_query($conn, $sql);
        $schedule = array();
        
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Format times
            if (isset($row['start_time']) && is_object($row['start_time'])) {
                $row['start_time'] = $row['start_time']->format('H:i:s');
            }
            if (isset($row['end_time']) && is_object($row['end_time'])) {
                $row['end_time'] = $row['end_time']->format('H:i:s');
            }
            if (isset($row['updated_at']) && is_object($row['updated_at'])) {
                $row['updated_at'] = $row['updated_at']->format('Y-m-d H:i:s');
            }
            
            $schedule[$row['day_of_week']] = $row;
        }
        
        Response::success($schedule);
    }
}

/**
 * Update clinic schedule
 */
function handleUpdate($conn, $input) {
    $day = isset($_GET['day']) ? $_GET['day'] : (isset($input['day']) ? $input['day'] : null);
    
    if (!$day) {
        Response::error('Day of week is required');
    }
    
    // Validate day
    $validDays = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    if (!in_array($day, $validDays)) {
        Response::error('Invalid day of week');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    if (isset($input['isOpen'])) {
        $updates[] = "is_open = ?";
        $params[] = $input['isOpen'] ? 1 : 0;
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
    
    $params[] = $day;
    
    $sql = "UPDATE clinic_schedule SET " . implode(', ', $updates) . ", updated_at = GETDATE() WHERE day_of_week = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update clinic schedule');
    }
    
    Response::success(null, 'Clinic schedule updated successfully');
}
?>

