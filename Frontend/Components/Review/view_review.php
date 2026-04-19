<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: /Auth/Login/login.php");
    exit();
}

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

$conn = connect_to_db();

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['bus_id'])) {
    $bus_id = $_GET['bus_id'];

    $stmt = $conn->prepare("SELECT bus_no, bus_type FROM Bus WHERE bus_id = ?");
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bus_info = $result->fetch_assoc();
    $bus_no = $bus_info['bus_no'];
    $bus_type = $bus_info['bus_type'];

    $stmt = $conn->prepare("SELECT r.review_id, r.rating, r.review_date, r.review_text, u.first_name, u.last_name
                            FROM review r
                            JOIN Ticket t ON r.ticket_id = t.ticket_id
                            JOIN User u ON t.user_id = u.user_id
                            WHERE t.bus_id = ?
                            ORDER BY r.review_date DESC");
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews for <?= $bus_no ?> [<?= $bus_type ?>]</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="card mt-5">
        <div class="card-header bg-primary text-white">
            <h2 class="text-center">Reviews for <?= $bus_no ?> [<?= $bus_type ?>]</h2>
        </div>
        <div class="card-body">
            <?php if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['bus_id'])): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="card-title">
                                <?= $row['first_name'] . ' ' . $row['last_name'] ?> - Rating: <?= $row['rating'] ?>
                            </h5>
                            <h6 class="card-subtitle text-muted"><?= $row['review_date'] ?></h6>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?= $row['review_text'] ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
