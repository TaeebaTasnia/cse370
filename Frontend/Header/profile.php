<?php
session_start();

include($_SERVER['DOCUMENT_ROOT'] . '/Header/header.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Auth/db_connector.php');

function setSuccessMessage($message) {
    $_SESSION['success_message'] = $message;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $address = $_POST['address'];
    $user_id = $_SESSION['user_id'];

    if (!empty($first_name) && !empty($last_name) && !empty($address)) {
        $conn = connect_to_db();

        $stmt = $conn->prepare("UPDATE user SET first_name=?, last_name=?, address=? WHERE user_id=?");
        $stmt->bind_param("sssi", $first_name, $last_name, $address, $user_id);
        $stmt->execute();

        setSuccessMessage("Profile updated successfully.");

        $stmt->close();
        $conn->close();

        header("Location: profile.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_phone'])) {
    $phone_number = $_POST['phone_number'];
    $user_id = $_SESSION['user_id'];

    if (!empty($phone_number)) {
        $conn = connect_to_db();

        $stmt = $conn->prepare("INSERT INTO User_phone_numbers (phone_number, user_id) VALUES (?, ?)");
        $stmt->bind_param("si", $phone_number, $user_id);
        $stmt->execute();

        setSuccessMessage("Phone number added successfully.");

        $stmt->close();
        $conn->close();

        header("Location: profile.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_phone'])) {
    $phone_number = $_POST['phone_number'];
    $user_id = $_SESSION['user_id'];

    if (!empty($phone_number)) {
        $conn = connect_to_db();

        $stmt = $conn->prepare("DELETE FROM User_phone_numbers WHERE phone_number = ? AND user_id = ?");
        $stmt->bind_param("si", $phone_number, $user_id);
        $stmt->execute();

        setSuccessMessage("Phone number deleted successfully.");

        $stmt->close();
        $conn->close();

        header("Location: profile.php");
        exit();
    }
}

$conn = connect_to_db();
$user_id = $_SESSION['user_id'];
$stmt_profile = $conn->prepare("SELECT u.*, IFNULL(d.age, 0) AS age, IFNULL(d.user_id, 0) AS driver FROM user u LEFT JOIN driver d ON u.user_id = d.user_id WHERE u.user_id = ?");
$stmt_profile->bind_param("i", $user_id);
$stmt_profile->execute();
$result_profile = $stmt_profile->get_result();
$row_profile = $result_profile->fetch_assoc();
$stmt_profile->close();

$stmt_phone = $conn->prepare("SELECT phone_number FROM User_phone_numbers WHERE user_id = ?");
$stmt_phone->bind_param("i", $user_id);
$stmt_phone->execute();
$result_phone = $stmt_phone->get_result();
$stmt_phone->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if(isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $_SESSION['success_message']; ?>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="text-center">User Profile</h4>
                </div>
                <div class="card-body">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" value="<?php echo $row_profile['email']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="first_name">First Name:</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $row_profile['first_name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name:</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $row_profile['last_name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address:</label>
                            <input type="text" class="form-control" id="address" name="address" value="<?php echo $row_profile['address']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="user_type">User Type:</label>
                            <input type="text" class="form-control" id="user_type" value="<?php echo $row_profile['driver'] ? 'Driver' : 'General'; ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary" name="update_profile">Update Profile</button>
                    </form>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header bg-secondary text-white">
                    <h5 class="text-center">Phone Numbers</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php while($row_phone = $result_phone->fetch_assoc()): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center"><?php echo $row_phone['phone_number']; ?>
                                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                    <input type="hidden" name="phone_number" value="<?php echo $row_phone['phone_number']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" name="delete_phone">Delete</button>
                                </form>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="mt-3">
                        <div class="form-group">
                            <label for="phone_number">Add Phone Number:</label>
                            <input type="tel" class="form-control" id="phone_number" name="phone_number" placeholder="Enter phone number" required>
                        </div>
                        <button type="submit" class="btn btn-success" name="add_phone">Add Phone Number</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
