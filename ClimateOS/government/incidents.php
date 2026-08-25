<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$incidents = [];

/*
|--------------------------------------------------------------------------
| Check if incidents table exists
|--------------------------------------------------------------------------
*/

$table_check = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'incidents'"
);

if ($table_check && mysqli_num_rows($table_check) > 0) {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM incidents ORDER BY id DESC"
    );

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {
            $incidents[] = $row;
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

<title>Incidents | ClimateOS</title>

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

.incident-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.incident-card {
    background: #0c1b25;
    border: 1px solid #1b303b;
    border-radius: 13px;
    padding: 20px;
    transition: .2s;
}

.incident-card:hover {
    transform: translateY(-3px);
    border-color: #2b5665;
}

.incident-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #351c22;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    font-size: 20px;
}

.incident-card h2 {
    font-size: 15px;
    margin-bottom: 10px;
}

.incident-card p {
    color: #718996;
    font-size: 11px;
    line-height: 1.6;
}

.incident-meta {
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid #182e38;
    color: #617a88;
    font-size: 10px;
}

.status {
    display: inline-block;
    margin-top: 12px;
    padding: 5px 9px;
    border-radius: 15px;
    font-size: 9px;
}

.status.active {
    background: #3a1820;
    color: #ff6676;
}

.status.resolved {
    background: #10382e;
    color: #40d9aa;
}

.empty {
    background: #0c1b25;
    border: 1px solid #1b303b;
    border-radius: 13px;
    padding: 50px;
    text-align: center;
    color: #607987;
}

@media(max-width:900px) {

    .incident-grid {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width:600px) {

    .page {
        padding: 20px;
    }

    .incident-grid {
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
       class="nav-item active">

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
       class="nav-item">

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
            Pune / Government / Incidents
        </div>

        <h1>
            🚨 Climate Incidents
        </h1>

        <p>
            Monitor reported climate and environmental incidents.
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
            Incident Monitoring
        </h1>

        <p>
            Current and previously recorded incidents
        </p>

    </div>


    <a href="dashboard.php"
       class="back-btn">

        ← Dashboard

    </a>

</div>


<?php if (count($incidents) > 0): ?>


<div class="incident-grid">


<?php foreach ($incidents as $incident): ?>


<div class="incident-card">


    <div class="incident-icon">
        🚨
    </div>


    <h2>

        <?php

        echo htmlspecialchars(
            $incident["title"]
            ?? $incident["incident_type"]
            ?? "Climate Incident"
        );

        ?>

    </h2>


    <p>

        <?php

        echo htmlspecialchars(
            $incident["description"]
            ?? "No description available."
        );

        ?>

    </p>


    <div class="incident-meta">

        📍

        <?php

        echo htmlspecialchars(
            $incident["area"]
            ?? "Pune"
        );

        ?>

        <br><br>

        📅

        <?php

        if (isset($incident["created_at"])) {

            echo date(
                "d M Y, h:i A",
                strtotime($incident["created_at"])
            );

        } else {

            echo "Date unavailable";

        }

        ?>

    </div>


    <?php

    $status =
        strtolower(
            $incident["status"]
            ?? "Active"
        );

    ?>


    <span class="status <?php echo $status === "resolved" ? "resolved" : "active"; ?>">

        <?php

        echo htmlspecialchars(
            $incident["status"]
            ?? "Active"
        );

        ?>

    </span>


</div>


<?php endforeach; ?>


</div>


<?php else: ?>


<div class="empty">

    <div style="font-size:40px;">
        🚨
    </div>

    <br>

    <strong>
        No incidents recorded
    </strong>

    <p style="margin-top:10px;">
        Climate incidents will appear here when available.
    </p>

</div>


<?php endif; ?>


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