<?php
require('../util/Connection.php');
require('../structures/Login.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

require('Header.php');

$person = new Login;
$person->setUsername($_POST["username"] ?? '');
$person->setPassword($_POST["password"] ?? '');

if(!isset($_SESSION['district_user']) || $_SESSION['district_user'] !== $person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

// Verify credentials securely
$stmt = $con->prepare("SELECT * FROM login WHERE username = ? LIMIT 1");
if ($stmt === false) {
	echo "Error : Database prepare failed";
	return;
}
$username_param = $person->getUsername();
$stmt->bind_param('s', $username_param);
$stmt->execute();
$result = $stmt->get_result();
if ($result === false || $result->num_rows === 0) {
	echo "Error : Password or Username is incorrect";
	$stmt->close();
	return;
}
$row = $result->fetch_assoc();
$stmt->close();

if (!password_verify($person->getPassword(), $row['password'] ?? '')) {
	echo "Error : Password or Username is incorrect";
	return;
}


$person = new Login;
$person->setUsername($_POST["newusername"]);
$person->setPassword($_POST["newpassword"]);
$person->setRole($_POST["district"]);
$uid = uniqid();

$query = "SELECT * FROM login WHERE username='".$person->getUsername()."'";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);

if($numrows == 1){
	echo "Error : Username already exist";
}
else if($numrows == 0){
	// Hash the password before storing
	$hashed = password_hash($person->getPassword(), PASSWORD_DEFAULT);
	$stmt = $con->prepare("INSERT INTO login (username,password,uid,role,verified) VALUES (?, ?, ?, ?, '0')");
	if ($stmt !== false) {
		$newusername = $person->getUsername();
		$newrole = strtolower($person->getRole());
		// 4 string parameters
		$stmt->bind_param('ssss', $newusername, $hashed, $uid, $newrole);
		$execOk = $stmt->execute();
		$stmt->close();
		if (!$execOk) {
			// Fall back to a direct query if execute failed
			$query1 = "INSERT INTO login (username,password,uid,role,verified) VALUES ('".mysqli_real_escape_string($con,$person->getUsername())."','".mysqli_real_escape_string($con,$hashed)."','".mysqli_real_escape_string($con,$uid)."','".mysqli_real_escape_string($con,strtolower($person->getRole()))."','0')";
			mysqli_query($con,$query1);
		}
	} else {
		// Fallback to simple query if prepare fails
		$query1 = "INSERT INTO login (username,password,uid,role,verified) VALUES ('".mysqli_real_escape_string($con,$person->getUsername())."','".mysqli_real_escape_string($con,$hashed)."','".mysqli_real_escape_string($con,$uid)."','".mysqli_real_escape_string($con,strtolower($person->getRole()))."','0')";
		mysqli_query($con,$query1);
	}

	mysqli_close($con);
	echo "<script>window.location.href = '../Userdata.php';</script>";
}
?>
<?php require('Fullui.php');  ?>