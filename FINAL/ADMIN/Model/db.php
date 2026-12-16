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
}
