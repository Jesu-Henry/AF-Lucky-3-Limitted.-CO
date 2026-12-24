<?php
/**
 * AF Lucky 3 Limited Co. - Quote Model
 * Handles quotation requests for Shipping, Clearing, Freight Forwarding & Delivery
 */

require_once __DIR__ . '/db.php';

class QuoteModel {
    private static $table;

    private static function getTable() {
        if (!self::$table) {
            $defaultQuotes = [
                [
                    'id' => 'demo-qt-1001',
                    'reference_no' => 'AFL-QT-2026-1001',
                    'full_name' => 'Kwame Mensah',
                    'company_name' => 'Gold Coast Traders Ltd',
                    'email' => 'k.mensah@goldcoasttraders.com',
                    'phone' => '+233 24 123 4567',
                    'service_type' => 'Clearing and Forwarding',
                    'goods_description' => '2x 40ft High Cube containers of electrical spare parts and solar inverters',
                    'port_or_origin' => 'Tema Port (MPS Terminal 3)',
                    'delivery_destination' => 'Spintex Industrial Area, Accra',
                    'estimated_weight_volume' => '48 tonnes / 152 CBM',
                    'additional_info' => 'Requires urgent customs clearance support and direct trailer delivery.',
                    'status' => 'In Progress',
                    'estimated_cost' => '2,850',
                    'currency' => 'GHS',
                    'staff_notes' => 'Documents verified against ICUMS. Awaiting final terminal release fee confirmation.',
                    'created_at' => date('c', strtotime('-2 days')),
                    'updated_at' => date('c', strtotime('-1 day'))
                ],
                [
                    'id' => 'demo-qt-1002',
                    'reference_no' => 'AFL-QT-2026-1002',
                    'full_name' => 'Akosua Asantewaa',
                    'company_name' => 'Trans-Sahara Logistics',
                    'email' => 'asantewaa@transahara.com',
                    'phone' => '+233 20 987 6543',
                    'service_type' => 'Goods Delivery',
                    'goods_description' => 'Fast-Moving Consumer Goods (FMCG) pallets',
                    'port_or_origin' => 'Tema Bonded Warehouse #4',
                    'delivery_destination' => 'Kumasi Central Depot, Ashanti Region',
                    'estimated_weight_volume' => '15 tonnes',
                    'additional_info' => 'Driver team needed with covered dry cargo truck.',
                    'status' => 'Pending',
                    'estimated_cost' => null,
                    'currency' => 'GHS',
                    'staff_notes' => 'Pending driver route assignment and vehicle allocation.',
                    'created_at' => date('c', strtotime('-5 hours')),
                    'updated_at' => date('c', strtotime('-5 hours'))
                ]
            ];
            self::$table = new JsonTable('quotes', $defaultQuotes);
        }
        return self::$table;
    }

    public static function generateReference() {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(3)));
        return "AFL-QT-{$year}-{$random}";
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
        if (empty(trim($data['service_type'] ?? ''))) {
            $errors[] = 'Service type is required.';
        }
        if (empty(trim($data['goods_description'] ?? ''))) {
            $errors[] = 'Description of goods is required.';
        }
        if (empty(trim($data['port_or_origin'] ?? ''))) {
            $errors[] = 'Port or collection location is required.';
        }
        if (empty(trim($data['delivery_destination'] ?? ''))) {
            $errors[] = 'Delivery destination is required.';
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
            'id' => uniqid('qt_', true),
            'reference_no' => self::generateReference(),
            'full_name' => trim($data['full_name']),
            'company_name' => trim($data['company_name'] ?? ''),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'service_type' => trim($data['service_type']),
            'goods_description' => trim($data['goods_description']),
            'port_or_origin' => trim($data['port_or_origin']),
            'delivery_destination' => trim($data['delivery_destination']),
            'estimated_weight_volume' => trim($data['estimated_weight_volume'] ?? ''),
            'additional_info' => trim($data['additional_info'] ?? ''),
            'status' => 'Pending',
            'estimated_cost' => null,
            'currency' => 'GHS',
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
            $list = array_values(array_filter($list, function($q) use ($status) {
                return strtolower($q['status']) === $status;
            }));
        }
        if (!empty($filters['search'])) {
            $search = strtolower(trim($filters['search']));
            $list = array_values(array_filter($list, function($q) use ($search) {
                return (
                    strpos(strtolower($q['reference_no']), $search) !== false ||
                    strpos(strtolower($q['full_name']), $search) !== false ||
                    strpos(strtolower($q['email']), $search) !== false ||
                    strpos(strtolower($q['service_type']), $search) !== false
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
        $pending = 0;
        $inProgress = 0;
        $quoted = 0;
        $completed = 0;

        foreach ($list as $q) {
            $status = strtolower($q['status'] ?? '');
            if ($status === 'pending') $pending++;
            else if ($status === 'in progress' || $status === 'under review') $inProgress++;
            else if ($status === 'quoted') $quoted++;
            else if ($status === 'completed') $completed++;
        }

        return [
            'total' => $total,
            'pending' => $pending,
            'inProgress' => $inProgress,
            'quoted' => $quoted,
            'completed' => $completed
        ];
    }
}
