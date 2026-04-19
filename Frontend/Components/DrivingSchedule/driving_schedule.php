<?php
session_start();

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

$conn = connect_to_db();

$current_time = date("Y-m-d H:i:s");

$sql = "SELECT bs.route, b.bus_no, bs.departure_time, bs.arrival_time, bs.distance 
        FROM Bus_schedule bs 
        INNER JOIN bus_schedule_junction bsj ON bsj.schedule_id = bs.schedule_id 
        INNER JOIN Bus b ON bsj.bus_id = b.bus_id 
        INNER JOIN drives d ON b.bus_id = d.bus_id 
        WHERE bs.departure_time > '$current_time' AND d.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Trips</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Upcoming Trips</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Route</th>
                <th>Bus Number</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Distance</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['route'] . "</td>";
                    echo "<td>" . $row['bus_no'] . "</td>";
                    echo "<td>" . $row['departure_time'] . "</td>";
                    echo "<td>" . $row['arrival_time'] . "</td>";
                    echo "<td>" . $row['distance'] . " km" . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No upcoming trips found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
