<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

$government_id = $_SESSION["government_id"] ?? "";
$full_name     = $_SESSION["full_name"] ?? "Government User";
$department    = $_SESSION["department"] ?? "Pune Government";
$role          = $_SESSION["role"] ?? "Administrator";

include "../config/db.php";


/* =====================================================
   GET PUNE AREAS
===================================================== */

$areas = [];

$area_query = mysqli_query(
    $conn,
    "SELECT * FROM pune_areas ORDER BY risk_score DESC"
);

if ($area_query) {

    while ($row = mysqli_fetch_assoc($area_query)) {
        $areas[] = $row;
    }

}


/* =====================================================
   GET ACTIVE ALERTS
===================================================== */

$alerts = [];

$alert_query = mysqli_query(
    $conn,
    "SELECT * FROM alerts
     WHERE status='Active'
     ORDER BY created_at DESC
     LIMIT 5"
);

if ($alert_query) {

    while ($row = mysqli_fetch_assoc($alert_query)) {
        $alerts[] = $row;
    }

}


/* =====================================================
   TOTAL ALERT COUNT
===================================================== */

$active_alert_count = count($alerts);


/* =====================================================
   RISK FUNCTION
===================================================== */

function getRiskClass($score)
{
    $score = (int)$score;

    if ($score >= 75) {
        return "high";
    }

    if ($score >= 50) {
        return "medium";
    }

    return "safe";
}


