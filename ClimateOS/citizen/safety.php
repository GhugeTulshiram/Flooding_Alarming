<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

$citizen_name = $_SESSION["citizen_name"] ?? "Citizen";
$citizen_area = $_SESSION["citizen_area"] ?? "Pune";

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Safety & Emergency | ClimateOS
    </title>

    <link
        rel="stylesheet"
        href="../css/citizen.css"
    >

    <style>

        /* =====================================================
           EMERGENCY GRID
        ===================================================== */

        .emergency-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }


        /* =====================================================
           EMERGENCY CARD
        ===================================================== */

        .emergency-card {
            background: #ffffff !important;
            border: 1px solid #dbe3ea;
            border-radius: 16px;
            padding: 24px;
            transition: 0.2s;
            color: #111827 !important;
        }

        .emergency-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }


        /* =====================================================
           CARD TEXT FIX
        ===================================================== */

        .emergency-card h3 {
            color: #111827 !important;
            margin-bottom: 8px;
        }

        .emergency-card p {
            color: #4b5563 !important;
            line-height: 1.5;
        }

        .emergency-card .emergency-number {
            color: #111827 !important;
            font-size: 25px;
            font-weight: bold;
            margin: 12px 0;
        }


        /* =====================================================
           ICON
        ===================================================== */

        .emergency-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }


        /* =====================================================
           CALL BUTTON
        ===================================================== */

        .call-button {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            background: #111827 !important;
            color: #ffffff !important;
        }

        .call-button:hover {
            opacity: 0.9;
        }


        /* =====================================================
           LOCATION
        ===================================================== */

        .location-box {
            margin-top: 20px;
            padding: 20px;
            background: #eff6ff !important;
            border-radius: 12px;
            color: #1f2937 !important;
        }

        .location-box strong {
            color: #111827 !important;
            font-size: 18px;
        }

        .location-box p {
            color: #4b5563 !important;
            margin-top: 8px;
        }


        /* =====================================================
           SAFETY TIPS
        ===================================================== */

        .safety-tips {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .tip {
            padding: 18px;
            background: #f8fafc !important;
            border-radius: 12px;
            color: #1f2937 !important;
            border: 1px solid #e5e7eb;
        }

        .tip h3 {
            color: #111827 !important;
            margin-bottom: 8px;
        }

        .tip p {
            color: #4b5563 !important;
            line-height: 1.6;
        }


        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 700px) {

            .emergency-grid,
            .safety-tips {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="citizen-nav">


    <!-- LOGO -->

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


    <!-- MENU -->

    <div class="c-nav-title">
        CITIZEN MENU
    </div>


    <!-- DASHBOARD -->

    <a
        href="dashboard.php"
        class="c-nav-item"
    >
        🏠 Dashboard
    </a>


    <!-- ALERTS -->

    <a
        href="alerts.php"
        class="c-nav-item"
    >
        ⚠️ Climate Alerts
    </a>


    <!-- REPORT -->

    <a
        href="report.php"
        class="c-nav-item"
    >
        📢 Report Issue
    </a>


    <!-- MY REPORTS -->

    <a
        href="my_reports.php"
        class="c-nav-item"
    >
        📋 My Reports
    </a>


    <!-- SAFETY -->

    <a
        href="safety.php"
        class="c-nav-item active"
    >
        🛡️ Safety & Emergency
    </a>


    <!-- PROFILE -->

    <a
        href="profile.php"
        class="c-nav-item"
    >
        👤 My Profile
    </a>


    <!-- LOGOUT -->

    <div class="citizen-nav-bottom">

        <a href="logout.php">
            🚪 Logout
        </a>

    </div>


</aside>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="citizen-main">


    <!-- TOPBAR -->

    <header class="citizen-topbar">

        <div>

            <h1>
                Safety & Emergency
            </h1>

            <p>
                Emergency contacts and climate safety information
            </p>

        </div>


        <div class="citizen-profile">

            <strong>

                <?php
                echo htmlspecialchars($citizen_name);
                ?>

            </strong>

            <small>

                📍

                <?php
                echo htmlspecialchars($citizen_area);
                ?>

            </small>

        </div>

    </header>



    <!-- CONTENT -->

    <div class="citizen-content">


        <!-- =================================================
             EMERGENCY CONTACTS
        ================================================= -->

        <section class="citizen-card">


            <h2>
                🚨 Emergency Contacts
            </h2>


            <p>
                Use these numbers during an emergency.
            </p>


            <div class="emergency-grid">


                <!-- NATIONAL EMERGENCY -->

                <div class="emergency-card">

                    <div class="emergency-icon">
                        🚨
                    </div>

                    <h3>
                        National Emergency
                    </h3>

                    <p>
                        Police, Fire and Medical Emergency
                    </p>

                    <div class="emergency-number">
                        112
                    </div>

                    <a
                        href="tel:112"
                        class="call-button"
                    >
                        📞 Call 112
                    </a>

                </div>



                <!-- POLICE -->

                <div class="emergency-card">

                    <div class="emergency-icon">
                        👮
                    </div>

                    <h3>
                        Police
                    </h3>

                    <p>
                        For immediate police assistance
                    </p>

                    <div class="emergency-number">
                        100
                    </div>

                    <a
                        href="tel:100"
                        class="call-button"
                    >
                        📞 Call Police
                    </a>

                </div>



                <!-- FIRE -->

                <div class="emergency-card">

                    <div class="emergency-icon">
                        🚒
                    </div>

                    <h3>
                        Fire & Rescue
                    </h3>

                    <p>
                        Fire and rescue emergency services
                    </p>

                    <div class="emergency-number">
                        101
                    </div>

                    <a
                        href="tel:101"
                        class="call-button"
                    >
                        📞 Call Fire Service
                    </a>

                </div>



                <!-- AMBULANCE -->

                <div class="emergency-card">

                    <div class="emergency-icon">
                        🚑
                    </div>

                    <h3>
                        Ambulance
                    </h3>

                    <p>
                        Medical emergency assistance
                    </p>

                    <div class="emergency-number">
                        108
                    </div>

                    <a
                        href="tel:108"
                        class="call-button"
                    >
                        📞 Call Ambulance
                    </a>

                </div>


            </div>


        </section>



        <!-- =================================================
             REGISTERED AREA
        ================================================= -->

        <section class="citizen-card">


            <h2>
                📍 Your Registered Area
            </h2>


            <div class="location-box">

                <strong>

                    <?php
                    echo htmlspecialchars($citizen_area);
                    ?>

                </strong>

                <p>

                    Stay alert for government climate alerts
                    affecting your area.

                </p>

            </div>


        </section>



        <!-- =================================================
             SAFETY TIPS
        ================================================= -->

        <section class="citizen-card">


            <h2>
                🛡️ Climate Safety Tips
            </h2>


            <p>
                Follow these precautions during climate emergencies.
            </p>


            <div class="safety-tips">


                <!-- FLOOD -->

                <div class="tip">

                    <h3>
                        🌊 Flooding
                    </h3>

                    <p>
                        Avoid flooded roads and never attempt
                        to cross fast-moving water.
                    </p>

                </div>



                <!-- HEAVY RAIN -->

                <div class="tip">

                    <h3>
                        🌧️ Heavy Rain
                    </h3>

                    <p>
                        Stay indoors when possible and
                        avoid unnecessary travel.
                    </p>

                </div>



                <!-- HEAT -->

                <div class="tip">

                    <h3>
                        ☀️ Extreme Heat
                    </h3>

                    <p>
                        Drink sufficient water and avoid
                        direct sunlight during peak hours.
                    </p>

                </div>



                <!-- LIGHTNING -->

                <div class="tip">

                    <h3>
                        ⚡ Lightning
                    </h3>

                    <p>
                        Stay indoors during thunderstorms
                        and avoid open areas.
                    </p>

                </div>


            </div>


        </section>


    </div>


</main>


</body>

</html>