<?php

session_start();

if (!isset($_SESSION["citizen_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$citizen_name  = $_SESSION["citizen_name"] ?? "Citizen";
$citizen_email = $_SESSION["citizen_email"] ?? "Not Available";
$citizen_area  = $_SESSION["citizen_area"] ?? "Pune";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | ClimateOS</title>

<link rel="stylesheet" href="../css/citizen.css">

<style>

/* =====================================================
   ATTRACTIVE CLIMATEOS BACKGROUND
===================================================== */

html,
body {
    min-height: 100%;
}

body {

    margin: 0;

    font-family: Arial, Helvetica, sans-serif;

    background:
        radial-gradient(
            circle at 10% 20%,
            rgba(34, 197, 94, 0.18),
            transparent 30%
        ),
        radial-gradient(
            circle at 90% 15%,
            rgba(14, 165, 233, 0.20),
            transparent 32%
        ),
        radial-gradient(
            circle at 50% 100%,
            rgba(16, 185, 129, 0.14),
            transparent 35%
        ),
        linear-gradient(
            135deg,
            #eafaf1 0%,
            #eef8ff 50%,
            #e8f5f0 100%
        );

    color: #111827 !important;

    min-height: 100vh;

    position: relative;

    overflow-x: hidden;
}


/* =====================================================
   BACKGROUND DECORATION
===================================================== */

body::before {

    content: "";

    position: fixed;

    width: 300px;
    height: 300px;

    border-radius: 50%;

    background: rgba(34, 197, 94, 0.10);

    top: -120px;
    left: -100px;

    filter: blur(5px);

    z-index: -1;
}

body::after {

    content: "";

    position: fixed;

    width: 350px;
    height: 350px;

    border-radius: 50%;

    background: rgba(14, 165, 233, 0.10);

    right: -130px;
    bottom: -130px;

    filter: blur(5px);

    z-index: -1;
}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.profile-container {

    width: 100%;

    max-width: 950px;

    margin: 55px auto;

    padding: 0 20px;

    box-sizing: border-box;
}


/* =====================================================
   PROFILE CARD
===================================================== */

.profile-card {

    background: rgba(255, 255, 255, 0.94) !important;

    border-radius: 24px;

    padding: 35px;

    border: 1px solid rgba(255, 255, 255, 0.9);

    box-shadow:
        0 25px 60px rgba(15, 23, 42, 0.12),
        0 8px 20px rgba(16, 185, 129, 0.08);

    color: #111827 !important;

    backdrop-filter: blur(12px);

    position: relative;

    overflow: hidden;
}


/* Top green-blue line */

.profile-card::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 5px;

    background: linear-gradient(
        90deg,
        #16a34a,
        #0ea5e9,
        #14b8a6
    );
}


/* =====================================================
   PROFILE HEADER
===================================================== */

.profile-header {

    display: flex;

    align-items: center;

    gap: 20px;

    margin-bottom: 30px;

    padding-bottom: 22px;

    border-bottom: 1px solid #e5e7eb;
}


/* =====================================================
   PROFILE ICON
===================================================== */

.profile-icon {

    width: 82px;
    height: 82px;

    min-width: 82px;

    border-radius: 50%;

    background: linear-gradient(
        135deg,
        #dcfce7,
        #dbeafe
    );

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 42px;

    box-shadow:
        0 8px 20px rgba(16, 185, 129, 0.15);

    border: 4px solid #ffffff;
}


/* =====================================================
   HEADER TEXT
===================================================== */

.profile-header h2 {

    margin: 0;

    font-size: 30px;

    color: #0f172a !important;

    font-weight: 700;
}

.profile-header p {

    margin-top: 7px;

    color: #64748b !important;

    font-size: 15px;
}


/* =====================================================
   PROFILE INFORMATION GRID
===================================================== */

.profile-info {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 20px;
}


/* =====================================================
   INFO BOX
===================================================== */

.info-box {

    background: linear-gradient(
        135deg,
        #f8fafc,
        #ffffff
    ) !important;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    padding: 21px;

    transition: all 0.25s ease;

    position: relative;
}

.info-box:hover {

    transform: translateY(-4px);

    border-color: #a7f3d0;

    box-shadow:
        0 10px 25px rgba(15, 23, 42, 0.08);
}


/* =====================================================
   LABEL
===================================================== */

.info-box label {

    display: block;

    font-size: 13px;

    font-weight: 600;

    color: #64748b !important;

    margin-bottom: 9px;

    letter-spacing: 0.2px;
}


/* =====================================================
   VALUE
===================================================== */

.info-box p {

    margin: 0;

    font-size: 18px;

    font-weight: 700;

    color: #111827 !important;
}


/* =====================================================
   AREA BOX
===================================================== */

.area-box {

    margin-top: 22px;

    background:
        linear-gradient(
            135deg,
            #eff6ff,
            #ecfdf5
        ) !important;

    border: 1px solid #bfdbfe;

    border-radius: 16px;

    padding: 22px;

    position: relative;

    overflow: hidden;
}

.area-box::after {

    content: "🌍";

    position: absolute;

    right: 25px;
    bottom: 8px;

    font-size: 55px;

    opacity: 0.10;
}

.area-box h3 {

    margin-top: 0;

    margin-bottom: 8px;

    color: #1e40af !important;

    font-size: 19px;
}

.area-box p {

    color: #1f2937 !important;

    margin-bottom: 0;

    line-height: 1.6;

    font-size: 15px;
}

.area-box strong {

    color: #047857 !important;
}


/* =====================================================
   MOBILE RESPONSIVE
===================================================== */

@media (max-width: 700px) {

    .profile-container {

        margin: 25px auto;

        padding: 0 12px;
    }

    .profile-card {

        padding: 22px;

        border-radius: 18px;
    }

    .profile-info {

        grid-template-columns: 1fr;
    }

    .profile-header {

        flex-direction: column;

        text-align: center;
    }

    .profile-header h2 {

        font-size: 25px;
    }

}

</style>

</head>


<body>

<main>

<div class="profile-container">

    <div class="profile-card">

        <!-- PROFILE HEADER -->

        <div class="profile-header">

            <div class="profile-icon">
                👤
            </div>

            <div>

                <h2>
                    My Profile
                </h2>

                <p>
                    ClimateOS Citizen Account
                </p>

            </div>

        </div>


        <!-- PROFILE INFORMATION -->

        <div class="profile-info">


            <!-- NAME -->

            <div class="info-box">

                <label>
                    👤 Full Name
                </label>

                <p>
                    <?php echo htmlspecialchars($citizen_name); ?>
                </p>

            </div>


            <!-- EMAIL -->

            <div class="info-box">

                <label>
                    📧 Email
                </label>

                <p>
                    <?php echo htmlspecialchars($citizen_email); ?>
                </p>

            </div>


            <!-- AREA -->

            <div class="info-box">

                <label>
                    📍 Registered Area
                </label>

                <p>
                    <?php echo htmlspecialchars($citizen_area); ?>
                </p>

            </div>


            <!-- STATUS -->

            <div class="info-box">

                <label>
                    🟢 Account Status
                </label>

                <p>
                    Active
                </p>

            </div>


        </div>


        <!-- AREA INFORMATION -->

        <div class="area-box">

            <h3>
                📍 Your ClimateOS Area
            </h3>

            <p>

                Your registered area is

                <strong>
                    <?php echo htmlspecialchars($citizen_area); ?>
                </strong>.

                Climate alerts and safety information will be
                shown according to your registered area.

            </p>

        </div>


    </div>

</div>

</main>

</body>

</html>