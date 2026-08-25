<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* =====================================================
   STATUS UPDATE
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $report_id = (int)$_POST["report_id"];
    $new_status = $_POST["status"];

    $allowed_statuses = ["Pending", "Reviewing", "Resolved"];

    if (in_array($new_status, $allowed_statuses, true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE citizen_reports
             SET status = ?
             WHERE id = ?"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $new_status,
                $report_id
            );

            mysqli_stmt_execute($stmt);

            mysqli_stmt_close($stmt);
        }
    }

    header("Location: reports.php");
    exit;
}


/* =====================================================
   TOTAL PUNE AREAS
===================================================== */

$total_areas = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM pune_areas"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $total_areas = (int)$row["total"];
}


/* =====================================================
   ACTIVE ALERTS
===================================================== */

$active_alerts = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM alerts
     WHERE status = 'Active'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $active_alerts = (int)$row["total"];
}


/* =====================================================
   CITIZEN REPORT COUNTS
===================================================== */

$total_reports = 0;
$pending_reports = 0;
$reviewing_reports = 0;
$resolved_reports = 0;


/* Total */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $total_reports = (int)$row["total"];
}


/* Pending */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports
     WHERE status = 'Pending'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $pending_reports = (int)$row["total"];
}


/* Reviewing */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports
     WHERE status = 'Reviewing'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $reviewing_reports = (int)$row["total"];
}


/* Resolved */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports
     WHERE status = 'Resolved'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $resolved_reports = (int)$row["total"];
}


/* =====================================================
   HIGH RISK AREAS
===================================================== */

$high_risk = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM pune_areas
     WHERE risk_score >= 75"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $high_risk = (int)$row["total"];
}


/* =====================================================
   GET CITIZEN REPORTS
===================================================== */

$reports = [];

$result = mysqli_query(
    $conn,
    "SELECT
        id,
        citizen_id,
        citizen_name,
        mobile,
        area,
        report_type,
        description,
        status,
        created_at
     FROM citizen_reports
     ORDER BY created_at DESC"
);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $reports[] = $row;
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
    Reports | ClimateOS
</title>

<link rel="stylesheet"
      href="../css/dashboard.css">

<style>

/* =====================================================
   PAGE
===================================================== */

.page {
    padding: 35px;
}


/* =====================================================
   PAGE HEADER
===================================================== */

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


/* =====================================================
   BACK BUTTON
===================================================== */

.back-btn {

    text-decoration: none;

    color: #35d9d1;

    background: #102c38;

    border: 1px solid #1c5262;

    padding: 9px 15px;

    border-radius: 7px;

    font-size: 11px;
}


/* =====================================================
   STATISTICS
===================================================== */

.report-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 15px;
}

.report-card {

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 13px;

    padding: 22px;
}

.report-card .icon {

    font-size: 24px;
}

.report-card p {

    color: #718895;

    font-size: 11px;

    margin-top: 15px;
}

.report-card h2 {

    font-size: 30px;

    margin-top: 7px;
}


/* =====================================================
   REPORT SECTION
===================================================== */

.report-section {

    margin-top: 22px;

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 13px;

    padding: 25px;
}

.report-section h2 {

    font-size: 16px;
}

.report-section p {

    color: #718895;

    font-size: 11px;

    margin-top: 7px;
}


/* =====================================================
   SUMMARY
===================================================== */

.summary {

    margin-top: 20px;

    line-height: 2;

    color: #91a4ad;

    font-size: 12px;
}


/* =====================================================
   GENERATE BUTTON
===================================================== */

.generate-btn {

    margin-top: 20px;

    background: #102c38;

    border: 1px solid #1c5262;

    color: #35d9d1;

    padding: 10px 17px;

    border-radius: 7px;

    cursor: pointer;
}


/* =====================================================
   CITIZEN REPORT TABLE
===================================================== */

.table-section {

    margin-top: 25px;

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 13px;

    padding: 25px;

    overflow-x: auto;
}

.table-section h2 {

    font-size: 17px;

    margin-bottom: 6px;
}

.table-section > p {

    color: #718895;

    font-size: 11px;

    margin-bottom: 20px;
}


/* =====================================================
   TABLE
===================================================== */

.report-table {

    width: 100%;

    border-collapse: collapse;

    min-width: 1000px;
}

