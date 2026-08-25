document.addEventListener("DOMContentLoaded", function () {

    // DATE

    const dateElement =
        document.getElementById("currentDate");

    if (dateElement) {

        const today = new Date();

        const options = {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        };

        dateElement.textContent =
            today.toLocaleDateString(
                "en-IN",
                options
            );
    }


    // NAVIGATION

    const navItems =
        document.querySelectorAll(".nav-item");

    navItems.forEach(function (item) {

        item.addEventListener(
            "click",
            function () {

                navItems.forEach(
                    function (nav) {

                        nav.classList.remove(
                            "active"
                        );

                    }
                );

                item.classList.add("active");

            }
        );

    });


    // STAT CARD ANIMATION

    const cards =
        document.querySelectorAll(".stat-card");

    cards.forEach(function (card, index) {

        card.style.opacity = "0";

        card.style.transform =
            "translateY(15px)";


        setTimeout(function () {

            card.style.transition =
                "all 0.5s ease";

            card.style.opacity = "1";

            card.style.transform =
                "translateY(0)";

        }, index * 100);

    });


    console.log(
        "ClimateOS Pune Dashboard Loaded"
    );

});