<?php
/**
 * Database Configuration for M.C DENTAL CLINIC
 * SQL Server Connection using sqlsrv driver
 */

// Enable CORS for frontend access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=UTF-8');

// Handle preflight OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration - Use environment variables in production
// For local development, update these values directly
// For production, set environment variables: DB_SERVER, DB_DATABASE, DB_USERNAME, DB_PASSWORD
define('DB_SERVER', getenv('DB_SERVER') ?: 'localhost\SQLEXPRESS');
define('DB_DATABASE', getenv('DB_DATABASE') ?: 'MCCDATABASE');
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'sa');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

class Database {
    private $conn;
    
    /**
     * Get database connection
     * @return resource SQL Server connection
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // SQL Server connection info
            $connectionInfo = array(
                "Database" => DB_DATABASE,
                "UID" => DB_USERNAME,
                "PWD" => DB_PASSWORD,
                "CharacterSet" => "UTF-8",
                "ReturnDatesAsStrings" => true
            );
            
            // Connect to SQL Server
            $this->conn = sqlsrv_connect(DB_SERVER, $connectionInfo);
            
            if ($this->conn === false) {
                $errors = sqlsrv_errors();
                throw new Exception("Database connection failed: " . json_encode($errors));
            }
            
        } catch(Exception $e) {
            echo json_encode(array(
                'success' => false,
                'error' => 'Database connection failed',
                'details' => $e->getMessage()
            ));
            exit();
        }
        
        return $this->conn;
    }
    
    /**
     * Close database connection
     */
    public function closeConnection() {
        if ($this->conn) {
            sqlsrv_close($this->conn);
        }
    }
    
    /**
     * Execute a query and return results
     * @param string $sql SQL query
     * @param array $params Query parameters
     * @return array Query results
     */
    public function query($sql, $params = array()) {
        $stmt = sqlsrv_query($this->conn, $sql, $params);
        
        if ($stmt === false) {
            throw new Exception("Query failed: " . json_encode(sqlsrv_errors()));
        }
        
        $results = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Convert datetime objects to strings
            foreach ($row as $key => $value) {
                if ($value instanceof DateTime) {
                    if (strpos($key, 'date') !== false && strpos($key, 'time') === false) {
                        $row[$key] = $value->format('Y-m-d');
                    } elseif (strpos($key, 'time') !== false && strpos($key, 'date') === false) {
                        $row[$key] = $value->format('H:i:s');
                    } else {
                        $row[$key] = $value->format('Y-m-d H:i:s');
                    }
                }
            }
            $results[] = $row;
        }
        
        sqlsrv_free_stmt($stmt);
        return $results;
    }
    
    /**
     * Execute a non-query command (INSERT, UPDATE, DELETE)
     * @param string $sql SQL command
     * @param array $params Command parameters
     * @return bool Success status
     */
    public function execute($sql, $params = array()) {
        $stmt = sqlsrv_query($this->conn, $sql, $params);
        
        if ($stmt === false) {
            throw new Exception("Execute failed: " . json_encode(sqlsrv_errors()));
        }
        
        sqlsrv_free_stmt($stmt);
        return true;
    }
}
?>

