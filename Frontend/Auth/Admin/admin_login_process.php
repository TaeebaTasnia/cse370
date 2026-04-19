<?php
session_start();

require_once('../db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $password = $_POST['password'];

    if (empty($id) || empty($password)) {
        $error = "ID and password are required.";
        header("Location: admin.php?error=" . urlencode($error));
        exit();
    }

    $conn = connect_to_db();

    $stmt = $conn->prepare("SELECT * FROM admin WHERE admin_id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['admin_id'];
            $user_id = $row['user_id'];
            $_SESSION['user_type'] = "admin";
            $_SESSION['auth'] = "true";
            header("Location: ../../index.php");
            exit();
        } else {
            $error = "Incorrect password.";
            header("Location: admin.php?error=" . urlencode($error));
            exit();
        }
    } else {
        $error = "User with ID '$id' does not exist.";
        header("Location: admin.php?error=" . urlencode($error));
        exit();
    }

    $stmt->close();
    $conn->close();
}

