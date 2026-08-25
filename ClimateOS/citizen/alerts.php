<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$citizen_name = $_SESSION["citizen_name"] ?? "Citizen";
$citizen_area = $_SESSION["citizen_area"] ?? "Pune";

$selected_alert = null;


/* =====================================================
   GET SELECTED ALERT
===================================================== */

if (isset($_GET["id"])) {

    $alert_id = (int)$_GET["id"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT *
         FROM alerts
         WHERE id = ?
         AND status = 'Active'"
    );

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $alert_id
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($result) {
            $selected_alert = mysqli_fetch_assoc($result);
        }

        mysqli_stmt_close($stmt);
    }
}


/* =====================================================
   ACTIVE ALERTS
===================================================== */

$alerts = [];

$sql = "
    SELECT *
    FROM alerts
    WHERE status = 'Active'
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $sql);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {
        $alerts[] = $row;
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
        Climate Alerts | ClimateOS
    </title>

    <link
        rel="stylesheet"
        href="../css/citizen.css"
    >

    <style>

        .alerts-grid {
            display: grid;
            gap: 18px;
            margin-top: 20px;
        }

        .alert-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            transition: 0.2s;
        }

        .alert-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .alert-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }

        .alert-title {
            font-size: 20px;
            font-weight: 700;
        }

        .severity {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .medium {
            background: #fef3c7;
            color: #92400e;
        }

        .low {
            background: #dcfce7;
            color: #166534;
        }

        .alert-area {
            color: #4b5563;
            margin-bottom: 10px;
        }

        .alert-message {
            color: #374151;
            line-height: 1.6;
        }

        .alert-date {
            margin-top: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .empty-alerts {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-alerts h2 {
            margin-bottom: 10px;
        }

        .selected-alert {
            border: 2px solid #2563eb;
            background: #eff6ff;
        }

        @media (max-width: 700px) {

            .alert-top {
                flex-direction: column;
                align-items: flex-start;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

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
        class="c-nav-item active"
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
        class="c-nav-item"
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



<!-- =====================================================
     MAIN
===================================================== -->

<main class="citizen-main">


    <!-- TOPBAR -->

    <header class="citizen-topbar">

        <div>

            <h1>
                Climate Alerts
            </h1>

            <p>
                Important climate alerts published by Pune Government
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


        <section class="citizen-card">


            <h2>
                ⚠️ Active Government Alerts
            </h2>


            <p>
                Stay informed about important climate risks
                in Pune.
            </p>



            <?php if (count($alerts) > 0): ?>


                <div class="alerts-grid">


                    <?php foreach ($alerts as $alert): ?>


                        <?php

                        $severity =
                            strtolower(
                                trim($alert["severity"])
                            );

                        $severity_class = "medium";

                        if (
                            $severity === "high" ||
                            $severity === "critical"
                        ) {
                            $severity_class = "high";
                        }

                        if (
                            $severity === "low"
                        ) {
                            $severity_class = "low";
                        }

                        ?>


                        <a
                            href="alerts.php?id=<?php echo (int)$alert["id"]; ?>"
                            class="alert-card <?php
                            if (
                                $selected_alert &&
                                (int)$selected_alert["id"] ===
                                (int)$alert["id"]
                            ) {
                                echo "selected-alert";
                            }
                            ?>"
                        >


                            <div class="alert-top">


                                <div class="alert-title">

                                    📢

                                    <?php
                                    echo htmlspecialchars(
                                        $alert["title"]
                                    );
                                    ?>

                                </div>


                                <span
                                    class="severity <?php
                                    echo $severity_class;
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $alert["severity"]
                                    );
                                    ?>

                                </span>


                            </div>


                            <div class="alert-area">

                                📍 Area:

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $alert["area"]
                                    );
                                    ?>

                                </strong>

                            </div>


                            <div class="alert-message">

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $alert["message"]
                                    )
                                );
                                ?>

                            </div>


                            <div class="alert-date">

                                🕒 Published:

                                <?php
                                echo htmlspecialchars(
                                    $alert["created_at"]
                                );
                                ?>

                            </div>


                        </a>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <div class="empty-alerts">


                    <h2>
                        ✅ No Active Alerts
                    </h2>


                    <p>
                        There are currently no active
                        climate alerts from Pune Government.
                    </p>


                </div>


            <?php endif; ?>


        </section>


    </div>


</main>


</body>

</html>