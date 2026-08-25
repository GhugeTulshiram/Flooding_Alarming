<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$message = "";
$message_type = "";

$citizen_id = (int)$_SESSION["citizen_id"];
$citizen_name = $_SESSION["citizen_name"];
$citizen_mobile = $_SESSION["citizen_mobile"];
$citizen_area = $_SESSION["citizen_area"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $area = trim($_POST["area"]);
    $report_type = trim($_POST["report_type"]);
    $description = trim($_POST["description"]);

    if (
        empty($area) ||
        empty($report_type) ||
        empty($description)
    ) {

        $message = "Please fill all required fields.";
        $message_type = "error";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO citizen_reports
            (citizen_id, citizen_name, mobile, area, report_type, description, status)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "isssss",
                $citizen_id,
                $citizen_name,
                $citizen_mobile,
                $area,
                $report_type,
                $description
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Report submitted successfully! Government will review it.";
                $message_type = "success";

            } else {

                $message = "Report submission failed.";
                $message_type = "error";
            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Database error: " . mysqli_error($conn);
            $message_type = "error";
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
        content="width=device-width, initial-scale=1.0"
    >

    <title>Report Issue | ClimateOS</title>

    <link
        rel="stylesheet"
        href="../css/citizen.css"
    >

</head>

<body>

<!-- SIDEBAR -->

<aside class="citizen-nav">

    <div class="citizen-logo">

        <div class="citizen-logo-icon">
            🌍
        </div>

        <div>

            <h2>
                Climate<span>OS</span>
            </h2>

            <small>
                PUNE CITIZEN PORTAL
            </small>

        </div>

    </div>


    <div class="c-nav-title">
        CITIZEN MENU
    </div>


    <a
        href="dashboard.php"
        class="c-nav-item"
    >
        🏠 Dashboard
    </a>


    <a
        href="alerts.php"
        class="c-nav-item"
    >
        ⚠️ Climate Alerts
    </a>


    <a
        href="report.php"
        class="c-nav-item active"
    >
        📢 Report Issue
    </a>


    <a
        href="safety.php"
        class="c-nav-item"
    >
        🛡️ Safety & Emergency
    </a>


    <a
        href="profile.php"
        class="c-nav-item"
    >
        👤 My Profile
    </a>


    <div class="citizen-nav-bottom">

        <a href="logout.php">
            🚪 Logout
        </a>

    </div>

</aside>


<!-- MAIN -->

<main class="citizen-main">


    <!-- TOPBAR -->

    <header class="citizen-topbar">

        <div>

            <h1>
                Report Climate Issue
            </h1>

            <p>
                Help Pune Government understand local climate problems
            </p>

        </div>


        <div class="citizen-profile">

            <strong>
                <?php echo htmlspecialchars($citizen_name); ?>
            </strong>

            <small>
                📍 <?php echo htmlspecialchars($citizen_area); ?>
            </small>

        </div>

    </header>


    <!-- CONTENT -->

    <div class="citizen-content">


        <section class="citizen-card report-form">

            <h2>
                📢 Submit a Report
            </h2>

            <p>
                Report flooding, waterlogging, heat, damaged roads,
                drainage problems or other climate-related issues.
            </p>


            <?php if ($message !== ""): ?>

                <div class="message <?php echo $message_type; ?>">

                    <?php
                    echo htmlspecialchars($message);
                    ?>

                </div>

            <?php endif; ?>


            <form method="POST">


                <label>
                    Your Area
                </label>

                <input
                    type="text"
                    name="area"
                    value="<?php echo htmlspecialchars($citizen_area); ?>"
                    required
                >


                <label>
                    Report Type
                </label>

                <select
                    name="report_type"
                    required
                >

                    <option value="">
                        Select Issue
                    </option>

                    <option value="Flooding">
                        🌊 Flooding
                    </option>

                    <option value="Waterlogging">
                        💧 Waterlogging
                    </option>

                    <option value="Heavy Rain">
                        🌧️ Heavy Rain
                    </option>

                    <option value="Heat">
                        ☀️ Extreme Heat
                    </option>

                    <option value="Drainage">
                        🚰 Drainage Problem
                    </option>

                    <option value="Road Damage">
                        🛣️ Road Damage
                    </option>

                    <option value="Other">
                        ⚠️ Other Climate Issue
                    </option>

                </select>


                <label>
                    Describe the Issue
                </label>

                <textarea
                    name="description"
                    placeholder="Describe what is happening in your area..."
                    required
                ></textarea>


                <button type="submit">
                    Submit Report →
                </button>

            </form>

        </section>


        <!-- INFORMATION CARD -->

        <section class="citizen-card">

            <h2>
                🔄 What happens after reporting?
            </h2>

            <p>
                Your report is sent directly to the ClimateOS
                Government monitoring system.
            </p>


            <div
                style="
                    display:grid;
                    grid-template-columns:repeat(3,1fr);
                    gap:15px;
                    margin-top:20px;
                "
            >

                <div class="c-stat">

                    <span>
                        STEP 01
                    </span>

                    <h3>
                        📢
                    </h3>

                    <p>
                        Citizen submits issue
                    </p>

                </div>


                <div class="c-stat">

                    <span>
                        STEP 02
                    </span>

                    <h3>
                        🏛️
                    </h3>

                    <p>
                        Government reviews report
                    </p>

                </div>


                <div class="c-stat">

                    <span>
                        STEP 03
                    </span>

                    <h3>
                        ✅
                    </h3>

                    <p>
                        Issue is resolved
                    </p>

                </div>

            </div>

        </section>


    </div>


</main>

</body>

</html>