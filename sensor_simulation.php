<?php
require_once 'db.php';

// Generate simulated sensor readings
$temperature = rand(200, 450) / 10;
$occupancy = rand(0, 1);

// Save sensor readings
$stmt = $conn->prepare(
    "INSERT INTO sensor_readings (temperature, occupancy)
     VALUES (?, ?)"
);
$stmt->bind_param("di", $temperature, $occupancy);
$stmt->execute();
$stmt->close();

// Automatic device rules
$automatic_status = [
    'Lights' => $occupancy ? 1 : 0,
    'Fan' => ($occupancy && $temperature >= 26) ? 1 : 0
];

foreach ($automatic_status as $device => $status) {

    $check = $conn->prepare(
        "SELECT control_mode FROM devices WHERE device_name = ?"
    );

    $check->bind_param("s", $device);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();
    $check->close();

    $mode = $existing ? $existing['control_mode'] : 'AUTO';

    if (!$existing) {
        $insert = $conn->prepare(
            "INSERT INTO devices (device_name, status, control_mode)
             VALUES (?, ?, 'AUTO')"
        );
        $insert->bind_param("si", $device, $status);
        $insert->execute();
        $insert->close();

    } elseif ($mode === 'AUTO') {
        $update = $conn->prepare(
            "UPDATE devices SET status = ? WHERE device_name = ?"
        );
        $update->bind_param("is", $status, $device);
        $update->execute();
        $update->close();
    }
}

echo "Sensor reading saved successfully!<br>";
echo "Temperature: " . $temperature . " °C<br>";
echo "Occupancy: " . ($occupancy ? "Occupied" : "Empty");
echo "<br>Automatic device control checked.";

$conn->close();
?>
