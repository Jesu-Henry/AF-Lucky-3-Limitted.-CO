<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../models/index.php';

function getAuthUser() {
    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    if (preg_match('/Bearer\s+(.*)$/i', $auth, $matches)) {
        return AdminUserModel::verifyToken(trim($matches[1]));
    }
    return null;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $settings = SettingModel::get();
        echo json_encode($settings);
        exit;
    }

    $user = getAuthUser();
    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized administrative access.']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if ($method === 'PATCH') {
        // Toggle checklist
        $key = $input['key'] ?? null;
        $completed = $input['completed'] ?? false;
        $note = $input['note'] ?? null;
        if (!$key) {
            http_response_code(400);
            echo json_encode(['error' => 'Checklist key is required.']);
            exit;
        }
        $updated = SettingModel::toggleChecklistItem($key, $completed, $note);
        echo json_encode(['success' => true, 'settings' => $updated]);
        exit;
    }

    if ($method === 'PUT' || $method === 'POST') {
        $updated = SettingModel::update($input);
        echo json_encode(['success' => true, 'settings' => $updated]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
