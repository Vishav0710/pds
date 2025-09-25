<?php

require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');
require('../util/Encryption.php');

if(!SessionCheck()){
	return;
}

require('Header.php');


function formatName($name) {
	if(preg_match('/[^a-zA-Z\s]/', $name)){
        echo "Error : Name contains invalid characters. Only letters and spaces are allowed.";
		exit();
    }
    $name = ucwords(strtolower($name));
    return trim($name);
}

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

$District = new District;

$District->setName(formatName(str_replace("'","",$_POST['name'])));
$District->setId(str_replace("'","",$_POST['uid']));

$query = $District->update($District);
$result = mysqli_query($con,$query);

mysqli_close($con);

if($result){
	$filteredPost = $_POST; 
 	unset($filteredPost['username'], $filteredPost['password']); 
	writeLog("User ->" ." District Name Edit->". $_SESSION['user'] . "| Requested  JSON -> " . json_encode($filteredPost)); 

	//header("Location:../District.php");
	echo "<script>window.location.href = '../District.php';</script>";
}
else{
   echo "Error : in update";
}

?>
<?php require('Fullui.php');  ?>