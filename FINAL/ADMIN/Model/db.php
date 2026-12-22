<?php

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "bussheba_shared";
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
        $sql = "SELECT id, name, position, phone, experience_years, status, leave_until, assignment FROM staff ORDER BY id";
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

    public function getMaintenanceRequests()
    {
        $requests = [];
        $check = $this->conn->query("SHOW TABLES LIKE 'maintenance_requests'");
        if($check->num_rows == 0)
        {
            return $requests;
        }
        $sql = "SELECT bus, issue, status, created_at FROM maintenance_requests ORDER BY created_at DESC, id DESC LIMIT 10";
        $result = $this->conn->query($sql);
        while($row = $result->fetch_assoc())
        {
            $requests[] = $row;
        }
        return $requests;
    }

    public function getAllTrips($byTime = false)
    {
        $order = $byTime ? "t.depart_time, t.direction" : "t.direction, t.depart_time";
        $sql = "SELECT t.id, t.direction, t.depart_time, t.bus_no, b.service_type, t.driver_id, t.conductor_id, d.name AS driver, c.name AS conductor, t.status
                FROM trips t
                JOIN buses b ON t.bus_no = b.bus_no
                LEFT JOIN staff d ON t.driver_id = d.id
                LEFT JOIN staff c ON t.conductor_id = c.id
                ORDER BY " . $order;
        $result = $this->conn->query($sql);
        $trips = [];
        while($row = $result->fetch_assoc())
        {
            $trips[] = $row;
        }
        return $trips;
    }

    public function getTrip($id)
    {
        $sql = "SELECT id, direction, depart_time, bus_no, driver_id, conductor_id FROM trips WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $trip = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $trip;
    }

    public function cancelTrip($id, $driverId, $conductorId)
    {
        $sql = "DELETE FROM trips WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $done = $stmt->execute();
        $stmt->close();

        if(!$done)
        {
            return false;
        }

        $sql = "UPDATE staff SET status = 'Available', assignment = NULL WHERE id = ? OR id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $driverId, $conductorId);
        $done = $stmt->execute();
        $stmt->close();
        return $done;
    }

    public function getStaffMember($id)
    {
        $sql = "SELECT id, name, position, status FROM staff WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $member = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $member;
    }

    public function assignStaff($tripId, $driverId, $conductorId, $assignment)
    {
        $sql = "UPDATE trips SET driver_id = ?, conductor_id = ?, status = 'On Time' WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $driverId, $conductorId, $tripId);
        $done = $stmt->execute();
        $stmt->close();

        if(!$done)
        {
            return false;
        }

        $sql = "UPDATE staff SET status = 'Assigned', assignment = ? WHERE id = ? OR id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $assignment, $driverId, $conductorId);
        $done = $stmt->execute();
        $stmt->close();
        return $done;
    }

    public function getTripsByBus($busNo)
    {
        $sql = "SELECT direction, depart_time FROM trips WHERE bus_no = ? ORDER BY depart_time";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $busNo);
        $stmt->execute();
        $result = $stmt->get_result();
        $trips = [];
        while($row = $result->fetch_assoc())
        {
            $trips[] = $row;
        }
        $stmt->close();
        return $trips;
    }

    public function busHasTrip($busNo, $time)
    {
        $sql = "SELECT id FROM trips WHERE bus_no = ? AND depart_time = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $busNo, $time);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createTrip($direction, $time, $busNo, $driverId, $conductorId, $assignment)
    {
        $sql = "INSERT INTO trips (direction, depart_time, bus_no, driver_id, conductor_id, status) VALUES (?, ?, ?, ?, ?, 'On Time')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $direction, $time, $busNo, $driverId, $conductorId);
        $done = $stmt->execute();
        $stmt->close();

        if(!$done)
        {
            return false;
        }

        $sql = "UPDATE staff SET status = 'Assigned', assignment = ? WHERE id = ? OR id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $assignment, $driverId, $conductorId);
        $done = $stmt->execute();
        $stmt->close();
        return $done;
    }

    public function getAllFares()
    {
        $sql = "SELECT id, route, destination, distance_km, ac_fare, non_ac_fare, last_updated FROM fares ORDER BY id";
        $result = $this->conn->query($sql);
        $fares = [];
        while($row = $result->fetch_assoc())
        {
            $fares[] = $row;
        }
        return $fares;
    }

    public function getFare($id)
    {
        $sql = "SELECT route, destination, ac_fare, non_ac_fare FROM fares WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $fare = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fare;
    }

    public function updateFare($id, $type, $newFare, $date)
    {
        if($type == "AC")
        {
            $sql = "UPDATE fares SET ac_fare = ?, last_updated = ? WHERE id = ?";
        }
        else
        {
            $sql = "UPDATE fares SET non_ac_fare = ?, last_updated = ? WHERE id = ?";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $newFare, $date, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function addFareChange($date, $route, $type, $oldFare, $newFare, $reason)
    {
        $sql = "INSERT INTO fare_changes (change_date, route, bus_type, old_fare, new_fare, reason) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiis", $date, $route, $type, $oldFare, $newFare, $reason);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getFareChanges()
    {
        $sql = "SELECT change_date, route, bus_type, old_fare, new_fare, reason FROM fare_changes ORDER BY change_date DESC, id DESC LIMIT 10";
        $result = $this->conn->query($sql);
        $changes = [];
        while($row = $result->fetch_assoc())
        {
            $changes[] = $row;
        }
        return $changes;
    }
}
