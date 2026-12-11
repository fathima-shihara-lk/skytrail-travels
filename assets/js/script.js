document.addEventListener("DOMContentLoaded", function () {

    console.log("SkyTrail Travels website loaded");

    const buttons = document.querySelectorAll(".btn");

    buttons.forEach(function (button) {
        button.addEventListener("click", function () {
            console.log("Website button selected");
        });
    });

});
