// Send the visitor to the login page if not logged in as staff
fetch("../../Model/auth/staffCheckSession.php").then(function (res) {
    if (!res.ok) {
        window.location.href = "../login.php?role=staff";
    }
});
