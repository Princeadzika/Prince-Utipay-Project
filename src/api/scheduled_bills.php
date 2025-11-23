<?php
/**
 * Scheduled Bills API Endpoint
 */

header('Content-Type: application/json');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostOrigin = $scheme . '://' . $_SERVER['HTTP_HOST'];
$origin = (isset($_SERVER['HTTP_ORIGIN']) && stripos($_SERVER['HTTP_ORIGIN'], $_SERVER['HTTP_HOST']) !== false)
    ? $_SERVER['HTTP_ORIGIN']
    : $hostOrigin;
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Credentials: true');
header('Vary: Origin');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching so schedules list updates are immediate
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../models/ScheduledBill.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Validator.php';

Auth::require();
$userId = Auth::id();
$method = $_SERVER['REQUEST_METHOD'];
$model = new ScheduledBill();

$allowedTypes = [
    'electricity', 'water', 'internet_broadband', 'school_fees', 'property_rates', 'tv_subscription', 'waste'
];
$allowedRecurrence = ['once', 'weekly', 'monthly'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $record = $model->findForUser($id, $userId);
                if (!$record) {
                    Response::notFound('Scheduled bill not found');
                }
                Response::success('Scheduled bill retrieved', $record);
            }

            $filters = [];
            if (!empty($_GET['status'])) {
                $filters['status'] = strtolower(trim($_GET['status']));
            }
            if (!empty($_GET['recurrence'])) {
                $filters['recurrence'] = strtolower(trim($_GET['recurrence']));
            }

            $records = $model->listForUser($userId, $filters);
            Response::success('Scheduled bills retrieved', $records);
            break;

        case 'POST':
            $data = getJsonBody();
            if (!$data) {
                Response::validationError(['request' => 'Invalid JSON payload']);
            }
            verifyCsrf($data);
            $payload = validatePayload($data, $allowedTypes, $allowedRecurrence);
            $payload['status'] = 'scheduled';

            $id = $model->create($userId, $payload);
            $record = $model->findForUser((int)$id, $userId);
            Response::created('Bill scheduled successfully', $record);
            break;

        case 'PUT':
            $data = getJsonBody();
            if (!$data || empty($data['id'])) {
                Response::validationError(['id' => 'Schedule ID is required']);
            }
            verifyCsrf($data);
            $id = (int)$data['id'];
            $existing = $model->findForUser($id, $userId);
            if (!$existing) {
                Response::notFound('Scheduled bill not found');
            }
            if ($existing['status'] === 'cancelled') {
                Response::error('Cancelled schedules cannot be edited');
            }

            $payload = validatePayload($data, $allowedTypes, $allowedRecurrence);
            $payload['status'] = $existing['status'] ?? 'scheduled';

            $updated = $model->update($id, $userId, $payload);
            if (!$updated) {
                Response::error('Failed to update scheduled bill');
            }
            $record = $model->findForUser($id, $userId);
            Response::success('Scheduled bill updated', $record);
            break;

        case 'DELETE':
            $data = getJsonBody();
            if (!$data || empty($data['id'])) {
                Response::validationError(['id' => 'Schedule ID is required']);
            }
            verifyCsrf($data);
            $id = (int)$data['id'];
            $cancelled = $model->cancel($id, $userId);
            if (!$cancelled) {
                Response::error('Failed to cancel scheduled bill or already cancelled');
            }
            Response::success('Scheduled bill cancelled');
            break;

        default:
            Response::error('Method not allowed', null, 405);
    }

} catch (Exception $e) {
    error_log('Scheduled bills API error: ' . $e->getMessage());
    Response::serverError('An error occurred while managing scheduled bills');
}

function getJsonBody() {
    $raw = file_get_contents('php://input');
    return $raw ? json_decode($raw, true) : null;
}

function verifyCsrf(array &$data) {
    if (isset($data['csrf_token'])) {
        if (!Auth::verifyCsrfToken($data['csrf_token'])) {
            Response::forbidden('Invalid CSRF token');
        }
        unset($data['csrf_token']);
    }
}

