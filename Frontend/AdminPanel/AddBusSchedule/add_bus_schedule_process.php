<?php
session_start();

require_once('../../Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bus_departure_time = $_POST['bus_departure_time'];
    $bus_departure_place = $_POST['bus_departure_place'];
    $bus_arrival_time = $_POST['bus_arrival_time'];
    $bus_arrival_place = $_POST['bus_arrival_place'];
    $distance = $_POST['distance'];
    $fare = $_POST['fare'];

    if (empty($bus_departure_time) || empty($bus_departure_place) || empty($bus_arrival_time) || empty($bus_arrival_place) || empty($distance) || empty($fare)) {
        $error = "All fields are required.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    if ($fare < 10) {
        $error = "Fare must be greater than or equal to 10.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    if ($distance <= 0) {
        $error = "Distance must be greater than 0.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    if (strtotime($bus_departure_time) >= strtotime($bus_arrival_time)) {
        $error = "Departure time must be earlier than arrival time.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    $conn = connect_to_db();

    $stmt_check = $conn->prepare("SELECT * FROM Bus_schedule WHERE route = ? AND departure_time = ? AND arrival_time = ?");
    $stmt_check->bind_param("sss", $route, $bus_departure_time, $bus_arrival_time);

    $route = $bus_departure_place . ' - ' . $bus_arrival_place;
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $error = "Bus schedule with the same route and same departure and arrival time already exists.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    $stmt_insert = $conn->prepare("INSERT INTO Bus_schedule (fare, route, distance, departure_time, arrival_time, admin_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("isissi", $fare, $route, $distance, $bus_departure_time, $bus_arrival_time, $_SESSION['user_id']);

    if ($stmt_insert->execute()) {
        $success = "Bus schedule created successfully.";
        header("Location: add_bus_schedule.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "Error occurred while creating bus schedule.";
        header("Location: add_bus_schedule.php?error=" . urlencode($error));
        exit();
    }

    $stmt_check->close();
    $stmt_insert->close();
    $conn->close();
} else {
    header("Location: add_bus_schedule.php");
    exit();
}

