<?php

if (!isset($_GET["from_welcome"])) {

    header("Location: welcome.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ClimateOS | Pune Climate Command Center</title>

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>

<!-- ================= BACKGROUND ================= -->

<div class="background">

    <div class="glow glow-one"></div>
    <div class="glow glow-two"></div>
    <div class="glow glow-three"></div>

    <div class="city-grid"></div>

</div>


<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="brand">

        <div class="brand-logo">
            🌍
        </div>

        <div class="brand-text">

            <h2>
                Climate<span>OS</span>
            </h2>

            <small>
                PUNE CLIMATE COMMAND CENTER
            </small>

        </div>

    </div>


    <div class="system-status">

        <span class="live-dot"></span>

        SYSTEM OPERATIONAL

    </div>

</header>



<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-content">


        <!-- LOCATION -->

        <div class="location-badge">

            <span class="location-icon">
                📍
            </span>

            PUNE, MAHARASHTRA

            <span class="live-text">
                • LIVE
            </span>

        </div>



        <!-- MAIN TITLE -->

        <h1>

            Making Pune

            <span>
                Climate Ready.
            </span>

        </h1>



        <p class="hero-description">

            A centralized climate risk monitoring and
            emergency management platform designed for
            the people and administration of Pune.

        </p>



        <!-- ================= PORTALS ================= -->

        <div class="portal-section">


            <!-- GOVERNMENT -->

            <a href="government/login.php"
               class="portal-card government">

                <div class="portal-header">

                    <div class="portal-icon">
                        🏛️
                    </div>

                    <div class="portal-arrow">
                        ↗
                    </div>

                </div>


                <div class="portal-body">

                    <span class="portal-label">
                        AUTHORIZED ACCESS
                    </span>

                    <h2>
                        Government Portal
                    </h2>

                    <p>

                        Monitor Pune's climate risks,
                        manage incidents and coordinate
                        emergency response.

                    </p>

                </div>


                <div class="portal-footer">

                    <span>
                        Pune Command Center
                    </span>

                    <strong>
                        →
                    </strong>

                </div>

            </a>



            <!-- CITIZEN -->

            <a href="citizen/login.php"
               class="portal-card citizen">

                <div class="portal-header">

                    <div class="portal-icon">
                        👥
                    </div>

                    <div class="portal-arrow">
                        ↗
                    </div>

                </div>


                <div class="portal-body">

                    <span class="portal-label">
                        COMMUNITY ACCESS
                    </span>

                    <h2>
                        Citizen Portal
                    </h2>

                    <p>

                        Check your area's risk,
                        receive safety alerts and
                        report climate incidents.

                    </p>

                </div>


                <div class="portal-footer">

                    <span>
                        Pune Community
                    </span>

                    <strong>
                        →
                    </strong>

                </div>

            </a>

        </div>



        <!-- ================= FEATURES ================= -->

        <div class="features">

            <div class="feature-item">

                <span>◉</span>

                Climate Monitoring

            </div>


            <div class="feature-item">

                <span>◆</span>

                Emergency Response

            </div>


            <div class="feature-item">

                <span>●</span>

                Citizen Safety

            </div>


            <div class="feature-item">

                <span>◈</span>

                Pune City Focus

            </div>

        </div>


    </div>

</section>



<!-- ================= PUNE INFO ================= -->

<section class="pune-info">

    <div class="info-card">

        <span class="info-icon">
            🌧️
        </span>

        <div>

            <strong>
                Flood Monitoring
            </strong>

            <small>
                River & rainfall monitoring
            </small>

        </div>

    </div>


    <div class="info-card">

        <span class="info-icon">
            🌡️
        </span>

        <div>

            <strong>
                Heat Risk
            </strong>

            <small>
                Urban heat monitoring
            </small>

        </div>

    </div>


    <div class="info-card">

        <span class="info-icon">
            🚨
        </span>

        <div>

            <strong>
                Emergency Alerts
            </strong>

            <small>
                Citizen safety notifications
            </small>

        </div>

    </div>


    <div class="info-card">

        <span class="info-icon">
            🏙️
        </span>

        <div>

            <strong>
                Pune City
            </strong>

            <small>
                Smart climate management
            </small>

        </div>

    </div>

</section>



<!-- ================= FOOTER ================= -->

<footer>

    <div>
        © 2026 ClimateOS
    </div>

    <div>
        Pune Climate Risk Monitoring & Emergency Management System
    </div>

</footer>



<script src="js/main.js"></script>

</body>

</html>