function getRiskText($score)
{
    $score = (int)$score;

    if ($score >= 75) {
        return "High Risk";
    }

    if ($score >= 50) {
        return "Moderate Risk";
    }

    return "Low Risk";
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
Government Dashboard | ClimateOS Pune
</title>

<link rel="stylesheet"
      href="../css/dashboard.css">

<style>

/* =====================================================
   CLICKABLE AREA
===================================================== */

.area-link {

    display: block;

    text-decoration: none;

    color: inherit;

}

.area-link:hover .area {

    background: #102833;

    border-radius: 8px;

}


/* =====================================================
   CLICKABLE ALERT
===================================================== */

.alert-link {

    display: block;

    text-decoration: none;

    color: inherit;

}

.alert-link:hover .alert {

    background: #102833;

}


/* =====================================================
   QUICK ACTION LINK
===================================================== */

.quick-link {

    display: flex;

    align-items: center;

    text-decoration: none;

}


/* =====================================================
   VIEW BUTTON
===================================================== */

.view-map-link {

    color: #2ed8d1;

    text-decoration: none;

    font-size: 10px;

}


/* =====================================================
   EMPTY
===================================================== */

.empty-message {

    padding: 30px;

    text-align: center;

    color: #607987;

    font-size: 12px;

}


/* =====================================================
   ALERT SEVERITY
===================================================== */

.alert-high {

    color: #ff6676;

}

.alert-moderate {

    color: #ffbd57;

}

.alert-low {

    color: #40d9aa;

}


/* =====================================================
   NOTIFICATION BUTTON
===================================================== */

.notification-link {

    position: relative;

    text-decoration: none;

    color: white;

}


/* =====================================================
   MOBILE
===================================================== */

@media(max-width:750px) {

    .area-link,
    .alert-link {

        display: block;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar">


    <!-- LOGO -->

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


    <!-- MAIN MENU -->

    <div class="nav-title">
        MAIN MENU
    </div>


    <!-- DASHBOARD -->

    <a href="dashboard.php"
       class="nav-item active">

        <span>▣</span>

        Dashboard

    </a>


    <!-- RISK MAP -->

    <a href="risk-map.php"
       class="nav-item">

        <span>🗺️</span>

        Risk Map

    </a>


    <!-- ALERTS -->

    <a href="alerts.php"
       class="nav-item">

        <span>⚠️</span>

        Alerts

        <?php if ($active_alert_count > 0): ?>

            <b class="badge">
                <?php echo $active_alert_count; ?>
            </b>

        <?php endif; ?>

    </a>


    <!-- INCIDENTS -->

    <a href="incidents.php"
       class="nav-item">

        <span>🚨</span>

        Incidents

    </a>


    <!-- CITIZENS -->

    <a href="citizen-reports.php"
       class="nav-item">

        <span>👥</span>

        Citizens

    </a>


    <!-- PUNE AREAS -->

    <a href="manage-areas.php"
       class="nav-item">

        <span>🏙️</span>

        Pune Areas

    </a>


    <!-- MANAGEMENT -->

    <div class="nav-title second">
        MANAGEMENT
    </div>


    <!-- REPORTS -->

    <a href="reports.php"
       class="nav-item">

        <span>📊</span>

        Reports

    </a>


    <!-- SETTINGS -->

    <a href="settings.php"
       class="nav-item">

        <span>⚙️</span>

        Settings

    </a>


    <!-- SIDEBAR BOTTOM -->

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



<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<!-- =====================================================
     TOPBAR
===================================================== -->

<header class="topbar">


    <div>

        <div class="breadcrumb">

            Pune / Government / Dashboard

        </div>


        <h1>

            Good Evening,
            <?php echo htmlspecialchars($full_name); ?>
            👋

        </h1>


        <p>

            Here's the current climate risk overview for Pune.

        </p>

    </div>



    <div class="top-actions">


        <div class="live">

            <span></span>

            LIVE

        </div>


        <!-- NOTIFICATION -->

        <a href="alerts.php"
           class="notification-link">

            <button class="notification"
                    type="button">

                🔔

                <?php if ($active_alert_count > 0): ?>

                    <i>
                        <?php echo $active_alert_count; ?>
                    </i>

                <?php endif; ?>

            </button>

        </a>



        <!-- PROFILE -->

        <div class="profile">


            <div class="avatar">

                <?php

                echo strtoupper(
                    substr($full_name, 0, 1)
                );

                ?>

            </div>


            <div>

                <strong>

                    <?php

                    echo htmlspecialchars(
                        $full_name
                    );

                    ?>

                </strong>


                <small>

                    <?php

                    echo htmlspecialchars(
                        $role
                    );

                    ?>

                </small>

            </div>


        </div>


    </div>

</header>



<!-- =====================================================
     LOCATION BAR
===================================================== -->

<section class="location-bar">


    <div>

        <span class="pin">
            📍
        </span>


        <strong>
            Pune, Maharashtra
        </strong>


        <span class="separator">
            |
        </span>


        <span>
            Maharashtra State
        </span>

    </div>


    <div class="date">

        🕐

        <span id="dateTime"></span>

    </div>


</section>



<!-- =====================================================
     CITY RISK OVERVIEW
===================================================== -->

<section class="section-header">


    <div>

        <h2>
            City Risk Overview
        </h2>

        <p>
            Current environmental and climate conditions
        </p>

    </div>


    <button
        class="refresh-btn"
        onclick="refreshData()">

        ↻ Refresh Data

    </button>


</section>



<!-- =====================================================
     STAT CARDS
===================================================== -->

<section class="cards">


    <!-- OVERALL RISK -->

    <div class="stat-card risk">

        <div class="stat-top">

            <div class="stat-icon">
                ⚠️
            </div>

            <span class="trend danger">
                HIGH
            </span>

        </div>


        <p>
            Overall Risk
        </p>


        <h3>
            72
            <small>/100</small>
        </h3>


        <div class="progress">

            <div style="width:72%"></div>

        </div>


        <small class="description">
            Pune city current risk level
        </small>

    </div>



    <!-- FLOOD -->

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon blue">
                🌧️
            </div>

            <span class="trend warning">
                MODERATE
            </span>

        </div>


        <p>
            Flood Risk
        </p>


        <h3>
            61
            <small>/100</small>
        </h3>


        <div class="progress">

            <div style="width:61%"></div>

        </div>


        <small class="description">
            Waterlogging probability
        </small>

    </div>



    <!-- HEAT -->

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon orange">
                🌡️
            </div>

            <span class="trend warning">
                MODERATE
            </span>

        </div>


        <p>
            Heat Risk
        </p>


        <h3>
            48
            <small>/100</small>
        </h3>


        <div class="progress">

            <div style="width:48%"></div>

        </div>


        <small class="description">
            Temperature stress level
        </small>

    </div>



    <!-- POPULATION -->

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon green">
                👥
            </div>

            <span class="trend safe">
                SAFE
            </span>

        </div>


        <p>
            Population Monitored
        </p>


        <h3>
            3.2M
        </h3>


        <div class="progress">

            <div style="width:82%"></div>

        </div>


        <small class="description">
            Citizens covered by system
        </small>

    </div>


</section>



<!-- =====================================================
     DASHBOARD GRID
===================================================== -->

<section class="dashboard-grid">


<!-- =====================================================
     PUNE RISK AREAS
===================================================== -->

<div class="panel">


    <div class="panel-header">


        <div>

            <h2>
                Pune Risk Areas
            </h2>

            <p>
                Current risk levels by area
            </p>

        </div>


        <a href="risk-map.php"
           class="view-map-link">

            View Map →

        </a>


    </div>



    <div class="area-list">


        <?php if (count($areas) > 0): ?>


            <?php foreach ($areas as $area): ?>


                <?php

                $score =
                    (int)$area["risk_score"];

                $riskClass =
                    getRiskClass($score);

                ?>


                <!-- AREA CLICK -->

                <a
                    href="area-details.php?id=<?php echo (int)$area["id"]; ?>"
                    class="area-link"
                >


                    <div class="area">


                        <div class="area-info">


                            <span
                                class="area-icon <?php

                                echo $riskClass === "high"
                                    ? "red"
                                    : (
                                        $riskClass === "medium"
                                        ? "orange"
                                        : "green"
                                    );

                                ?>"
                            >

                                <?php

                                if ($riskClass === "high") {
                                    echo "⚠️";
                                } elseif ($riskClass === "medium") {
                                    echo "⚠️";
                                } else {
                                    echo "✓";
                                }

                                ?>

                            </span>


                            <div>


                                <strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $area["area_name"]
                                    );

                                    ?>

                                </strong>


                                <small>

                                    <?php

                                    echo htmlspecialchars(
                                        $area["risk_type"]
                                    );

                                    ?>

                                </small>


                            </div>


                        </div>


                        <div
                            class="area-score <?php

                            echo $riskClass;

                            ?>"
                        >

                            <?php echo $score; ?>

                        </div>


                    </div>


                </a>


            <?php endforeach; ?>


        <?php else: ?>


            <div class="empty-message">

                No Pune areas available.

                <br><br>

                <a
                    href="manage-areas.php"
                    style="color:#35d9d1;"
                >

                    Manage Pune Areas →

                </a>

            </div>


        <?php endif; ?>


    </div>


</div>



<!-- =====================================================
     ACTIVE ALERTS
===================================================== -->

<div class="panel">


    <div class="panel-header">


        <div>

            <h2>
                Active Alerts
            </h2>

            <p>
                Latest climate incidents
            </p>

        </div>


        <a
            href="alerts.php"
            class="alert-count"
            style="text-decoration:none;"
        >

            <?php echo $active_alert_count; ?>

            Active

        </a>


    </div>



    <div class="alerts">


        <?php if (count($alerts) > 0): ?>


            <?php foreach ($alerts as $alert): ?>


                <?php

                $severity =
                    strtolower(
                        $alert["severity"]
                    );

                ?>


                <!-- ALERT CLICK -->

                <a
                    href="alert-details.php?id=<?php echo (int)$alert["id"]; ?>"
                    class="alert-link"
                >


                    <div class="alert

                        <?php

                        if ($severity === "high") {
                            echo "critical";
                        }
                        elseif ($severity === "moderate") {
                            echo "warning-alert";
                        }
                        else {
                            echo "info";
                        }

                        ?>
                    ">


                        <div class="alert-icon">

                            <?php

                            if ($severity === "high") {
                                echo "!";
                            }
                            elseif ($severity === "moderate") {
                                echo "!";
                            }
                            else {
                                echo "i";
                            }

                            ?>

                        </div>


                        <div>


                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $alert["title"]
                                );

                                ?>

                            </strong>


                            <p>

                                📍

                                <?php

                                echo htmlspecialchars(
                                    $alert["area"]
                                );

                                ?>

                            </p>


                            <small>

                                <?php

                                echo date(
                                    "d M Y, h:i A",
                                    strtotime(
                                        $alert["created_at"]
                                    )
                                );

                                ?>

                            </small>


                        </div>


                    </div>


                </a>


            <?php endforeach; ?>


        <?php else: ?>


            <div class="empty-message">

                No active alerts.

                <br><br>

                <a
                    href="alerts.php"
                    style="color:#35d9d1;"
                >

                    Create New Alert →

                </a>

            </div>


        <?php endif; ?>


    </div>


</div>


</section>



<!-- =====================================================
     QUICK ACTIONS
===================================================== -->

<section class="bottom-grid">


<div class="quick-panel">


    <h2>
        Quick Actions
    </h2>


    <div class="quick-actions">


        <!-- CREATE ALERT -->

        <a
            href="alerts.php"
            class="quick-link quick-actions-button"
        >

            <span>
                🚨
            </span>

            Create Alert

        </a>


        <!-- RISK MAP -->

        <a
            href="risk-map.php"
            class="quick-link quick-actions-button"
        >

            <span>
                🗺️
            </span>

            Open Risk Map

        </a>


        <!-- CITIZEN REPORTS -->

        <a
            href="citizen-reports.php"
            class="quick-link quick-actions-button"
        >

            <span>
                📢
            </span>

            Citizen Reports

        </a>


        <!-- REPORTS -->

        <a
            href="reports.php"
            class="quick-link quick-actions-button"
        >

            <span>
                📊
            </span>

            Generate Report

        </a>


    </div>


</div>



<!-- =====================================================
     SYSTEM STATUS
===================================================== -->

<div class="system-panel">


    <h2>
        System Status
    </h2>


    <div class="system-row">

        <span>
            Database
        </span>

        <strong class="online">
            ● Online
        </strong>

    </div>


    <div class="system-row">

        <span>
            Citizen Portal
        </span>

        <strong class="online">
            ● Online
        </strong>

    </div>


    <div class="system-row">

        <span>
            Emergency Services
        </span>

        <strong class="online">
            ● Connected
        </strong>

    </div>


</div>


</section>



<!-- =====================================================
     FOOTER
===================================================== -->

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



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>


/* =====================================================
   DATE & TIME
===================================================== */

function updateDateTime() {

    const now = new Date();

    const options = {

        weekday: "short",

        day: "2-digit",

        month: "short",

        year: "numeric",

        hour: "2-digit",

        minute: "2-digit",

        second: "2-digit"

    };


    const element =
        document.getElementById("dateTime");


    if (element) {

        element.textContent =
            now.toLocaleString(
                "en-IN",
                options
            );

    }

}


updateDateTime();

setInterval(
    updateDateTime,
    1000
);



/* =====================================================
   REFRESH BUTTON
===================================================== */

function refreshData() {

    const button =
        document.querySelector(
            ".refresh-btn"
        );


    if (!button) {
        return;
    }


    button.innerHTML =
        "↻ Updating...";


    button.disabled = true;


    setTimeout(function() {

        button.innerHTML =
            "✓ Updated";


        setTimeout(function() {

            button.innerHTML =
                "↻ Refresh Data";

            button.disabled =
                false;

        }, 1500);


    }, 1000);

}


</script>


</body>

</html>