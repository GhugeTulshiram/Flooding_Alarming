<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";


/* DELETE ALERT */

if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    mysqli_query(
        $conn,
        "DELETE FROM alerts WHERE id=$id"
    );

    header("Location: alerts.php");
    exit;
}


/* CLOSE ALERT */

if (isset($_GET["close"])) {

    $id = (int)$_GET["close"];

    mysqli_query(
        $conn,
        "UPDATE alerts
         SET status='Closed'
         WHERE id=$id"
    );

    header("Location: alerts.php");
    exit;
}


/* CREATE ALERT */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST["title"]
    );

    $message = mysqli_real_escape_string(
        $conn,
        $_POST["message"]
    );

    $area = mysqli_real_escape_string(
        $conn,
        $_POST["area"]
    );

    $alert_type = mysqli_real_escape_string(
        $conn,
        $_POST["alert_type"]
    );

    $severity = mysqli_real_escape_string(
        $conn,
        $_POST["severity"]
    );

    $sql = "
        INSERT INTO alerts
        (
            title,
            message,
            area,
            alert_type,
            severity,
            status
        )
        VALUES
        (
            '$title',
            '$message',
            '$area',
            '$alert_type',
            '$severity',
            'Active'
        )
    ";

    mysqli_query($conn, $sql);

    header("Location: alerts.php");
    exit;
}


/* GET ALERTS */

$alerts = [];

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM alerts
     ORDER BY created_at DESC"
);

