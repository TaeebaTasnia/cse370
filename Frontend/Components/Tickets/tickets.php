<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: /Auth/Login/login.php");
    exit();
}

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

function refundTicket($conn, $ticket_id)
{
    $stmt = $conn->prepare("UPDATE Seat SET ticket_id = NULL WHERE ticket_id = ?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM Ticket WHERE ticket_id = ?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['refund_ticket'])) {
    $ticket_id = $_POST['ticket_id'];

    $conn = connect_to_db();
    refundTicket($conn, $ticket_id);

    $success_message = "Ticket refunded successfully.";
}

$conn = connect_to_db();
$stmt = $conn->prepare("SELECT Ticket.ticket_id, Bus_schedule.route, Bus_schedule.departure_time, Bus_schedule.arrival_time, Bus_schedule.distance, Bus.bus_no, Bus.bus_type, driver.user_id, CONCAT(user.first_name, ' ', user.last_name) AS driver_name, GROUP_CONCAT(Seat.seat_number) AS seats
                       FROM Ticket
                       INNER JOIN Bus_schedule ON Ticket.schedule_id = Bus_schedule.schedule_id
                       INNER JOIN Bus ON Ticket.bus_id = Bus.bus_id
                       INNER JOIN drives ON Bus.bus_id = drives.bus_id
                       INNER JOIN driver ON drives.user_id = driver.user_id
                       INNER JOIN user ON driver.user_id = user.user_id
                       LEFT JOIN Seat ON Ticket.ticket_id = Seat.ticket_id
                       WHERE Ticket.user_id = ?
                       GROUP BY Ticket.ticket_id");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$tickets = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            color: #333;
        }

        .card-text {
            color: #666;
        }

        .btn-refund {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-refund:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-review {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-review:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success" role="alert">
            <?= $success_message ?>
        </div>
    <?php endif; ?>
    <h2 class="text-center mb-4">My Tickets</h2>
    <?php if (!empty($tickets)): ?>
        <div class="row">
            <?php foreach ($tickets as $ticket): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title text-center mb-4">Ticket #<?= $ticket['ticket_id'] ?></h5>
                            <p class="card-text"><strong>Route:</strong> <?= $ticket['route'] ?></p>
                            <p class="card-text"><strong>Start Time:</strong> <?= $ticket['departure_time'] ?></p>
                            <p class="card-text"><strong>End Time:</strong> <?= $ticket['arrival_time'] ?></p>
                            <p class="card-text"><strong>Distance:</strong> <?= $ticket['distance'] ?> km</p>
                            <p class="card-text"><strong>Bus Number:</strong> <?= $ticket['bus_no'] ?></p>
                            <p class="card-text"><strong>Bus Type:</strong> <?= $ticket['bus_type'] ?></p>
                            <p class="card-text"><strong>Driver Name:</strong> <?= $ticket['driver_name'] ?></p>
                            <p class="card-text"><strong>Seats:</strong> <?= $ticket['seats'] ?></p>
                            <?php if (strtotime($ticket['arrival_time']) < time()): ?>
                                <?php
                                $stmt_review_check = $conn->prepare("SELECT * FROM review WHERE ticket_id = ?");
                                $stmt_review_check->bind_param("i", $ticket['ticket_id']);
                                $stmt_review_check->execute();
                                $result_review_check = $stmt_review_check->get_result();
                                $review_given = $result_review_check->num_rows > 0;
                                ?>
                                <?php if ($review_given): ?>
                                    <p class="text-center btn-info btn btn-block disabled">You Reviewed!</p>
                                <?php else: ?>
                                    <form action="../Review/review.php" method="post">
                                        <input type="hidden" name="ticket_id" value="<?= $ticket['ticket_id'] ?>">
                                        <button type="submit" class="btn btn-review btn-block" name="write_review">Write Review</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <form action="" method="post">
                                    <input type="hidden" name="ticket_id" value="<?= $ticket['ticket_id'] ?>">
                                    <button type="submit" class="btn btn-refund btn-block" name="refund_ticket">Refund</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No tickets found.</p>
    <?php endif; ?>
</div>
</body>
</html>
