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
        // Public quote submission
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $quote = QuoteModel::create($input);
        echo json_encode([
            'success' => true,
            'message' => 'Quotation request submitted successfully.',
            'quote' => [
                'id' => $quote['id'],
                'reference_no' => $quote['reference_no'],
                'full_name' => $quote['full_name'],
                'service_type' => $quote['service_type'],
                'port_or_origin' => $quote['port_or_origin'],
                'delivery_destination' => $quote['delivery_destination'],
                'created_at' => $quote['created_at'],
                'status' => $quote['status']
            ]
        ]);
        exit;
    }

    if ($method === 'GET') {
        // Status lookup by reference
        if (!empty($_GET['ref'])) {
            $quote = QuoteModel::findByReference($_GET['ref']);
            if (!$quote) {
                http_response_code(404);
                echo json_encode(['error' => 'No quotation found with reference: ' . htmlspecialchars($_GET['ref'])]);
                exit;
            }
            echo json_encode([
                'reference_no' => $quote['reference_no'],
                'full_name' => $quote['full_name'],
                'company_name' => $quote['company_name'] ?? '',
                'service_type' => $quote['service_type'],
                'port_or_origin' => $quote['port_or_origin'],
                'delivery_destination' => $quote['delivery_destination'],
                'status' => $quote['status'],
                'created_at' => $quote['created_at'],
                'estimated_cost' => ($quote['status'] === 'Quoted' || $quote['status'] === 'Completed') ? $quote['estimated_cost'] : null,
                'currency' => $quote['currency'] ?? 'GHS'
            ]);
            exit;
        }

        // Admin: list all quotes
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $quotes = QuoteModel::findAll([
            'status' => $_GET['status'] ?? 'All',
            'search' => $_GET['search'] ?? ''
        ]);
        echo json_encode($quotes);
        exit;
    }

    if ($method === 'PATCH' || $method === 'PUT') {
        // Admin: update quote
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
            echo json_encode(['error' => 'Quote ID is required.']);
            exit;
        }

        $updated = QuoteModel::update($id, $input);
        if (!$updated) {
            http_response_code(404);
            echo json_encode(['error' => 'Quotation not found.']);
            exit;
        }
        echo json_encode(['success' => true, 'quote' => $updated]);
        exit;
    }

    if ($method === 'DELETE') {
        // Admin: delete quote
        $user = getAuthUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized administrative access.']);
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Quote ID is required.']);
            exit;
        }

        $deleted = QuoteModel::delete($id);
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['error' => 'Quotation not found.']);
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Quotation deleted successfully.']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