while ($row = mysqli_fetch_assoc($result)) {

    $alerts[] = $row;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
ClimateOS | Alerts
</title>

<link rel="stylesheet"
      href="../css/alerts.css">

</head>


<body>


<div class="layout">


<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            🌍
        </div>

        <div>

            <h2>
                ClimateOS
            </h2>

            <span>
                PUNE COMMAND CENTER
            </span>

        </div>

    </div>


    <div class="menu-title">
        MAIN MENU
    </div>


    <a href="dashboard.php"
       class="menu-item">

        ▣ Dashboard

    </a>


    <a href="risk-map.php"
       class="menu-item">

        🗺️ Risk Map

    </a>


    <a href="alerts.php"
       class="menu-item active">

        ⚠️ Alerts

        <b>
            <?php

            $activeResult = mysqli_query(
                $conn,
                "SELECT COUNT(*) AS total
                 FROM alerts
                 WHERE status='Active'"
            );

            $activeRow =
                mysqli_fetch_assoc($activeResult);

            echo $activeRow["total"];

            ?>
        </b>

    </a>


    <a href="#"
       class="menu-item">

        🚨 Incidents

    </a>


    <a href="#"
       class="menu-item">

        👥 Citizens

    </a>


    <a href="manage-areas.php"
       class="menu-item">

        🏙️ Pune Areas

    </a>


    <div class="menu-title management">
        MANAGEMENT
    </div>


    <a href="#"
       class="menu-item">

        📊 Reports

    </a>


    <a href="#"
       class="menu-item">

        ⚙️ Settings

    </a>


    <div class="sidebar-bottom">

        <div class="system-online">

            <span></span>

            System Operational

        </div>

        <small>
            ClimateOS v1.0
        </small>

        <a href="logout.php"
           class="logout">

            Logout

        </a>

    </div>

</aside>



<!-- MAIN -->

<main class="main">


<header class="topbar">

    <div>

        <p class="breadcrumb">
            Pune / Government / Alerts
        </p>

        <h1>
            Climate Alerts
        </h1>

        <p class="subtitle">
            Create and manage climate risk alerts
        </p>

    </div>


    <div class="profile">

        <div class="live">

            <span></span>
            LIVE

        </div>

        <div class="avatar">
            P
        </div>

    </div>

</header>



<!-- CREATE ALERT -->

<section class="create-section">

    <div class="section-heading">

        <h2>
            Create New Alert
        </h2>

        <p>
            Publish a climate warning for Pune citizens
        </p>

    </div>


    <form method="POST"
          class="alert-form">


        <div class="form-grid">


            <div class="form-group">

                <label>
                    Alert Title
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="Example: Heavy Rainfall Expected"
                    required>

            </div>


            <div class="form-group">

                <label>
                    Area
                </label>

                <input
                    type="text"
                    name="area"
                    placeholder="Example: Kharadi"
                    required>

            </div>


            <div class="form-group">

                <label>
                    Alert Type
                </label>

                <select name="alert_type"
                        required>

                    <option value="">
                        Select Type
                    </option>

                    <option value="Flood">
                        🌧️ Flood
                    </option>

                    <option value="Heat">
                        🌡️ Heat
                    </option>

                    <option value="Rainfall">
                        🌧️ Heavy Rainfall
                    </option>

                    <option value="Air Quality">
                        🌫️ Air Quality
                    </option>

                    <option value="Storm">
                        🌪️ Storm
                    </option>

                    <option value="General">
                        ⚠️ General Warning
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Severity
                </label>

                <select name="severity"
                        required>

                    <option value="">
                        Select Severity
                    </option>

                    <option value="High">
                        High
                    </option>

                    <option value="Moderate">
                        Moderate
                    </option>

                    <option value="Low">
                        Low
                    </option>

                </select>

            </div>


            <div class="form-group full">

                <label>
                    Alert Message
                </label>

                <textarea
                    name="message"
                    rows="4"
                    placeholder="Enter detailed warning message..."
                    required></textarea>

            </div>


        </div>


        <button type="submit"
                class="create-btn">

            🚨 Publish Alert

        </button>


    </form>

</section>



<!-- ALERT LIST -->

<section class="alerts-section">


    <div class="section-heading">

        <h2>
            Alert History
        </h2>

        <p>
            Latest climate warnings
        </p>

    </div>


    <div class="alerts-list">


    <?php foreach ($alerts as $alert): ?>


        <div class="alert-card">


            <div class="alert-icon">

                <?php

                if ($alert["alert_type"] === "Heat") {
                    echo "🌡️";
                }
                elseif ($alert["alert_type"] === "Air Quality") {
                    echo "🌫️";
                }
                else {
                    echo "⚠️";
                }

                ?>

            </div>


            <div class="alert-content">


                <div class="alert-top">

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $alert["title"]
                        );

                        ?>

                    </h3>


                    <span class="severity
                        <?php
                        echo strtolower(
                            $alert["severity"]
                        );
                        ?>">

                        <?php

                        echo htmlspecialchars(
                            $alert["severity"]
                        );

                        ?>

                    </span>

                </div>


                <p class="message">

                    <?php

                    echo htmlspecialchars(
                        $alert["message"]
                    );

                    ?>

                </p>


                <div class="alert-meta">

                    📍

                    <?php

                    echo htmlspecialchars(
                        $alert["area"]
                    );

                    ?>

                    &nbsp;&nbsp;

                    •

                    &nbsp;&nbsp;

                    <?php

                    echo date(
                        "d M Y, h:i A",
                        strtotime(
                            $alert["created_at"]
                        )
                    );

                    ?>

                    &nbsp;&nbsp;

                    <span class="type">

                        <?php

                        echo htmlspecialchars(
                            $alert["alert_type"]
                        );

                        ?>

                    </span>

                </div>


            </div>


            <div class="alert-actions">


                <?php if ($alert["status"] === "Active"): ?>

                    <a
                        href="alerts.php?close=<?php
                        echo $alert["id"];
                        ?>"
                        class="close-alert">

                        Close

                    </a>

                <?php endif; ?>


                <a
                    href="alerts.php?delete=<?php
                    echo $alert["id"];
                    ?>"
                    class="delete-alert"
                    onclick="
                    return confirm(
                        'Delete this alert?'
                    );
                    ">

                    Delete

                </a>


            </div>


        </div>


    <?php endforeach; ?>


    <?php if (count($alerts) === 0): ?>

        <div class="empty">

            No alerts available.

        </div>

    <?php endif; ?>


    </div>

</section>



<footer>

    <span>
        © 2026 ClimateOS
    </span>

    <span>
        Pune Climate Risk Monitoring System
    </span>

</footer>


</main>

</div>


</body>

</html>