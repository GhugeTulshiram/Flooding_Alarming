<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";


/* GET AREAS FROM DATABASE */

$areas = [];

$sql = "SELECT * FROM pune_areas ORDER BY risk_score DESC";

$result = mysqli_query($conn, $sql);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $areas[] = $row;

    }

}


/* RISK CLASS */

function riskClass($risk)
{
    if ($risk >= 75) {
        return "high";
    } elseif ($risk >= 50) {
        return "moderate";
    } else {
        return "low";
    }
}


/* SUMMARY COUNTS */

$highCount = 0;
$moderateCount = 0;
$lowCount = 0;

foreach ($areas as $area) {

    $risk = (int)$area["risk_score"];

    if ($risk >= 75) {

        $highCount++;

    } elseif ($risk >= 50) {

        $moderateCount++;

    } else {

        $lowCount++;

    }

}

$totalAreas = count($areas);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Pune Risk Map | ClimateOS
    </title>

    <link rel="stylesheet"
          href="../css/risk-map.css">

</head>


<body>


<div class="layout">


<!-- ================= SIDEBAR ================= -->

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

        ▣

        <span>
            Dashboard
        </span>

    </a>


    <a href="risk-map.php"
       class="menu-item active">

        🗺️

        <span>
            Risk Map
        </span>

    </a>


    <a href="#"
       class="menu-item">

        ⚠️

        <span>
            Alerts
        </span>

        <b>
            4
        </b>

    </a>


    <a href="#"
       class="menu-item">

        🚨

        <span>
            Incidents
        </span>

    </a>


    <a href="#"
       class="menu-item">

        👥

        <span>
            Citizens
        </span>

    </a>


    <a href="#"
       class="menu-item">

        🏙️

        <span>
            Pune Areas
        </span>

    </a>


    <div class="menu-title management">
        MANAGEMENT
    </div>


    <a href="#"
       class="menu-item">

        📊

        <span>
            Reports
        </span>

    </a>


    <a href="#"
       class="menu-item">

        ⚙️

        <span>
            Settings
        </span>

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



<!-- ================= MAIN ================= -->

<main class="main">


<!-- TOP BAR -->

<header class="topbar">


    <div>

        <p class="breadcrumb">
            Pune / Government / Risk Map
        </p>


        <h1>
            Pune Risk Monitoring
        </h1>


        <p class="subtitle">
            Environmental Risk Intelligence
        </p>

    </div>



    <div class="profile">


        <div class="live">

            <span></span>

            LIVE

        </div>


        <div class="notification">

            🔔

            <b>
                4
            </b>

        </div>


        <div class="avatar">
            P
        </div>


    </div>


</header>



<!-- ================= FILTER ================= -->

<section class="filter-section">


    <div>

        <h2>
            Pune Area Risk Analysis
        </h2>


        <p>
            Current climate risk conditions across Pune
        </p>

    </div>



    <div class="filters">


        <select id="riskFilter"
                onchange="filterAreas()">

            <option value="all">
                All Risk Levels
            </option>

            <option value="high">
                High Risk
            </option>

            <option value="moderate">
                Moderate Risk
            </option>

            <option value="low">
                Low Risk
            </option>

        </select>


        <button onclick="refreshRisk()">

            ↻ Refresh

        </button>


    </div>


</section>



<!-- ================= SUMMARY ================= -->

<section class="summary">


    <div class="summary-card high-card">

        <span>
            HIGH RISK AREAS
        </span>


        <strong>
            <?php echo $highCount; ?>
        </strong>


        <small>
            Immediate monitoring
        </small>

    </div>



    <div class="summary-card moderate-card">

        <span>
            MODERATE RISK
        </span>


        <strong>
            <?php echo $moderateCount; ?>
        </strong>


        <small>
            Continuous monitoring
        </small>

    </div>



    <div class="summary-card low-card">

        <span>
            LOW RISK
        </span>


        <strong>
            <?php echo $lowCount; ?>
        </strong>


        <small>
            Normal conditions
        </small>

    </div>



    <div class="summary-card">

        <span>
            TOTAL AREAS
        </span>


        <strong>
            <?php echo $totalAreas; ?>
        </strong>


        <small>
            Pune monitored zones
        </small>

    </div>


</section>



<!-- ================= AREA CARDS ================= -->

<section class="areas">


