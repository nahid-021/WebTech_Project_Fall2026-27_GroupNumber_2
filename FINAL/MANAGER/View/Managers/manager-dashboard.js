


console.log("Manager Dashboard JS Connected");


// Format currency
function formatMoney(amount) {

    return "৳" + Number(amount || 0).toFixed(2);

}


// Prevent HTML injection
function escapeHTML(value) {

    let div = document.createElement("div");

    div.textContent = value == null ? "" : String(value);

    return div.innerHTML;

}


// Display buses needing service
function showServiceAlerts(buses) {

    const alertBox = document.getElementById("serviceAlert");

    if (buses.length === 0) {

        alertBox.innerHTML =
            "No buses currently need servicing.";

        return;

    }

    let output = "";

    buses.forEach(function(bus) {

        output +=
            "<p>" +
            "<strong>" + escapeHTML(bus.bus_no) + "</strong>" +
            " - " + escapeHTML(bus.status) +
            (
                bus.status_reason
                    ? " (" + escapeHTML(bus.status_reason) + ")"
                    : ""
            ) +
            "</p>";

    });

    alertBox.innerHTML = output;

}


// Display open maintenance requests
function showOpenRequests(requests) {

    const count = document.getElementById("requests");

    const container = document.getElementById("openRequests");

    count.textContent = requests.length;

    if (requests.length === 0) {

        container.innerHTML =
            "No open requests right now.";

        return;

    }

    let output = "";

    output += "<table>";

    output += "<thead>";

    output += "<tr>";
    output += "<th>Bus</th>";
    output += "<th>Issue</th>";
    output += "<th>Status</th>";
    output += "</tr>";

    output += "</thead>";

    output += "<tbody>";

    requests.forEach(function(request) {

        output += "<tr>";

        output +=
            "<td>" + escapeHTML(request.bus) + "</td>";

        output +=
            "<td>" + escapeHTML(request.issue) + "</td>";

        output +=
            "<td><span class='status pending'>" +
            escapeHTML(request.status) +
            "</span></td>";

        output += "</tr>";

    });

    output += "</tbody>";

    output += "</table>";

    container.innerHTML = output;

}


// Display low stock parts
function showLowStockParts(parts) {

    const count = document.getElementById("lowStock");

    const table = document.getElementById("partsTable");

    count.textContent = parts.length;

    if (parts.length === 0) {

        table.innerHTML =
            "<tr><td colspan='3'>No low-stock parts available.</td></tr>";

        return;

    }

    let output = "";

    parts.forEach(function(part) {

        output += "<tr>";

        output +=
            "<td>" + escapeHTML(part.part_name) + "</td>";

        output +=
            "<td>" +
            Number(part.stock_quantity) +
            " <span class='low'>Low</span>" +
            "</td>";

        output +=
            "<td>" + formatMoney(part.unit_price) + "</td>";

        output += "</tr>";

    });

    table.innerHTML = output;

}


// Calculate and display maintenance costs
function calculateMaintenanceCost(data) {

    document.getElementById("laborCost").textContent =
        formatMoney(data.laborCost);

    document.getElementById("partsCost").textContent =
        formatMoney(data.partsCost);

    document.getElementById("reportTotal").textContent =
        formatMoney(data.totalCost);

    document.getElementById("totalCost").textContent =
        formatMoney(data.totalCost);

}


// Update all dashboard information
function updateDashboard(data) {

    document.getElementById("buses").textContent =
        data.busCount;

    document.getElementById("requests").textContent =
        data.requestCount;

    document.getElementById("lowStock").textContent =
        data.lowStockCount;

    showOpenRequests(data.requests);

    showLowStockParts(data.parts);

    showServiceAlerts(data.serviceBuses);

    calculateMaintenanceCost(data);

}


// Load data from MySQL through PHP
async function loadDashboard() {

    try {

        const response = await fetch(
            "../../CONTROLLER/DashboardDataController.php",
            {
                method: "GET",
                cache: "no-store"
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {

            throw new Error(
                data.message || "Dashboard data could not be loaded."
            );

        }

        updateDashboard(data);

        console.log("Dashboard data loaded from MySQL.");

        console.log("Dashboard information:", data);

    }

    catch (error) {

        console.error("Dashboard Error:", error);

        document.getElementById("serviceAlert").textContent =
            "Unable to load dashboard data.";

        document.getElementById("openRequests").textContent =
            "Unable to load requests.";

    }

}


// Run dashboard after page loads
document.addEventListener("DOMContentLoaded", function() {

    loadDashboard();

});

