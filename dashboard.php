<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$result = $conn->query(
    "SELECT temperature, occupancy, recorded_at
     FROM sensor_readings ORDER BY id DESC LIMIT 1"
);
$sensor = $result->fetch_assoc();

$temperature = $sensor ? $sensor['temperature'] : "--";
$occupancy = $sensor
    ? ($sensor['occupancy'] ? "Occupied" : "Empty")
    : "--";
$recordedAt = $sensor ? $sensor['recorded_at'] : "No readings yet";

$devices = ['Lights' => 0, 'Fan' => 0];
$mode = 'AUTO';

$result = $conn->query(
    "SELECT device_name, status, control_mode FROM devices"
);

while ($device = $result->fetch_assoc()) {
    $devices[$device['device_name']] = (int)$device['status'];
    $mode = $device['control_mode'];
}

$conn->close();

$isHighTemperature = (
    $temperature !== "--" && (float)$temperature > 40
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Classroom Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">SC</div>
            <div>
                <h2>SmartClass</h2>
                <p>Automation System</p>
            </div>
        </div>

        <p class="nav-heading">MAIN MENU</p>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link active">
                <span>▦</span> Dashboard
            </a>
            <a href="sensor_history.php" class="nav-link">
                <span>◷</span> Sensor History
            </a>
            <a href="energy.php" class="nav-link">
                <span>ϟ</span> Energy Monitoring
            </a>
            <a href="history.php" class="nav-link">
                <span>☷</span> Activity History
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-info">
                <span class="online-dot"></span>
                System Online
            </div>
            <a href="logout.php" class="logout-link">↪ Logout</a>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="topbar-label">CLASSROOM MANAGEMENT</p>
                <h1>Dashboard</h1>
            </div>

            <div class="topbar-actions">
                <button type="button" id="themeToggle" class="theme-toggle">
                    🌙 Dark Mode
                </button>
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                </div>
                <div>
                    <strong>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </strong>
                    <p>Administrator</p>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <h2>Welcome back, <?php
                    echo htmlspecialchars($_SESSION['user_name']);
                ?>!</h2>
                <p>Here's what's happening in your classroom today.</p>
            </div>

            <a href="sensor_simulation.php" class="primary-button">
                + Refresh Sensor Readings
            </a>
        </section>

        <section class="section-block">
            <div class="section-heading">
                <div>
                    <h3>Classroom Overview</h3>
                    <p>Live classroom environment</p>
                </div>
                <span class="live-badge">
                    <span class="online-dot"></span> LIVE DATA
                </span>
            </div>

            <div class="overview-grid">

                <div class="overview-card temperature-card">
                    <div class="overview-card-top">
                        <span class="metric-icon">🌡</span>
                        <span class="metric-label">TEMPERATURE</span>
                    </div>
                    <div class="metric-value">
                        <?php echo htmlspecialchars((string)$temperature); ?>
                        <small>°C</small>
                    </div>
                    <p class="metric-description">Current classroom temperature</p>
                </div>

                <div class="overview-card occupancy-card">
                    <div class="overview-card-top">
                        <span class="metric-icon">◉</span>
                        <span class="metric-label">OCCUPANCY</span>
                    </div>
                    <div class="metric-value">
                        <?php echo htmlspecialchars($occupancy); ?>
                    </div>
                    <p class="metric-description">Classroom presence status</p>
                </div>

                <div class="overview-card mode-card">
                    <div class="overview-card-top">
                        <span class="metric-icon">⚙</span>
                        <span class="metric-label">CONTROL MODE</span>
                    </div>
                    <div class="metric-value">
                        <?php echo htmlspecialchars($mode); ?>
                    </div>
                    <p class="metric-description">Current operating mode</p>
                </div>

            </div>

            <p class="last-update">
                Last sensor update:
                <strong><?php echo htmlspecialchars($recordedAt); ?></strong>
            </p>
        </section>

        <?php if ($isHighTemperature): ?>
            <section class="alert-card high-alert">
                <div class="alert-symbol">!</div>
                <div>
                    <h3>High Temperature Alert!</h3>
                    <p>
                        Classroom temperature is high.
                        Please check the cooling system.
                    </p>
                </div>
            </section>
        <?php else: ?>
            <section class="alert-card normal-alert">
                <div class="alert-symbol">✓</div>
                <div>
                    <h3>Temperature Normal</h3>
                    <p>
                        Classroom temperature is within the normal alert range.
                    </p>
                </div>
            </section>
        <?php endif; ?>

        <section class="section-block">
            <div class="section-heading">
                <div>
                    <h3>Device Management</h3>
                    <p>Monitor and control classroom devices</p>
                </div>
            </div>

            <div class="device-grid">

                <?php foreach ($devices as $name => $status): ?>
                    <div class="device-card">

                        <div class="device-card-header">
                            <div class="device-icon">
                                <?php echo $name === 'Lights' ? '☀' : '❄'; ?>
                            </div>

                            <span class="device-status <?php
                                echo $status ? 'status-on' : 'status-off';
                            ?>">
                                <?php echo $status ? '● ON' : '● OFF'; ?>
                            </span>
                        </div>

                        <h3><?php echo htmlspecialchars($name); ?></h3>
                        <p class="device-description">
                            <?php echo $name === 'Lights'
                                ? 'Classroom lighting system'
                                : 'Classroom cooling system'; ?>
                        </p>

                        <div class="device-actions">
                            <form method="POST" action="device_control.php">
                                <input type="hidden" name="device"
                                       value="<?php echo htmlspecialchars($name); ?>">
                                <input type="hidden" name="status" value="1">
                                <button type="submit" class="device-button turn-on">
                                    Turn ON
                                </button>
                            </form>

                            <form method="POST" action="device_control.php">
                                <input type="hidden" name="device"
                                       value="<?php echo htmlspecialchars($name); ?>">
                                <input type="hidden" name="status" value="0">
                                <button type="submit" class="device-button turn-off">
                                    Turn OFF
                                </button>
                            </form>
                        </div>

                    </div>
                <?php endforeach; ?>

            </div>
        </section>

        <section class="section-block mode-section">
            <div class="section-heading">
                <div>
                    <h3>Control Settings</h3>
                    <p>Choose how your classroom devices operate</p>
                </div>
            </div>

            <div class="mode-panel">
                <div class="mode-information">
                    <div class="mode-icon">⚙</div>
                    <div>
                        <h3>Operating Mode</h3>
                        <p>
                            Current mode:
                            <strong><?php echo htmlspecialchars($mode); ?></strong>
                        </p>
                    </div>
                </div>

                <div class="mode-actions">
                    <form method="POST" action="mode_control.php">
                        <input type="hidden" name="mode" value="AUTO">
                        <button type="submit"
                            class="mode-button <?php echo $mode === 'AUTO' ? 'selected-mode' : ''; ?>">
                            Automatic Mode
                        </button>
                    </form>

                    <form method="POST" action="mode_control.php">
                        <input type="hidden" name="mode" value="MANUAL">
                        <button type="submit"
                            class="mode-button <?php echo $mode === 'MANUAL' ? 'selected-mode' : ''; ?>">
                            Manual Mode
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <footer class="dashboard-footer">
            Smart Classroom Automation
            <span>© 2026 All rights reserved</span>
        </footer>

    </main>
</div>

<script>
const modeParams = new URLSearchParams(window.location.search);
const selectedMode = modeParams.get('mode_notice');

if (selectedMode === 'AUTO' || selectedMode === 'MANUAL') {
    const overlay = document.createElement('div');
    overlay.id = 'modeNotification';

    const heading = selectedMode === 'AUTO'
        ? 'AUTOMATIC MODE'
        : 'MANUAL MODE';

    const description = selectedMode === 'AUTO'
        ? 'Sensors control the devices.'
        : 'You control the devices.';

    overlay.innerHTML = `
        <div class="mode-notification-box">
            <h2>${heading}</h2>
            <p>${description}</p>
        </div>
    `;

    document.body.appendChild(overlay);

    setTimeout(() => {
        overlay.style.opacity = '0';
        setTimeout(() => overlay.remove(), 500);
    }, 1000);

    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );
}
</script>

<script>
setInterval(() => {
    if (document.visibilityState === 'visible') {
        fetch('sensor_simulation.php', { cache: 'no-store' })
            .then(response => {
                if (response.ok) {
                    window.location.reload();
                }
            })
            .catch(error => console.error('Sensor update failed:', error));
    }
}, 30000);
</script>



<script src="js/theme.js"></script>
</body>
</html>
