<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "registration";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if($this->conn->connect_error)
        {
            die("Database Connection Failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT passenger_id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $gender, $age, $email, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, gender, age, email, username, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssisss", $name, $gender, $age, $email, $username, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT passenger_id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($passenger_id, $name, $dbUsername, $dbPassword);

        $user = null;

        if($stmt->fetch())
        {
            if(password_verify($password, $dbPassword))
            {
                $user = array(
                    "passenger_id" => $passenger_id,
                    "name" => $name,
                    "username" => $dbUsername
                );
            }
        }

        $stmt->close();
        return $user;
    }

    //  DRIVER

    public function driverExist($username, $email, $phone)
    {
        $sql = "SELECT driver_id FROM drivers WHERE username = ? OR email = ? OR phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $phone);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createDriver($name, $email, $phone, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO drivers (name, email, phone, username, password)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $username, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginDriver($username, $password)
    {
        $sql = "SELECT driver_id, name, username, password FROM drivers WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($driver_id, $name, $dbUsername, $dbPassword);

        $driver = null;

        if($stmt->fetch())
        {
            if(password_verify($password, $dbPassword))
            {
                $driver = array(
                    "driver_id" => $driver_id,
                    "name" => $name,
                    "username" => $dbUsername
                );
            }
        }

        $stmt->close();
        return $driver;
    }
        public function countDrivers()
    {
        $sql = "SELECT COUNT(*) FROM drivers";
        $result = $this->conn->query($sql);
        $row = $result->fetch_row();
        return $row[0];
    }



public function addDriverAvailability($driver_id, $date, $status, $shift, $note)
{
    $sql = "INSERT INTO driver_availability
            (driver_id, schedule_date, status, shift, note)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "issss",
        $driver_id,
        $date,
        $status,
        $shift,
        $note
    );

    $success = $stmt->execute();
    $stmt->close();

    return $success;
}


public function getDriverAvailability($driver_id)
{
    $sql = "SELECT availability_id, schedule_date, status, shift, note
            FROM driver_availability
            WHERE driver_id = ?
            ORDER BY schedule_date DESC";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $this->conn->error);
    }

    $stmt->bind_param("i", $driver_id);

    $stmt->execute();

    $stmt->bind_result(
        $id,
        $date,
        $status,
        $shift,
        $note
    );

    $schedules = [];

    while ($stmt->fetch())
    {
        $schedules[] = [
            "availability_id" => $id,
            "schedule_date" => $date,
            "status" => $status,
            "shift" => $shift,
            "note" => $note
        ];
    }

    $stmt->close();

    return $schedules;
}


public function deleteDriverAvailability($availability_id, $driver_id)
{
    $sql = "DELETE FROM driver_availability
            WHERE availability_id = ? AND driver_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ii", $availability_id, $driver_id);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

// SAFETY REPORTS 

public function addSafetyReport(
    $driver_id,
    $report_date,
    $report_type,
    $description,
    $safety_issues
)
{
    $sql = "INSERT INTO safety_reports
            (driver_id, report_date, report_type, description, safety_issues)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "issss",
        $driver_id,
        $report_date,
        $report_type,
        $description,
        $safety_issues
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


public function getSafetyReports($driver_id)
{
    $sql = "SELECT report_id, report_date, report_type,
                   description, safety_issues
            FROM safety_reports
            WHERE driver_id = ?
            ORDER BY report_date DESC";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $this->conn->error);
    }

    $stmt->bind_param("i", $driver_id);

    $stmt->execute();

    $stmt->bind_result(
        $report_id,
        $report_date,
        $report_type,
        $description,
        $safety_issues
    );

    $reports = [];

    while ($stmt->fetch())
    {
        $reports[] = [
            "report_id" => $report_id,
            "report_date" => $report_date,
            "report_type" => $report_type,
            "description" => $description,
            "safety_issues" => $safety_issues
        ];
    }

    $stmt->close();

    return $reports;
}

public function deleteSafetyReport($report_id, $driver_id)
{
    $sql = "DELETE FROM safety_reports
            WHERE report_id = ? AND driver_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ii", $report_id, $driver_id);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

// EXPENSE MANAGEMENT 

public function addExpense($driver_id, $expense_date, $bus_number,
                           $expense_type, $amount, $payment_method,
                           $description)
{
    $sql = "INSERT INTO expense_records
            (driver_id, expense_date, bus_number, expense_type,
             amount, payment_method, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("issssss", $driver_id, $expense_date,
                      $bus_number, $expense_type, $amount,
                      $payment_method, $description);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


public function getExpenses($driver_id)
{
    $sql = "SELECT * FROM expense_records
            WHERE driver_id = ?
            ORDER BY expense_date DESC";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("i", $driver_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $expenses = [];

    while ($row = $result->fetch_assoc())
    {
        $expenses[] = $row;
    }

    $stmt->close();

    return $expenses;
}

public function getExpenseById($expense_id, $driver_id)
{
    $sql = "SELECT * FROM expense_records
            WHERE expense_id = ? AND driver_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ii", $expense_id, $driver_id);
    $stmt->execute();

    $expense = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    return $expense;
}


public function updateExpense(
    $expense_id,
    $driver_id,
    $expense_date,
    $bus_number,
    $expense_type,
    $amount,
    $payment_method,
    $description
)
{
    $sql = "UPDATE expense_records
            SET expense_date = ?,
                bus_number = ?,
                expense_type = ?,
                amount = ?,
                payment_method = ?,
                description = ?
            WHERE expense_id = ? AND driver_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "sssdssii",
        $expense_date,
        $bus_number,
        $expense_type,
        $amount,
        $payment_method,
        $description,
        $expense_id,
        $driver_id
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}






public function getTotalExpense($driver_id)
{
    $sql = "SELECT SUM(amount) FROM expense_records
            WHERE driver_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("i", $driver_id);

    $stmt->execute();

    $stmt->bind_result($total);

    $stmt->fetch();

    $stmt->close();

    return $total ?? 0;
}


// DRIVER DASHBOARD

public function getDriverProfile($driver_id)
{
    $sql = "SELECT driver_id, name, phone, email, username FROM drivers WHERE driver_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $driver_id);
    $stmt->execute();
    $driver = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $driver;
}


public function profileExists($driver_id, $email, $phone)
{
    $sql = "SELECT driver_id FROM drivers WHERE (email = ? OR phone = ?) AND driver_id != ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ssi", $email, $phone, $driver_id);
    $stmt->execute();
    $stmt->store_result();
    $exist = $stmt->num_rows() > 0;
    $stmt->close();
    return $exist;
}


public function updateDriverProfile($driver_id, $name, $email, $phone)
{
    $sql = "UPDATE drivers SET name = ?, email = ?, phone = ? WHERE driver_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $phone, $driver_id);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}
//REGISTER
public function checkDriverID($username)
{
    $sql = "SELECT driver_id FROM drivers WHERE username = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $exist = $stmt->num_rows() > 0;
    $stmt->close();

    return $exist;
}


public function checkDriverEmail($email)
{
    $sql = "SELECT driver_id FROM drivers WHERE email = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $exist = $stmt->num_rows() > 0;
    $stmt->close();

    return $exist;
}
public function getBusInformation()
{
    $sql = "SELECT * FROM buses ORDER BY id";

    $result = $this->conn->query($sql);

    $buses = [];

    while($row = $result->fetch_assoc())
    {
        $buses[] = $row;
    }

    return $buses;
}
}
?>


