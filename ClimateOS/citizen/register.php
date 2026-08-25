<?php

session_start();

include "../config/db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        empty($full_name) ||
        empty($email) ||
        empty($password)
    ) {

        $message = "Please fill all required fields.";
        $message_type = "error";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM citizens WHERE email = ?"
        );

        mysqli_stmt_bind_param(
            $check,
            "s",
            $email
        );

        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "This email is already registered.";
            $message_type = "error";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO citizens
                (full_name, email, mobile, password, area)
                VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $full_name,
                $email,
                $mobile,
                $hashed_password,
                $area
            );

            if (mysqli_stmt_execute($stmt)) {

                $message =
                    "Account created successfully! You can now login.";

                $message_type = "success";

            } else {

                $message =
                    "Registration failed: " .
                    mysqli_stmt_error($stmt);

                $message_type = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Citizen Registration | ClimateOS</title>

<link
rel="stylesheet"
href="../css/citizen.css"
>

</head>

<body class="auth-page">

<div class="background-glow glow-one"></div>
<div class="background-glow glow-two"></div>

<div class="auth-wrapper">

    <!-- LEFT -->

    <div class="auth-info">

        <div class="climate-logo">

            <div class="logo-symbol">
                🌍
            </div>

            <div>

                <h1>
                    Climate<span>OS</span>
                </h1>

                <p>
                    PUNE CLIMATE RISK MONITORING
                </p>

            </div>

        </div>


        <div class="info-content">

            <span class="live-badge">
                ● JOIN THE CLIMATE NETWORK
            </span>

            <h2>
                One City.<br>
                One <span>Climate Shield.</span>
            </h2>

            <p>
                Create your citizen account and receive
                important climate risk information directly
                from the Pune monitoring system.
            </p>


            <div class="feature-list">

                <div>
                    <span>✓</span>
                    Receive Government Alerts
                </div>

                <div>
                    <span>✓</span>
                    Monitor Your Area Risk
                </div>

                <div>
                    <span>✓</span>
                    Report Climate Issues
                </div>

                <div>
                    <span>✓</span>
                    Access Safety Guidance
                </div>

            </div>

        </div>


        <div class="system-status">

            <span class="status-dot"></span>

            Citizen Network Active

        </div>

    </div>


    <!-- RIGHT -->

    <div class="auth-card-premium register-card">

        <div class="mobile-logo">

            🌍 Climate<span>OS</span>

        </div>


        <div class="auth-heading">

            <span>NEW CITIZEN</span>

            <h2>
                Create Account
            </h2>

            <p>
                Join the Pune ClimateOS citizen network.
            </p>

        </div>


        <?php if ($message !== ""): ?>

            <div class="premium-message
            <?php echo $message_type; ?>">

                <span>
                    <?php
                    echo $message_type === "success"
                        ? "✓"
                        : "⚠";
                    ?>
                </span>

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <div class="input-group">

                <label>
                    FULL NAME
                </label>

                <div class="input-box">

                    <span>👤</span>

                    <input
                    type="text"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                    >

                </div>

            </div>


            <div class="input-group">

                <label>
                    EMAIL ADDRESS
                </label>

                <div class="input-box">

                    <span>✉</span>

                    <input
                    type="email"
                    name="email"
                    placeholder="citizen@example.com"
                    required
                    >

                </div>

            </div>


            <div class="form-row">

                <div class="input-group">

                    <label>
                        MOBILE
                    </label>

                    <div class="input-box">

                        <span>📱</span>

                        <input
                        type="text"
                        name="mobile"
                        placeholder="9876543210"
                        maxlength="10"
                        >

                    </div>

                </div>


                <div class="input-group">

                    <label>
                        AREA
                    </label>

                    <div class="input-box">

                        <span>📍</span>

                        <input
                        type="text"
                        name="area"
                        placeholder="Kharadi"
                        required
                        >

                    </div>

                </div>

            </div>


            <div class="input-group">

                <label>
                    CREATE PASSWORD
                </label>

                <div class="input-box">

                    <span>🔒</span>

                    <input
                    type="password"
                    name="password"
                    id="registerPassword"
                    placeholder="Create a secure password"
                    required
                    >

                    <button
                    type="button"
                    class="show-password"
                    onclick="toggleRegisterPassword()"
                    >
                        👁
                    </button>

                </div>

            </div>


            <button
            type="submit"
            class="premium-login"
            >

                <span>
                    Create Citizen Account
                </span>

                <b>→</b>

            </button>

        </form>


        <div class="secure-login">

            🔐 Your account is securely stored in ClimateOS

        </div>


        <div class="register-link">

            Already registered?

            <a href="login.php">
                Login to Citizen Portal
            </a>

        </div>


        <div class="auth-footer">

            © 2026 ClimateOS
            <span>•</span>
            Pune, Maharashtra

        </div>

    </div>

</div>


<script>

function toggleRegisterPassword() {

    const password =
        document.getElementById("registerPassword");

    if (password.type === "password") {

        password.type = "text";

    } else {

        password.type = "password";
    }
}

</script>

</body>

</html>