<?php

require('../util/Connection.php');
require('../structures/FPS.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');
if(!SessionCheck()){
	return;
}
$district = $_SESSION["district_district"];

require('Header.php');

$person = new Login;
$person->setUsername($_POST["username"] ?? '');
$person->setPassword($_POST["password"] ?? '');

if (!isset($_SESSION['district_user']) || $_SESSION['district_user'] !== $person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

// Fetch user by username and verify password hash
$stmt = $con->prepare("SELECT * FROM login WHERE username = ? LIMIT 1");
if (!$stmt) {
	error_log('[api/FPSDelete.php] prepare failed: ' . $con->error);
	echo "Error : Something went wrong";
	return;
}
$username = $person->getUsername();
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
	echo "Error : Password or Username is incorrect";
	$stmt->close();
	return;
}
$row = $res->fetch_assoc();
$stmt->close();

$dbHashedPassword = $row['password'] ?? '';
if (!password_verify($person->getPassword(), $dbHashedPassword)) {
	echo "Error : Password or Username is incorrect";
	return;
}

$FPS = new FPS;
$FPS->setUniqueid($_POST['uid']);

$query = $FPS->delete($FPS);

if($_POST['uid']=="all"){
	$query = $FPS->deletealldistrict($FPS, $district);
}

$log_query = $FPS->logname($FPS);
$log_name= "all";
$log_result = mysqli_query($con,$log_query);
if ($log_result && $row = $log_result->fetch_assoc()) {
	$log_name = $row['name'];
}

mysqli_query($con,$query);
mysqli_close($con);

$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("district_user ->" ." FPS deleted -> ". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost) . " | " . $log_name);

echo "<script>window.location.href = '../FPS.php';</script>";


?>
<?php require('Fullui.php');  ?>
