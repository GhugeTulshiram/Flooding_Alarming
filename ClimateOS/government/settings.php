<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

$government_id =
    $_SESSION["government_id"] ?? "PUNE-GOV-001";

$full_name =
    $_SESSION["full_name"] ?? "Government Administrator";

$department =
    $_SESSION["department"] ?? "Pune Municipal Corporation";

$role =
    $_SESSION["role"] ?? "Administrator";


$message = "";
$error = "";


/* =====================================================
   CHANGE PASSWORD
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    include "../config/db.php";

    $current_password =
        $_POST["current_password"] ?? "";

    $new_password =
        $_POST["new_password"] ?? "";

    $confirm_password =
        $_POST["confirm_password"] ?? "";


    if (
        $current_password === "" ||
        $new_password === "" ||
        $confirm_password === ""
    ) {

        $error =
            "Please fill all password fields.";

    }

    elseif ($new_password !== $confirm_password) {

        $error =
            "New password and confirm password do not match.";

    }

    elseif (strlen($new_password) < 6) {

        $error =
            "Password must contain at least 6 characters.";

    }

    else {

        /*
        -------------------------------------------------
        Find government account
        -------------------------------------------------
        */

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM government_users
             WHERE government_id = ?
             LIMIT 1"
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $government_id
            );

            mysqli_stmt_execute($stmt);

            $result =
                mysqli_stmt_get_result($stmt);

            $user =
                mysqli_fetch_assoc($result);


            if ($user) {

                /*
                -------------------------------------------------
                Verify current password
                -------------------------------------------------
                */

                $valid_password = false;


                if (
                    password_verify(
                        $current_password,
                        $user["password"]
                    )
                ) {

                    $valid_password = true;

                }

                /*
                -------------------------------------------------
                Support plain text password if old database
                -------------------------------------------------
                */

                elseif (
                    $current_password === $user["password"]
                ) {

                    $valid_password = true;

                }


                if (!$valid_password) {

                    $error =
                        "Current password is incorrect.";

                }

                else {

                    $hashed_password =
                        password_hash(
                            $new_password,
                            PASSWORD_DEFAULT
                        );


                    $update = mysqli_prepare(
                        $conn,
                        "UPDATE government_users
                         SET password = ?
                         WHERE government_id = ?"
                    );


                    mysqli_stmt_bind_param(
                        $update,
                        "ss",
                        $hashed_password,
                        $government_id
                    );


                    if (
                        mysqli_stmt_execute($update)
                    ) {

                        $message =
                            "Password changed successfully.";

                    }
                    else {

                        $error =
                            "Unable to change password.";

                    }

                }

            }
            else {

                $error =
                    "Government account not found.";

            }

        }
        else {

            $error =
                "Database table government_users not found.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
Settings | ClimateOS
</title>

<link rel="stylesheet"
      href="../css/dashboard.css">

<style>

.page {
    padding: 35px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-header h1 {
    font-size: 24px;
}

.page-header p {
    color: #647d88;
    font-size: 12px;
    margin-top: 6px;
}

.back-btn {
    text-decoration: none;
    color: #35d9d1;
    background: #102c38;
    border: 1px solid #1c5262;
    padding: 9px 15px;
    border-radius: 7px;
    font-size: 11px;
}

.settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.settings-card {
    background: #0c1b25;
    border: 1px solid #1b303b;
    border-radius: 13px;
    padding: 25px;
}

.settings-card h2 {
    font-size: 16px;
    margin-bottom: 20px;
}

.info-row {
    padding: 14px 0;
    border-bottom: 1px solid #182e38;
}

.info-row:last-child {
    border-bottom: 0;
}

.info-row span {
    display: block;
    color: #607987;
    font-size: 10px;
    margin-bottom: 5px;
}

.info-row strong {
    font-size: 12px;
    color: #dce9ef;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    color: #718895;
    font-size: 10px;
    margin-bottom: 7px;
}

.form-group input {
    width: 100%;
    padding: 11px 12px;
    background: #081722;
    border: 1px solid #1b3541;
    border-radius: 7px;
    color: white;
    outline: none;
}

.form-group input:focus {
    border-color: #2ed8d1;
}

.change-btn {
    width: 100%;
    margin-top: 5px;
    padding: 11px;
    border: 1px solid #1c5262;
    background: #102c38;
    color: #35d9d1;
    border-radius: 7px;
    cursor: pointer;
}

.change-btn:hover {
    background: #143642;
}

.success {
    background: #10382e;
    border: 1px solid #1c604c;
    color: #40d9aa;
    padding: 12px;
    border-radius: 7px;
    font-size: 11px;
    margin-bottom: 18px;
}

.error {
    background: #3a1820;
    border: 1px solid #652934;
    color: #ff6676;
    padding: 12px;
    border-radius: 7px;
    font-size: 11px;
    margin-bottom: 18px;
}

.role-badge {
    display: inline-block;
    background: #123744;
    color: #35d9d1;
    padding: 5px 9px;
    border-radius: 15px;
    font-size: 9px;
}

@media(max-width:800px) {

    .page {
        padding: 20px;
    }

    .settings-grid {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>


<!-- SIDEBAR -->

<aside class="sidebar">


    <div class="logo">

        <div class="logo-icon">
            🌍
        </div>

        <div>

            <h2>
                Climate<span>OS</span>
            </h2>

            <small>
                PUNE COMMAND CENTER
            </small>

        </div>

    </div>


    <div class="nav-title">
        MAIN MENU
    </div>


    <a href="dashboard.php"
       class="nav-item">

        <span>▣</span>
        Dashboard

    </a>


    <a href="risk-map.php"
       class="nav-item">

        <span>🗺️</span>
        Risk Map

    </a>


    <a href="alerts.php"
       class="nav-item">

        <span>⚠️</span>
        Alerts

    </a>


    <a href="incidents.php"
       class="nav-item">

        <span>🚨</span>
        Incidents

    </a>


    <a href="citizen-reports.php"
       class="nav-item">

        <span>👥</span>
        Citizens

    </a>


    <a href="manage-areas.php"
       class="nav-item">

        <span>🏙️</span>
        Pune Areas

    </a>


    <div class="nav-title second">
        MANAGEMENT
    </div>


    <a href="reports.php"
       class="nav-item">

        <span>📊</span>
        Reports

    </a>


    <a href="settings.php"
       class="nav-item active">

        <span>⚙️</span>
        Settings

    </a>


    <div class="sidebar-bottom">

        <div class="mini-status">

            <span></span>
            System Operational

        </div>

        <small>
            ClimateOS v1.0
        </small>

    </div>


</aside>


<!-- MAIN -->

<main class="main">


<header class="topbar">

    <div>

        <div class="breadcrumb">
            Pune / Government / Settings
        </div>

        <h1>
            ⚙️ Government Settings
        </h1>

        <p>
            Manage government account and security settings.
        </p>

    </div>


    <div class="live">

        <span></span>
        LIVE

    </div>

</header>


<div class="page">


<div class="page-header">

    <div>

        <h1>
            Account Settings
        </h1>

        <p>
            Government administrator information
        </p>

    </div>


    <a href="dashboard.php"
       class="back-btn">

        ← Dashboard

    </a>

</div>


<div class="settings-grid">


<!-- =====================================================
     ACCOUNT INFORMATION
===================================================== -->

<div class="settings-card">


    <h2>
        👤 Government Account
    </h2>


    <div class="info-row">

        <span>
            GOVERNMENT ID
        </span>

        <strong>
            <?php
            echo htmlspecialchars(
                $government_id
            );
            ?>
        </strong>

    </div>


    <div class="info-row">

        <span>
            ADMINISTRATOR
        </span>

        <strong>
            <?php
            echo htmlspecialchars(
                $full_name
            );
            ?>
        </strong>

    </div>


    <div class="info-row">

        <span>
            DEPARTMENT
        </span>

        <strong>
            <?php
            echo htmlspecialchars(
                $department
            );
            ?>
        </strong>

    </div>


    <div class="info-row">

        <span>
            ROLE
        </span>

        <span class="role-badge">

            <?php
            echo htmlspecialchars(
                $role
            );
            ?>

        </span>

    </div>


</div>



<!-- =====================================================
     CHANGE PASSWORD
===================================================== -->

<div class="settings-card">


    <h2>
        🔐 Change Password
    </h2>


    <?php if ($message !== ""): ?>

        <div class="success">

            ✓

            <?php
            echo htmlspecialchars(
                $message
            );
            ?>

        </div>

    <?php endif; ?>


    <?php if ($error !== ""): ?>

        <div class="error">

            ⚠️

            <?php
            echo htmlspecialchars(
                $error
            );
            ?>

        </div>

    <?php endif; ?>


    <form method="POST">


        <div class="form-group">

            <label>
                CURRENT PASSWORD
            </label>

            <input
                type="password"
                name="current_password"
                placeholder="Enter current password"
                required
            >

        </div>


        <div class="form-group">

            <label>
                NEW PASSWORD
            </label>

            <input
                type="password"
                name="new_password"
                placeholder="Enter new password"
                minlength="6"
                required
            >

        </div>


        <div class="form-group">

            <label>
                CONFIRM NEW PASSWORD
            </label>

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm new password"
                minlength="6"
                required
            >

        </div>


        <button
            type="submit"
            class="change-btn"
        >

            🔐 Change Password

        </button>


    </form>


</div>


</div>


</div>


<footer>

    <span>
        © 2026 ClimateOS
    </span>

    <span>
        Pune Climate Risk Monitoring System
    </span>

    <a href="logout.php">
        Logout
    </a>

</footer>


</main>


</body>

</html>