.report-table th {

    background: #102c38;

    color: #35d9d1;

    font-size: 11px;

    text-align: left;

    padding: 13px;

    border-bottom:
        1px solid #1b303b;
}

.report-table td {

    padding: 14px 13px;

    color: #b4c3c9;

    font-size: 11px;

    border-bottom:
        1px solid #172b35;

    vertical-align: top;
}

.report-table tr:hover {

    background: #0f222c;
}


/* =====================================================
   DESCRIPTION
===================================================== */

.description-cell {

    max-width: 230px;

    line-height: 1.6;
}


/* =====================================================
   STATUS
===================================================== */

.status-form {

    display: flex;

    align-items: center;

    gap: 7px;
}

.status-select {

    background: #102c38;

    color: #ffffff;

    border: 1px solid #285260;

    border-radius: 6px;

    padding: 7px 8px;

    font-size: 11px;

    cursor: pointer;
}

.status-select:focus {

    outline: none;

    border-color: #35d9d1;
}


/* =====================================================
   UPDATE BUTTON
===================================================== */

.update-btn {

    background: #123744;

    color: #35d9d1;

    border: 1px solid #286170;

    border-radius: 6px;

    padding: 7px 10px;

    font-size: 10px;

    cursor: pointer;
}

.update-btn:hover {

    background: #174654;
}


/* =====================================================
   STATUS BADGE
===================================================== */

.status-badge {

    display: inline-block;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 10px;

    margin-bottom: 7px;
}

.pending {

    background: rgba(255, 180, 0, 0.12);

    color: #ffc107;
}

.reviewing {

    background: rgba(0, 180, 255, 0.12);

    color: #36c5ff;
}

.resolved {

    background: rgba(0, 220, 130, 0.12);

    color: #35d99b;
}


/* =====================================================
   NO REPORTS
===================================================== */

.no-reports {

    text-align: center;

    padding: 45px 20px;

    color: #718895;

    font-size: 13px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 1100px) {

    .report-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }
}


@media(max-width: 600px) {

    .page {

        padding: 20px;
    }

    .report-grid {

        grid-template-columns: 1fr;
    }

    .page-header {

        flex-direction: column;

        align-items: flex-start;

        gap: 15px;
    }
}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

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
       class="nav-item active">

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


<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<header class="topbar">

    <div>

        <div class="breadcrumb">
            Pune / Government / Reports
        </div>

        <h1>
            📊 ClimateOS Reports
        </h1>

        <p>
            Pune climate monitoring system summary
        </p>

    </div>


    <div class="live">

        <span></span>

        LIVE

    </div>

</header>


<div class="page">


<!-- =====================================================
     PAGE HEADER
===================================================== -->

<div class="page-header">

    <div>

        <h1>
            City Summary
        </h1>

        <p>
            Current system statistics
        </p>

    </div>


    <a href="dashboard.php"
       class="back-btn">

        ← Dashboard

    </a>

</div>


<!-- =====================================================
     STATISTICS
===================================================== -->

<div class="report-grid">


<div class="report-card">

    <div class="icon">
        🏙️
    </div>

    <p>
        Total Pune Areas
    </p>

    <h2>
        <?php echo $total_areas; ?>
    </h2>

</div>


<div class="report-card">

    <div class="icon">
        ⚠️
    </div>

    <p>
        Active Alerts
    </p>

    <h2>
        <?php echo $active_alerts; ?>
    </h2>

</div>


<div class="report-card">

    <div class="icon">
        👥
    </div>

    <p>
        Citizen Reports
    </p>

    <h2>
        <?php echo $total_reports; ?>
    </h2>

</div>


<div class="report-card">

    <div class="icon">
        🔴
    </div>

    <p>
        High Risk Areas
    </p>

    <h2>
        <?php echo $high_risk; ?>
    </h2>

</div>


</div>


<!-- =====================================================
     SUMMARY
===================================================== -->

