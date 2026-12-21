<?php

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "bus_admin";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("Database Connection Failed " . $this->conn->connect_error);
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

    public function userExist($username, $email, $employeeId)
    {
        $sql = "SELECT id FROM admins WHERE username = ? OR email = ? OR employee_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $employeeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $email, $phone, $dob, $gender, $address, $employeeId, $designation, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (full_name, email, phone, dob, gender, address, employee_id, designation, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $name, $email, $phone, $dob, $gender, $address, $employeeId, $designation, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, full_name, username, password FROM admins WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return null;
    }

    public function getAllBuses()
    {
        $sql = "SELECT bus_no, make, service_type, seats, fuel, last_service, status FROM buses ORDER BY bus_no";
        $result = $this->conn->query($sql);
        $buses = [];
        while($row = $result->fetch_assoc())
        {
            $buses[] = $row;
        }
        return $buses;
    }

    public function getBus($busNo)
    {
        $sql = "SELECT bus_no, status, status_reason, status_date FROM buses WHERE bus_no = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $busNo);
        $stmt->execute();
        $bus = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $bus;
    }

    public function updateBusStatus($busNo, $status, $reason, $date)
    {
        $sql = "UPDATE buses SET status = ?, status_reason = ?, status_date = ? WHERE bus_no = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $status, $reason, $date, $busNo);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getAllStaff()
    {
        $sql = "SELECT name, position, phone, experience_years, status, leave_until, assignment FROM staff ORDER BY id";
        $result = $this->conn->query($sql);
        $staff = [];
        while($row = $result->fetch_assoc())
        {
            $staff[] = $row;
        }
        return $staff;
    }

    public function getAllApplications()
    {
        $sql = "SELECT id, applicant, position, experience_years, license_no, date_applied, status FROM applications ORDER BY id";
        $result = $this->conn->query($sql);
        $applications = [];
        while($row = $result->fetch_assoc())
        {
            $applications[] = $row;
        }
        return $applications;
    }

    public function getApplication($id)
    {
        $sql = "SELECT id, applicant, status FROM applications WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $application = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $application;
    }

    public function updateApplicationStatus($id, $status)
    {
        $sql = "UPDATE applications SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
