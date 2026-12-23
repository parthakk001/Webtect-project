// Client-side checks for the login form (the same rules are checked again in login.php)
document.getElementById("loginForm").addEventListener("submit", function (event) {
    var id = document.getElementById("user_id").value.trim();
    var password = document.getElementById("password").value;
    var idError = document.getElementById("idError");
    var passwordError = document.getElementById("passwordError");
    var ok = true;

    idError.textContent = "";
    passwordError.textContent = "";

    if (id === "") {
        idError.textContent = "Please enter your " + idLabel + ".";
        ok = false;
    } else if (!/^[A-Za-z0-9_-]{3,20}$/.test(id)) {
        idError.textContent = "Use 3-20 letters, numbers, - or _ only.";
        ok = false;
    }

    if (password === "") {
        passwordError.textContent = "Please enter your password.";
        ok = false;
    } else if (password.length < 6) {
        passwordError.textContent = "Password must be at least 6 characters.";
        ok = false;
    }

    if (!ok) {
        event.preventDefault();
    }
});
