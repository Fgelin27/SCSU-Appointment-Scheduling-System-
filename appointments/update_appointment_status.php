<?php
header('Content-Type: application/json');
session_start();

$accountId = (int) ($_SESSION['accountID'] ?? 0);
$role = strtolower(trim($_SESSION['role'] ?? ''));
$isStudent = $role === 'student';
$providerRoles = ['professor', 'advisor', 'faculty', 'tutor'];
$isProvider = in_array($role, $providerRoles, true);

if (!$accountId || (!$isStudent && !$isProvider)) {
    http_response_code(401);
    exit(json_encode(['error' => 'Sign in to manage your appointments.']));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['error' => 'POST requests only.']));
}

$sessionToken = $_SESSION['csrf_token'] ?? '';
$requestToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!is_string($sessionToken) || $sessionToken === '' ||
    !is_string($requestToken) || !hash_equals($sessionToken, $requestToken)
) {
    http_response_code(403);
    exit(json_encode(['error' => 'Invalid request token. Refresh the page and try again.']));
}

$appointmentId = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if (!$appointmentId || !in_array($action, ['confirm', 'cancel'], true)) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid appointment action.']));
}

if ($action === 'confirm' && !$isProvider) {
    http_response_code(403);
    exit(json_encode(['error' => 'Only providers can confirm appointments.']));
}

require_once __DIR__ . '/../db.php';

try {
    if ($action === 'confirm') {
        $query = $conn->prepare(
            "UPDATE appointments
             SET status = 'confirmed'
             WHERE appointment_id = ?
               AND provider_id = ?
               AND status = 'pending'"
        );
        $query->bind_param('ii', $appointmentId, $accountId);
    } elseif ($isStudent) {
        $query = $conn->prepare(
            "UPDATE appointments
             SET status = 'cancelled'
             WHERE appointment_id = ?
               AND student_id = ?
               AND status IN ('pending', 'confirmed')"
        );
        $query->bind_param('ii', $appointmentId, $accountId);
    } else {
        $query = $conn->prepare(
            "UPDATE appointments
             SET status = 'cancelled'
             WHERE appointment_id = ?
               AND provider_id = ?
               AND status IN ('pending', 'confirmed')"
        );
        $query->bind_param('ii', $appointmentId, $accountId);
    }

    $query->execute();

    if ($query->affected_rows !== 1) {
        http_response_code(409);
        exit(json_encode([
            'error' => 'The appointment could not be updated. It may no longer allow this action or may not belong to your account.'
        ]));
    }

    echo json_encode([
        'message' => $action === 'confirm'
            ? 'Appointment confirmed.'
            : 'Appointment cancelled.'
    ]);
} catch (mysqli_sql_exception $e) {
    error_log('Appointment status update error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to update the appointment. Please try again later.']);
}
