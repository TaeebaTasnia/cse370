<?php
session_start();

$error = $_GET['error'] ?? null;
$success = $_GET['success'] ?? null;
$new_admin_id = $_GET['new_admin_id'] ?? null;
$new_admin_name = $_GET['new_admin_name'] ?? null;
$new_admin_password = $_GET['new_admin_password'] ?? null;

include('../../Header/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add new Admin</title>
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
                <h2 class="text-center">Add New Admin</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="add_admin_process.php" method="post">
                    <div class="form-group">
                        <label for="name">Name of the Admin:</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Choose a Password for the Admin:</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-4">Create</button>
                </form>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        New Admin Created Successfully!
                        <br>
                        ID: <?php echo $new_admin_id; ?>
                        <br>
                        Name: <?php echo $new_admin_name; ?>
                        <br>
                        Password: <?php echo $new_admin_password; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>