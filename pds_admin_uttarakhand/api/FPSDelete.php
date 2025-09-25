<?php

require('../util/Connection.php');
require('../structures/FPS.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php'); 
require('../util/Encryption.php');
if(!SessionCheck()){
	return;
}

require('Header.php');


$person = new Login;
$person->setUsername($_POST["username"]);

$Encryption = new Encryption();
$decrypted = $Encryption->decrypt($_POST["password"], 'nonce_value');
if ($decrypted === null) {
	$person->setPassword($_POST["password"]);
} else {
	$person->setPassword($decrypted);
}

if($_SESSION['user']!=$person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

$query = "SELECT * FROM login WHERE username='".$person->getUsername()."'";
$result = mysqli_query($con,$query);
$row = mysqli_fetch_assoc($result);

if (empty($row)){
	echo "Error : Password or Username is incorrect";
	return;
}

$dbPassword = isset($row['password']) ? $row['password'] : '';
$authenticated = false;
if ($dbPassword !== '') {
	if (password_verify($person->getPassword(), $dbPassword)) {
		$authenticated = true;
	} elseif ($person->getPassword() === $dbPassword) {
		$authenticated = true;
	}
}

if (!$authenticated) {
	echo "Error : Password or Username is incorrect";
	return;
}

$FPS = new FPS;
$FPS->setUniqueid($_POST['uid']);

$query = $FPS->delete($FPS);

if($_POST['uid']=="all"){
	$query = $FPS->deleteall($FPS);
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
writeLog("User ->" ." FPS deleted -> ". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost) . " | " . $log_name);

echo "<script>window.location.href = '../FPS.php';</script>";


?>
<?php require('Fullui.php');  ?>