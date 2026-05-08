<?php
session_start();
require '../db.php';

// Redirect if not logged in or if user is not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Verify the event exists and belongs to this admin
$check_sql = "SELECT id FROM events WHERE id = ? AND created_by = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param('ii', $event_id, $_SESSION['user_id']);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    header('Location: dashboard.php');
    exit;
}
$check_stmt->close();

// Delete the event (RSVPs will be deleted due to CASCADE)
$delete_sql = "DELETE FROM events WHERE id = ? AND created_by = ?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param('ii', $event_id, $_SESSION['user_id']);

if ($delete_stmt->execute()) {
    $_SESSION['success_message'] = 'Event deleted successfully!';
} else {
    $_SESSION['error_message'] = 'Failed to delete event.';
}
$delete_stmt->close();

header('Location: dashboard.php');
exit;
?>
