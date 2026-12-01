<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$lights = 0;
$fan = 0;

$result = $conn->query("SELECT device_name, status FROM devices");

while ($device = $result->fetch_assoc()) {
    if ($device['device_name'] === 'Lights') {
        $lights = (int)$device['status'];
    }

    if ($device['device_name'] === 'Fan') {
        $fan = (int)$device['status'];
    }
}

$lightWatts = $lights ? 40 : 0;
$fanWatts = $fan ? 75 : 0;
$totalWatts = $lightWatts + $fanWatts;
$energy = $totalWatts / 1000;
$energyStatus = "Energy Saving";
$statusColor = "#16a34a";

if ($lights && $fan) {
    $energyStatus = "High Consumption";
    $statusColor = "#dc2626";
} elseif ($lights || $fan) {
    $energyStatus = "Devices in Use";
    $statusColor = "#2563eb";
}


$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Energy Monitoring</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .chart-row {
            margin: 25px 0;
        }

        .bar {
            background: #e2e8f0;
            height: 25px;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 10px;
        }

        .fill {
            height: 100%;
            background: #2563eb;
            border-radius: 8px;
        }

        .chart-value {
            font-weight: bold;
            color: #2563eb;
        }
    </style>
</head>

<body>
<div class="container">
<h1>Energy Monitoring</h1>

    <div class="card">
        <h3>Current Energy Consumption</h3>
        <p class="value"><?php echo $totalWatts; ?> W</p>
        <p>Estimated energy for one hour:
            <strong><?php echo number_format($energy, 3); ?> kWh</strong>
        </p>
    </div>

    <div class="card">
        <h3>Energy Usage Status</h3>
        <p class="value" style="color: <?php echo $statusColor; ?>;">
            <?php echo htmlspecialchars($energyStatus); ?>
        </p>
    </div>

    <div class="card">
        <h3>Device Consumption Chart</h3>

        <div class="chart-row">
            <strong>Lights (40 W)</strong>
            <span class="chart-value">
                <?php echo $lightWatts; ?> W
            </span>
            <div class="bar">
                <div class="fill"
                     style="width: <?php echo ($lightWatts / 75) * 100; ?>%">
                </div>
            </div>
        </div>

        <div class="chart-row">
            <strong>Fan (75 W)</strong>
            <span class="chart-value">
                <?php echo $fanWatts; ?> W
            </span>
            <div class="bar">
                <div class="fill"
                     style="width: <?php echo ($fanWatts / 75) * 100; ?>%">
                </div>
            </div>
        </div>
    </div>

    <a href="dashboard.php">Back to Dashboard</a>

</div>



<script src="js/theme.js"></script>
</body>
</html>
