<?php
// api/vendor.php
// Simple vendor CRUD endpoint. GET for list/detail, POST for create/update/delete/add-rating.
// All mutating operations require authentication.

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if ($id) {
            $v = DB::fetch("SELECT * FROM vendors WHERE id = :id LIMIT 1", ['id' => $id]);
            echo json_encode(['success' => true, 'data' => $v]);
            exit;
        }
        $rows = DB::fetchAll("SELECT * FROM vendors ORDER BY created_at DESC");
        echo json_encode(['success' => true, 'data' => $rows]);
        exit;
    }

    // Mutating ops require auth
    require_auth();

    $payload = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $payload['action'] ?? '';

    if ($action === 'create') {
        $name = trim($payload['name'] ?? '');
        if ($name === '') throw new RuntimeException('Vendor name required');
        DB::query("INSERT INTO vendors (name, email, tin, phone, address, status) VALUES (:name, :email, :tin, :phone, :address, :status)", [
            'name' => $name,
            'email' => $payload['email'] ?? null,
            'tin' => $payload['tin'] ?? null,
            'phone' => $payload['phone'] ?? null,
            'address' => $payload['address'] ?? null,
            'status' => $payload['status'] ?? 'active',
        ]);
        $id = DB::getConnection()->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Vendor created', 'id' => $id]);
        exit;
    }

    if ($action === 'update') {
        $id = (int)($payload['id'] ?? 0);
        if (!$id) throw new RuntimeException('Vendor id required');
        DB::query("UPDATE vendors SET name=:name, email=:email, tin=:tin, phone=:phone, address=:address, status=:status WHERE id=:id", [
            'id' => $id,
            'name' => $payload['name'] ?? '',
            'email' => $payload['email'] ?? null,
            'tin' => $payload['tin'] ?? null,
            'phone' => $payload['phone'] ?? null,
            'address' => $payload['address'] ?? null,
            'status' => $payload['status'] ?? 'active',
        ]);
        echo json_encode(['success' => true, 'message' => 'Vendor updated']);
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($payload['id'] ?? 0);
        if (!$id) throw new RuntimeException('Vendor id required');
        DB::query("DELETE FROM vendors WHERE id = :id", ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Vendor deleted']);
        exit;
    }

    if ($action === 'add-rating') {
        $vendor_id = (int)($payload['vendor_id'] ?? 0);
        $rating = (int)($payload['rating'] ?? 0);
        $comment = $payload['comment'] ?? '';
        if (!$vendor_id || $rating < 1 || $rating > 5) throw new RuntimeException('Invalid vendor id or rating');
        DB::query("INSERT INTO vendor_ratings (vendor_id, rating, comment) VALUES (:vendor_id, :rating, :comment)", [
            'vendor_id' => $vendor_id,
            'rating' => $rating,
            'comment' => $comment,
        ]);
        echo json_encode(['success' => true, 'message' => 'Rating added']);
        exit;
    }

    throw new RuntimeException('Unknown action or method');
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}