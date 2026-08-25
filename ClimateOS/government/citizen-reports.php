<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";


/* ===============================
   RESOLVE REPORT
================================ */

if (isset($_GET["resolve"])) {

    $id = (int) $_GET["resolve"];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE citizen_reports
         SET status = 'Resolved'
         WHERE id = ?"
    );

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: citizen-reports.php");
    exit;
}


/* ===============================
   DELETE REPORT
================================ */

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM citizen_reports
         WHERE id = ?"
    );

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: citizen-reports.php");
    exit;
}


/* ===============================
   GET REPORTS
================================ */

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM citizen_reports
     ORDER BY created_at DESC"
);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}


/* ===============================
   COUNT REPORTS
================================ */

$total_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports"
);

$total_data = mysqli_fetch_assoc($total_result);
$total_reports = $total_data["total"];


$pending_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports
     WHERE status = 'Pending'"
);

$pending_data = mysqli_fetch_assoc($pending_result);
$pending_reports = $pending_data["total"];


$resolved_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM citizen_reports
     WHERE status = 'Resolved'"
);

$resolved_data = mysqli_fetch_assoc($resolved_result);
$resolved_reports = $resolved_data["total"];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Citizen Reports | ClimateOS</title>

<link
    rel="stylesheet"
    href="../css/dashboard.css"
>

<style>

/* =====================================
   PAGE
===================================== */

.reports-page {

    padding: 30px 35px;

}


/* =====================================
   HEADER
===================================== */

.page-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;

}

.page-header h1 {

    font-size: 23px;

    margin-bottom: 6px;

}

.page-header p {

    color: #66808d;

    font-size: 11px;

}


/* =====================================
   BACK
===================================== */

.back-btn {

    text-decoration: none;

    color: #35d9d1;

    background: #102a35;

    border: 1px solid #1d5261;

    padding: 9px 14px;

    border-radius: 7px;

    font-size: 11px;

}

.back-btn:hover {

    background: #153744;

}


/* =====================================
   STAT CARDS
===================================== */

.report-stats {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 25px;

}


.report-stat {

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 12px;

    padding: 18px;

}


.report-stat span {

    display: block;

    color: #657e8b;

    font-size: 10px;

    margin-bottom: 8px;

}


.report-stat strong {

    font-size: 25px;

}


.report-stat.total strong {

    color: #38d9d2;

}


.report-stat.pending strong {

    color: #ffbd57;

}


.report-stat.resolved strong {

    color: #3bdba7;

}


/* =====================================
   REPORT LIST
===================================== */

.report-list {

    display: flex;

    flex-direction: column;

    gap: 14px;

}


/* =====================================
   REPORT CARD
===================================== */

.report-card {

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 13px;

    padding: 20px;

    transition: .2s;

}


.report-card:hover {

    border-color: #2b5361;

    transform: translateY(-1px);

}


/* =====================================
   TOP
===================================== */

.report-top {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

}


.report-title {

    display: flex;

    align-items: center;

    gap: 12px;

}


.report-icon {

    width: 38px;

    height: 38px;

    border-radius: 10px;

    background: #321d24;

    display: flex;

    align-items: center;

    justify-content: center;

}


.report-title h2 {

    font-size: 14px;

}


.report-title small {

    display: block;

    color: #607987;

    font-size: 9px;

    margin-top: 4px;

}


/* =====================================
   STATUS
===================================== */

.status {

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 9px;

}


.status.pending {

    background: #3c3019;

    color: #ffbf55;

}


.status.resolved {

    background: #12372d;

    color: #43d9a7;

}


/* =====================================
   META
===================================== */

.report-meta {

    display: flex;

    flex-wrap: wrap;

    gap: 18px;

    margin-top: 18px;

    padding-top: 15px;

    border-top: 1px solid #172d37;

}


.meta-item {

    color: #718b97;

    font-size: 10px;

}


.meta-item strong {

    color: #d6e4e9;

    margin-left: 5px;

}


/* =====================================
   DESCRIPTION
===================================== */

.report-description {

    margin-top: 15px;

    background: #081721;

    border-radius: 8px;

    padding: 14px;

    color: #879ca6;

    font-size: 11px;

    line-height: 1.6;

}


/* =====================================
   ACTIONS
===================================== */

.report-actions {

    display: flex;

    gap: 12px;

    margin-top: 15px;

}


.resolve-btn,
.delete-btn {

    text-decoration: none;

    font-size: 10px;

    padding: 8px 12px;

    border-radius: 6px;

}


.resolve-btn {

    background: #12372e;

    color: #42d9a7;

    border: 1px solid #1c5b49;

}


.delete-btn {

    background: #351c22;

    color: #ff6575;

    border: 1px solid #63303a;

}


.resolve-btn:hover {

    background: #174b3d;

}


.delete-btn:hover {

    background: #49232c;

}


/* =====================================
   EMPTY
===================================== */

.empty {

    background: #0c1b25;

    border: 1px solid #1b303b;

    border-radius: 13px;

    padding: 50px;

    text-align: center;

    color: #607987;

}


/* =====================================
   FOOTER
===================================== */

.report-footer {

    margin-top: 30px;

    padding: 20px 0 30px;

    border-top: 1px solid #172b36;

    display: flex;

    justify-content: space-between;

    color: #4e6876;

    font-size: 9px;

}


