
function CheckUsername()
{
    let username = document.getElementById("Username").value;
    let response = document.getElementById("userresponse");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;

            if(this.responseText == "Username available")
            {
                response.className = "username-available";
            }
            else if(this.responseText == "Username already taken")
            {
                response.className = "username-taken";
            }
            else
            {
                response.className = "error";
            }
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error " + this.status;
            response.className = "error";
        }
    };

    xhttp.open("POST", "../../Controller/EditProfileController.php", true);

    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhttp.send("checkUsernameForUpdate=1&username=" +
               encodeURIComponent(username));
}
