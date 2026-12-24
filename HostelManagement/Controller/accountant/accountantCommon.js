let MODEL = "../../Model/";

function clean(text) {
    let div = document.createElement("div");
    div.textContent = text || "";
    return div.innerHTML;
}

function today() {
    let d = new Date();
    let year = d.getFullYear();
    let month = d.getMonth() + 1;
    let day = d.getDate();

    if (month < 10) {
        month = "0" + month;
    }
    if (day < 10) {
        day = "0" + day;
    }
    return year + "-" + month + "-" + day;
}

// send request to PHP 
async function sendRequest(path, data) {
    let response;

    if (data) {
        response = await fetch(MODEL + path, { method: "POST", body: new URLSearchParams(data) });
    } else {
        response = await fetch(MODEL + path);
    }

    let result = await response.json();

    if (result.login === false) {
        window.location.href = "../login.php?role=accountant";
        return null;
    }

    if (result.errors) {
        alert(Object.values(result.errors).join("\n"));
        return null;
    }
    return result;
}

function logout() {
    fetch(MODEL + "auth/accountantLogout.php").then(function () {
        window.location.href = "../login.php?role=accountant";
    });
    return false;
}
