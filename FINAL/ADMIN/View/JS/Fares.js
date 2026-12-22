function selectedValue(groupName)
{
    let options = document.querySelectorAll('input[name="' + groupName + '"]');
    let chosen = "";

    for (let i = 0; i < options.length; i++)
    {
        if (options[i].checked)
        {
            chosen = options[i].value;
            break;
        }
    }
    return chosen;
}

function PreviewFare()
{
    let route = document.getElementById("Route").value;
    let type = selectedValue("Type");
    let change = selectedValue("Change");
    let percent = document.getElementById("Percent").value;
    let info = document.getElementById("FarePreview");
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
    xhttp.open("POST", "../../Controller/FaresController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkFare=1&Route=" + encodeURIComponent(route) + "&Type=" + encodeURIComponent(type) + "&Change=" + encodeURIComponent(change) + "&Percent=" + encodeURIComponent(percent));
}
