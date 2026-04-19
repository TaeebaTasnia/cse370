<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['user_type'] != "admin") {
    header("Location: ../Auth/Login/login.php");
    exit();
}

include('../Header/header.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="card mt-5">
        <div class="card-body d-flex">
            <a href="AddAdmin/add_admin.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Add New Admin</a>
            <a href="AddAdmin/remove_admin.php" class="btn btn-danger p-3 w-25">Remove Admin</a>
        </div>
        <div class="card-body d-flex">
            <a href="AddBus/add_bus.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Add New Bus</a>
            <a href="AddBus/remove_bus.php" class="btn btn-danger p-3 w-25">Remove Bus</a>
        </div>
        <div class="card-body d-flex">
            <a href="AddDriver/add_driver.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Add New Driver</a>
            <a href="AddDriver/remove_driver.php" class="btn btn-danger p-3 w-25">Remove Driver</a>
        </div>
        <div class="card-body d-flex">
            <a href="AssignDriver/assign_driver.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Assign Driver to a Bus</a>
            <a href="AssignDriver/remove_driver_assign.php" class="btn btn-danger p-3 w-25">Remove Driver from a Bus</a>
        </div>
        <div class="card-body d-flex">
            <a href="AddBusSchedule/add_bus_schedule.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Add New Bus Schedule</a>
            <a href="AddBusSchedule/remove_bus_schedule.php" class="btn btn-danger p-3 w-25">Remove Bus Schedule</a>
        </div>
        <div class="card-body d-flex">
            <a href="AssignBusSchedule/assign_bus_schedule.php" class="btn btn-primary flex-grow-1 mr-2 p-3">Assign Bus Schedule</a>
            <a href="AssignBusSchedule/remove_bus_schedule_assign.php" class="btn btn-danger p-3 w-25">Remove Schedule from a Bus</a>
        </div>
    </div>

</div>
</body>
</html>

