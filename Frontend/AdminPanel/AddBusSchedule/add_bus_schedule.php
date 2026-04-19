<?php
session_start();

$error = $_GET['error'] ?? null;
$success = $_GET['success'] ?? null;

include('../../Header/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add new Bus Schedule</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="mx-3 d-flex">
    <a href="../admin_panel.php" class="btn btn-primary btn-lg bg-secondary float-left"><- Back</a>
</div>

<div class="container d-flex justify-content-center mt-5" style="height: 100vh;">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="text-center">Add New Bus Schedule</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="add_bus_schedule_process.php" method="post">
                    <div class="form-group">
                        <label for="bus_departure_time">Bus Departure:</label>
                        <input type="datetime-local" class="form-control" id="bus_departure_time" name="bus_departure_time" required>
                    </div>
                    <div class="form-group">
                        <label for="bus_departure_place">Bus Departure Place:</label>
                        <input type="text" class="form-control" id="bus_departure_place" name="bus_departure_place" required>
                    </div>
                    <div class="form-group">
                        <label for="bus_arrival_time">Bus Arrival Time:</label>
                        <input type="datetime-local" class="form-control" id="bus_arrival_time" name="bus_arrival_time" required>
                    </div>
                    <div class="form-group">
                        <label for="bus_arrival_place">Bus Arrival Place:</label>
                        <input type="text" class="form-control" id="bus_arrival_place" name="bus_arrival_place" required>
                    </div>
                    <div class="form-group">
                        <label for="distance">Distance:</label>
                        <input type="number" class="form-control" id="distance" name="distance" required>
                    </div>
                    <div class="form-group">
                        <label for="fare">Fare:</label>
                        <input type="number" class="form-control" id="fare" name="fare" required>
                    </div>


                    <button type="submit" class="btn btn-primary btn-block mt-4">Create</button>
                </form>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        <?php echo $success; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>