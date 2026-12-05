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
        $user = Auth::user();
        $statusMessage = $_SESSION['notification_status_message'] ?? null;
        unset($_SESSION['notification_status_message']);

        $this->view('notifications/index', [
            'title' => 'Notifications',
            'notifications' => (new Notification())->search($severity, $type, $read, (int) $user['id']),
            'filters' => ['severity' => $severity, 'type' => $type, 'read' => $read],
            'severities' => self::SEVERITIES,
            'types' => self::TYPES,
            'readStates' => self::READ_STATES,
            'statusMessage' => $statusMessage,
        ]);
    }

    public function updateReadState(string $id): void {
        if (!ctype_digit($id) || (int) $id < 1) {
            http_response_code(404);
            exit('Notification not found');
        }

        $readState = trim((string) ($_POST['read'] ?? ''));
        if (!in_array($readState, self::READ_STATES, true)) {
            http_response_code(422);
            exit('Read state must be read or unread');
        }

        $user = Auth::user();
        $updated = (new Notification())->setReadState(
            (int) $id,
            (int) $user['id'],
            $readState === 'read'
        );
        if (!$updated) {
            http_response_code(404);
            exit('Notification not found');
        }

        $_SESSION['notification_status_message'] =
            $readState === 'read' ? 'Notification marked as read.' : 'Notification marked as unread.';
        $this->redirect('/notifications');
    }
}