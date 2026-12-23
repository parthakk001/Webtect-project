function comInfo() {
    // Get the values from the form
    let Id = document.querySelector(".c1 input").value;
    let rooom = document.querySelector(".c2 input").value;
    let com = document.querySelector(".c3 textarea").value;

    // Get the place where we show the error message
    let errorBox = document.querySelector(".er1");
    errorBox.innerHTML = "";

    // Check each field one by one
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
    if (rooom == "") {
        errorBox.innerHTML = "Please enter room number.";
        return false;
    }
    if (rooom.length != 4) {
        errorBox.innerHTML = "Room number must consist of 4 digit";
        return false;
    }
    if (com == "") {
        errorBox.innerHTML = "if you have no complain why are you enter here";
        return false;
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
    xhttp.open("POST", "../../Model/complaint/addComplaint.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("staffId=" + encodeURIComponent(Id) +
               "&room=" + rooom +
               "&complaint=" + encodeURIComponent(com));

    return false;   // stop page reload
}