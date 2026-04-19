<?php
session_start();

require_once('../../Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $driverId = $_POST['driver_id'] ?? '';
    $busId = $_POST['bus_id'] ?? '';

    if (empty($driverId) || empty($busId)) {
        $error = "Please select a driver and a bus.";
        header("Location: assign_driver.php?error=" . urlencode($error));
        exit();
    }

    $conn = connect_to_db();

    $stmt_check = $conn->prepare("SELECT * FROM driver WHERE user_id = ?");
    $stmt_check->bind_param("i", $driverId);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows == 0) {
        $error = "Selected driver is not available.";
        header("Location: assign_driver.php?error=" . urlencode($error));
        exit();
    }

    $stmt_check->close();

    $stmt_check = $conn->prepare("SELECT * FROM Bus WHERE bus_id = ?");
    $stmt_check->bind_param("i", $busId);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows == 0) {
        $error = "Selected bus is not available or already assigned.";
        header("Location: assign_driver.php?error=" . urlencode($error));
        exit();
    }

    $stmt_check->close();

    $stmt_insert = $conn->prepare("INSERT INTO drives (user_id, bus_id) VALUES (?, ?)");
    $stmt_insert->bind_param("ii", $driverId, $busId);

    if ($stmt_insert->execute()) {
        $success = "Driver assigned to the bus successfully.";
        header("Location: assign_driver.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "Failed to assign driver to the bus.";
        header("Location: assign_driver.php?error=" . urlencode($error));
        exit();
    }

    $stmt_insert->close();
    $conn->close();
} else {
    header("Location: assign_driver.php");
    exit();
}
?>