<?php if (count($areas) > 0): ?>


    <?php foreach ($areas as $area): ?>


        <?php

        $risk = (int)$area["risk_score"];

        $class = riskClass($risk);

        ?>


        <div class="area-card <?php echo $class; ?>"
             data-risk="<?php echo $class; ?>">


            <div class="area-top">


                <div>


                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $area["area_name"]
                        );

                        ?>

                    </h3>


                    <p>

                        <?php

                        echo htmlspecialchars(
                            $area["risk_type"]
                        );

                        ?>

                    </p>


                </div>



                <div class="risk-score">


                    <strong>

                        <?php

                        echo $risk;

                        ?>

                    </strong>


                    <span>
                        /100
                    </span>


                </div>


            </div>



            <div class="risk-bar">


                <div
                    style="width: <?php echo $risk; ?>%;">
                </div>


            </div>



            <div class="area-info">


                <div>


                    <span>
                        STATUS
                    </span>


                    <b>

                        <?php

                        echo htmlspecialchars(
                            $area["status"]
                        );

                        ?>

                    </b>


                </div>



                <div>


                    <span>
                        POPULATION
                    </span>


                    <b>

                        <?php

                        echo htmlspecialchars(
                            $area["population"]
                        );

                        ?>

                    </b>


                </div>


            </div>



            <button
                onclick="showArea(
                    '<?php echo htmlspecialchars(
                        $area["area_name"],
                        ENT_QUOTES
                    ); ?>'
                )">

                View Details →

            </button>


        </div>


    <?php endforeach; ?>


<?php else: ?>


    <div class="no-data">

        <h3>
            No Pune Area Data Found
        </h3>

        <p>
            Please add area records in the
            pune_areas table.
        </p>

    </div>


<?php endif; ?>


</section>



<!-- ================= MAP ================= -->

<section class="map-section">


    <div class="map-header">


        <div>


            <h2>
                Pune Risk Map
            </h2>


            <p>
                Area-wise environmental risk visualization
            </p>


        </div>


        <span>
            LIVE DATA
        </span>


    </div>



    <div class="map">


        <div class="map-grid"></div>


        <div class="map-title">
            PUNE
        </div>



        <?php

        $positions = [

            "Kharadi" => ["68%", "25%"],

            "Hadapsar" => ["62%", "65%"],

            "Shivajinagar" => ["46%", "40%"],

            "Kothrud" => ["30%", "62%"],

            "Baner" => ["27%", "27%"],

            "Aundh" => ["37%", "18%"]

        ];

        ?>


        <?php foreach ($areas as $area): ?>


            <?php

            $name = $area["area_name"];

            $risk = (int)$area["risk_score"];

            $class = riskClass($risk);

            $left = "50%";

            $top = "50%";


            if (isset($positions[$name])) {

                $left = $positions[$name][0];

                $top = $positions[$name][1];

            }

            ?>


            <div class="marker marker-<?php echo $class; ?>"
                 style="
                    left: <?php echo $left; ?>;
                    top: <?php echo $top; ?>;
                 "
                 onclick="showArea(
                    '<?php echo htmlspecialchars(
                        $name,
                        ENT_QUOTES
                    ); ?>'
                 )">

                <?php echo htmlspecialchars($name); ?>

            </div>


        <?php endforeach; ?>


    </div>


</section>



<!-- ================= FOOTER ================= -->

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



<!-- ================= JAVASCRIPT ================= -->

<script>


/* FILTER AREAS */

function filterAreas()
{

    const filter =
        document.getElementById(
            "riskFilter"
        ).value;


    const cards =
        document.querySelectorAll(
            ".area-card"
        );


    cards.forEach(function(card)
    {

        if (
            filter === "all" ||
            card.dataset.risk === filter
        )
        {

            card.style.display =
                "block";

        }
        else
        {

            card.style.display =
                "none";

        }

    });

}



/* REFRESH BUTTON */

function refreshRisk()
{

    const button =
        document.querySelector(
            ".filters button"
        );


    button.innerHTML =
        "↻ Updating...";


    setTimeout(function()
    {

        button.innerHTML =
            "✓ Updated";


        setTimeout(function()
        {

            location.reload();

        }, 700);


    }, 1000);

}



/* AREA DETAILS */

function showArea(area)
{

    alert(
        "Pune Area: " +
        area +
        "\n\nDetailed climate analysis will be added in the next module."
    );

}


</script>


</body>

</html>