function validatePayload(array $input, array $allowedTypes, array $allowedRecurrence) {
    $errors = [];
    $payload = [];

    $billType = strtolower(trim($input['bill_type'] ?? ''));
    if (!in_array($billType, $allowedTypes, true)) {
        $errors['bill_type'] = 'Invalid bill type selected';
    } else {
        $payload['bill_type'] = $billType;
    }

    $amount = Validator::amount($input['amount'] ?? null);
    if ($amount === false) {
        $errors['amount'] = 'Invalid amount';
    } else {
        $payload['amount'] = $amount;
    }

    $currency = $input['currency'] ?? 'GHS';
    $currency = Validator::currency($currency) ?: 'GHS';
    $payload['currency'] = $currency;

    // Accept either schedule_date (preferred) or payment_date (fallback from older UIs)
    $scheduleDate = $input['schedule_date'] ?? ($input['payment_date'] ?? null);
    $scheduleDate = Validator::date($scheduleDate);
    if ($scheduleDate === false) {
        $errors['schedule_date'] = 'Invalid schedule date';
    } else {
        $payload['schedule_date'] = $scheduleDate;
    }

    $scheduleTime = $input['payment_time'] ?? $input['schedule_time'] ?? null;
    // Validate and normalize time to HH:MM:SS
    $normalizedTime = normalizeTime($scheduleTime);
    if ($normalizedTime === false) {
        $errors['payment_time'] = 'Invalid schedule time';
    } else {
        $payload['schedule_time'] = $normalizedTime;
    }

    $recurrence = strtolower(trim($input['recurrence'] ?? 'once'));
    if (!in_array($recurrence, $allowedRecurrence, true)) {
        $errors['recurrence'] = 'Invalid recurrence option';
    } else {
        $payload['recurrence'] = $recurrence;
    }

    $billLabel = trim((string)($input['bill_label'] ?? ''));
    if ($billLabel !== '') {
        $payload['bill_label'] = substr($billLabel, 0, 120);
    }

    if (!empty($input['source_id'])) {
        $payload['source_id'] = (int)$input['source_id'];
    }

    $metadata = [];
    if (!empty($input['metadata']) && is_array($input['metadata'])) {
        foreach ($input['metadata'] as $key => $value) {
            $cleanKey = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$key);
            if ($cleanKey === '') {
                continue;
            }
            if (is_scalar($value)) {
                $metadata[$cleanKey] = sanitizeMetadataValue($value);
            }
        }
    }
    $payload['metadata'] = $metadata;

    if (!empty($errors)) {
        Response::validationError($errors);
    }

    $dateString = ($payload['schedule_date'] ?? '') . ' ' . substr($payload['schedule_time'] ?? '', 0, 5);
    $dateTime = DateTime::createFromFormat('Y-m-d H:i', $dateString);
    if (!$dateTime) {
        Response::validationError(['schedule' => 'Invalid schedule date/time']);
    }
    // Allow a small grace window to account for client/server clock or timezone differences
    $now = new DateTime();
    $now->modify('-10 minutes');
    if ($dateTime < $now) {
        Response::validationError(['schedule' => 'Schedule time must be in the future']);
    }

    $payload['scheduled_at'] = $dateTime->format('Y-m-d H:i:s');
    $payload['next_run_at'] = $payload['scheduled_at'];

    return $payload;
}

function validateTime($time) {
    if (!$time) { return false; }
    // Accept HH:MM or HH:MM:SS
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $time) === 1;
}

function normalizeTime($time) {
    if (!validateTime($time)) { return false; }
    // If time is HH:MM, append :00; if already HH:MM:SS, return as-is
    if (preg_match('/^\d{2}:\d{2}$/', $time)) { return $time . ':00'; }
    return $time;
}

function sanitizeMetadataValue($value) {
    if (is_numeric($value)) {
        return $value + 0;
    }
    $value = strip_tags((string)$value);
    $value = preg_replace('/\s+/', ' ', trim($value));
    return substr($value, 0, 255);
}
