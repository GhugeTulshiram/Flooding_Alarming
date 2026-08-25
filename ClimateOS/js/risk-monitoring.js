document.addEventListener(
    "DOMContentLoaded",
    function () {

        const filter =
            document.getElementById(
                "riskFilter"
            );

        const cards =
            document.querySelectorAll(
                ".risk-zone-card"
            );


        filter.addEventListener(
            "change",
            function () {

                const selected =
                    filter.value;


                cards.forEach(
                    function (card) {

                        const risk =
                            card.dataset.risk;


                        if (
                            selected === "all" ||
                            selected === risk
                        ) {

                            card.style.display =
                                "block";

                            setTimeout(
                                function () {

                                    card.style.opacity =
                                        "1";

                                    card.style.transform =
                                        "translateY(0)";

                                },
                                30
                            );

                        } else {

                            card.style.opacity =
                                "0";

                            card.style.transform =
                                "translateY(10px)";

                            setTimeout(
                                function () {

                                    card.style.display =
                                        "none";

                                },
                                250
                            );

                        }

                    }
                );

            }
        );


        console.log(
            "Pune Risk Monitoring Loaded"
        );

    }
);