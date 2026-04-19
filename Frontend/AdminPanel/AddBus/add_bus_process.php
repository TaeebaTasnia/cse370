<?php
session_start();

require_once('../../Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bus_no = $_POST['bus_no'];
    $bus_type = $_POST['bus_type'];
    $capacity = $_POST['capacity'];

    if (empty($bus_no) || empty($bus_type)) {
        $error = "Bus number and Bus type are required.";
        header("Location: add_bus.php?error=" . urlencode($error));
        exit();
    }

    $conn = connect_to_db();

    $stmt_check = $conn->prepare("SELECT * FROM bus WHERE bus_no = ?");
    $stmt_check->bind_param("s", $bus_no);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $error = "Bus number already exists.";
        header("Location: add_bus.php?error=" . urlencode($error));
        exit();
    }

    $stmt_check->close();

    $stmt_insert = $conn->prepare("INSERT INTO bus (bus_no, capacity, bus_type, admin_id) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("sisi", $bus_no, $capacity, $bus_type, $_SESSION['admin_id']);

    if ($stmt_insert->execute()) {
        $new_bus_id = $stmt_insert->insert_id;
        $new_bus_no = $bus_no;
        $new_bus_type = $bus_type;

        header("Location: add_bus.php?success=true&new_bus_id=$new_bus_id&new_bus_no=$new_bus_no&new_bus_type=$new_bus_type");
        exit();
    } else {
        $error = "Error occurred while creating bus.";
        header("Location: add_bus.php?error=" . urlencode($error));
        exit();
    }

    $stmt_insert->close();
    $conn->close();
} else {
    header("Location: add_bus.php");
    exit();
}
?>
