<?php
session_start();

include('../../Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? 0;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: add_driver.php?error=Invalid email format");
        exit();
    }

    if ($age < 18) {
        header("Location: add_driver.php?error=Driver must be at least 18 years old");
        exit();
    }

    $conn = connect_to_db();

    $sql_check = "SELECT * FROM driver d JOIN user u ON d.user_id = u.user_id WHERE u.email = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        header("Location: add_driver.php?error=User with that email already exists as a driver");
        exit();
    }

    $sql = "SELECT user_id FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: add_driver.php?error=User with that email not found");
        exit();
    }

    $row = $result->fetch_assoc();
    $userId = $row['user_id'];

    $sql_insert = "INSERT INTO driver (age, user_id) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ii", $age, $userId);
    if ($stmt_insert->execute()) {
        header("Location: add_driver.php?success=Driver added successfully");
    } else {
        header("Location: add_driver.php?error=Failed to add driver");
    }
    exit();

    $stmt->close();
    $stmt_insert->close();
    $stmt_check->close();
    $conn->close();
} else {
    header("Location: add_driver.php");
    exit();
}

