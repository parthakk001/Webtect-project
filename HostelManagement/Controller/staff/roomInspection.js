
function createRooms() {

    let trn = document.querySelector(".ch2 #trn").value;

    let roomContainer = document.getElementById("roomContainer");

    roomContainer.innerHTML = "";

    for (let i = 1; i <= trn; i++) {

        roomContainer.innerHTML += `
            <fieldset>
                <legend>Room ${i}</legend>

                <label for = "room${i}">Room Number</label>
                <input type="number" id="room${i}">

                <label for = "start${i}">Start Room Clean</label>
                <input type="time" id="start${i}">

                <label for = "end${i}">End Room Clean</label>
                <input type="time" id="end${i}">
            </fieldset>
        `;
    }
}


function createroomInfo() {

    let Id = document.querySelector(".ch1 input").value;
    let trn = document.querySelector(".ch2 input").value;
    let errorBox = document.querySelector(".er2");

    errorBox.innerHTML = "";

    if (Id == "") {
        errorBox.innerHTML = "Please enter your staff Id.";
        return false;
    }

    if (Id.length != 10) {
        errorBox.innerHTML = "Please enter Id length 10";
        return false;
    }

    if (Id[2] != "-" || Id[8] != "-") {
        errorBox.innerHTML = "Please enter correct staff Id.";
        return false;
    }

    if (trn == "") {
        errorBox.innerHTML = "Please enter total room number for cleaning.";
        return false;
    }

    if (trn > 5 || trn == 0) {
        errorBox.innerHTML = "Please enter total room number below 5 and above 0.";
        return false;
    }

    for (let i = 1; i <= trn; i++) {

        let room = document.getElementById("room" + i).value;
        let cs = document.getElementById("start" + i).value;
        let ce = document.getElementById("end" + i).value;

        if (room == "") {
            errorBox.innerHTML = "Please enter room number for Room " + i;
            return false;
        }

        if (room.length != 4) {
            errorBox.innerHTML = "Room number must consist of 4 digits.";
            return false;
        }

        if (cs == "") {
            errorBox.innerHTML = "Please enter start cleaning time for Room " + i;
            return false;
        }

        if (ce == "") {
            errorBox.innerHTML = "Please enter end cleaning time for Room " + i;
            return false;
        }

        if (ce <= cs) {
            errorBox.innerHTML = "End cleaning time must be after start cleaning time.";
            return false;
        }
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4) {
            if (this.status != 200) {
                errorBox.innerHTML = "Server error. Check MySQL and run setup.php";
                return;
            }
            var data = JSON.parse(this.responseText);
            if (data.error) {
                errorBox.innerHTML = data.error;
            } else {
                alert(data.success);
                window.location.href = "staffDashboard.html";
            }
        }
    };

    // send data to the Model (PHP)
    xhttp.open("POST", "../../Model/room/addInspection.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    let rooms = [];
    for (let i = 1; i <= trn; i++) {
        rooms.push({
            room: document.getElementById("room" + i).value,
            start: document.getElementById("start" + i).value,
            end: document.getElementById("end" + i).value
        });
    }
    xhttp.send("staffId=" + encodeURIComponent(Id) +
               "&rooms=" + encodeURIComponent(JSON.stringify(rooms)));

    return false;   // stop page reload
}
