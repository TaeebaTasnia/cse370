<?php
session_start();

if (!isset($_SESSION['auth'])) {
    header("Location: /Auth/Login/login.php");
    exit();
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    if (empty($_POST['rating'])) {
        $errors[] = "Rating is required.";
    }
    if (empty($_POST['review_text'])) {
        $errors[] = "Review text is required.";
    }

    if (empty($errors)) {
        $conn = connect_to_db();
        $ticket_id = $_POST['ticket_id'];
        $rating = $_POST['rating'];
        $review_text = $_POST['review_text'];
        $review_date = date("Y-m-d H:i:s");

        $stmt = $conn->prepare("INSERT INTO Review (rating, review_date, review_text, ticket_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("dssi", $rating, $review_date, $review_text, $ticket_id);
        $stmt->execute();

        header("Location: /Components/Tickets/tickets.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Review</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 500px;
        }

        .form-group label {
            font-weight: bold;
        }

        .error-message {
            color: #dc3545;
        }
    </style>
</head>
<body>
<div id="back">
    <a href="/Components/Tickets/tickets.php" class="btn btn-outline-dark mt-4 ml-4"><- Back</a>
</div>
<div class="container mt-4">
    <h2 class="mb-4">Write Review</h2>
    <form action="" method="post">
        <div class="form-group">
            <label for="rating">Rating:</label>
            <input type="number" class="form-control" id="rating" name="rating" min="0" max="5" step="0.1" value="0" placeholder="4.9" required>
        </div>
        <div class="form-group">
            <label for="review_text">Review:</label>
            <textarea class="form-control" id="review_text" name="review_text" rows="5" maxlength="10240" required></textarea>
        </div>
        <?php if(isset($_POST['ticket_id'])): ?>
            <input type="hidden" name="ticket_id" value="<?= $_POST['ticket_id'] ?>">
        <?php endif; ?>
        <button type="submit" class="btn btn-primary btn-block">Submit</button>
    </form>
</div>
</body>
</html>
