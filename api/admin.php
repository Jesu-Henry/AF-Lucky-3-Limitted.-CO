<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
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

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($action === 'login' && $method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        if (empty($username) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Username and password are required.']);
            exit;
        }

        $authResult = AdminUserModel::authenticate($username, $password);
        if (!$authResult) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid username or password. Default admin password is: aflucky3#2026']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Login successful.',
            'user' => $authResult
        ]);
        exit;
    }

    if ($action === 'overview' && $method === 'GET') {
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $overview = Models::getSystemOverview();
        echo json_encode($overview);
        exit;
    }

    if ($action === 'me' && $method === 'GET') {
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid session.']);
            exit;
        }
        echo json_encode(['authenticated' => true, 'user' => $user]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Invalid action parameter.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
