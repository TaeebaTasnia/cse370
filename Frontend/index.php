<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: Auth/Login/login.php");
    exit();
}

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == "admin") {
    header("Location: AdminPanel/admin_panel.php");
    exit();
}

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['from']) && isset($_GET['destination']) && isset($_GET['date'])) {
    require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

    $conn = connect_to_db();

    $from = $_GET['from'];
    $destination = $_GET['destination'];
    $date = $_GET['date'];

    $current_datetime = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("SELECT bs.schedule_id, bs.fare, bs.route, bs.distance, bs.departure_time, bs.arrival_time, b.bus_type, u.first_name AS driver_first_name, u.last_name AS driver_last_name, COUNT(s.seat_id) AS total_seats, SUM(CASE WHEN s.ticket_id IS NULL THEN 1 ELSE 0 END) AS available_seats, b.bus_id
                        FROM Bus_schedule bs
                        JOIN bus_schedule_junction bsj ON bs.schedule_id = bsj.schedule_id
                        JOIN Bus b ON bsj.bus_id = b.bus_id
                        JOIN drives dr ON b.bus_id = dr.bus_id
                        JOIN driver d ON dr.user_id = d.user_id
                        JOIN user u ON d.user_id = u.user_id
                        LEFT JOIN Seat s ON bs.schedule_id = s.schedule_id AND b.bus_id = s.bus_id
                        WHERE bs.route LIKE ? AND bs.route LIKE ? AND DATE(bs.departure_time) = ? AND bs.departure_time > ?
                        GROUP BY bs.schedule_id, bs.departure_time
                        ORDER BY bs.departure_time ASC
                        ");

    $from_param = '%' . $from . '%';
    $destination_param = '%' . $destination . '%';
    $stmt->bind_param("ssss", $from_param, $destination_param, $date, $current_datetime);
    $stmt->execute();
    $result = $stmt->get_result();

}
function getAverageRating($bus_id, $conn){
    $stmt = $conn->prepare("SELECT ROUND(AVG(r.rating), 2) AS average_rating FROM review r JOIN Ticket t ON r.ticket_id = t.ticket_id WHERE t.bus_id = ?;");
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['average_rating'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Search</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="card mt-5">
        <div class="card-header bg-primary text-white">
            <h2 class="text-center">Bus Search</h2>
        </div>
        <div class="card-body">
            <form action="index.php" method="get" class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="from">From:</label>
                        <input type="text" class="form-control" id="from" name="from" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="destination">Destination:</label>
                        <input type="text" class="form-control" id="destination" name="destination" required>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="date">Date:</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block mt-4">Search</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['from']) && isset($_GET['destination']) && isset($_GET['date'])): ?>
        <div class="row mt-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card mb-4 <?= ($row['available_seats'] == 0) ? 'bg-danger' : '' ?>">
                        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title text-center font-weight-bold text-capitalize flex-grow-1"><?= $row['route'] ?></h5>
                            <a href="/Components/BuyTicket/buy_ticket.php?bus_id=<?= $row['bus_id'] ?>&schedule_id=<?= $row['schedule_id'] ?>" class="btn btn-warning ml-2">Buy Ticket</a>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Departure Time: <?= $row['departure_time'] ?></span>
                                    <span>Arrival Time: <?= $row['arrival_time'] ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Fare: <?= $row['fare'] ?></span>
                                    <span>
                                        Bus Type: <?= $row['bus_type'] ?>
                                        <a
                                                href="Components/Review/view_review.php?bus_id=<?= $row['bus_id'] ?>"
                                        >
                                            (<?= getAverageRating($row['bus_id'], $conn) ?>)
                                        </a>
                                    </span>
                                </li>
                                <li class="list-group-item">
                                    Driver: <?= $row['driver_first_name'] . ' ' . $row['driver_last_name'] ?>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Total Seats: <?= $row['total_seats'] ?></span>
                                    <span>Available Seats: <?= $row['available_seats'] ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
