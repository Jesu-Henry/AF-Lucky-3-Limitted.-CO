<?php
/**
 * AF Lucky 3 Limited Co. - Enquiry Model
 * Handles customer inquiries, contact messages, and operational questions
 */

require_once __DIR__ . '/db.php';

class EnquiryModel {
    private static $table;

    private static function getTable() {
        if (!self::$table) {
            $defaultEnquiries = [
                [
                    'id' => 'demo-enq-8801',
                    'reference_no' => 'AFL-ENQ-2026-8801',
                    'full_name' => 'Daniel Osei',
                    'email' => 'd.osei@oseiandco.gh',
                    'phone' => '+233 24 555 1290',
                    'subject' => 'Port Duty Calculation for Industrial Machinery',
                    'message' => 'Hello AF Lucky 3 team, we are planning to ship agricultural processing machinery through Tema Port next month. We would like an estimated duty assessment and clarification on customs documentation required prior to vessel berthing.',
                    'status' => 'In Progress',
                    'staff_notes' => 'Requested HS codes from Daniel. Sent initial checklist for GPHA and GRA customs requirements.',
                    'created_at' => date('c', strtotime('-3 days')),
                    'updated_at' => date('c', strtotime('-2 days'))
                ],
                [
                    'id' => 'demo-enq-8802',
                    'reference_no' => 'AFL-ENQ-2026-8802',
                    'full_name' => 'Evelyn Addo',
                    'email' => 'evelyn.addo@accratextiles.com',
                    'phone' => '+233 50 123 9988',
                    'subject' => 'Driver Delivery Schedule to Tema Industrial Area',
                    'message' => 'We have cleared cargo that needs prompt road transport from Tema port terminal to our factory warehouse. Can your drivers handle recurring deliveries twice weekly?',
                    'status' => 'New',
                    'staff_notes' => '',
                    'created_at' => date('c', strtotime('-8 hours')),
                    'updated_at' => date('c', strtotime('-8 hours'))
                ]
            ];
            self::$table = new JsonTable('enquiries', $defaultEnquiries);
        }
        return self::$table;
    }

    public static function generateReference() {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(3)));
        return "AFL-ENQ-{$year}-{$random}";
    }

    public static function validate($data) {
        $errors = [];
        if (empty(trim($data['full_name'] ?? ''))) {
            $errors[] = 'Full name is required.';
        }
        if (empty(trim($data['email'] ?? '')) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }
        if (empty(trim($data['phone'] ?? ''))) {
            $errors[] = 'A valid phone number is required.';
        }
        if (empty(trim($data['subject'] ?? ''))) {
            $errors[] = 'Subject is required.';
        }
        if (empty(trim($data['message'] ?? '')) || strlen(trim($data['message'])) < 10) {
            $errors[] = 'Message should be at least 10 characters long.';
        }
        return $errors;
    }

    public static function create($data) {
        $errors = self::validate($data);
        if (!empty($errors)) {
            throw new Exception(implode(' ', $errors));
        }

        $table = self::getTable();
        $record = [
            'id' => uniqid('enq_', true),
            'reference_no' => self::generateReference(),
            'full_name' => trim($data['full_name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'subject' => trim($data['subject']),
            'message' => trim($data['message']),
            'status' => 'New',
            'staff_notes' => '',
            'created_at' => date('c'),
            'updated_at' => date('c')
        ];

        return $table->insert($record);
    }

    public static function findAll($filters = []) {
        $list = self::getTable()->findAll();
        if (!empty($filters['status']) && $filters['status'] !== 'All') {
            $status = strtolower($filters['status']);
            $list = array_values(array_filter($list, function($e) use ($status) {
                return strtolower($e['status']) === $status;
            }));
        }
        if (!empty($filters['search'])) {
            $search = strtolower(trim($filters['search']));
            $list = array_values(array_filter($list, function($e) use ($search) {
                return (
                    strpos(strtolower($e['reference_no']), $search) !== false ||
                    strpos(strtolower($e['full_name']), $search) !== false ||
                    strpos(strtolower($e['email']), $search) !== false ||
                    strpos(strtolower($e['subject']), $search) !== false
                );
            }));
        }
        return $list;
    }

    public static function findById($id) {
        return self::getTable()->findById($id);
    }

    public static function findByReference($referenceNo) {
        $list = self::getTable()->findAll();
        $cleanRef = strtoupper(trim($referenceNo));
        foreach ($list as $item) {
            if (isset($item['reference_no']) && strtoupper($item['reference_no']) === $cleanRef) {
                return $item;
            }
        }
        return null;
    }

    public static function update($id, $updates) {
        return self::getTable()->update($id, $updates);
    }

    public static function delete($id) {
        return self::getTable()->delete($id);
    }

    public static function getStats() {
        $list = self::getTable()->findAll();
        $total = count($list);
        $newCount = 0;
        $inProgress = 0;
        $responded = 0;

        foreach ($list as $e) {
            $status = strtolower($e['status'] ?? '');
            if ($status === 'new') $newCount++;
            else if ($status === 'in progress') $inProgress++;
            else if ($status === 'responded') $responded++;
        }

        return [
            'total' => $total,
            'newCount' => $newCount,
            'inProgress' => $inProgress,
            'responded' => $responded
        ];
    }
}
