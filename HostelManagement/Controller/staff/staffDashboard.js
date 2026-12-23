// put rows into a table
function showRows(tableId, list, columns) {
    let body = document.getElementById(tableId);
    for (let i = 0; i < list.length; i++) {
        let tr = body.insertRow();
        for (let j = 0; j < columns.length; j++) {
            tr.insertCell().textContent = list[i][columns[j]];
        }
    }
}

var xhttp = new XMLHttpRequest();
xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
        var data = JSON.parse(this.responseText);
        showRows("checkList", data.checks, ["student_name", "student_id", "room_no", "check_in", "check_out"]);
        showRows("complaintList", data.complaints, ["staff_id", "room_no", "complaint"]);
        showRows("roomList", data.rooms, ["staff_id", "room_no", "start_time", "end_time"]);
    }
};
xhttp.open("GET", "../../Model/dashboard/getDashboard.php", true);
xhttp.send();
