<?php

require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Security.php');
require ('../util/Encryption.php');
require('../util/Logger.php');
$nonceValue = 'nonce_value';

if(!SessionCheck()){
	return;
}

require('Header.php');

if(empty($_POST) || empty($_SESSION) || empty($_POST['username']) || empty($_POST['password'])){
    die("Something went wrong...");
}


$person = new Login;
$person->setUsername($_POST["username"]);

$Encryption = new Encryption();
$decrypted = $Encryption->decrypt($_POST["password"], $nonceValue);
// If decryption fails, assume password was sent in plain text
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
		// fallback for plaintext-stored passwords
		$authenticated = true;
	}
}

if ($authenticated) {
	$District = new District;
	$District->setId($_POST['uid']);

	$query = $District->delete($District);
	
	$log_query = $District->logname($District);
	$log_result = mysqli_query($con,$log_query);
	if ($log_result && $row = $log_result->fetch_assoc()) {
		$log_name =  $row['name'];
	}

	mysqli_query($con,$query);
	mysqli_close($con);

	echo "<script>window.location.href = '../District.php';</script>";
}else{
	echo "Password or Username is incorrect" ;
}

?>
<?php require('Fullui.php');  ?>