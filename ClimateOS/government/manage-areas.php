<?php

session_start();

if (!isset($_SESSION["government_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";


/* DELETE AREA */

if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    mysqli_query(
        $conn,
        "DELETE FROM pune_areas WHERE id = $id"
    );

    header("Location: manage-areas.php");
    exit;
}


/* ADD / UPDATE AREA */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = isset($_POST["id"])
        ? (int)$_POST["id"]
        : 0;

    $area_name = mysqli_real_escape_string(
        $conn,
        $_POST["area_name"]
    );

    $risk_score = (int)$_POST["risk_score"];

    $risk_type = mysqli_real_escape_string(
        $conn,
        $_POST["risk_type"]
    );

    $population = mysqli_real_escape_string(
        $conn,
        $_POST["population"]
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST["status"]
    );


    /* UPDATE */

    if ($id > 0) {

        $sql = "
            UPDATE pune_areas SET
            area_name='$area_name',
            risk_score='$risk_score',
            risk_type='$risk_type',
            population='$population',
            status='$status'
            WHERE id=$id
        ";

    }

    /* INSERT */

    else {

        $sql = "
            INSERT INTO pune_areas
            (
                area_name,
                risk_score,
                risk_type,
                population,
                status
            )
            VALUES
            (
                '$area_name',
                '$risk_score',
                '$risk_type',
                '$population',
                '$status'
            )
        ";

    }


    mysqli_query($conn, $sql);

    header("Location: manage-areas.php");

    exit;
}


/* EDIT DATA */

$editArea = null;

if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM pune_areas WHERE id=$id"
    );

    $editArea = mysqli_fetch_assoc($result);
}


/* GET ALL AREAS */

$areas = [];

$result = mysqli_query(
    $conn,
    "SELECT * FROM pune_areas ORDER BY risk_score DESC"
);

