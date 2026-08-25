<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$citizen_name = $_SESSION["citizen_name"] ?? "Citizen";
$citizen_area = $_SESSION["citizen_area"] ?? "Pune";
$citizen_id   = (int)($_SESSION["citizen_id"] ?? 0);


/* =====================================================
   ACTIVE GOVERNMENT ALERTS
===================================================== */

$alerts = [];

$alert_sql = "
    SELECT *
    FROM alerts
    WHERE status = 'Active'
    ORDER BY created_at DESC
";

$alert_result = mysqli_query($conn, $alert_sql);

if ($alert_result) {

    while ($row = mysqli_fetch_assoc($alert_result)) {
        $alerts[] = $row;
    }

}


/* =====================================================
   PUNE AREA RISK DATA
===================================================== */

$areas = [];

$area_sql = "
    SELECT *
    FROM pune_areas
    ORDER BY risk_score DESC
";

$area_result = mysqli_query($conn, $area_sql);

if ($area_result) {

    while ($row = mysqli_fetch_assoc($area_result)) {
        $areas[] = $row;
    }

}


/* =====================================================
   CITIZEN REPORT COUNT
===================================================== */

$total_reports = 0;

$report_table_check = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'citizen_reports'"
);

if (
    $report_table_check &&
    mysqli_num_rows($report_table_check) > 0
) {

    $report_sql = "
        SELECT COUNT(*) AS total
        FROM citizen_reports
        WHERE citizen_id = $citizen_id
    ";

    $report_result = mysqli_query(
        $conn,
        $report_sql
    );

    if ($report_result) {

        $report_data = mysqli_fetch_assoc(
            $report_result
        );

        if ($report_data) {

            $total_reports =
                (int)$report_data["total"];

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

    <title>
        Citizen Dashboard | ClimateOS
    </title>

    <link
        rel="stylesheet"
        href="../css/citizen.css"
    >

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


    <!-- MENU TITLE -->

    <div class="c-nav-title">
        CITIZEN MENU
    </div>


    <!-- DASHBOARD -->

    <a
        href="dashboard.php"
        class="c-nav-item active"
    >

        🏠
        Dashboard

    </a>


    <!-- ALERTS -->

    <a
        href="alerts.php"
        class="c-nav-item"
    >

        ⚠️
        Climate Alerts

    </a>


    <!-- REPORT ISSUE -->

    <a
        href="report.php"
        class="c-nav-item"
    >

        📢
        Report Issue

    </a>


    <!-- MY REPORTS -->

    <a
        href="my_reports.php"
        class="c-nav-item"
    >

        📋
        My Reports

    </a>


    <!-- SAFETY -->

    <a
        href="safety.php"
        class="c-nav-item"
    >

        🛡️
        Safety & Emergency

    </a>


    <!-- PROFILE -->

    <a
        href="profile.php"
        class="c-nav-item"
    >

        👤
        My Profile

    </a>


    <!-- LOGOUT -->

    <div class="citizen-nav-bottom">

        <a href="logout.php">

            🚪
            Logout

        </a>

    </div>


</aside>



<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<main class="citizen-main">


    <!-- TOP BAR -->

    <header class="citizen-topbar">

        <div>

            <h1>

                Welcome,

                <?php
                echo htmlspecialchars(
                    $citizen_name
                );
                ?>

                👋

            </h1>

            <p>
                Live climate information
                for Pune
            </p>

        </div>


        <div class="citizen-profile">

            <strong>

                <?php
                echo htmlspecialchars(
                    $citizen_name
                );
                ?>

            </strong>

            <small>

                📍

                <?php
                echo htmlspecialchars(
                    $citizen_area
                );
                ?>

            </small>

        </div>

    </header>



    <!-- =====================================================
         CONTENT
    ===================================================== -->

    <div class="citizen-content">



        <!-- =================================================
             STAT CARDS
        ================================================= -->

        <section class="citizen-stats">


            <!-- YOUR AREA -->

            <div class="c-stat">

                <span>
                    📍 YOUR AREA
                </span>

                <h3>

                    <?php
                    echo htmlspecialchars(
                        $citizen_area
                    );
                    ?>

                </h3>

            </div>



            <!-- ACTIVE ALERTS -->

            <div class="c-stat">

                <span>
                    ⚠️ ACTIVE ALERTS
                </span>

                <h3>

                    <?php
                    echo count($alerts);
                    ?>

                </h3>

            </div>



            <!-- MY REPORTS -->

            <div class="c-stat">

                <span>
                    📢 MY REPORTS
                </span>

                <h3>

                    <?php
                    echo $total_reports;
                    ?>

                </h3>

                <a
                    href="my_reports.php"
                    style="
                        display:inline-block;
                        margin-top:8px;
                        font-size:13px;
                        text-decoration:none;
                    "
                >
                    View Reports →
                </a>

            </div>


        </section>



        <!-- =================================================
             GOVERNMENT ALERTS
        ================================================= -->

        <section class="citizen-card">

            <h2>
                ⚠️ Active Climate Alerts
            </h2>

            <p>
                Alerts published by Pune Government
            </p>


            <?php if (count($alerts) > 0): ?>


                <?php foreach ($alerts as $alert): ?>


                    <a
                        href="alerts.php?id=<?php echo (int)$alert["id"]; ?>"
                        class="c-alert"
                    >


                        <div class="c-alert-icon">
                            !
                        </div>


                        <div>


                            <h3>

                                <?php
                                echo htmlspecialchars(
                                    $alert["title"]
                                );
                                ?>

                            </h3>


                            <p>

                                📍

                                <?php
                                echo htmlspecialchars(
                                    $alert["area"]
                                );
                                ?>


                                <strong
                                    class="<?php
                                    echo strtolower(
                                        $alert["severity"]
                                    );
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $alert["severity"]
                                    );
                                    ?>

                                </strong>

                            </p>


                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $alert["message"]
                                );
                                ?>

                            </p>


                        </div>


                    </a>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="c-alert">


                    <div class="c-alert-icon">
                        ✓
                    </div>


                    <div>

                        <h3>
                            No Active Alerts
                        </h3>

                        <p>
                            There are currently
                            no active climate alerts.
                        </p>

                    </div>


                </div>


            <?php endif; ?>


        </section>



        <!-- =================================================
             PUNE AREA RISK
        ================================================= -->

        <section class="citizen-card">


            <h2>
                🏙️ Pune Area Risk
            </h2>


            <p>
                Risk information published by Government
            </p>



            <?php if (count($areas) > 0): ?>


                <?php foreach ($areas as $area): ?>


                    <?php

                    $score =
                        (int)$area["risk_score"];


                    if ($score >= 75) {

                        $risk_class = "high";

                    } elseif ($score >= 50) {

                        $risk_class = "moderate";

                    } else {

                        $risk_class = "low";

                    }

                    ?>


                    <div class="area-row">


                        <!-- AREA -->

                        <div>


                            <div class="area-name">

                                <?php
                                echo htmlspecialchars(
                                    $area["area_name"]
                                );
                                ?>

                            </div>


                            <span class="area-type">

                                <?php
                                echo htmlspecialchars(
                                    $area["risk_type"]
                                );
                                ?>

                            </span>


                        </div>



                        <!-- SCORE -->

                        <div
                            class="risk-score <?php
                            echo $risk_class;
                            ?>"
                        >

                            <?php
                            echo $score;
                            ?>/100

                        </div>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <p style="margin-top:20px;">

                    No Pune area risk data
                    available yet.

                </p>


            <?php endif; ?>


        </section>



        <!-- =================================================
             QUICK ACTIONS
        ================================================= -->

        <section class="citizen-card">


            <h2>
                Quick Actions
            </h2>


            <p>
                Quickly access important citizen services.
            </p>


            <div class="quick-actions">


                <!-- ALERTS -->

                <a
                    href="alerts.php"
                    class="quick-action"
                >

                    ⚠️

                    <span>
                        View Alerts
                    </span>

                </a>



                <!-- REPORT ISSUE -->

                <a
                    href="report.php"
                    class="quick-action"
                >

                    📢

                    <span>
                        Report Issue
                    </span>

                </a>



                <!-- MY REPORTS -->

                <a
                    href="my_reports.php"
                    class="quick-action"
                >

                    📋

                    <span>
                        My Reports
                    </span>

                </a>



                <!-- SAFETY -->

                <a
                    href="safety.php"
                    class="quick-action"
                >

                    🛡️

                    <span>
                        Safety & Emergency
                    </span>

                </a>


            </div>


        </section>



    </div>



    <!-- FOOTER -->

    <footer class="citizen-footer">

        <span>
            © 2026 ClimateOS
        </span>

        <span>
            Pune Climate Risk Monitoring System
        </span>

    </footer>


</main>


</body>

</html>