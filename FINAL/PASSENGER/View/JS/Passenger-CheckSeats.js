
function CheckSeats(busNo, date, elementId)
{
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            let response = JSON.parse(this.responseText);

            if(response.available_seats !== null)
            {
                document.getElementById(elementId).innerHTML =
                    response.available_seats;
            }
        }
    };

    xhttp.open("POST", "../../Controller/CheckSeatsController.php", true);

    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhttp.send("bus_no=" + encodeURIComponent(busNo) +
               "&date=" + encodeURIComponent(date));
}
