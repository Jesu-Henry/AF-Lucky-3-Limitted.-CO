<?php
/**
 * AF Lucky 3 Limited Co. - Setting Model
 * Manages live company contact details, Tema hub coordinates, and launch checklist
 */

require_once __DIR__ . '/db.php';

class SettingModel {
    private static $table;

    private static function getTable() {
        if (!self::$table) {
            $defaultSettings = [
                [
                    'id' => 'company-global-settings',
                    'company_name' => 'AF Lucky 3 Limited Co.',
                    'tagline' => 'Moving Goods. Connecting Businesses. Delivering Solutions.',
                    'industry' => 'Shipping and Logistics',
                    'location_city' => 'Tema',
                    'location_country' => 'Ghana',
                    'hub_area' => 'Tema Port Corridor, Greater Accra Region',
                    'official_phone' => '+233 (0) 24 000 0000',
                    'official_phone_status' => 'placeholder',
                    'official_email' => 'info@aflucky3.com',
                    'official_email_status' => 'placeholder',
                    'exact_office_address' => 'Port Commercial Hub, Harbour Road, Community 1, Tema, Ghana',
                    'business_hours' => 'Monday – Friday: 8:00 AM – 5:00 PM | Saturday: 9:00 AM – 2:00 PM (GMT)',
                    'emergency_contact' => 'Port Operational Desk: Available during vessel discharge hours',
                    'hero_headline' => 'Moving Goods. Connecting Businesses. Delivering Solutions.',
                    'hero_subtext' => 'Your trusted partner in Tema, Ghana for seamless port clearance, freight forwarding, shipping coordination, and reliable goods delivery across the country.',
                    'prelaunch_checklist' => [
                        'official_logo' => [
                            'label' => 'Official Vector / High-Res Company Logo',
                            'completed' => false,
                            'note' => 'Clean SVG corporate logo concept in place pending official company vector files'
                        ],
                        'official_phone' => [
                            'label' => 'Verified Company Phone Lines',
                            'completed' => false,
                            'note' => 'Provide active Tema office and operational dispatch telephone numbers'
                        ],
                        'official_email' => [
                            'label' => 'Official Domain Email Address',
                            'completed' => false,
                            'note' => 'Set up corporate domain mailboxes (e.g. info@aflucky3.com)'
                        ],
                        'physical_address' => [
                            'label' => 'Exact Registered Office Address in Tema',
                            'completed' => false,
                            'note' => 'Digital address code / building name in Tema'
                        ],
                        'company_profile' => [
                            'label' => 'Approved Executive Company Profile',
                            'completed' => false,
                            'note' => 'Final review and signoff of proposed mission, vision, and core values'
                        ]
                    ],
                    'updated_at' => date('c')
                ]
            ];
            self::$table = new JsonTable('settings', $defaultSettings);
        }
        return self::$table;
    }

    public static function get() {
        $list = self::getTable()->findAll();
        return $list[0] ?? [];
    }

    public static function update($updates) {
        $current = self::get();
        $updated = array_merge($current, $updates);
        $updated['updated_at'] = date('c');
        self::getTable()->update($current['id'], $updated);
        return $updated;
    }

    public static function toggleChecklistItem($itemKey, $completed, $note = null) {
        $current = self::get();
        $checklist = $current['prelaunch_checklist'] ?? [];
        if (isset($checklist[$itemKey])) {
            $checklist[$itemKey]['completed'] = (bool)$completed;
            if ($note !== null) {
                $checklist[$itemKey]['note'] = $note;
            }
        }
        return self::update(['prelaunch_checklist' => $checklist]);
    }
}
