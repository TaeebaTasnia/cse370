<?php
session_start();

$error = $_GET['error'] ?? null;
$success = $_GET['success'] ?? null;
$new_bus_id = $_GET['new_bus_id'] ?? null;
$new_bus_no = $_GET['new_bus_no'] ?? null;
$new_bus_type = $_GET['new_bus_type'] ?? null;

include('../../Header/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add new Bus</title>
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
                <h2 class="text-center">Add New Bus</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="add_bus_process.php" method="post">
                    <div class="form-group">
                        <label for="bus_no">Bus Number:</label>
                        <input type="text" class="form-control" id="bus_no" name="bus_no" required>
                    </div>

                    <div class="form-group">
                        <label for="capacity">Enter Bus Capacity:</label>
                        <input type="number" max="64" min="4" class="form-control" id="capacity" name="capacity" required>
                    </div>

                    <div class="form-group">
                        <label for="bus_type">Bus Type:</label>
                        <select name="bus_type" class="form-control" id="bus_type" required>
                            <option value="" disabled selected>-- Select Bus Type --</option>
                            <option value="AC">AC</option>
                            <option value="Non-AC">Non-AC</option>
                        </select>
                    </div>


                    <button type="submit" class="btn btn-primary btn-block mt-4">Create</button>
                </form>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        Bus added successfully!
                        <div class="mt-3">
                            <h5>Bus ID: <?php echo $new_bus_id; ?></h5>
                            <h5>Bus Number: <?php echo $new_bus_no; ?></h5>
                            <h5>Bus Type: <?php echo $new_bus_type; ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>