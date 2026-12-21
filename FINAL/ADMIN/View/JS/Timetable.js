function CheckTrips()
{
    let bus = document.getElementById("Bus").value;
    let info = document.getElementById("BusInfo");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            info.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            info.innerHTML = "Error " + this.status;
        }
    };
    xhttp.open("POST", "../../Controller/TimetableController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkTrips=1&Bus=" + encodeURIComponent(bus));
}
