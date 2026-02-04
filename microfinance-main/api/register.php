<?php
// api/register.php
// Basic registration endpoint. Expects POST: name, email, password
// Returns JSON

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

try {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $name = trim($input['name'] ?? '');
    $email = strtolower(trim($input['email'] ?? ''));
    $password = $input['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'All fields required']);
        exit;
    }

    // Check existing
    $exists = DB::fetch("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    if ($exists) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)";
    DB::query($sql, ['name' => $name, 'email' => $email, 'password_hash' => $hash]);

    $id = DB::getConnection()->lastInsertId();

    echo json_encode(['success' => true, 'message' => 'Registration successful', 'data' => ['id' => $id, 'name' => $name, 'email' => $email]]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    exit;
}