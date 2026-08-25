<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Welcome | ClimateOS</title>

<style>

/* =====================================================
   RESET
===================================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


/* =====================================================
   BODY
===================================================== */

body {

    min-height: 100vh;

    overflow: hidden;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background:
        radial-gradient(
            circle at 50% 35%,
            #123b4a 0%,
            #071923 35%,
            #020810 75%,
            #010409 100%
        );

    color: white;

    display: flex;

    align-items: center;

    justify-content: center;

    position: relative;
}


/* =====================================================
   BACKGROUND GRID
===================================================== */

.background-grid {

    position: absolute;

    inset: 0;

    background-image:

        linear-gradient(
            rgba(0, 229, 255, 0.035) 1px,
            transparent 1px
        ),

        linear-gradient(
            90deg,
            rgba(0, 229, 255, 0.035) 1px,
            transparent 1px
        );

    background-size: 55px 55px;

    mask-image:
        linear-gradient(
            to bottom,
            transparent,
            black 25%,
            black 75%,
            transparent
        );
}


/* =====================================================
   GLOW
===================================================== */

.glow {

    position: absolute;

    width: 500px;
    height: 500px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(0, 255, 200, 0.12),
            transparent 70%
        );

    top: 8%;

    left: 50%;

    transform: translateX(-50%);

    pointer-events: none;
}


/* =====================================================
   WELCOME CONTENT
===================================================== */

.welcome-content {

    position: relative;

    z-index: 5;

    text-align: center;

    margin-top: 250px;

    transition:
        opacity 0.8s ease,
        transform 0.8s ease;
}


/* =====================================================
   SMALL LABEL
===================================================== */

.label {

    display: inline-block;

    padding: 9px 18px;

    border:
        1px solid
        rgba(0, 229, 255, 0.35);

    border-radius: 30px;

    color: #67e8f9;

    font-size: 11px;

    letter-spacing: 3px;

    text-transform: uppercase;

    margin-bottom: 25px;

    background:
        rgba(0, 229, 255, 0.05);
}


/* =====================================================
   MAIN TITLE
===================================================== */

h1 {

    font-size:
        clamp(42px, 7vw, 82px);

    line-height: 0.95;

    font-weight: 800;

    letter-spacing: -3px;

    margin-bottom: 20px;

    text-shadow:
        0 0 30px
        rgba(0, 255, 255, 0.15);
}


h1 span {

    color: #22d3ee;
}


/* =====================================================
   MESSAGE
===================================================== */

.message {

    font-size: 17px;

    color: #9fb8c5;

    max-width: 650px;

    margin: auto;

    line-height: 1.7;
}


/* =====================================================
   PULL INSTRUCTION
===================================================== */

.instruction {

    margin-top: 35px;

    color: #6ee7b7;

    font-size: 12px;

    letter-spacing: 2px;

    text-transform: uppercase;

    animation: pulse 2s infinite;
}


@keyframes pulse {

    0%,
    100% {

        opacity: 0.45;
    }

    50% {

        opacity: 1;
    }
}


/* =====================================================
   LAMP AREA
===================================================== */

.lamp-area {

    position: absolute;

    top: 0;

    left: 50%;

    transform: translateX(-50%);

    width: 260px;

    height: 430px;

    z-index: 10;
}


/* =====================================================
   CEILING WIRE
===================================================== */

.ceiling-wire {

    width: 3px;

    height: 80px;

    background:
        linear-gradient(
            to bottom,
            #7d8b91,
            #303a40
        );

    margin: auto;
}


/* =====================================================
   LAMP HOLDER
===================================================== */

.lamp-holder {

    width: 65px;

    height: 28px;

    background:
        linear-gradient(
            90deg,
            #273238,
            #66757d,
            #273238
        );

    border-radius:
        8px 8px 3px 3px;

    margin: auto;

    box-shadow:
        0 5px 15px
        rgba(0,0,0,0.5);
}


/* =====================================================
   LAMP SHADE
===================================================== */

.lamp-shade {

    width: 150px;

    height: 95px;

    margin: -3px auto 0;

    background:
        linear-gradient(
            145deg,
            #1f2937,
            #0f172a
        );

    clip-path:
        polygon(
            20% 0,
            80% 0,
            100% 100%,
            0 100%
        );

    border-bottom:
        5px solid #334155;

    position: relative;

    filter:
        drop-shadow(
            0 15px 30px
            rgba(0,0,0,0.6)
        );
}


/* =====================================================
   BULB
===================================================== */

.bulb {

    position: absolute;

    width: 42px;

    height: 42px;

    border-radius: 50%;

    left: 50%;

    top: 62px;

    transform: translateX(-50%);

    background: #374151;

    transition:
        background 0.4s ease,
        box-shadow 0.4s ease;
}


/* =====================================================
   LIGHT ON
===================================================== */

.lamp-on .bulb {

    background: #fff7b2;

    box-shadow:

        0 0 20px #fff7b2,

        0 0 60px #fde68a,

        0 0 130px
        rgba(253, 230, 138, 0.9);
}


/* =====================================================
   LIGHT CONE
===================================================== */

.light-cone {

    position: absolute;

    width: 500px;

    height: 500px;

    left: 50%;

    top: 115px;

    transform:
        translateX(-50%);

    background:
        radial-gradient(
            ellipse at top,
            rgba(255, 239, 170, 0.22),
            rgba(255, 239, 170, 0.08) 30%,
            transparent 70%
        );

    opacity: 0;

    transition:
        opacity 0.8s ease;

    pointer-events: none;
}


.lamp-on .light-cone {

    opacity: 1;
}


/* =====================================================
   PULL CORD
===================================================== */

