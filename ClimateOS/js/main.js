document.addEventListener("DOMContentLoaded", function () {

    console.log("ClimateOS Pune System Started");


    const cards =
        document.querySelectorAll(".portal-card");


    cards.forEach(function (card) {


        card.addEventListener(
            "mousemove",
            function (event) {

                const rect =
                    card.getBoundingClientRect();


                const x =
                    event.clientX - rect.left;

                const y =
                    event.clientY - rect.top;


                const rotateX =
                    ((y / rect.height) - 0.5) * -3;


                const rotateY =
                    ((x / rect.width) - 0.5) * 3;


                card.style.transform =
                    `translateY(-8px)
                     perspective(800px)
                     rotateX(${rotateX}deg)
                     rotateY(${rotateY}deg)`;

            }
        );


        card.addEventListener(
            "mouseleave",
            function () {

                card.style.transform =
                    "translateY(0)";

            }
        );

    });


});