<?php
session_start();

$accountId = (int) ($_SESSION['accountID'] ?? 0);
$role = strtolower(trim($_SESSION['role'] ?? ''));
$isStudent = $role === 'student';
$providerRoles = ['professor', 'advisor', 'faculty', 'tutor'];

if (!$accountId || (!$isStudent && !in_array($role, $providerRoles, true))) {
    header('Location: ../account_login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

require_once __DIR__ . '/../db.php';

$ownerColumn = $isStudent ? 'student_id' : 'provider_id';
$otherColumn = $isStudent ? 'provider_id' : 'student_id';
$otherPartyLabel = $isStudent ? 'Provider' : 'Student';
$appointments = [];
$loadError = false;

try {
    $query = $conn->prepare(
        "SELECT appointment.appointment_id,
                appointment.appointment_date,
                appointment.start_time,
                appointment.end_time,
                appointment.status,
                TRIM(CONCAT(
                    COALESCE(other_account.First_name, ''),
                    ' ',
                    COALESCE(other_account.Last_name, '')
                )) AS other_party_name
         FROM appointments AS appointment
         INNER JOIN account AS other_account
             ON other_account.AccountID = appointment.$otherColumn
         WHERE appointment.$ownerColumn = ?
         ORDER BY appointment.appointment_date ASC, appointment.start_time ASC"
    );
    $query->bind_param('i', $accountId);
    $query->execute();
    $appointments = $query->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    error_log('Appointment retrieval error: ' . $e->getMessage());
    http_response_code(500);
    $loadError = true;
}

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <link rel="stylesheet" href="../css/scsu.css">
</head>
<body>
    <header class="scsu-header">
        <div class="scsu-header-content">
            <div class="scsu-brand">
                <img src="../image/SCSU.png" alt="SCSU logo" class="scsu-logo">
                <div class="scsu-brand-text">
                    <h1>SCSU Appointment Scheduling System</h1>
                </div>
            </div>
            <?php if ($isStudent): ?>
                <a class="primary-button" href="book_appointment.php">Book an Appointment</a>
            <?php else: ?>
                <a class="primary-button" href="../provider/availability.php">Manage Availability</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="container provider-container">
        <h1>My Appointments</h1>
        <p>Appointments associated with your account are listed below.</p>

        <section class="provider-card">
            <h2>Appointment History</h2>
            <?php if ($loadError): ?>
                <div class="message error" role="alert">
                    Unable to load your appointments. Please try again later.
                </div>
            <?php elseif (!$appointments): ?>
                <p>You do not have any appointments yet.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Appointment</th>
                                <th><?php echo escapeHtml($otherPartyLabel); ?></th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                                <?php
                                $otherPartyName = trim($appointment['other_party_name']);
                                if ($otherPartyName === '') {
                                    $otherPartyName = 'Name unavailable';
                                }
                                ?>
                                <tr>
                                    <td><?php echo escapeHtml($appointment['appointment_id']); ?></td>
                                    <td><?php echo escapeHtml($otherPartyName); ?></td>
                                    <td><?php echo escapeHtml(date('F j, Y', strtotime($appointment['appointment_date']))); ?></td>
                                    <td>
                                        <?php
                                        echo escapeHtml(date('g:i A', strtotime($appointment['start_time'])));
                                        ?> -
                                        <?php
                                        echo escapeHtml(date('g:i A', strtotime($appointment['end_time'])));
                                        ?>
                                    </td>
                                    <td><?php echo escapeHtml(ucfirst($appointment['status'])); ?></td>
                                    <td class="actions">
                                        <?php if (!$isStudent && $appointment['status'] === 'pending'): ?>
                                            <button
                                                type="button"
                                                class="confirm-button appointment-action"
                                                data-action="confirm"
                                                data-appointment-id="<?php echo escapeHtml($appointment['appointment_id']); ?>"
                                            >Confirm</button>
                                        <?php endif; ?>
                                        <?php if (in_array($appointment['status'], ['pending', 'confirmed'], true)): ?>
                                            <button
                                                type="button"
                                                class="delete-button appointment-action"
                                                data-action="cancel"
                                                data-appointment-id="<?php echo escapeHtml($appointment['appointment_id']); ?>"
                                            >Cancel</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <div id="appointmentActionStatus" class="message" role="status" aria-live="polite"></div>
    </main>
    <script>
        const csrfToken = <?php echo json_encode($csrfToken); ?>;
        const actionStatus = document.getElementById("appointmentActionStatus");

        document.querySelectorAll(".appointment-action").forEach((button) => {
            button.addEventListener("click", async () => {
                const action = button.dataset.action;
                const appointmentId = button.dataset.appointmentId;
                const verb = action === "confirm" ? "confirm" : "cancel";

                if (!window.confirm(`Are you sure you want to ${verb} appointment #${appointmentId}?`)) {
                    return;
                }

                const formData = new FormData();
                formData.append("appointment_id", appointmentId);
                formData.append("action", action);
                button.disabled = true;
                actionStatus.textContent = "";
                actionStatus.className = "message";

                try {
                    const response = await fetch("update_appointment_status.php", {
                        method: "POST",
                        headers: { "X-CSRF-Token": csrfToken },
                        body: formData,
                        cache: "no-store"
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.error || "Unable to update the appointment.");
                    }

                    window.location.reload();
                } catch (error) {
                    actionStatus.textContent = error.message;
                    actionStatus.className = "message error";
                    button.disabled = false;
                }
            });
        });
    </script>
</body>
</html>
