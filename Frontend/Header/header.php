<?php
if (!isset($_SESSION['auth'])) {
    header("Location: ../Auth/Login/login.php");
    exit();
}

$user_type = $_SESSION['user_type'];

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: /Auth/Login/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <a href="/index.php" class="mb-0 font-weight-bold" style="font-size: 28px; color: black; text-decoration: none;" onmouseover="this.style.color='Lime';" onmouseout="this.style.color='black';">Bus Finder</a>

            <div class="d-flex">
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                if (($user_type == "general" || $user_type == "driver") && $current_page != "tickets.php") {
                    ?>
                    <a href="/Components/Tickets/tickets.php" class="btn btn-outline-dark mr-2">Tickets</a>
                <?php } ?>
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                if (($user_type == "driver") && $current_page != "driving_schedule.php") {
                    ?>
                    <a href="/Components/DrivingSchedule/driving_schedule.php" class="btn btn-outline-dark mr-2">Driving Schedule</a>
                <?php } ?>
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                if (($user_type == "general" || $user_type == "driver") && $current_page != "profile.php") {
                    ?>
                    <a href="/Header/profile.php" class="btn btn-outline-dark mr-2">Profile</a>
                <?php } ?>
                <form action="" method="post">
                    <button type="submit" name="logout" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
