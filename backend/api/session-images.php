<?php
/**
 * Session Images API
 * Handles CRUD operations for patient treatment photos/images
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
            // Only admin and staff can upload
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
 * Get session images
 */
function handleGet($conn, $user) {
    $patientId = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;
    $sessionId = isset($_GET['session_id']) ? $_GET['session_id'] : null;
    
    // Patients can only view their own images
    if ($user['role'] === 'patient') {
        $patientId = $user['id'];
    }
    
    if (!$patientId && !$sessionId) {
        Response::error('Patient ID or Session ID is required');
    }
    
    $sql = "SELECT * FROM session_images WHERE 1=1";
    $params = array();
    
    if ($patientId) {
        $sql .= " AND patient_id = ?";
        $params[] = $patientId;
    }
    
    if ($sessionId) {
        $sql .= " AND session_id = ?";
        $params[] = $sessionId;
    }
    
    $sql .= " ORDER BY photo_date DESC, uploaded_at DESC";
    
    $result = sqlsrv_query($conn, $sql, $params);
    $images = array();
    
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        // Format dates
        if (isset($row['photo_date']) && is_object($row['photo_date'])) {
            $row['photo_date'] = $row['photo_date']->format('Y-m-d');
        }
        if (isset($row['uploaded_at']) && is_object($row['uploaded_at'])) {
            $row['uploaded_at'] = $row['uploaded_at']->format('Y-m-d H:i:s');
        }
        
        $images[] = $row;
    }
    
    Response::success($images);
}

/**
 * Create new session image
 */
function handleCreate($conn, $input) {
    AuthMiddleware::validateRequired($input, array('patientId', 'imageUrl', 'date'));
    
    $id = 'img' . time() . rand(100, 999);
    $patientId = $input['patientId'];
    $sessionId = isset($input['sessionId']) ? $input['sessionId'] : null;
    $sessionTitle = isset($input['sessionTitle']) ? $input['sessionTitle'] : null;
    $imageUrl = $input['imageUrl']; // Base64 or URL
    $date = $input['date'];
    $procedure = isset($input['procedure']) ? $input['procedure'] : null;
    $dentist = isset($input['dentist']) ? $input['dentist'] : null;
    $photoType = isset($input['type']) ? $input['type'] : null;
    $label = isset($input['label']) ? $input['label'] : null;
    $description = isset($input['description']) ? $input['description'] : null;
    
    $sql = "INSERT INTO session_images 
            (id, patient_id, session_id, session_title, image_url, photo_date, procedure, dentist, photo_type, label, description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = array($id, $patientId, $sessionId, $sessionTitle, $imageUrl, $date, $procedure, $dentist, $photoType, $label, $description);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to upload session image');
    }
    
    Response::success(array('id' => $id), 'Session image uploaded successfully');
}

/**
 * Update session image
 */
function handleUpdate($conn, $input) {
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($input['id']) ? $input['id'] : null);
    
    if (!$id) {
        Response::error('Image ID is required');
    }
    
    // Build update query
    $updates = array();
    $params = array();
    
    $allowedFields = array(
        'sessionTitle' => 'session_title',
        'sessionId' => 'session_id',
        'date' => 'photo_date',
        'procedure',
        'dentist',
        'type' => 'photo_type',
        'label',
        'description'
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
    
    $sql = "UPDATE session_images SET " . implode(', ', $updates) . " WHERE id = ?";
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Failed to update session image');
    }
    
    Response::success(null, 'Session image updated successfully');
}

/**
 * Delete session image
 */
function handleDelete($conn) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        Response::error('Image ID is required');
    }
    
    $sql = "DELETE FROM session_images WHERE id = ?";
    $result = sqlsrv_query($conn, $sql, array($id));
    
    if ($result === false) {
        Response::serverError('Failed to delete session image');
    }
    
    Response::success(null, 'Session image deleted successfully');
}
?>