<div class="report-section">

    <h2>
        📋 Climate Risk Summary
    </h2>

    <p>
        Current overview of Pune climate monitoring data.
    </p>


    <div class="summary">

        🏙️ Total monitored areas:
        <strong>
            <?php echo $total_areas; ?>
        </strong>

        <br>


        ⚠️ Active climate alerts:
        <strong>
            <?php echo $active_alerts; ?>
        </strong>

        <br>


        👥 Citizen reports received:
        <strong>
            <?php echo $total_reports; ?>
        </strong>

        <br>


        ⏳ Pending citizen reports:
        <strong>
            <?php echo $pending_reports; ?>
        </strong>

        <br>


        🔎 Reports under review:
        <strong>
            <?php echo $reviewing_reports; ?>
        </strong>

        <br>


        ✅ Resolved citizen reports:
        <strong>
            <?php echo $resolved_reports; ?>
        </strong>

        <br>


        🔴 High-risk areas:
        <strong>
            <?php echo $high_risk; ?>
        </strong>

    </div>


    <button
        class="generate-btn"
        onclick="generateReport()">

        📄 Generate Summary

    </button>

</div>


<!-- =====================================================
     CITIZEN REPORTS
===================================================== -->

<div class="table-section">

    <h2>
        👥 Citizen Reports
    </h2>

    <p>
        Review citizen submitted climate and infrastructure reports.
    </p>


    <?php if (count($reports) > 0) { ?>


    <table class="report-table">


        <thead>

            <tr>

                <th>
                    ID
                </th>

                <th>
                    Citizen
                </th>

                <th>
                    Mobile
                </th>

                <th>
                    Area
                </th>

                <th>
                    Issue
                </th>

                <th>
                    Description
                </th>

                <th>
                    Date
                </th>

                <th>
                    Status
                </th>

                <th>
                    Action
                </th>

            </tr>

        </thead>


        <tbody>


        <?php foreach ($reports as $report) { ?>


        <?php

        $current_status =
            $report["status"] ?? "Pending";


        $status_class = "pending";


        if ($current_status === "Reviewing") {

            $status_class = "reviewing";

        } elseif ($current_status === "Resolved") {

            $status_class = "resolved";

        }

        ?>


        <tr>


            <td>

                #<?php
                echo (int)$report["id"];
                ?>

            </td>


            <td>

                <strong>

                    <?php
                    echo htmlspecialchars(
                        $report["citizen_name"]
                    );
                    ?>

                </strong>

            </td>


            <td>

                <?php
                echo htmlspecialchars(
                    $report["mobile"] ?? "-"
                );
                ?>

            </td>


            <td>

                <?php
                echo htmlspecialchars(
                    $report["area"]
                );
                ?>

            </td>


            <td>

                <?php
                echo htmlspecialchars(
                    $report["report_type"]
                );
                ?>

            </td>


            <td class="description-cell">

                <?php
                echo nl2br(
                    htmlspecialchars(
                        $report["description"]
                    )
                );
                ?>

            </td>


            <td>

                <?php

                echo date(
                    "d M Y, h:i A",
                    strtotime(
                        $report["created_at"]
                    )
                );

                ?>

            </td>


            <td>

                <span
                    class="status-badge
                    <?php echo $status_class; ?>">

                    <?php
                    echo htmlspecialchars(
                        $current_status
                    );
                    ?>

                </span>

            </td>


            <td>


                <form
                    method="POST"
                    class="status-form">


                    <input
                        type="hidden"
                        name="report_id"
                        value="<?php
                        echo (int)$report["id"];
                        ?>">


                    <select
                        name="status"
                        class="status-select">


                        <option
                            value="Pending"
                            <?php

                            if (
                                $current_status
                                === "Pending"
                            ) {

                                echo "selected";

                            }

                            ?>>

                            Pending

                        </option>


                        <option
                            value="Reviewing"
                            <?php

                            if (
                                $current_status
                                === "Reviewing"
                            ) {

                                echo "selected";

                            }

                            ?>>

                            Reviewing

                        </option>


                        <option
                            value="Resolved"
                            <?php

                            if (
                                $current_status
                                === "Resolved"
                            ) {

                                echo "selected";

                            }

                            ?>>

                            Resolved

                        </option>


                    </select>


                    <button
                        type="submit"
                        name="update_status"
                        class="update-btn">

                        Update

                    </button>


                </form>


            </td>


        </tr>


        <?php } ?>


        </tbody>


    </table>


    <?php } else { ?>


        <div class="no-reports">

            📭 No citizen reports found.

        </div>


    <?php } ?>


</div>


</div>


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


<script>

function generateReport() {

    alert(
        "ClimateOS Summary Report Generated Successfully!"
    );

}

</script>


</body>

</html>