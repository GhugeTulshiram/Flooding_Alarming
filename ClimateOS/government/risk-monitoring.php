<?php

session_start();

if (
    !isset($_SESSION["government_logged_in"]) ||
    $_SESSION["government_logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

$full_name = $_SESSION["full_name"] ?? "Administrator";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Risk Monitoring | ClimateOS Pune
    </title>

    <link rel="stylesheet"
          href="../css/government.css">

    <link rel="stylesheet"
          href="../css/risk-monitoring.css">

</head>

<body>


<aside class="sidebar">

    <div class="sidebar-brand">

        <div class="brand-logo">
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


    <nav class="sidebar-nav">

        <p class="nav-title">
            COMMAND CENTER
        </p>


        <a href="dashboard.php"
           class="nav-item">

            <span>▦</span>

            Dashboard

        </a>


        <a href="risk-monitoring.php"
           class="nav-item active">

            <span>◉</span>

            Risk Monitoring

        </a>


        <a href="simulation.php"
           class="nav-item">

            <span>◇</span>

            Scenario Simulation

        </a>


        <p class="nav-title">
            RESPONSE
        </p>


        <a href="incidents.php"
           class="nav-item">

            <span>⚠</span>

            Incidents

        </a>


        <a href="emergency.php"
           class="nav-item">

            <span>🚨</span>

            Emergency Response

        </a>


        <p class="nav-title">
            SYSTEM
        </p>


        <a href="#"
           class="nav-item">

            <span>⚙</span>

            Settings

        </a>


        <a href="logout.php"
           class="nav-item logout">

            <span>↪</span>

            Logout

        </a>

    </nav>


    <div class="sidebar-bottom">

        <div class="secure-status">

            <span></span>

            Secure Government Network

        </div>

        <small>
            ClimateOS v1.0
        </small>

    </div>

</aside>



<main class="main">


<header class="dashboard-topbar">

    <div>

        <div class="breadcrumb">
            ClimateOS / Risk Monitoring
        </div>

        <h1>
            Pune Risk Monitoring
        </h1>

    </div>


    <div class="top-actions">

        <div class="administrator">

            <div class="admin-avatar">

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
                    Pune Government
                </small>

            </div>

        </div>

    </div>

</header>



<section class="risk-heading">

    <div>

        <span class="welcome-location">
            📍 PUNE CITY
        </span>

        <h2>
            Environmental Risk Intelligence
        </h2>

        <p>
            Monitor climate-related risks across
            Pune's major zones.
        </p>

    </div>


    <div class="monitor-status">

        <span></span>

        MONITORING ACTIVE

    </div>

</section>



<!-- OVERVIEW -->

<section class="risk-overview">


<div class="overview-card">

    <span>
        CITY RISK SCORE
    </span>

    <strong>
        72
    </strong>

    <small>
        / 100
    </small>

    <div class="overview-bar">

        <div style="width:72%">
        </div>

    </div>

    <b class="high-text">
        HIGH RISK
    </b>

</div>



<div class="overview-card">

    <span>
        FLOOD RISK
    </span>

    <strong>
        68
    </strong>

    <small>
        / 100
    </small>

    <div class="overview-bar orange-bar">

        <div style="width:68%">
        </div>

    </div>

    <b class="orange-text">
        ELEVATED
    </b>

</div>



<div class="overview-card">

    <span>
        HEAT RISK
    </span>

    <strong>
        61
    </strong>

    <small>
        / 100
    </small>

    <div class="overview-bar yellow-bar">

        <div style="width:61%">
        </div>

    </div>

    <b class="yellow-text">
        MODERATE
    </b>

</div>



<div class="overview-card">

    <span>
        AIR QUALITY
    </span>

    <strong>
        54
    </strong>

    <small>
        AQI
    </small>

    <div class="overview-bar green-bar">

        <div style="width:54%">
        </div>

    </div>

    <b class="green-text">
        MODERATE
    </b>

</div>

</section>



<!-- ZONE CARDS -->

<div class="section-title">

    <div>

        <span>
            ZONE INTELLIGENCE
        </span>

        <h3>
            Pune Area Risk Analysis
        </h3>

    </div>


    <select id="riskFilter">

        <option value="all">
            All Zones
        </option>

        <option value="high">
            High Risk
        </option>

        <option value="medium">
            Medium Risk
        </option>

        <option value="low">
            Low Risk
        </option>

    </select>

</div>



<section class="risk-zone-grid">


<!-- SHIVAJINAGAR -->

<div class="risk-zone-card"
     data-risk="high">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot high-dot">
            </span>

            <h3>
                Shivajinagar
            </h3>

            <small>
                Central Pune
            </small>

        </div>

        <b class="badge-high">
            HIGH
        </b>

    </div>


    <div class="zone-score">

        <strong>
            82
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                88%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:88%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                81%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:81%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                64%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:64%">
            </div>

        </div>

    </div>

</div>



<!-- KHARADI -->

<div class="risk-zone-card"
     data-risk="high">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot high-dot">
            </span>

            <h3>
                Kharadi
            </h3>

            <small>
                East Pune
            </small>

        </div>

        <b class="badge-high">
            HIGH
        </b>

    </div>


    <div class="zone-score">

        <strong>
            78
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                79%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:79%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                86%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:86%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                72%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:72%">
            </div>

        </div>

    </div>

</div>



<!-- HADAPSAR -->

<div class="risk-zone-card"
     data-risk="medium">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot medium-dot">
            </span>

            <h3>
                Hadapsar
            </h3>

            <small>
                South-East Pune
            </small>

        </div>

        <b class="badge-medium">
            MEDIUM
        </b>

    </div>


    <div class="zone-score">

        <strong>
            63
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                61%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:61%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                66%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:66%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                59%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:59%">
            </div>

        </div>

    </div>

</div>



<!-- KOTHRUD -->

<div class="risk-zone-card"
     data-risk="medium">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot medium-dot">
            </span>

            <h3>
                Kothrud
            </h3>

            <small>
                West Pune
            </small>

        </div>

        <b class="badge-medium">
            MEDIUM
        </b>

    </div>


    <div class="zone-score">

        <strong>
            57
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                54%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:54%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                51%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:51%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                63%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:63%">
            </div>

        </div>

    </div>

</div>



<!-- BANER -->

<div class="risk-zone-card"
     data-risk="low">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot low-dot">
            </span>

            <h3>
                Baner
            </h3>

            <small>
                North-West Pune
            </small>

        </div>

        <b class="badge-low">
            LOW
        </b>

    </div>


    <div class="zone-score">

        <strong>
            36
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                31%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:31%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                29%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:29%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                47%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:47%">
            </div>

        </div>

    </div>

</div>



<!-- AUNDH -->

<div class="risk-zone-card"
     data-risk="low">

    <div class="zone-card-top">

        <div>

            <span class="zone-dot low-dot">
            </span>

            <h3>
                Aundh
            </h3>

            <small>
                West Pune
            </small>

        </div>

        <b class="badge-low">
            LOW
        </b>

    </div>


    <div class="zone-score">

        <strong>
            32
        </strong>

        <span>
            /100 Risk Score
        </span>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌧 Rainfall
            </span>

            <b>
                28%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:28%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌊 Flood
            </span>

            <b>
                24%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:24%">
            </div>

        </div>

    </div>


    <div class="risk-metric">

        <div>

            <span>
                🌡 Heat
            </span>

            <b>
                42%
            </b>

        </div>

        <div class="metric-bar">

            <div style="width:42%">
            </div>

        </div>

    </div>

</div>



</section>


</main>


<script src="../js/risk-monitoring.js"></script>

</body>

</html>