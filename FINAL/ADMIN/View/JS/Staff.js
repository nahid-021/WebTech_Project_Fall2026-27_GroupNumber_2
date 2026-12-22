function UpdateApplication(id, action)
{
    if(action == "Delete" && !confirm("Delete this application permanently?"))
    {
        return;
    }
    let row = document.getElementById("AppRow" + id);
    let status = document.getElementById("AppStatus" + id);
    let cell = document.getElementById("AppAction" + id);
    let result = document.getElementById("AppResult");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            if(this.responseText.charAt(0) == "*")
            {
                result.className = "none";
                result.innerHTML = this.responseText;
            }
            else if(action == "Delete")
            {
                row.parentNode.removeChild(row);
                result.className = "ok";
                result.innerHTML = this.responseText;
            }
            else
            {
                status.innerHTML = action;
                status.className = action == "Approved" ? "ok" : "none";
                cell.innerHTML = "Done";
                result.className = "ok";
                result.innerHTML = this.responseText;
            }
        }
        else if(this.readyState == 4)
        {
            result.className = "none";
            result.innerHTML = "* Error " + this.status;
        }
    };
    xhttp.open("POST", "../../Controller/StaffController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("appAction=" + encodeURIComponent(action) + "&Id=" + encodeURIComponent(id));
}
