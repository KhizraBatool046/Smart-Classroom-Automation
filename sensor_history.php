<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$occupancyResult = $conn->query(
    "SELECT occupancy, recorded_at
     FROM sensor_readings
     ORDER BY id DESC
     LIMIT 10"
);

$occupancyRows = [];
while ($row = $occupancyResult->fetch_assoc()) {
    $occupancyRows[] = $row;
}
$occupancyRows = array_reverse($occupancyRows);

$occupancyLabels = array_column($occupancyRows, 'recorded_at');
$occupancyValues = array_map('intval', array_column($occupancyRows, 'occupancy'));

$chartResult = $conn->query(
    "SELECT temperature, recorded_at
     FROM sensor_readings
     ORDER BY id DESC
     LIMIT 10"
);

$chartRows = [];
while ($chartRow = $chartResult->fetch_assoc()) {
    $chartRows[] = $chartRow;
}
$chartRows = array_reverse($chartRows);

$chartLabels = array_column($chartRows, 'recorded_at');
$chartTemperatures = array_map('floatval', array_column($chartRows, 'temperature'));

$result = $conn->query(
    "SELECT temperature, occupancy, recorded_at
     FROM sensor_readings
     ORDER BY id DESC
     LIMIT 50"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sensor Readings History</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="sensor-history-page">
<div class="container">
<h1>Sensor Readings History</h1>

    <div class="card">
        <h3>Temperature History Chart</h3>
        <canvas id="temperatureChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    new Chart(document.getElementById('temperatureChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chartLabels); ?>,
            datasets: [{
                label: 'Temperature (°C)',
                data: <?php echo json_encode($chartTemperatures); ?>,
                borderWidth: 3,
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    grid: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? 'rgba(255, 255, 255, 0.18)'
                            : 'rgba(0, 0, 0, 0.10)'
                    },
                    ticks: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? '#e2e8f0' : '#475569'
                    }
                },
                y: {
                    grid: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? 'rgba(255, 255, 255, 0.18)'
                            : 'rgba(0, 0, 0, 0.10)'
                    },
                    ticks: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? '#e2e8f0' : '#475569'
                    },
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Temperature (°C)'
                    }
                }
            }
        }
    });
    </script>

    <div class="card">
        <h3>Classroom Occupancy History</h3>
        <canvas id="occupancyChart"></canvas>
    </div>

    <script>
    new Chart(document.getElementById('occupancyChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($occupancyLabels); ?>,
            datasets: [{
                label: 'Occupancy (1 = Occupied, 0 = Empty)',
                data: <?php echo json_encode($occupancyValues); ?>,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    grid: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? 'rgba(255, 255, 255, 0.18)'
                            : 'rgba(0, 0, 0, 0.10)'
                    },
                    ticks: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? '#e2e8f0' : '#475569'
                    }
                },
                y: {
                    grid: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? 'rgba(255, 255, 255, 0.18)'
                            : 'rgba(0, 0, 0, 0.10)'
                    },
                    ticks: {
                        color: localStorage.getItem('smartClassTheme') === 'dark'
                            ? '#e2e8f0' : '#475569'
                    },
                    min: 0,
                    max: 1,
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            return value === 1 ? 'Occupied' : 'Empty';
                        }
                    }
                }
            }
        }
    });
    </script>

    <div class="card">
        <h3>Previous Sensor Readings</h3>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th style="padding:12px;">Temperature</th>
                <th style="padding:12px;">Occupancy</th>
                <th style="padding:12px;">Date & Time</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td style="padding:12px; text-align:center;">
                    <?php echo htmlspecialchars($row['temperature']); ?> °C
                </td>
                <td style="padding:12px; text-align:center;">
                    <?php echo $row['occupancy'] ? 'Occupied' : 'Empty'; ?>
                </td>
                <td style="padding:12px; text-align:center;">
                    <?php echo htmlspecialchars($row['recorded_at']); ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <a href="dashboard.php">Back to Dashboard</a>

</div>



<script src="js/theme.js"></script>
</body>
</html>
