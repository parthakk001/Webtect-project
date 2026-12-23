// Registration page for all four roles. The same rules are checked again in register.php
var roles = {
    student:    { name: "Student",    idLabel: "Student ID",    max: 10 },
    staff:      { name: "Staff",      idLabel: "Staff ID",      max: 10 },
    manager:    { name: "Manager",    idLabel: "Manager ID",    max: 20 },
    accountant: { name: "Accountant", idLabel: "Accountant ID", max: 20 }
};

var role = new URLSearchParams(window.location.search).get("role");
if (!roles.hasOwnProperty(role)) {
    role = "student";
}
var info = roles[role];
var apiUrl = "../Model/auth/register.php";

function byId(id) {
    return document.getElementById(id);
}

document.title = info.name + " Registration";
byId("pageTitle").textContent = info.name + " Registration";
byId("idLabel").textContent = info.idLabel;
byId("username").placeholder = "Choose your ID";
byId("loginLink").href = "login.php?role=" + role;

function checkForm() {
    var pass = byId("password").value;

    if (byId("fullname").value.trim() === "") return "Please enter your full name.";
    if (!/^\S+@\S+\.\S+$/.test(byId("email").value.trim())) return "Please enter a valid email.";
    if (!/^\d{11}$/.test(byId("phone").value.trim())) return "Phone number must be 11 digits.";
    if (!document.querySelector("input[name=gender]:checked")) return "Please select your gender.";
    var userId = byId("username").value.trim();
    if (!/^[A-Za-z0-9_-]{4,}$/.test(userId) || userId.length > info.max) {
        return info.idLabel + " must be 4-" + info.max + " letters, numbers, - or _ (no spaces).";
    }
    if (pass.length < 6 || !/[A-Z]/.test(pass) || !/[a-z]/.test(pass) || !/[0-9]/.test(pass) || !/[^A-Za-z0-9]/.test(pass)) {
        return "Password needs 6+ characters with a capital letter, small letter, number and symbol.";
    }
    if (pass !== byId("confirmPassword").value) return "Passwords do not match.";
    if (!byId("terms").checked) return "You must agree to the Terms and Conditions.";
    return "";
}

byId("registerForm").addEventListener("submit", function (event) {
    event.preventDefault();
    var error = byId("error");
    error.textContent = checkForm();
    if (error.textContent !== "") {
        return;
    }

    var data = new FormData();
    data.append("role", role);
    data.append("user_id", byId("username").value.trim());
    data.append("full_name", byId("fullname").value.trim());
    data.append("email", byId("email").value.trim());
    data.append("phone", byId("phone").value.trim());
    data.append("gender", document.querySelector("input[name=gender]:checked").id);
    data.append("password", byId("password").value);

    // Get the security token first, then send the form
    fetch(apiUrl)
        .then(function (res) { return res.json(); })
        .then(function (token) {
            data.append("csrf", token.csrf);
            return fetch(apiUrl, { method: "POST", body: data });
        })
        .then(function (res) { return res.json(); })
        .then(function (result) {
            if (result.error) {
                error.textContent = result.error;
                return;
            }
            alert("Registration successful! Please login.");
            window.location.href = "login.php?role=" + role;
        })
        .catch(function () {
            error.textContent = "Could not reach the server. Please try again.";
        });
});