while ($row = mysqli_fetch_assoc($result)) {

    $areas[] = $row;

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
Manage Pune Areas | ClimateOS
</title>

<link rel="stylesheet"
      href="../css/manage-areas.css">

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


    <a href="#"
       class="menu-item">

        ⚠️ Alerts

        <b>4</b>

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
       class="menu-item active">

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
            Pune / Government / Pune Areas
        </p>

        <h1>
            Manage Pune Areas
        </h1>

        <p class="subtitle">
            Manage area-wise climate risk information
        </p>

    </div>


    <div class="profile">

        <div class="live">

            <span></span>

            LIVE

        </div>

        <div class="notification">
            🔔
            <b>4</b>
        </div>

        <div class="avatar">
            P
        </div>

    </div>

</header>



<!-- FORM -->

<section class="form-section">

    <div class="section-heading">

        <h2>

            <?php

            echo $editArea
                ? "Edit Pune Area"
                : "Add New Pune Area";

            ?>

        </h2>

        <p>
            Enter climate risk information
        </p>

    </div>


    <form method="POST"
          class="area-form">


        <?php if ($editArea): ?>

            <input type="hidden"
                   name="id"
                   value="<?php echo $editArea["id"]; ?>">

        <?php endif; ?>


        <div class="form-grid">


            <div class="form-group">

                <label>
                    Area Name
                </label>

                <input
                    type="text"
                    name="area_name"
                    placeholder="Example: Viman Nagar"
                    required
                    value="<?php
                    echo $editArea
                        ? htmlspecialchars(
                            $editArea["area_name"]
                        )
                        : "";
                    ?>">

            </div>


            <div class="form-group">

                <label>
                    Risk Score (0-100)
                </label>

                <input
                    type="number"
                    name="risk_score"
                    min="0"
                    max="100"
                    placeholder="Example: 75"
                    required
                    value="<?php
                    echo $editArea
                        ? $editArea["risk_score"]
                        : "";
                    ?>">

            </div>


            <div class="form-group">

                <label>
                    Risk Type
                </label>

                <input
                    type="text"
                    name="risk_type"
                    placeholder="Flood Risk / Heat Risk"
                    required
                    value="<?php
                    echo $editArea
                        ? htmlspecialchars(
                            $editArea["risk_type"]
                        )
                        : "";
                    ?>">

            </div>


            <div class="form-group">

                <label>
                    Population
                </label>

                <input
                    type="text"
                    name="population"
                    placeholder="Example: 2.5 Lakh"
                    required
                    value="<?php
                    echo $editArea
                        ? htmlspecialchars(
                            $editArea["population"]
                        )
                        : "";
                    ?>">

            </div>


            <div class="form-group">

                <label>
                    Status
                </label>

                <select name="status"
                        required>

                    <option value="">
                        Select Status
                    </option>

                    <option value="High"
                        <?php
                        if (
                            $editArea &&
                            $editArea["status"] === "High"
                        ) echo "selected";
                        ?>>
                        High
                    </option>

                    <option value="Moderate"
                        <?php
                        if (
                            $editArea &&
                            $editArea["status"] === "Moderate"
                        ) echo "selected";
                        ?>>
                        Moderate
                    </option>

                    <option value="Low"
                        <?php
                        if (
                            $editArea &&
                            $editArea["status"] === "Low"
                        ) echo "selected";
                        ?>>
                        Low
                    </option>

                </select>

            </div>


        </div>


        <div class="form-buttons">

            <button type="submit"
                    class="save-btn">

                <?php

                echo $editArea
                    ? "Update Area"
                    : "Add Area";

                ?>

            </button>


            <?php if ($editArea): ?>

                <a href="manage-areas.php"
                   class="cancel-btn">

                    Cancel

                </a>

            <?php endif; ?>

        </div>


    </form>

</section>



<!-- AREA TABLE -->

<section class="table-section">


    <div class="table-heading">

        <div>

            <h2>
                Pune Area Records
            </h2>

            <p>
                <?php echo count($areas); ?>
                monitored areas
            </p>

        </div>


        <button
            onclick="location.reload()">

            ↻ Refresh

        </button>

    </div>


    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>
                        #
                    </th>

                    <th>
                        Area
                    </th>

                    <th>
                        Risk Score
                    </th>

                    <th>
                        Risk Type
                    </th>

                    <th>
                        Population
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


            <?php foreach ($areas as $area): ?>


                <tr>


                    <td>
                        <?php echo $area["id"]; ?>
                    </td>


                    <td>

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $area["area_name"]
                            );

                            ?>

                        </strong>

                    </td>


                    <td>

                        <span class="score">

                            <?php

                            echo $area["risk_score"];

                            ?>

                            /100

                        </span>

                    </td>


                    <td>

                        <?php

                        echo htmlspecialchars(
                            $area["risk_type"]
                        );

                        ?>

                    </td>


                    <td>

                        <?php

                        echo htmlspecialchars(
                            $area["population"]
                        );

                        ?>

                    </td>


                    <td>

                        <span class="status
                            <?php

                            echo strtolower(
                                $area["status"]
                            );

                            ?>">

                            <?php

                            echo htmlspecialchars(
                                $area["status"]
                            );

                            ?>

                        </span>

                    </td>


                    <td>

                        <a
                            class="edit"
                            href="manage-areas.php?edit=<?php
                            echo $area["id"];
                            ?>">

                            Edit

                        </a>


                        <a
                            class="delete"
                            href="manage-areas.php?delete=<?php
                            echo $area["id"];
                            ?>"
                            onclick="
                            return confirm(
                                'Are you sure you want to delete this area?'
                            );
                            ">

                            Delete

                        </a>

                    </td>


                </tr>


            <?php endforeach; ?>


            <?php if (count($areas) === 0): ?>

                <tr>

                    <td colspan="7"
                        class="empty">

                        No areas found.

                    </td>

                </tr>

            <?php endif; ?>


            </tbody>

        </table>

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