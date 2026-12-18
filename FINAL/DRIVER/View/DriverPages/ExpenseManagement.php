
<?php
require_once __DIR__ . "/../../Controller/ExpenseManagementController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../DriverDesign/driver.css">
        <title>BusSheba-Expense Management</title>
    </head>

    <body>

        <div class="topnav">

            <div class="BUSNames">

                <img src="../../Asset/logo.png" class="logo" alt="BusSheba Logo">

                BusSheba

            </div>

            <a href="dashboard.html">Dashboard</a>

            <a href="avaibalityStatus.php">Availability Status</a>

            <a href="SafetyReports.php">Safety Reports</a>

            <a href="TripHistory.html">Trip History</a>

            <a href="ExpenseManagement.php" class="active">Expenses</a>

            <a href="Login.php" class="signout">Sign Out</a>

        </div>


        <div class="container">

            <h1 class="dashboard-title">Expense Management</h1>

            <p class="dashboard-description">
                Record and Manage Your Daily Expenses.
            </p>


            <div class="passenger-section">

                <h2>Add Expense</h2>

                <form method="post" action="" novalidate>

                    <input type="hidden" name="expense_token"
                        value="<?php echo htmlspecialchars($ExpenseToken); ?>">

                    <div class="form-row">

                        <div class="form-group">

                            <label for="expenseDate">Expense Date</label>

                            <input type="date" id="expenseDate"
                                name="expenseDate"
                                value="<?php echo htmlspecialchars($ExpenseDate); ?>">

                            <p class="error-msg">
                                <?php echo $DateError; ?>
                            </p>

                        </div>


                        <div class="form-group">

                            <label for="busNumber">Bus Number</label>

                            <input type="text" id="busNumber"
                                name="busNumber"
                                placeholder="Enter Bus Number"
                                value="<?php echo htmlspecialchars($BusNumber); ?>">

                            <p class="error-msg">
                                <?php echo $BusError; ?>
                            </p>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label for="expenseType">Expense Type</label>

                            <select id="expenseType" name="expenseType">

                                <option value="">Select Expense Type</option>

                                <option value="Toll Fee"
                                    <?php if ($ExpenseType == "Toll Fee") echo "selected"; ?>>
                                    Toll Fee
                                </option>

                                <option value="Parking Fee"
                                    <?php if ($ExpenseType == "Parking Fee") echo "selected"; ?>>
                                    Parking Fee
                                </option>

                                <option value="Food"
                                    <?php if ($ExpenseType == "Food") echo "selected"; ?>>
                                    Food
                                </option>

                                <option value="Maintenance"
                                    <?php if ($ExpenseType == "Maintenance") echo "selected"; ?>>
                                    Maintenance
                                </option>

                                <option value="Bus Cleaning"
                                    <?php if ($ExpenseType == "Bus Cleaning") echo "selected"; ?>>
                                    Bus Cleaning
                                </option>

                                <option value="Other"
                                    <?php if ($ExpenseType == "Other") echo "selected"; ?>>
                                    Other
                                </option>

                            </select>

                            <p class="error-msg">
                                <?php echo $TypeError; ?>
                            </p>

                        </div>


                        <div class="form-group">

                            <label for="amount">Amount (BDT)</label>

                            <input type="number" id="amount"
                                name="amount"
                                step="0.01"
                                min="0.01"
                                placeholder="Enter Amount"
                                value="<?php echo htmlspecialchars($Amount); ?>">

                            <p class="error-msg">
                                <?php echo $AmountError; ?>
                            </p>

                        </div>

                    </div>


                    <div class="form-group">

                        <label>Payment Method</label>

                        <div class="issue-options">

                            <label>
                                <input type="radio"
                                    name="paymentMethod"
                                    value="Cash"
                                    <?php if ($PaymentMethod == "Cash") echo "checked"; ?>>
                                Cash
                            </label>

                            <label>
                                <input type="radio"
                                    name="paymentMethod"
                                    value="Mobile Banking"
                                    <?php if ($PaymentMethod == "Mobile Banking") echo "checked"; ?>>
                                Mobile Banking
                            </label>

                            <label>
                                <input type="radio"
                                    name="paymentMethod"
                                    value="Card"
                                    <?php if ($PaymentMethod == "Card") echo "checked"; ?>>
                                Card
                            </label>

                        </div>

                        <p class="error-msg">
                            <?php echo $PaymentError; ?>
                        </p>

                    </div>


                    <div class="form-group">

                        <label for="description">Description</label>

                        <textarea id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe Your Expense"
                        ><?php echo htmlspecialchars($Description); ?></textarea>

                        <p class="error-msg">
                            <?php echo $DescError; ?>
                        </p>

                    </div>


                    <button type="submit" class="submit-button">
                        Add Expense
                    </button>

                    <p class="error-msg">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>

                </form>

            </div>

        </div>



        <div class="container-card">

            <h2>Expense History</h2>

            <div class="table-wrap">

                <table class="data-table" id="ExpenseTable">

                    <tr>
                        <td>Date</td>
                        <td>Bus Number</td>
                        <td>Expense Type</td>
                        <td>Amount (BDT)</td>
                        <td>Payment Method</td>
                        <td>Description</td>
                        <td>Action</td>
                    </tr>


                    <?php

                    if (!empty($ExpenseList))
                    {
                        foreach ($ExpenseList as $expense)
                        {

                    ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($expense["expense_date"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense["bus_number"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense["expense_type"]); ?>
                        </td>

                        <td>
                            <?php echo number_format($expense["amount"], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense["payment_method"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense["description"]); ?>
                        </td>

                        <td>

                            <form method="post" action=""
                                onsubmit="return confirm('Are you sure you want to delete this expense?');">

                                <input type="hidden" name="expense_token"
                                    value="<?php echo htmlspecialchars($ExpenseToken); ?>">

                                <input type="hidden"
                                    name="delete_id"
                                    value="<?php echo (int)$expense["expense_id"]; ?>">

                                <button type="submit">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php

                        }
                    }
                    else
                    {

                    ?>

                    <tr>
                        <td colspan="7">No Expense Records Available</td>
                    </tr>

                    <?php

                    }

                    ?>

                </table>

            </div>

        </div>



       <div class="total-expense">
    <h2>Total Expenses</h2>
    <p><?php echo $TotalExpense; ?> BDT</p>
</div>



        <div class="bus-sheba">

            <h2>BusSheba</h2>

            <p>Safe Journeys, On-time trips, Happy passengers.</p>

            <p>Check Your Bus Before Every Trip And Drive Safe</p>

        </div>


        <footer class="site-footer">

            <p>2026 BusSheba.All Rights Reserved.</p>

        </footer>

    </body>

</html>
