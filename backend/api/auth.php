<?php
/**
 * Authentication API
 * Handles login, registration, and password recovery
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../utils/response.php';

// Get request method and input
$method = $_SERVER['REQUEST_METHOD'];
$db = new Database();
$conn = $db->getConnection();
$input = json_decode(file_get_contents('php://input'), true);
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Route to appropriate function
try {
    switch($action) {
        case 'login':
            handleLogin($conn, $input);
            break;
        case 'register':
            handleRegister($conn, $input);
            break;
        case 'recover':
            handlePasswordRecovery($conn, $input);
            break;
        default:
            Response::error('Invalid action. Use: ?action=login, ?action=register, or ?action=recover');
    }
} catch (Exception $e) {
    Response::serverError($e->getMessage());
} finally {
    $db->closeConnection();
}

/**
 * Handle user login
 */
function handleLogin($conn, $input) {
    AuthMiddleware::validateRequired($input, array('username', 'password'));
    
    $username = $input['username'];
    $password = $input['password'];
    
    // Check users table first (admin/staff)
    $sql = "SELECT * FROM users WHERE username = ?";
    $result = sqlsrv_query($conn, $sql, array($username));
    $user = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    
    // If not found, check patients table
    if (!$user) {
        $sql = "SELECT * FROM patients WHERE username = ?";
        $result = sqlsrv_query($conn, $sql, array($username));
        $user = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    }
    
    // Validate user and password
    if (!$user) {
        Response::unauthorized('Invalid username or password');
    }
    
    // Compare password (plain text for now, use password_verify() in production)
    if ($user['password'] !== $password) {
        Response::unauthorized('Invalid username or password');
    }
    
    // Create JWT token
    $token = AuthMiddleware::createToken(array(
        'id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'fullName' => $user['full_name']
    ));
    
    // Prepare user data (without password)
    $userData = array(
        'id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'email' => $user['email'],
        'fullName' => $user['full_name']
    );
    
    // Add patient-specific fields if patient
    if ($user['role'] === 'patient') {
        $userData['phone'] = isset($user['phone']) ? $user['phone'] : null;
        $userData['dateOfBirth'] = isset($user['date_of_birth']) ? 
            (is_object($user['date_of_birth']) ? $user['date_of_birth']->format('Y-m-d') : $user['date_of_birth']) : null;
        $userData['address'] = isset($user['address']) ? $user['address'] : null;
    }
    
    Response::success(array(
        'token' => $token,
        'user' => $userData
    ), 'Login successful');
}

/**
 * Handle patient registration
 */
function handleRegister($conn, $input) {
    AuthMiddleware::validateRequired($input, array('fullName', 'username', 'email', 'password'));
    
    $fullName = $input['fullName'];
    $username = $input['username'];
    $email = $input['email'];
    $phone = isset($input['phone']) ? $input['phone'] : null;
    $dateOfBirth = isset($input['dateOfBirth']) ? $input['dateOfBirth'] : null;
    $address = isset($input['address']) ? $input['address'] : null;
    $password = $input['password'];
    
    // Check if username already exists
    $sql = "SELECT username FROM users WHERE username = ? UNION SELECT username FROM patients WHERE username = ?";
    $result = sqlsrv_query($conn, $sql, array($username, $username));
    
    if (sqlsrv_fetch_array($result)) {
        Response::error('Username already exists');
    }
    
    // Check if email already exists
    $sql = "SELECT email FROM users WHERE email = ? UNION SELECT email FROM patients WHERE email = ?";
    $result = sqlsrv_query($conn, $sql, array($email, $email));
    
    if (sqlsrv_fetch_array($result)) {
        Response::error('Email already exists');
    }
    
    // Generate patient ID
    $id = 'pat' . time();
    
    // Insert new patient
    $sql = "INSERT INTO patients (id, username, password, email, full_name, phone, date_of_birth, address, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'patient')";
    $params = array($id, $username, $password, $email, $fullName, $phone, $dateOfBirth, $address);
    
    $result = sqlsrv_query($conn, $sql, $params);
    
    if ($result === false) {
        Response::serverError('Registration failed');
    }
    
    Response::success(array('id' => $id), 'Registration successful! You can now login.');
}

/**
 * Handle password recovery
 */
function handlePasswordRecovery($conn, $input) {
    AuthMiddleware::validateRequired($input, array('email'));
    
    $email = $input['email'];
    
    // Check users table
    $sql = "SELECT * FROM users WHERE email = ?";
    $result = sqlsrv_query($conn, $sql, array($email));
    $user = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    
    // If not found, check patients table
    if (!$user) {
        $sql = "SELECT * FROM patients WHERE email = ?";
        $result = sqlsrv_query($conn, $sql, array($email));
        $user = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    }
    
    if (!$user) {
        Response::notFound('Email address not found');
    }
    
    // In production, send email with password reset link
    // For demo, return the password
    Response::success(array(
        'message' => 'Your password is: ' . $user['password'],
        'note' => 'In production, a password reset link would be sent to your email'
    ));
}
?>

