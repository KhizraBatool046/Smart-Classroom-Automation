<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $device = $_POST['device'] ?? '';
    $status = $_POST['status'] ?? '';

    if (!in_array($device, ['Lights', 'Fan'], true) ||
        !in_array($status, ['0', '1'], true)) {
        die("Invalid device request.");
    }

    // Check the current control mode
    $check = $conn->prepare(
        "SELECT control_mode FROM devices WHERE device_name = ?"
    );

    $check->bind_param("s", $device);
    $check->execute();
    $result = $check->get_result();
    $row = $result->fetch_assoc();
    $check->close();

    // Manual changes are not allowed in AUTO mode
    if (!$row || $row['control_mode'] !== 'MANUAL') {
        $conn->close();
        die("Manual control is disabled. Please switch to MANUAL mode first.
             <br><br><a href='dashboard.php'>Back to Dashboard</a>");
    }

    $status = (int)$status;

    $stmt = $conn->prepare(
        "UPDATE devices SET status = ? WHERE device_name = ?"
    );

    $stmt->bind_param("is", $status, $device);
    $stmt->execute();
    $stmt->close();

    // Record activity
    $action = $device . " turned " . ($status ? "ON" : "OFF");
    $name = $_SESSION['user_name'];

    $log = $conn->prepare(
        "INSERT INTO activity_logs (action, performed_by)
         VALUES (?, ?)"
    );

    $log->bind_param("ss", $action, $name);
    $log->execute();
    $log->close();
}

$conn->close();

header("Location: dashboard.php");
exit();
?>
