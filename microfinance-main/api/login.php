<?php
// api/login.php
// Basic login endpoint. Expects POST with 'email' and 'password' (JSON or form-data).
// Returns JSON: { success: bool, message: ..., data: {...} }

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

try {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if ($email === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Email and password required']);
        exit;
    }

    $sql = "SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1";
    $user = DB::fetch($sql, ['email' => $email]);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        exit;
    }

    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    // Regenerate session id on login
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];

    echo json_encode(['success' => true, 'message' => 'Login successful', 'data' => ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']]]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    exit;
}