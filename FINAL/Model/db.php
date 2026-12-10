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

    // ================= DRIVER =================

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
}

?>