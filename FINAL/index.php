<?php
session_start();

// If users are already logged in, redirect them to their dashboards
if (isset($_SESSION['admin_id'])) {
    header("Location: ADMIN/View/Page/dashboard.php");
    exit();
}

if (isset($_SESSION['driver_id'])) {
    header("Location: DRIVER/View/DriverPages/dashboard.php");
    exit();
}

if (isset($_SESSION['manager_id'])) {
    header("Location: MANAGER/View/ManagerPage/manager-dashboard.php");
    exit();
}

if (isset($_SESSION['passenger_id'])) {
    header("Location: PASSENGER/View/Page/Passenger-HomePage.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transport Management System | Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101d3a, #174b72, #087e8b);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            text-align: center;
        }

        .header {
            color: white;
            margin-bottom: 45px;
        }

        .header h1 {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .header p {
            font-size: 16px;
            color: #d8e9f5;
        }

        .login-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .login-card {
            background: white;
            padding: 35px 20px;
            border-radius: 15px;
            text-decoration: none;
            color: #172b4d;
            transition: 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .login-card:hover {
            transform: translateY(-10px);
            background: #f0faff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .login-card h2 {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .login-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #087e8b;
            color: white;
            padding: 11px 24px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        .login-card:hover .btn {
            background: #075985;
        }

        .footer {
            margin-top: 40px;
            color: #d8e9f5;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .login-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Transport Management System</h1>
        <p>Welcome! Select your account type to continue.</p>
    </div>

    <div class="login-container">

        <!-- ADMIN -->
        <a href="ADMIN/View/Page/login.php" class="login-card">
            <div class="icon">🛡️</div>
            <h2>Admin</h2>
            <p>Manage the transport system, staff, buses and fares.</p>
            <span class="btn">Admin Login</span>
        </a>

        <!-- DRIVER -->
        <a href="DRIVER/View/DriverPages/Login.php" class="login-card">
            <div class="icon">🚌</div>
            <h2>Driver</h2>
            <p>Access your driving schedule, expenses and safety reports.</p>
            <span class="btn">Driver Login</span>
        </a>

        <!-- MANAGER -->
        <a href="MANAGER/View/ManagerPage/manager-login.php" class="login-card">
            <div class="icon">👨‍💼</div>
            <h2>Manager</h2>
            <p>Manage maintenance, service history and spare parts.</p>
            <span class="btn">Manager Login</span>
        </a>

        <!-- PASSENGER -->
        <a href="PASSENGER/View/Page/Passenger-LoginPage.php" class="login-card">
            <div class="icon">🎫</div>
            <h2>Passenger</h2>
            <p>Search buses, book tickets and manage your bookings.</p>
            <span class="btn">Passenger Login</span>
        </a>

    </div>

    <div class="footer">
        <p>&copy; <?php echo date("Y"); ?> Transport Management System. All Rights Reserved.</p>
    </div>

</div>

</body>
</html>