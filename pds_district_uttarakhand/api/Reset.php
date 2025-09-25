<?php
require('../util/Connection.php');
require('../structures/Login.php');

// Get POST data
$username = $_POST["username"];
$oldpassword = $_POST["oldpassword"];
$newpassword = $_POST["newpassword"];
$confirmpassword = $_POST["confirmpassword"];

// Check for empty fields
if ($newpassword == "" || $confirmpassword == "") {
    echo "Error: Password is empty";
    return;
}

// Check if new passwords match
if ($newpassword != $confirmpassword) {
    echo "Error: Passwords do not match";
    return;
}

// Verify username and old password
$stmt = $con->prepare("SELECT password FROM login WHERE username = ? LIMIT 1");
if ($stmt === false) {
    echo "Error querying database";
    return;
}
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result === false || $result->num_rows === 0) {
    echo "Error: Username or old password is incorrect";
    $stmt->close();
    return;
}
$row = $result->fetch_assoc();
$stmt->close();

$storedHash = $row['password'] ?? '';
if (!password_verify($oldpassword, $storedHash)) {
    echo "Error: Username or old password is incorrect";
    return;
}

// Hash the new password and update
$newHashed = password_hash($newpassword, PASSWORD_DEFAULT);
$updateStmt = $con->prepare("UPDATE login SET password = ? WHERE username = ?");
if ($updateStmt === false) {
    echo "Error updating password";
    return;
}
$updateStmt->bind_param('ss', $newHashed, $username);
$ok = $updateStmt->execute();
$updateStmt->close();

if ($ok) {
    mysqli_close($con);
    echo "<script>window.location.href = '../Home.php';</script>";
} else {
    echo "Error updating password";
}
?>
