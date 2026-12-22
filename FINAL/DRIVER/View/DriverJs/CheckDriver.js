function CheckDriver()
{
    let driverID = document.getElementById("DriverID").value;
    let response = document.getElementById("driverresponse");
    let token = document.getElementsByName("profile_token")[0].value;

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.textContent = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error";
        }
    }

    xhttp.open("POST", "../../Controller/DashboardController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkDriver=1&DriverID=" + encodeURIComponent(driverID) + "&profile_token=" + encodeURIComponent(token));
}
function CheckRegisterID()
{
    let driverID = document.getElementById("registerID").value;
    let response = document.getElementById("IDError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            if(document.getElementById("registerID").value == driverID)
            {
                response.textContent = this.responseText;
            }
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error";
        }
    }

    xhttp.open("POST", "../../Controller/RegisterController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkDriver=1&DriverID=" + encodeURIComponent(driverID));
}
function CheckEmail()
{
    let email = document.getElementById("registerEmail").value;
    let response = document.getElementById("EmailError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            if(document.getElementById("registerEmail").value == email)
            {
                response.textContent = this.responseText;
            }
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error";
        }
    }

    xhttp.open("POST", "../../Controller/RegisterController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&Email=" + encodeURIComponent(email));
}