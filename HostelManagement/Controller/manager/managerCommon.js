/* =========================================================
   managerCommon.js
   Shob manager page e common helper (age load hobe).
   - Model er sathe kotha bolar wrapper (callModel)
   - message, validation helper, table helper
   - session guard + logout
   ========================================================= */

var MODEL_PATH = "../../Model/";      // View/manager/ theke Model/ er path
var LOGIN_PAGE = "../login.php?role=manager";     // View/login.php
var REQUIRE_LOGIN = true;             // development e login chara test korte false koro


/* ---------- 1. Model er sathe kotha bola ---------- */

/*
   Model theke shob response ei format e ashbe:
   { "success": true/false, "message": "text", "data": ... }

   callModel("student/addStudent.php", formData)  -> POST
   callModel("student/fetchAllStudents.php")      -> GET
   Return kore Promise, kokhono reject kore na.
*/
function callModel(file, formData) {
    var options = { method: "GET" };

    if (formData) {
        options = { method: "POST", body: formData };
    }

    return fetch(MODEL_PATH + file, options)
        .then(function (response) {
            return response.json();
        })
        .catch(function () {
            return { success: false, message: "Server error. Please try again." };
        });
}

/* Normal object ke FormData e convert kore (PHP te $_POST e pabe) */
function makeFormData(obj) {
    var formData = new FormData();

    for (var key in obj) {
        formData.append(key, obj[key]);
    }
    return formData;
}


/* ---------- 2. Message ---------- */

/* type = "success" ba "error"  (CSS: .message.success / .message.error) */
function showMessage(box, text, type) {
    if (box) {
        box.textContent = text;
        box.className = "message " + type;
    }
}

function clearMessage(box) {
    if (box) {
        box.textContent = "";
        box.className = "message";
    }
}


/* ---------- 3. Validation helper ---------- */

function isEmpty(value) {
    return String(value).trim() === "";
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
    return /^\+?[0-9]{10,14}$/.test(phone.replace(/[\s-]/g, ""));
}


/* ---------- 4. Form ar Table helper ---------- */

/* Object er value gulo form e boshay (edit er somoy) */
function fillForm(form, fields, obj) {
    for (var i = 0; i < fields.length; i++) {
        var name = fields[i];
        form.elements[name].value = (obj[name] === null || obj[name] === undefined) ? "" : obj[name];
    }
}

/* Table e dekhanor age text safe kore (XSS theke bachte) */
function escapeHtml(value) {
    return String(value === null || value === undefined ? "" : value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

/* Status ke badge banay: "Paid" -> <span class="status-badge status-paid">Paid</span> */
function statusBadge(status) {
    var cls = "status-" + String(status).toLowerCase();
    return "<span class='status-badge " + cls + "'>" + escapeHtml(status) + "</span>";
}

/* Edit / Delete button er HTML (data-* diye row identify hoy) */
function rowButtons(id) {
    var safeId = escapeHtml(id);
    return "<button type='button' class='row-button edit-button' data-action='edit' data-id='" + safeId + "'>Edit</button>" +
           "<button type='button' class='row-button delete-button' data-action='delete' data-id='" + safeId + "'>Delete</button>";
}

function scrollToElement(element) {
    if (element) {
        element.scrollIntoView({ behavior: "smooth" });
    }
}


/* ---------- 5. Session guard + Logout ---------- */

/* Page load e check kore manager login ache kina; na thakle login page e pathay */
function checkManagerSession() {
    if (!REQUIRE_LOGIN) {
        return;
    }

    callModel("auth/checkSession.php").then(function (res) {
        if (!res.success) {
            window.location.href = LOGIN_PAGE;
        }
    });
}

function setupLogout() {
    var logoutBtn = document.getElementById("logoutBtn");

    if (!logoutBtn) {
        return;
    }

    logoutBtn.addEventListener("click", function (event) {
        event.preventDefault();

        callModel("auth/managerLogout.php", new FormData()).then(function () {
            window.location.href = LOGIN_PAGE;
        });
    });
}

document.addEventListener("DOMContentLoaded", function () {
    checkManagerSession();
    setupLogout();
});
