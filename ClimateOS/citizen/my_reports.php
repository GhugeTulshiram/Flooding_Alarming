<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$citizen_id = (int)$_SESSION["citizen_id"];
$citizen_name = $_SESSION["citizen_name"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, area, report_type, description, status, created_at
     FROM citizen_reports
     WHERE citizen_id = ?
     ORDER BY id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $citizen_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Reports | ClimateOS</title>

    <link
        rel="stylesheet"
        href="../css/citizen.css"
    >

    <style>

        .reports-grid {
            display: grid;
            gap: 20px;
        }

        .report-item {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            background: #ffffff;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .report-id {
            font-weight: bold;
            color: #374151;
        }

        .status {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-reviewing {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .status-resolved {
            background: #ecfdf5;
            color: #047857;
        }

        .report-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 15px;
        }

        .detail-box {
            background: #f8fafc;
            padding: 12px;
            border-radius: 10px;
        }

        .detail-box small {
            display: block;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .detail-box strong {
            color: #111827;
        }

        .description {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .date {
            color: #6b7280;
            font-size: 13px;
        }

        .no-reports {
            text-align: center;
            padding: 50px 20px;
            color: #6b7280;
        }

        @media (max-width: 700px) {

            .report-details {
                grid-template-columns: 1fr;
            }

            .report-header {
                align-items: flex-start;
                flex-direction: column;
            }

        }

    </style>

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
        class="c-nav-item"
    >
        📢 Report Issue
    </a>


    <a
        href="my_reports.php"
        class="c-nav-item active"
    >
        📋 My Reports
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
                My Reports
            </h1>

            <p>
                Track the status of your submitted climate reports
            </p>

        </div>


        <div class="citizen-profile">

            <strong>
                <?php echo htmlspecialchars($citizen_name); ?>
            </strong>

        </div>

    </header>


    <!-- CONTENT -->

    <div class="citizen-content">


        <section class="citizen-card">


            <h2>
                📋 Your Submitted Reports
            </h2>

            <p style="margin-bottom:20px;">
                Government updates will appear here automatically.
            </p>


            <div class="reports-grid">


                <?php if (mysqli_num_rows($result) > 0): ?>


                    <?php while ($report = mysqli_fetch_assoc($result)): ?>


                        <?php

                        $status = $report["status"];

                        $status_class = "status-pending";

                        if ($status === "Reviewing") {
                            $status_class = "status-reviewing";
                        }

                        if ($status === "Resolved") {
                            $status_class = "status-resolved";
                        }

                        ?>


                        <div class="report-item">


                            <div class="report-header">

                                <div class="report-id">

                                    Report #<?php
                                    echo (int)$report["id"];
                                    ?>

                                </div>


                                <div
                                    class="status <?php echo $status_class; ?>"
                                >

                                    <?php
                                    echo htmlspecialchars($status);
                                    ?>

                                </div>

                            </div>


                            <div class="report-details">


                                <div class="detail-box">

                                    <small>
                                        📍 Area
                                    </small>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $report["area"]
                                        );
                                        ?>
                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        ⚠️ Issue Type
                                    </small>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $report["report_type"]
                                        );
                                        ?>
                                    </strong>

                                </div>


                            </div>


                            <div class="description">

                                <strong>
                                    Description
                                </strong>

                                <p style="margin-top:8px;">

                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $report["description"]
                                        )
                                    );
                                    ?>

                                </p>

                            </div>


                            <div class="date">

                                🕒 Submitted:

                                <?php
                                echo htmlspecialchars(
                                    $report["created_at"]
                                );
                                ?>

                            </div>


                        </div>


                    <?php endwhile; ?>


                <?php else: ?>


                    <div class="no-reports">

                        <h2>
                            📭 No Reports Yet
                        </h2>

                        <p>
                            You have not submitted any climate reports.
                        </p>

                        <br>

                        <a href="report.php">
                            📢 Submit Your First Report
                        </a>

                    </div>


                <?php endif; ?>


            </div>


        </section>


    </div>


</main>


</body>

</html>

<?php

mysqli_stmt_close($stmt);

?>