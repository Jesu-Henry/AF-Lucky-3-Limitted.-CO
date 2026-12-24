<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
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
    if ($method === 'POST') {
        // Public customer enquiry submission
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $enquiry = EnquiryModel::create($input);
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for contacting AF Lucky 3 Limited Co. Your enquiry has been received.',
            'enquiry' => [
                'id' => $enquiry['id'],
                'reference_no' => $enquiry['reference_no'],
                'full_name' => $enquiry['full_name'],
                'subject' => $enquiry['subject'],
                'created_at' => $enquiry['created_at'],
                'status' => $enquiry['status']
            ]
        ]);
        exit;
    }

    if ($method === 'GET') {
        // Status lookup by reference
        if (!empty($_GET['ref'])) {
            $enquiry = EnquiryModel::findByReference($_GET['ref']);
            if (!$enquiry) {
                http_response_code(404);
                echo json_encode(['error' => 'No enquiry found with reference: ' . htmlspecialchars($_GET['ref'])]);
                exit;
            }
            echo json_encode([
                'reference_no' => $enquiry['reference_no'],
                'full_name' => $enquiry['full_name'],
                'subject' => $enquiry['subject'],
                'status' => $enquiry['status'],
                'created_at' => $enquiry['created_at']
            ]);
            exit;
        }

        // Admin: list all enquiries
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $enquiries = EnquiryModel::findAll([
            'status' => $_GET['status'] ?? 'All',
            'search' => $_GET['search'] ?? ''
        ]);
        echo json_encode($enquiries);
        exit;
    }

    if ($method === 'PATCH' || $method === 'PUT') {
        // Admin: update enquiry
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? $input['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Enquiry ID is required.']);
            exit;
        }

        $updated = EnquiryModel::update($id, $input);
        if (!$updated) {
            http_response_code(404);
            echo json_encode(['error' => 'Enquiry not found.']);
            exit;
        }
        echo json_encode(['success' => true, 'enquiry' => $updated]);
        exit;
    }

    if ($method === 'DELETE') {
        // Admin: delete enquiry
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Enquiry ID is required.']);
            exit;
        }

        $deleted = EnquiryModel::delete($id);
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['error' => 'Enquiry not found.']);
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Enquiry deleted successfully.']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
