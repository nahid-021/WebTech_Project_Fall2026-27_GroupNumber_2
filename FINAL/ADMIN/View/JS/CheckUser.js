function CheckField(field, inputId, responseId)
{
    let value = document.getElementById(inputId).value;
    let response = document.getElementById(responseId);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error " + this.status;
        }
    };
    xhttp.open("POST", "../../Controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkField=" + encodeURIComponent(field) + "&Value=" + encodeURIComponent(value));
}