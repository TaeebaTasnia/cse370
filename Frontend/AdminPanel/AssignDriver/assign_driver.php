<?php
session_start();

$error = $_GET['error'] ?? null;
$success = $_GET['success'] ?? null;

include('../../Header/header.php');
require_once('../../Auth/db_connector.php');

$conn = connect_to_db();

$stmt_drivers = $conn->prepare("SELECT d.user_id, u.first_name, u.last_name, u.email FROM driver d JOIN user u ON d.user_id = u.user_id WHERE d.user_id NOT IN (SELECT user_id FROM drives)");
$stmt_drivers->execute();
$result_drivers = $stmt_drivers->get_result();

$stmt_buses = $conn->prepare("SELECT * FROM Bus WHERE bus_id NOT IN (SELECT bus_id FROM drives)");
$stmt_buses->execute();
$result_buses = $stmt_buses->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Driver</title>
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
                <h2 class="text-center">Assign Driver</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <form action="assign_driver_process.php" method="post">
                    <div class="form-group">
                        <label for="driver_id">Select Driver:</label>
                        <select name="driver_id" class="form-control" id="driver_id">
                            <option value="" disabled selected>-- Select Driver --</option>
                            <?php while ($row = $result_drivers->fetch_assoc()): ?>
                                <option value="<?php echo $row['user_id']; ?>"><?php echo $row['first_name'] . ' ' . $row['last_name'] . ' (' . $row['email'] . ')'; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bus_id">Select Bus:</label>
                        <select name="bus_id" class="form-control" id="bus_id">
                            <option value="" disabled selected>-- Select Bus --</option>
                            <?php while ($row = $result_buses->fetch_assoc()): ?>
                                <option value="<?php echo $row['bus_id']; ?>"><?php echo $row['bus_no'] . ' ' . '[' . $row['bus_type'] . ']'; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-4">Assign</button>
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

<?php
$stmt_drivers->close();
$stmt_buses->close();
$conn->close();
?>
