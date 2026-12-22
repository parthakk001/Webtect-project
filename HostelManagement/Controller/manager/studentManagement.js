/* =========================================================
   studentManagement.js
   View: studentManagement.html
   Model: student/addStudent.php, fetchAllStudents.php,
          updateStudent.php, deleteStudent.php
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    var studentFields = ["student_id", "full_name", "email", "phone", "gender", "dob",
                         "department", "admission_date", "guardian_name", "guardian_phone", "address"];

    var form = document.getElementById("studentForm");
    var message = document.getElementById("message");
    var recordsSection = document.getElementById("recordsSection");
    var tableBody = document.getElementById("studentTableBody");
    var emptyMessage = document.getElementById("emptyMessage");

    var studentList = [];   // Model theke ana shob student ekhane thakbe


    /* ---------- Form theke data neya ---------- */
    function getStudentData() {
        var student = {};

        for (var i = 0; i < studentFields.length; i++) {
            student[studentFields[i]] = form.elements[studentFields[i]].value.trim();
        }
        return student;
    }


    /* ---------- Validation (error thakle text return kore, na thakle "") ---------- */
    function validateStudent(s) {
        if (isEmpty(s.student_id) || isEmpty(s.full_name)) {
            return "Student ID and Full Name are required.";
        }
        if (s.email !== "" && !isValidEmail(s.email)) {
            return "Please enter a valid email address.";
        }
        if (s.phone !== "" && !isValidPhone(s.phone)) {
            return "Please enter a valid phone number.";
        }
        if (s.guardian_phone !== "" && !isValidPhone(s.guardian_phone)) {
            return "Please enter a valid guardian phone number.";
        }
        if (s.dob !== "" && new Date(s.dob) > new Date()) {
            return "Date of birth cannot be in the future.";
        }
        return "";
    }


    /* ---------- Table render ---------- */
    function renderStudents() {
        var html = "";

        for (var i = 0; i < studentList.length; i++) {
            var s = studentList[i];

            html += "<tr>" +
                "<td>" + escapeHtml(s.student_id) + "</td>" +
                "<td>" + escapeHtml(s.full_name) + "</td>" +
                "<td>" + escapeHtml(s.email) + "</td>" +
                "<td>" + escapeHtml(s.phone) + "</td>" +
                "<td>" + escapeHtml(s.gender) + "</td>" +
                "<td>" + escapeHtml(s.department) + "</td>" +
                "<td>" + rowButtons(s.student_id) + "</td>" +
                "</tr>";
        }

        tableBody.innerHTML = html;
        recordsSection.hidden = false;
        emptyMessage.hidden = studentList.length !== 0;
    }


    /* ---------- Model theke shob student ana ---------- */
    function loadStudents() {
        return callModel("student/fetchAllStudents.php").then(function (res) {
            if (!res.success) {
                showMessage(message, res.message || "Could not load students.", "error");
                return -1;
            }

            studentList = res.data || [];
            renderStudents();
            return studentList.length;
        });
    }


    /* ---------- Add ---------- */
    document.getElementById("addStudent").addEventListener("click", function () {
        var student = getStudentData();
        var error = validateStudent(student);

        if (error !== "") {
            showMessage(message, error, "error");
            return;
        }

        callModel("student/addStudent.php", makeFormData(student)).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                form.reset();
                loadStudents();
            }
        });
    });


    /* ---------- View ---------- */
    document.getElementById("viewStudents").addEventListener("click", function () {
        loadStudents().then(function (total) {
            if (total >= 0) {
                showMessage(message, "Total student records: " + total, "success");
                scrollToElement(recordsSection);
            }
        });
    });


    /* ---------- Update ---------- */
    document.getElementById("updateStudent").addEventListener("click", function () {
        var student = getStudentData();
        var error = validateStudent(student);

        if (error !== "") {
            showMessage(message, error, "error");
            return;
        }

        callModel("student/updateStudent.php", makeFormData(student)).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                form.reset();
                loadStudents();
            }
        });
    });


    /* ---------- Delete (common function: form button ar row button duto e use kore) ---------- */
    function deleteStudentById(id) {
        if (isEmpty(id)) {
            showMessage(message, "Please enter the Student ID to delete.", "error");
            return;
        }
        if (!confirm("Are you sure you want to delete this student?")) {
            return;
        }

        callModel("student/deleteStudent.php", makeFormData({ student_id: id })).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                if (form.elements["student_id"].value.trim() === id) {
                    form.reset();
                }
                loadStudents();
            }
        });
    }

    document.getElementById("deleteStudent").addEventListener("click", function () {
        deleteStudentById(form.elements["student_id"].value.trim());
    });


    /* ---------- Table er Edit / Delete button (event delegation) ---------- */
    tableBody.addEventListener("click", function (event) {
        var button = event.target.closest("button");

        if (!button) {
            return;
        }

        var id = button.dataset.id;

        if (button.dataset.action === "edit") {
            for (var i = 0; i < studentList.length; i++) {
                if (String(studentList[i].student_id) === id) {
                    fillForm(form, studentFields, studentList[i]);
                    showMessage(message, "Student loaded. Change the information and click Update Student.", "success");
                    scrollToElement(form);
                    break;
                }
            }
        }

        if (button.dataset.action === "delete") {
            deleteStudentById(id);
        }
    });
});
