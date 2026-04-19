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
    <title>Add new Driver</title>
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
                <h2 class="text-center">Add New Driver</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="add_driver_process.php" method="post">
                    <div class="form-group">
                        <label for="email">User Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="age">Driver Age:</label>
                        <input type="number" maxlength="2" class="form-control" id="age" name="age" required>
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