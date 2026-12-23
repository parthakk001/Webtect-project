function Scou() {

    let yn = document.querySelector(".chi5 input").checked;

    let sco = document.querySelector(".chi6");

    if (yn == true) {

        sco.innerHTML =
        '<label for="cot">Check-out</label>' +
        '<input type="time" id="cot" name="cot">';

    }
    else {
        sco.innerHTML = "";
    }
}

function CheckInfo(){
    let name = document.querySelector(".chi1 input").value;
    let Id = document.querySelector(".chi2 input").value;
    let rooom = document.querySelector(".chi3 input").value;
    let cst = document.querySelector(".chi4 input").value;
    let yn = document.querySelector(".chi5 input").checked;

    let errorBox = document.querySelector(".er3");
    errorBox.innerHTML = "";


    if (name == "") {
        errorBox.innerHTML = "Please enter student name.";
        return false;
    }
    if (Id == "") {
        errorBox.innerHTML = "Please enter student Id.";
        return false;
    }
    if (Id.length != 10) {
        errorBox.innerHTML = "Please enter Id length 10";
        return false;
    }
    if (Id[2] != "-" || Id[8] != "-") {
        errorBox.innerHTML = "Please enter correct student Id.";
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
    if (cst == "") {
        errorBox.innerHTML = "Please enter your student check-in time.";
        return false;
    }
    if (yn) {
        let cot = document.querySelector(".chi6 input").value;
        if(cot ==""){
            errorBox.innerHTML= "please enter check out time";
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
    xhttp.open("POST", "../../Model/checkinout/addCheckInOut.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    let checkOut = yn ? document.querySelector(".chi6 input").value : "";
    xhttp.send("studentName=" + encodeURIComponent(name) +
               "&studentID=" + encodeURIComponent(Id) +
               "&room=" + rooom +
               "&checkIn=" + cst +
               "&checkOut=" + checkOut);

    return false;   // stop page reload
}