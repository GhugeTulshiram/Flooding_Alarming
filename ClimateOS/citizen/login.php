<?php

session_start();

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM citizens WHERE email = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $citizen = mysqli_fetch_assoc($result);

    if ($citizen && password_verify($password, $citizen["password"])) {

        $_SESSION["citizen_logged_in"] = true;
        $_SESSION["citizen_id"] = $citizen["id"];
        $_SESSION["citizen_name"] = $citizen["full_name"];
        $_SESSION["citizen_email"] = $citizen["email"];
        $_SESSION["citizen_mobile"] = $citizen["mobile"];
        $_SESSION["citizen_area"] = $citizen["area"];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Invalid email or password.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Citizen Login | ClimateOS</title>

<link rel="stylesheet"
      href="../css/citizen.css">

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {

    min-height: 100vh;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background:
        radial-gradient(
            circle at top left,
            #123b45,
            transparent 35%
        ),
        radial-gradient(
            circle at bottom right,
            #102b3c,
            transparent 35%
        ),
        #061119;

    color: #ffffff;

}

.login-wrapper {

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 30px;

}

.login-box {

    width: 100%;

    max-width: 1050px;

    min-height: 600px;

    display: grid;

    grid-template-columns: 1fr 1fr;

    background: rgba(10, 27, 37, 0.96);

    border: 1px solid #23404b;

    border-radius: 24px;

    overflow: hidden;

    box-shadow:
        0 30px 80px rgba(0,0,0,.5);

}

/* LEFT */

.login-left {

    padding: 55px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    background:
        linear-gradient(
            145deg,
            #0c2630,
            #071720
        );

}

.logo {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 50px;

}

.logo-icon {

    width: 52px;

    height: 52px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 15px;

    background: #123f49;

    border: 1px solid #23636d;

    font-size: 25px;

}

.logo h1 {

    font-size: 24px;

}

.logo span {

    color: #2edbd1;

}

.portal-tag {

    color: #2edbd1;

    font-size: 11px;

    letter-spacing: 2px;

    font-weight: bold;

    margin-bottom: 15px;

}

.login-left h2 {

    font-size: 38px;

    line-height: 1.15;

    margin-bottom: 18px;

}

.login-left h2 span {

    color: #2edbd1;

}

.login-left p {

    color: #79909b;

    font-size: 13px;

    line-height: 1.8;

    max-width: 420px;

}

.features {

    margin-top: 35px;

    display: grid;

    gap: 15px;

}

.feature {

    display: flex;

    align-items: center;

    gap: 12px;

    color: #9cb0b8;

    font-size: 12px;

}

.feature-icon {

    width: 34px;

    height: 34px;

    border-radius: 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #102f3b;

    color: #2edbd1;

}

/* RIGHT */

.login-right {

    padding: 55px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    background: #091922;

}

.login-right h2 {

    font-size: 27px;

    margin-bottom: 8px;

}

.login-subtitle {

    color: #718792;

    font-size: 12px;

    margin-bottom: 30px;

}

.form-group {

    margin-bottom: 20px;

}

.form-group label {

    display: block;

    color: #9db0b8;

    font-size: 11px;

    margin-bottom: 8px;

}

.form-group input {

    width: 100%;

    padding: 14px 15px;

    border-radius: 10px;

    border: 1px solid #23404b;

    background: #06151d;

    color: white;

    outline: none;

    font-size: 13px;

    transition: .2s;

}

.form-group input:focus {

    border-color: #2edbd1;

    box-shadow:
        0 0 0 3px rgba(46,219,209,.08);

}

.login-btn {

    width: 100%;

    padding: 15px;

    border: none;

    border-radius: 10px;

    background:
        linear-gradient(
            90deg,
            #20bbb5,
            #2edbd1
        );

    color: #052027;

    font-size: 13px;

    font-weight: bold;

    cursor: pointer;

    margin-top: 5px;

    transition: .2s;

}

.login-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 10px 25px rgba(46,219,209,.18);

}

.error {

    background: #3a2027;

    border: 1px solid #69343e;

    color: #ff7885;

    padding: 12px;

    border-radius: 9px;

    font-size: 11px;

    margin-bottom: 18px;

}

.register-link {

    text-align: center;

    margin-top: 22px;

    color: #687e88;

    font-size: 11px;

}

.register-link a {

    color: #2edbd1;

    text-decoration: none;

    font-weight: bold;

}

.register-link a:hover {

    text-decoration: underline;

}

.security {

    margin-top: 35px;

    padding-top: 18px;

    border-top: 1px solid #1b303a;

    color: #536d78;

    font-size: 9px;

    text-align: center;

}

/* RESPONSIVE */

@media(max-width: 800px) {

    .login-box {

        grid-template-columns: 1fr;

    }

    .login-left {

        padding: 35px;

    }

    .login-right {

        padding: 35px;

    }

    .login-left h2 {

        font-size: 30px;

    }

    .features {

        display: none;

    }

}

</style>

</head>

<body>

<div class="login-wrapper">

<div class="login-box">

<!-- LEFT -->

<section class="login-left">

<div class="logo">

<div class="logo-icon">
🌍
</div>

<div>

<h1>
Climate<span>OS</span>
</h1>

<small>
PUNE CLIMATE SYSTEM
</small>

</div>

</div>

<div class="portal-tag">
CITIZEN PORTAL
</div>

<h2>
Your city.<br>
Your <span>climate</span>.<br>
Your safety.
</h2>

<p>
Stay connected with Pune's live climate
risk information. Receive alerts, monitor
your area and report climate incidents
directly to the authorities.
</p>

<div class="features">

<div class="feature">

<div class="feature-icon">
⚠
</div>

Live Climate Alerts

</div>

<div class="feature">

<div class="feature-icon">
📍
</div>

Area Risk Monitoring

</div>

<div class="feature">

<div class="feature-icon">
📢
</div>

Report Climate Incidents

</div>

</div>

</section>


<!-- RIGHT -->

<section class="login-right">

<h2>
Welcome Back 👋
</h2>

<p class="login-subtitle">
Login to access your Citizen Portal
</p>

<?php if ($error !== ""): ?>

<div class="error">

<?php echo htmlspecialchars($error); ?>

</div>

<?php endif; ?>


<form method="POST">

<div class="form-group">

<label>
EMAIL ADDRESS
</label>

<input
    type="email"
    name="email"
    placeholder="Enter your email"
    required
>

</div>


<div class="form-group">

<label>
PASSWORD
</label>

<input
    type="password"
    name="password"
    placeholder="Enter your password"
    required
>

</div>


<button
    type="submit"
    class="login-btn"
>

Login to Citizen Portal →

</button>

</form>


<div class="register-link">

New to ClimateOS?

<a href="register.php">
Create Citizen Account
</a>

</div>


<div class="security">

🔒 Secure Citizen Authentication
<br><br>

© 2026 ClimateOS • Pune Climate Risk Monitoring System

</div>

</section>

</div>

</div>

</body>

</html>