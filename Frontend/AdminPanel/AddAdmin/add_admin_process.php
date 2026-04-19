<?php
session_start();

require_once('../../Auth/db_connector.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $password = $_POST['password'];

    if (empty($name) || empty($password)) {
        $error = "Name and password are required.";
        header("Location: add_admin.php?error=" . urlencode($error));
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT); # bcrypt algorithm

    $conn = connect_to_db();

    $stmt = $conn->prepare("INSERT INTO admin (name, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $hashed_password);

    if ($stmt->execute()) {
        $new_admin_id = $stmt->insert_id;
        $new_admin_name = $name;
        $new_admin_password = $password;

        header("Location: add_admin.php?success=true&new_admin_id=$new_admin_id &new_admin_name=$new_admin_name &new_admin_password=$new_admin_password");
        exit();
    } else {
        $error = "Error occurred while Creating Admin.";
        header("Location: add_admin.php?error=" . urlencode($error));
        exit();
    }

    $stmt->close();
    $conn->close();
}

