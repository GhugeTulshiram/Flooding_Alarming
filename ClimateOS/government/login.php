<?php

session_start();

require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $government_id = isset($_POST["government_id"])
        ? trim($_POST["government_id"])
        : "";

    $password = isset($_POST["password"])
        ? $_POST["password"]
        : "";


    if ($government_id === "" || $password === "") {

        $error = "Please enter Government ID and Password.";

    } else {

        $sql = "SELECT id, government_id, full_name, password, department, role
                FROM government_users
                WHERE government_id = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {

            $error = "Database query error.";

        } else {

            $stmt->bind_param("s", $government_id);

            $stmt->execute();

            $result = $stmt->get_result();


            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();


                if (
                    password_verify(
                        $password,
                        $user["password"]
                    )
                ) {

                    session_regenerate_id(true);

                    $_SESSION["government_logged_in"] = true;

                    $_SESSION["user_id"] =
                        $user["id"];

                    $_SESSION["government_id"] =
                        $user["government_id"];

                    $_SESSION["full_name"] =
                        $user["full_name"];

                    $_SESSION["department"] =
                        $user["department"];

                    $_SESSION["role"] =
                        $user["role"];


                    header(
                        "Location: dashboard.php"
                    );

                    exit;

                } else {

                    $error =
                        "Invalid Government ID or Password.";

                }

            } else {

                $error =
                    "Invalid Government ID or Password.";

            }

            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Government Login | ClimateOS Pune
    </title>

    <link
        rel="stylesheet"
        href="../css/login.css">

</head>


<body>


<div class="background">

    <div class="glow glow-one"></div>

    <div class="glow glow-two"></div>

    <div class="grid"></div>

</div>


<header class="topbar">

    <a
        href="../index.php"
        class="brand">

        <div class="brand-icon">
            🌍
        </div>

        <div>

            <h2>
                Climate<span>OS</span>
            </h2>

            <small>
                PUNE CLIMATE COMMAND CENTER
            </small>

        </div>

    </a>


    <div class="system-status">

        <span></span>

        SECURE GOVERNMENT NETWORK

    </div>

</header>


<main class="login-wrapper">


<section class="login-info">

    <div class="location">
        📍 PUNE, MAHARASHTRA
    </div>


    <h1>

        Pune Climate

        <span>
            Command Center
        </span>

    </h1>


    <p>

        Centralized monitoring and emergency
        coordination platform for Pune's
        climate and environmental risks.

    </p>


    <div class="security-list">

        <div>

            <span class="check">
                ✓
            </span>

            Secure Government Access

        </div>


        <div>

            <span class="check">
                ✓
            </span>

            Pune City Risk Monitoring

        </div>


        <div>

            <span class="check">
                ✓
            </span>

            Emergency Response Coordination

        </div>

    </div>

</section>


<section class="login-card">


<div class="login-card-header">

    <div class="login-icon">
        🏛️
    </div>

    <div>

        <span>
            AUTHORIZED ACCESS
        </span>

        <h2>
            Government Login
        </h2>

    </div>

</div>


<p class="login-subtitle">

    Sign in to access the Pune Climate
    Command Center.

</p>


<?php if ($error !== ""): ?>

<div class="login-error">

    ⚠️

    <?php
        echo htmlspecialchars($error);
    ?>

</div>

<?php endif; ?>


<form
    method="POST"
    action="">


<div class="input-group">

    <label>
        Government ID
    </label>

    <div class="input-box">

        <span>
            👤
        </span>

        <input
            type="text"
            name="government_id"
            placeholder="Enter Government ID"
            autocomplete="username"
            required
        >

    </div>

</div>


<div class="input-group">

    <label>
        Password
    </label>

    <div class="input-box">

        <span>
            🔐
        </span>

        <input
            type="password"
            name="password"
            id="password"
            placeholder="Enter password"
            autocomplete="current-password"
            required
        >

        <button
            type="button"
            id="showPassword"
            class="eye">

            👁

        </button>

    </div>

</div>


<div class="form-options">

    <label>

        <input
            type="checkbox"
            name="remember">

        Remember me

    </label>


    <a href="#">
        Forgot Password?
    </a>

</div>


<button
    type="submit"
    class="login-button">

    <span>
        Access Command Center
    </span>

    <strong>
        →
    </strong>

</button>


</form>


<div class="secure-note">

    🔒 Secure database authentication enabled.

</div>


<a
    href="../index.php"
    class="back-link">

    ← Back to Portal Selection

</a>


</section>

</main>


<footer>

    <span>
        © 2026 ClimateOS
    </span>

    <span>
        Pune Climate Risk Monitoring System
    </span>

</footer>


<script>

const password =
    document.getElementById("password");

const showPassword =
    document.getElementById("showPassword");


showPassword.addEventListener(
    "click",
    function () {

        if (password.type === "password") {

            password.type = "text";

            showPassword.textContent = "🙈";

        } else {

            password.type = "password";

            showPassword.textContent = "👁";

        }

    }
);

</script>


</body>

</html>