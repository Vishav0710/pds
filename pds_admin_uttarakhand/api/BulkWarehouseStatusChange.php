<?php

require('../util/Connection.php');
require('../structures/Warehouse.php');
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

$district = $_POST["district"];
$status = $_POST["status"];

if($status=='active'){
	$query = "UPDATE warehouse SET active='1' WHERE district='$district'";
	writeLog("User ->" ." Warehouse Active -> ". $_SESSION['user'] . "| " . $district);
}
else{
	$query = "UPDATE warehouse SET active='0' WHERE district='$district'";
	writeLog("User ->" ." Warehouse InActive -> ". $_SESSION['user'] . "| " . $district);
}
mysqli_query($con, $query);
echo "<script>window.location.href = '../Warehouse.php';</script>";


?>
<?php require('Fullui.php');  ?>