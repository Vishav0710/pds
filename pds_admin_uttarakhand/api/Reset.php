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
$query = "SELECT * FROM login WHERE username='$username' AND password='$oldpassword'";
$result = mysqli_query($con, $query);

if (!$result) {
    echo "Error querying database: " . mysqli_error($con);
    return;
}

$numrows = mysqli_num_rows($result);

if ($numrows == 0) {
    echo "Error: Username or old password is incorrect";
    return;
}

// Update the password
$updateQuery = "UPDATE login SET password='$newpassword' WHERE username='$username'";
$updateResult = mysqli_query($con, $updateQuery);

if ($updateResult) {
    mysqli_close($con);
    echo "<script>window.location.href = '../Home.php';</script>";
} else {
    echo "Error updating password: " . mysqli_error($con);
}
?>
