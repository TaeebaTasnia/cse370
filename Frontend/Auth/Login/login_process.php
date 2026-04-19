<?php
session_start();

require_once('../db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
        header("Location: login.php?error=" . urlencode($error));
        exit();
    }

    $conn = connect_to_db();

    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $user_id = $row['user_id'];

            $stmt_general = $conn->prepare("SELECT * FROM general WHERE user_id = ?");
            $stmt_general->bind_param("i", $user_id);
            $stmt_general->execute();

            if ($stmt_general->get_result()->num_rows == 1) {
                $_SESSION['user_type'] = "general";
                $_SESSION['auth'] = "true";

                $stmt_driver = $conn->prepare("SELECT * FROM driver WHERE user_id = ?");
                $stmt_driver->bind_param("i", $user_id);
                $stmt_driver->execute();

                if ($stmt_driver->get_result()->num_rows == 1) {
                    $_SESSION['user_type'] = "driver";
                }

                header("Location: ../../index.php");
                exit();
            } else {
                session_destroy();
                $error = "User does not have access.";
                header("Location: login.php?error=" . urlencode($error));
                exit();
            }
        } else {
            $error = "Incorrect password.";
            header("Location: login.php?error=" . urlencode($error));
            exit();
        }
    } else {
        $error = "User with email '$email' does not exist.";
        header("Location: login.php?error=" . urlencode($error));
        exit();
    }

    $stmt->close();
    $conn->close();
}

