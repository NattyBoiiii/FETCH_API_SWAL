<?php
session_start();
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'user_management';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'get_users':
        getUsers($pdo);
        break;
    case 'search_users':
        searchUsers($pdo);
        break;
    case 'add_user':
        addUser($pdo);
        break;
    case 'check_username':
        checkUsername($pdo);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

function getUsers($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT user_id, username, first_name, last_name, is_admin, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'users' => $users]);
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Failed to fetch users']);
    }
}

function searchUsers($pdo) {
    $searchTerm = $_POST['search'] ?? '';
    
    if(empty($searchTerm)) {
        getUsers($pdo);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT user_id, username, first_name, last_name, is_admin, created_at FROM users 
                              WHERE username LIKE ? OR first_name LIKE ? OR last_name LIKE ? 
                              ORDER BY created_at DESC");
        $searchPattern = "%$searchTerm%";
        $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'users' => $users]);
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Failed to search users']);
    }
}

function addUser($pdo) {
    $username = $_POST['username'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    if(empty($username) || empty($first_name) || empty($last_name) || empty($password) || empty($confirm_password)) {
        echo json_encode(['error' => 'All fields are required']);
        return;
    }
    
    if($password !== $confirm_password) {
        echo json_encode(['error' => 'Passwords do not match']);
        return;
    }
    
    if(strlen($password) < 8) {
        echo json_encode(['error' => 'Password must be at least 8 characters long']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $count = $stmt->fetchColumn();
        
        if($count > 0) {
            echo json_encode(['error' => 'Username already exists']);
            return;
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, first_name, last_name, user_password, is_admin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $first_name, $last_name, $hashed_password, $is_admin]);
        
        echo json_encode(['success' => true, 'message' => 'User added successfully']);
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Failed to add user']);
    }
}

function checkUsername($pdo) {
    $username = $_POST['username'] ?? '';
    
    if(empty($username)) {
        echo json_encode(['error' => 'Username is required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $count = $stmt->fetchColumn();
        
        if($count > 0) {
            echo json_encode(['error' => 'Username already exists']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Username is available']);
        }
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Failed to check username']);
    }
}
?>