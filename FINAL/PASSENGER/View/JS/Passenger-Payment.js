function calculateTotal()
{
    let ticketPrice = Number(document.getElementById("total").innerText.replace(" Taka", ""));
    let seats = Number(document.getElementById("seatNumber").value);

    let subtotal = ticketPrice * seats;

    document.getElementById("subtotal").innerText = subtotal + " Taka";
}