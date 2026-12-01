<?php
session_start();
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, name, password FROM users WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Account not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartClass - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">

<div class="auth-container">

    <div class="auth-brand-panel">
        <div class="auth-logo">SC</div>

        <h1>SmartClass</h1>
        <p class="auth-subtitle">Smart Classroom Automation System</p>

        <div class="auth-illustration">
            <div class="illustration-icon">⌂</div>
            <h2>Welcome to Smarter Learning</h2>
            <p>
                Manage classroom temperature, occupancy,
                lighting and cooling through one intelligent dashboard.
            </p>
        </div>

        <p class="auth-footer">
            Intelligent Classroom Management
        </p>
    </div>

    <div class="auth-form-panel">

        <div class="auth-form-content">

            <p class="auth-eyebrow">WELCOME BACK</p>
            <h2>Login to Your Account</h2>
            <p class="auth-description">
                Enter your details to access your classroom dashboard.
            </p>

            <?php if ($message !== ""): ?>
                <div class="auth-error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >Show</button>
                </div>

                <button type="submit" class="login-button">
                    Login to Dashboard →
                </button>

            </form>

            <p class="auth-register">
                Don't have an account?
                <a href="register.php">Create an account</a>
            </p>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const button = document.querySelector('.password-toggle');

    if (password.type === 'password') {
        password.type = 'text';
        button.textContent = 'Hide';
    } else {
        password.type = 'password';
        button.textContent = 'Show';
    }
}
</script>

</body>
</html>
