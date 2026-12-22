/* =========================================================
   roomManagement.js
   View: roomManagement.html
   Model: room/addRoom.php, fetchAllRooms.php,
          updateRoom.php, deleteRoom.php
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    var roomFields = ["room_id", "room_number", "building", "floor_number", "room_type", "room_status"];

    var form = document.getElementById("roomForm");
    var message = document.getElementById("roomMessage");
    var recordsSection = document.getElementById("roomRecordsSection");
    var tableBody = document.getElementById("roomTableBody");
    var emptyRooms = document.getElementById("emptyRooms");

    var roomList = [];   // Model theke ana shob room


    /* ---------- Form theke data neya ---------- */
    function getRoomData() {
        var room = {};

        for (var i = 0; i < roomFields.length; i++) {
            room[roomFields[i]] = form.elements[roomFields[i]].value.trim();
        }
        return room;
    }


    /* ---------- Validation ---------- */
    function validateRoom(r) {
        if (isEmpty(r.room_id) || isEmpty(r.room_number)) {
            return "Room ID and Room Number are required.";
        }
        if (isEmpty(r.building)) {
            return "Building / Block is required.";
        }
        if (isEmpty(r.floor_number) || !/^[0-9]+$/.test(r.floor_number)) {
            return "Floor Number must be a whole number (0 or more).";
        }
        if (isEmpty(r.room_type)) {
            return "Please select a Room Type.";
        }
        if (isEmpty(r.room_status)) {
            return "Please select a Room Status.";
        }
        return "";
    }


    /* ---------- Table render ---------- */
    function renderRooms() {
        var html = "";

        for (var i = 0; i < roomList.length; i++) {
            var r = roomList[i];

            html += "<tr>" +
                "<td>" + escapeHtml(r.room_id) + "</td>" +
                "<td>" + escapeHtml(r.room_number) + "</td>" +
                "<td>" + escapeHtml(r.building) + "</td>" +
                "<td>" + escapeHtml(r.floor_number) + "</td>" +
                "<td>" + escapeHtml(r.room_type) + "</td>" +
                "<td>" + statusBadge(r.room_status) + "</td>" +
                "<td>" + rowButtons(r.room_id) + "</td>" +
                "</tr>";
        }

        tableBody.innerHTML = html;
        recordsSection.hidden = false;
        emptyRooms.hidden = roomList.length !== 0;
    }


    /* ---------- Model theke shob room ana ---------- */
    function loadRooms() {
        return callModel("room/fetchAllRooms.php").then(function (res) {
            if (!res.success) {
                showMessage(message, res.message || "Could not load rooms.", "error");
                return -1;
            }

            roomList = res.data || [];
            renderRooms();
            return roomList.length;
        });
    }


    /* ---------- Add ---------- */
    document.getElementById("addRoom").addEventListener("click", function () {
        var room = getRoomData();
        var error = validateRoom(room);

        if (error !== "") {
            showMessage(message, error, "error");
            return;
        }

        callModel("room/addRoom.php", makeFormData(room)).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                form.reset();
                loadRooms();
            }
        });
    });


    /* ---------- View ---------- */
    document.getElementById("viewRooms").addEventListener("click", function () {
        loadRooms().then(function (total) {
            if (total >= 0) {
                showMessage(message, "Total room records: " + total, "success");
                scrollToElement(recordsSection);
            }
        });
    });


    /* ---------- Update ---------- */
    document.getElementById("updateRoom").addEventListener("click", function () {
        var room = getRoomData();
        var error = validateRoom(room);

        if (error !== "") {
            showMessage(message, error, "error");
            return;
        }

        callModel("room/updateRoom.php", makeFormData(room)).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                form.reset();
                loadRooms();
            }
        });
    });


    /* ---------- Delete (form button ar row button duto e use kore) ---------- */
    function deleteRoomById(id) {
        if (isEmpty(id)) {
            showMessage(message, "Please enter the Room ID to delete.", "error");
            return;
        }
        if (!confirm("Are you sure you want to delete this room?")) {
            return;
        }

        callModel("room/deleteRoom.php", makeFormData({ room_id: id })).then(function (res) {
            showMessage(message, res.message, res.success ? "success" : "error");

            if (res.success) {
                if (form.elements["room_id"].value.trim() === id) {
                    form.reset();
                }
                loadRooms();
            }
        });
    }

    document.getElementById("deleteRoom").addEventListener("click", function () {
        deleteRoomById(form.elements["room_id"].value.trim());
    });


    /* ---------- Table er Edit / Delete button ---------- */
    tableBody.addEventListener("click", function (event) {
        var button = event.target.closest("button");

        if (!button) {
            return;
        }

        var id = button.dataset.id;

        if (button.dataset.action === "edit") {
            for (var i = 0; i < roomList.length; i++) {
                if (String(roomList[i].room_id) === id) {
                    fillForm(form, roomFields, roomList[i]);
                    showMessage(message, "Room loaded. Change the information and click Update Room.", "success");
                    scrollToElement(form);
                    break;
                }
            }
        }

        if (button.dataset.action === "delete") {
            deleteRoomById(id);
        }
    });
});
