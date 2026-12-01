<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

// Get latest sensor readings
$result = $conn->query(
    "SELECT temperature, occupancy
     FROM sensor_readings
     ORDER BY id DESC LIMIT 1"
);

$sensor = $result->fetch_assoc();

if ($sensor) {

    $temperature = (float)$sensor['temperature'];
    $occupancy = (int)$sensor['occupancy'];

    // Automatic rules
    $automatic_status = [
        'Lights' => $occupancy ? 1 : 0,
        'Fan' => ($occupancy && $temperature >= 26) ? 1 : 0
    ];

    foreach ($automatic_status as $device => $status) {

        // Check this device's own control mode
        $stmt = $conn->prepare(
            "SELECT control_mode FROM devices WHERE device_name = ?"
        );

        $stmt->bind_param("s", $device);
        $stmt->execute();
        $result = $stmt->get_result();
        $existing = $result->fetch_assoc();
        $stmt->close();

        // Missing device means AUTO by default
        $mode = $existing ? $existing['control_mode'] : 'AUTO';

        // Update only devices in AUTO mode
        // MANUAL devices keep their previous state
        if ($mode === 'AUTO') {

            $update = $conn->prepare(
                "INSERT INTO devices (device_name, status, control_mode)
                 VALUES (?, ?, 'AUTO')
                 ON DUPLICATE KEY UPDATE status = VALUES(status)"
            );

            $update->bind_param("si", $device, $status);
            $update->execute();
            $update->close();
        }
    }
}

$conn->close();

header("Location: dashboard.php");
exit();
?>