.report-footer a {

    color: #35d9d1;

    text-decoration: none;

}


/* =====================================
   RESPONSIVE
===================================== */

@media(max-width:800px) {

    .reports-page {

        padding: 25px 20px;

    }

    .report-stats {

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


<!-- =====================================
     SIDEBAR
===================================== -->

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


    <a
        href="dashboard.php"
        class="nav-item"
    >

        <span>▣</span>

        Dashboard

    </a>


    <a
        href="risk-map.php"
        class="nav-item"
    >

        <span>🗺️</span>

        Risk Map

    </a>


    <a
        href="alerts.php"
        class="nav-item"
    >

        <span>⚠️</span>

        Alerts

    </a>


    <a
        href="incidents.php"
        class="nav-item"
    >

        <span>🚨</span>

        Incidents

    </a>


    <!-- CURRENT PAGE -->

    <a
        href="citizen-reports.php"
        class="nav-item active"
    >

        <span>👥</span>

        Citizens

    </a>


    <a
        href="manage-areas.php"
        class="nav-item"
    >

        <span>🏙️</span>

        Pune Areas

    </a>


    <div class="nav-title second">

        MANAGEMENT

    </div>


    <a
        href="reports.php"
        class="nav-item"
    >

        <span>📊</span>

        Reports

    </a>


    <a
        href="settings.php"
        class="nav-item"
    >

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



<!-- =====================================
     MAIN
===================================== -->

<main class="main">


<div class="reports-page">


    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h1>
                👥 Citizen Reports
            </h1>

            <p>
                Monitor and manage climate reports submitted by Pune citizens
            </p>

        </div>


        <a
            href="dashboard.php"
            class="back-btn"
        >
            ← Dashboard
        </a>

    </div>



    <!-- STATS -->

    <section class="report-stats">


        <div class="report-stat total">

            <span>
                TOTAL REPORTS
            </span>

            <strong>
                <?php echo $total_reports; ?>
            </strong>

        </div>


        <div class="report-stat pending">

            <span>
                PENDING REPORTS
            </span>

            <strong>
                <?php echo $pending_reports; ?>
            </strong>

        </div>


        <div class="report-stat resolved">

            <span>
                RESOLVED REPORTS
            </span>

            <strong>
                <?php echo $resolved_reports; ?>
            </strong>

        </div>


    </section>



    <!-- REPORTS -->

    <section class="report-list">


        <?php if (mysqli_num_rows($result) > 0): ?>


            <?php while ($row = mysqli_fetch_assoc($result)): ?>


                <div class="report-card">


                    <div class="report-top">


                        <div class="report-title">


                            <div class="report-icon">
                                ⚠️
                            </div>


                            <div>

                                <h2>

                                    <?php
                                    echo htmlspecialchars(
                                        $row["report_type"]
                                    );
                                    ?>

                                </h2>


                                <small>

                                    Report ID:
                                    #
                                    <?php
                                    echo $row["id"];
                                    ?>

                                </small>

                            </div>


                        </div>


                        <span
                            class="status <?php
                            echo strtolower(
                                $row["status"]
                            );
                            ?>"
                        >

                            <?php
                            echo htmlspecialchars(
                                $row["status"]
                            );
                            ?>

                        </span>


                    </div>



                    <!-- META -->

                    <div class="report-meta">


                        <div class="meta-item">

                            👤 Citizen

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $row["citizen_name"]
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="meta-item">

                            📍 Area

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $row["area"]
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="meta-item">

                            📱 Mobile

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $row["mobile"] ?: "N/A"
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="meta-item">

                            📅 Date

                            <strong>

                                <?php

                                echo date(
                                    "d M Y, h:i A",
                                    strtotime(
                                        $row["created_at"]
                                    )
                                );

                                ?>

                            </strong>

                        </div>


                    </div>



                    <!-- DESCRIPTION -->

                    <div class="report-description">

                        <?php

                        echo nl2br(
                            htmlspecialchars(
                                $row["description"]
                            )
                        );

                        ?>

                    </div>



                    <!-- ACTIONS -->

                    <?php if ($row["status"] === "Pending"): ?>

                        <div class="report-actions">

                            <a
                                href="citizen-reports.php?resolve=<?php echo $row["id"]; ?>"
                                class="resolve-btn"
                            >

                                ✓ Mark as Resolved

                            </a>


                            <a
                                href="citizen-reports.php?delete=<?php echo $row["id"]; ?>"
                                class="delete-btn"
                                onclick="return confirm('Delete this citizen report?');"
                            >

                                🗑 Delete

                            </a>

                        </div>

                    <?php else: ?>

                        <div class="report-actions">

                            <a
                                href="citizen-reports.php?delete=<?php echo $row["id"]; ?>"
                                class="delete-btn"
                                onclick="return confirm('Delete this citizen report?');"
                            >

                                🗑 Delete

                            </a>

                        </div>

                    <?php endif; ?>


                </div>


            <?php endwhile; ?>


        <?php else: ?>


            <div class="empty">

                <h2>
                    📭 No Citizen Reports
                </h2>

                <p style="margin-top:10px;">

                    There are currently no reports submitted by citizens.

                </p>

            </div>


        <?php endif; ?>


    </section>



    <!-- FOOTER -->

    <footer class="report-footer">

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


</div>


</main>


</body>

</html>