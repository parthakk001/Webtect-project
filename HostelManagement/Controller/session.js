// Session countdown shown in the sidebar. When it reaches 0 the user is logged out.
(function () {
    var box = document.getElementById("sessionTimer");
    if (!box) return;

    var left = parseInt(box.getAttribute("data-remaining"), 10);
    var role = box.getAttribute("data-role");

    function show() {
        var minutes = Math.floor(left / 60);
        var seconds = left % 60;
        box.textContent = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
    }

    show();
    var timer = setInterval(function () {
        left--;
        if (left <= 0) {
            clearInterval(timer);
            window.location.href = "../Model/logout.php?expired=1&role=" + role;
        } else {
            show();
        }
    }, 1000);
})();
