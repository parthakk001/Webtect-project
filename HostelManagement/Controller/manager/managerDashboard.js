/* =========================================================
   managerDashboard.js
   Dashboard er 4 ta stat card e Model theke number boshay.
   Model: dashboard/getDashboardStats.php
   Response data: { total_students, total_rooms, available_rooms, pending_dues }
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    var message = document.getElementById("dashboardMessage");

    function setNumber(id, value) {
        document.getElementById(id).textContent = value;
    }

    function loadDashboardStats() {
        callModel("dashboard/getDashboardStats.php").then(function (res) {
            if (!res.success) {
                showMessage(message, res.message || "Could not load dashboard data.", "error");
                return;
            }

            var stats = res.data;

            setNumber("totalStudents", stats.total_students);
            setNumber("totalRooms", stats.total_rooms);
            setNumber("availableRooms", stats.available_rooms);
            setNumber("pendingDues", stats.pending_dues);
        });
    }

    loadDashboardStats();
});
