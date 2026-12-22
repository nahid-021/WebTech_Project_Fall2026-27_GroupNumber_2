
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
        $sql = "SELECT passenger_id FROM passengers WHERE username = ? OR email = ?";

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

        $sql = "INSERT INTO passengers (name, gender, age, email, username, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssisss", $name, $gender, $age, $email, $username, $hashedPassword);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function loginUser($username, $password)
    {
        $sql = "SELECT passenger_id, name, username, password FROM passengers WHERE username = ?";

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


    public function createReview($passenger_id, $operator, $rating, $comment)
    {
        $sql = "INSERT INTO reviews (passenger_id, operator, rating, comment)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("isis", $passenger_id, $operator, $rating, $comment);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function getReviews()
    {
        $sql = "SELECT passenger_id, operator, rating, comment FROM reviews ORDER BY passenger_id DESC";

        $result = $this->conn->query($sql);

        $Ratings = [];

        if($result)
        {
            while($row = $result->fetch_assoc())
            {
                $Ratings[] = $row;
            }

            $result->free();
        }

        return $Ratings;
    }


    public function getUserById($passenger_id)
    {
        $sql = "SELECT passenger_id, name, gender, age, email, username
                FROM passengers WHERE passenger_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $passenger_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }


    public function userExistForUpdate($username, $email, $passenger_id)
    {
        $sql = "SELECT passenger_id FROM passengers
                WHERE (username = ? OR email = ?) AND passenger_id != ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssi", $username, $email, $passenger_id);

        $stmt->execute();

        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();

        return $exist;
    }


    public function updateUser($passenger_id, $name, $gender, $age, $email, $username, $password)
    {
        if($password != "")
        {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE passengers
                    SET name = ?, gender = ?, age = ?, email = ?, username = ?, password = ?
                    WHERE passenger_id = ?";

            $stmt = $this->conn->prepare($sql);

            $stmt->bind_param("ssisssi", $name, $gender, $age, $email, $username, $hashedPassword, $passenger_id);
        }
        else
        {
            $sql = "UPDATE passengers
                    SET name = ?, gender = ?, age = ?, email = ?, username = ?
                    WHERE passenger_id = ?";

            $stmt = $this->conn->prepare($sql);

            $stmt->bind_param("ssissi", $name, $gender, $age, $email, $username, $passenger_id);
        }

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function deleteUser($passenger_id)
    {
        $sql = "DELETE FROM passengers WHERE passenger_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $passenger_id);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function searchBuses($From, $To, $Date)
    {
        $sql = "SELECT
                    buses.bus_no,
                    fares.route,
                    fares.destination,
                    fares.last_updated,
                    buses.service_type,
                    trips.depart_time,
                    buses.seats - COALESCE(
                        (SELECT SUM(bookings.seats)
                         FROM bookings
                         WHERE bookings.bus_no = buses.bus_no
                         AND bookings.journey_date = fares.last_updated), 0
                    ) AS available_seats,
                    CASE
                        WHEN buses.service_type = 'AC' THEN fares.ac_fare
                        ELSE fares.non_ac_fare
                    END AS ticket_price
                FROM buses
                INNER JOIN trips
                    ON buses.bus_no = trips.bus_no
                INNER JOIN fares
                    ON trips.direction = CONCAT(fares.route, ' to ', fares.destination)
                WHERE fares.route = ?
                    AND fares.destination = ?
                    AND fares.last_updated = ?
                    AND trips.status IN ('On Time', 'Delayed')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sss", $From, $To, $Date);

        $stmt->execute();

        $result = $stmt->get_result();

        $Buses = [];

        while($row = $result->fetch_assoc())
        {
            $Buses[] = $row;
        }

        $stmt->close();

        return $Buses;
    }


    public function getBusDetails($BusNo, $Date)
    {
        $sql = "SELECT
                    buses.bus_no,
                    fares.last_updated,
                    CASE
                        WHEN buses.service_type = 'AC' THEN fares.ac_fare
                        ELSE fares.non_ac_fare
                    END AS ticket_price,
                    buses.seats - COALESCE(
                        (SELECT SUM(bookings.seats)
                         FROM bookings
                         WHERE bookings.bus_no = buses.bus_no
                         AND bookings.journey_date = fares.last_updated), 0
                    ) AS available_seats
                FROM buses
                INNER JOIN trips
                    ON buses.bus_no = trips.bus_no
                INNER JOIN fares
                    ON trips.direction = CONCAT(fares.route, ' to ', fares.destination)
                WHERE buses.bus_no = ?
                    AND fares.last_updated = ?
                    AND trips.status IN ('On Time', 'Delayed')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $BusNo, $Date);

        $stmt->execute();

        $result = $stmt->get_result();

        $Bus = $result->fetch_assoc();

        $stmt->close();

        return $Bus;
    }


    public function getAvailableSeats($BusNo, $Date)
    {
        $sql = "SELECT
                    buses.seats - COALESCE(
                        (SELECT SUM(bookings.seats)
                         FROM bookings
                         WHERE bookings.bus_no = buses.bus_no
                         AND bookings.journey_date = fares.last_updated), 0
                    ) AS available_seats
                FROM buses
                INNER JOIN trips
                    ON buses.bus_no = trips.bus_no
                INNER JOIN fares
                    ON trips.direction = CONCAT(fares.route, ' to ', fares.destination)
                WHERE buses.bus_no = ?
                    AND fares.last_updated = ?
                    AND trips.status IN ('On Time', 'Delayed')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $BusNo, $Date);

        $stmt->execute();

        $result = $stmt->get_result();

        $Bus = $result->fetch_assoc();

        $stmt->close();

        return $Bus;
    }


    public function getAllBuses()
    {
        $sql = "SELECT
                    buses.bus_no,
                    fares.route,
                    fares.destination,
                    fares.last_updated,
                    buses.service_type,
                    trips.depart_time,
                    buses.seats - COALESCE(
                        (SELECT SUM(bookings.seats)
                         FROM bookings
                         WHERE bookings.bus_no = buses.bus_no
                         AND bookings.journey_date = fares.last_updated), 0
                    ) AS available_seats,
                    CASE
                        WHEN buses.service_type = 'AC' THEN fares.ac_fare
                        ELSE fares.non_ac_fare
                    END AS ticket_price
                FROM buses
                INNER JOIN trips
                    ON buses.bus_no = trips.bus_no
                INNER JOIN fares
                    ON trips.direction = CONCAT(fares.route, ' to ', fares.destination)
                    AND trips.status IN ('On Time', 'Delayed')";

        $result = $this->conn->query($sql);

        $Buses = [];

        if($result)
        {
            while($row = $result->fetch_assoc())
            {
                $Buses[] = $row;
            }

            $result->free();
        }

        return $Buses;
    }


    public function createBooking($passenger_name, $bus_no, $journey_date, $seats, $total_price)
    {
        $sql = "INSERT INTO bookings (passenger_name, bus_no, journey_date, seats, total_price)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssid", $passenger_name, $bus_no, $journey_date, $seats, $total_price);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function getBookings()
    {
        $sql = "SELECT passenger_name, bus_no, journey_date, seats, total_price
                FROM bookings
                ORDER BY journey_date DESC";

        $result = $this->conn->query($sql);

        $Bookings = [];

        if($result)
        {
            while($row = $result->fetch_assoc())
            {
                $Bookings[] = $row;
            }

            $result->free();
        }

        return $Bookings;
    }

}

?>