.pull-cord {

    position: absolute;

    top: 190px;

    left: calc(50% + 78px);

    width: 3px;

    height: 120px;

    background:
        linear-gradient(
            to bottom,
            #d1d5db,
            #6b7280
        );

    cursor: pointer;

    transform-origin:
        top center;

    z-index: 20;

    transition:
        transform 0.25s ease;
}


/* =====================================================
   CORD HANDLE
===================================================== */

.pull-cord::after {

    content: "";

    position: absolute;

    bottom: -12px;

    left: 50%;

    transform:
        translateX(-50%);

    width: 18px;

    height: 28px;

    border-radius: 50%;

    background:
        linear-gradient(
            145deg,
            #14b8a6,
            #0f766e
        );

    box-shadow:
        0 0 15px
        rgba(20,184,166,0.4);
}


/* =====================================================
   CORD HOVER
===================================================== */

.pull-cord:hover {

    transform:
        scaleY(1.08);
}


/* =====================================================
   PULLED
===================================================== */

.pulled {

    transform:
        scaleY(0.72);
}


/* =====================================================
   SUCCESS MESSAGE
===================================================== */

.success-message {

    position: fixed;

    top: 58%;

    left: 50%;

    transform:
        translate(-50%, -50%)
        scale(0.7);

    opacity: 0;

    z-index: 50;

    text-align: center;

    pointer-events: none;

    transition:
        all 0.8s ease;
}


.success-message.show {

    opacity: 1;

    transform:
        translate(-50%, -50%)
        scale(1);
}


.success-message h2 {

    font-size:
        clamp(28px, 5vw, 55px);

    color: white;

    text-shadow:
        0 0 30px
        rgba(34,211,238,0.6);
}


.success-message span {

    color: #22d3ee;
}


/* =====================================================
   EXIT ANIMATION
===================================================== */

.page-exit {

    animation:
        fadeAway 1.2s forwards;
}


@keyframes fadeAway {

    to {

        opacity: 0;

        transform:
            scale(1.08);
    }
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    .lamp-area {

        transform:
            translateX(-50%)
            scale(0.8);

        transform-origin:
            top center;
    }

    .welcome-content {

        margin-top: 220px;

        padding: 20px;
    }

    h1 {

        letter-spacing: -1px;
    }

    .pull-cord {

        left:
            calc(50% + 65px);
    }
}

</style>

</head>


<body>


<!-- =====================================================
     BACKGROUND
===================================================== -->

<div class="background-grid"></div>

<div class="glow"></div>


<!-- =====================================================
     HANGING LAMP
===================================================== -->

<div
    class="lamp-area"
    id="lampArea"
>

    <div class="ceiling-wire"></div>

    <div class="lamp-holder"></div>

    <div class="lamp-shade">

        <div class="bulb"></div>

    </div>

    <div class="light-cone"></div>

</div>


<!-- =====================================================
     PULL CORD
===================================================== -->

<div
    class="pull-cord"
    id="pullCord"
    title="Pull the cord"
></div>


<!-- =====================================================
     WELCOME CONTENT
===================================================== -->

<div
    class="welcome-content"
    id="welcomeContent"
>

    <div class="label">

        🌍 PUNE CLIMATE COMMAND CENTER

    </div>


    <h1>

        Welcome to

        <span>
            SIH Project
        </span>

    </h1>


    <p class="message">

        A smarter way to monitor climate risks,
        protect citizens and build a
        climate-ready Pune.

    </p>


    <div class="instruction">

        ↓ Pull the cord to enter ClimateOS ↓

    </div>

</div>


<!-- =====================================================
     SUCCESS MESSAGE
===================================================== -->

<div
    class="success-message"
    id="successMessage"
>

    <h2>

        Welcome to

        <span>
            ClimateOS
        </span>

    </h2>

</div>


<script>

/* =====================================================
   ELEMENTS
===================================================== */

const pullCord =
    document.getElementById("pullCord");

const lampArea =
    document.getElementById("lampArea");

const welcomeContent =
    document.getElementById("welcomeContent");

const successMessage =
    document.getElementById("successMessage");


/* =====================================================
   STATE
===================================================== */

let pulled = false;


/* =====================================================
   ENTER CLIMATEOS
===================================================== */

function enterClimateOS() {

    if (pulled) {

        return;
    }

    pulled = true;


    /* Pull animation */

    pullCord.classList.add("pulled");


    /* Turn lamp ON */

    setTimeout(function () {

        lampArea.classList.add("lamp-on");

    }, 250);


    /* Hide welcome content */

    setTimeout(function () {

        welcomeContent.style.opacity = "0";

        welcomeContent.style.transform =
            "translateY(30px)";

    }, 700);


    /* Show ClimateOS message */

    setTimeout(function () {

        successMessage.classList.add("show");

    }, 1100);


    /* Exit animation */

    setTimeout(function () {

        document.body.classList.add("page-exit");

    }, 2300);


    /* =================================================
       FINAL REDIRECT

       YOUR MAIN FILE IS index.php
    ================================================= */

    setTimeout(function () {

        window.location.href = "index.php";

    }, 3400);

}


/* =====================================================
   CORD CLICK
===================================================== */

pullCord.addEventListener(
    "click",
    enterClimateOS
);


/* =====================================================
   KEYBOARD SUPPORT
===================================================== */

document.addEventListener(
    "keydown",
    function(event) {

        if (
            event.key === "Enter" ||
            event.key === " "
        ) {

            enterClimateOS();

        }

    }
);
/* =================================================
   FINAL REDIRECT
================================================= */

setTimeout(function () {

    window.location.href = "index.php?from_welcome=1";

}, 3400);

</script>


</body>

</html>