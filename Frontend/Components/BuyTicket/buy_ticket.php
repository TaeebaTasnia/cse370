<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: /Auth/Login/login.php");
    exit();
}

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

$seats = [];

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['bus_id']) && isset($_GET['schedule_id'])) {
    $bus_id = $_GET['bus_id'];
    $schedule_id = $_GET['schedule_id'];

    $conn = connect_to_db();

    $stmt = $conn->prepare("SELECT seat_id, seat_number, ticket_id FROM Seat WHERE bus_id = ? AND schedule_id = ?");
    $stmt->bind_param("ii", $bus_id, $schedule_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $seats = $result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_seats = isset($_POST['selected_seats']) ? $_POST['selected_seats'] : [];

    $bus_id = $_GET['bus_id'];
    $schedule_id = $_GET['schedule_id'];

    $conn = connect_to_db();
    $stmt = $conn->prepare("INSERT INTO Ticket (bus_id, schedule_id, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $bus_id, $schedule_id, $_SESSION['user_id']);
    $stmt->execute();
    $ticket_id = $stmt->insert_id;

    $stmt = $conn->prepare("SELECT seat_number FROM Seat WHERE bus_id = ? AND schedule_id = ? AND ticket_id IS NULL");
    $stmt->bind_param("ii", $bus_id, $schedule_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $all_seats = $result->fetch_all(MYSQLI_ASSOC);

    $unselected_seats = array_diff(array_column($all_seats, 'seat_number'), $selected_seats);

    foreach ($unselected_seats as $seat_number) {
        $stmt = $conn->prepare("UPDATE Seat SET ticket_id = ? WHERE bus_id = ? AND schedule_id = ? AND seat_number = ?");
        $stmt->bind_param("iiii", $ticket_id, $bus_id, $schedule_id, $seat_number);
        $stmt->execute();
    }

    header("Location: {$_SERVER['PHP_SELF']}?bus_id=$bus_id&schedule_id=$schedule_id&success=true");
    exit();
}

$success_message = isset($_GET['success']) ? "Tickets purchased successfully." : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Ticket</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .selected {
            background-color: #007bff !important;
            color: white !important;
        }
        .purchased {
            background-color: darkgray !important;
            color: white !important;
            pointer-events: none;
        }
        .success-message {
            position: fixed;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            display: none;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <?php if (!empty($seats)): ?>
        <h2>Select Seats</h2>
        <form action="" method="post" id="seatSelectionForm">
            <div class="row">
                <?php foreach ($seats as $seat): ?>
                    <div class="col-3 mb-3">
                        <?php
                        $button_class = 'btn-outline-primary';
                        if ($seat['ticket_id'] !== null) {
                            $button_class = 'purchased';
                        }
                        ?>
                        <button type="button" class="btn <?= $button_class ?> btn-block seat" data-seat="<?= $seat['seat_number'] ?>" <?= $seat['ticket_id'] !== null ? 'disabled' : '' ?>>
                            Seat <?= $seat['seat_number'] ?>
                        </button>
                        <input type="hidden" name="selected_seats[]" value="<?= $seat['seat_number'] ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Purchase</button>
        </form>
    <?php elseif ($success_message): ?>
        <div class="alert alert-success" role="alert">
            <?= $success_message ?>
        </div>
    <?php else: ?>
        <div class="alert alert-danger" role="alert">
            No available seats found.
        </div>
    <?php endif; ?>
</div>

<div class="success-message" id="successMessage">
    Tickets purchased successfully.
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let seats = document.querySelectorAll(".seat");

        seats.forEach(function (seat) {
            seat.addEventListener("click", function () {
                seat.classList.toggle("selected");

                let hiddenInput = seat.nextElementSibling;
                if (hiddenInput.value === "") {
                    hiddenInput.value = seat.dataset.seat;
                } else {
                    hiddenInput.value = "";
                }
            });
        });

        <?php if ($success_message): ?>
        setTimeout(function () {
            document.getElementById('successMessage').style.display = 'block';
        }, 500);
        <?php endif; ?>
    });
</script>
</body>
</html>
