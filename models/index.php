<?php
/**
 * AF Lucky 3 Limited Co. - Models Aggregator
 * Central entry point linking together all separate business entity models:
 * - QuoteModel: Quotation requests for shipping, clearing, forwarding, and delivery
 * - EnquiryModel: Customer inquiries, contact requests, and operational support
 * - SettingModel: Live company branding, phone numbers, Tema address, business hours
 * - AdminUserModel: Staff credentials and session authentication
 */

require_once __DIR__ . '/Quote.php';
require_once __DIR__ . '/Enquiry.php';
require_once __DIR__ . '/Setting.php';
require_once __DIR__ . '/AdminUser.php';

class Models {
    public static function Quote() {
        return QuoteModel::class;
    }

    public static function Enquiry() {
        return EnquiryModel::class;
    }

    public static function Setting() {
        return SettingModel::class;
    }

    public static function AdminUser() {
        return AdminUserModel::class;
    }

    /**
     * Aggregated system overview for the management console
     */
    public static function getSystemOverview() {
        $quoteStats = QuoteModel::getStats();
        $enquiryStats = EnquiryModel::getStats();
        $settings = SettingModel::get();

        $checklist = $settings['prelaunch_checklist'] ?? [];
        $totalItems = count($checklist);
        $completedItems = 0;
        foreach ($checklist as $item) {
            if (!empty($item['completed'])) {
                $completedItems++;
            }
        }

        $readiness = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

        return [
            'quotes' => $quoteStats,
            'enquiries' => $enquiryStats,
            'totalInteractions' => $quoteStats['total'] + $enquiryStats['total'],
            'pendingActionItems' => $quoteStats['pending'] + $enquiryStats['newCount'],
            'launchReadiness' => [
                'completed' => $completedItems,
                'total' => $totalItems,
                'percentage' => $readiness
            ],
            'lastUpdated' => date('c')
        ];
    }
}
