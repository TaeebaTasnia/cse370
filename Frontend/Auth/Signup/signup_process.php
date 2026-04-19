<?php
session_start();
require_once('../db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($address)) {
        $error = "All fields are required.";
        header("Location: signup.php?error=" . urlencode($error));
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT); # bcrypt algorithm

    $conn = connect_to_db();

    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "User with this email already exists.";
        header("Location: signup.php?error=" . urlencode($error));
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO user (first_name, last_name, email, password, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $address);

    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;

        $stmt = $conn->prepare("INSERT INTO general (user_id) VALUES (?)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $_SESSION['user_type'] = "general";
        $_SESSION['auth'] = "true";
        header("Location: ../../index.php");
        exit();
    } else {
        $error = "Error occurred while signing up.";
        header("Location: signup.php?error=" . urlencode($error));
        exit();
    }

    $stmt->close();
    $conn->close();
}

