<?php
require_once __DIR__ . '/../models/Notification.php';

class NotificationController extends Controller {
    private const SEVERITIES = ['info', 'warning', 'critical'];
    private const TYPES = [
        'unauthorized_access',
        'lot_full',
        'device_offline',
        'device_fault',
        'lost_card_used',
        'system',
    ];
    private const READ_STATES = ['unread', 'read'];

    public function index(): void {
        $severity = trim((string) ($_GET['severity'] ?? ''));
        $type = trim((string) ($_GET['type'] ?? ''));
        $read = trim((string) ($_GET['read'] ?? ''));
        if (!in_array($severity, self::SEVERITIES, true)) $severity = '';
        if (!in_array($type, self::TYPES, true)) $type = '';
        if (!in_array($read, self::READ_STATES, true)) $read = '';

        $this->view('notifications/index', [
            'title' => 'Notifications',
            'notifications' => (new Notification())->search($severity, $type, $read),
            'filters' => ['severity' => $severity, 'type' => $type, 'read' => $read],
            'severities' => self::SEVERITIES,
            'types' => self::TYPES,
            'readStates' => self::READ_STATES,
        ]);
    }
}