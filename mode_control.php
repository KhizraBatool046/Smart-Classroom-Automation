<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mode = $_POST['mode'] ?? '';

    if (!in_array($mode, ['AUTO', 'MANUAL'], true)) {
        die("Invalid control mode.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO devices (device_name, control_mode)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE control_mode = VALUES(control_mode)"
    );

    foreach (['Lights', 'Fan'] as $device) {
        $stmt->bind_param("ss", $device, $mode);
        $stmt->execute();
    }

    $stmt->close();

    if ($mode === 'AUTO') {

        $result = $conn->query(
            "SELECT temperature, occupancy
             FROM sensor_readings
             ORDER BY id DESC LIMIT 1"
        );

        $sensor = $result->fetch_assoc();

        if ($sensor) {

            $lights = (int)$sensor['occupancy'];
            $fan = ($lights && (float)$sensor['temperature'] >= 26) ? 1 : 0;

            $update = $conn->prepare(
                "UPDATE devices SET status = ?
                 WHERE device_name = ?"
            );

            $update->bind_param("is", $lights, $device);
            $device = 'Lights';
            $update->execute();

            $device = 'Fan';
            $update->bind_param("is", $fan, $device);
            $update->execute();

            $update->close();
        }
    }

    $action = "Control mode changed to " . $mode;
    $name = $_SESSION['user_name'];

    $log = $conn->prepare(
        "INSERT INTO activity_logs (action, performed_by)
         VALUES (?, ?)"
    );

    $log->bind_param("ss", $action, $name);
    $log->execute();
    $log->close();
}

$_SESSION['mode_notice'] = $mode;

$conn->close();

header("Location: dashboard.php?mode_notice=" . urlencode($mode));
exit();
?>
