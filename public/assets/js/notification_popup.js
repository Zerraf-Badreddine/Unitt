document.getElementById("view-all-btn").addEventListener("click", function() {
    document.getElementById("popup-notifications").style.display = "block";
    document.getElementById("popup-overlay").style.display = "block";
});

document.getElementById("close-popup-btn").addEventListener("click", function() {
    document.getElementById("popup-notifications").style.display = "none";
    document.getElementById("popup-overlay").style.display = "none";
});

window.addEventListener("click", function(event) {
    if (event.target === document.getElementById("popup-overlay")) {
        document.getElementById("popup-notifications").style.display = "none";
        document.getElementById("popup-overlay").style.display = "none";
    }
});
