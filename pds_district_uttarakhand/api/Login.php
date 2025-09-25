<?php
require('../util/Connection.php');
require('../structures/Login.php');

require('Header.php');
// Ensure PHP session is started so session-based features (captcha/csrf) work
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Quick session health check
if (session_id() === "") {
	die("Error: Session not established. Please ensure your browser accepts cookies and refresh the page.");
}

$person = new Login;
$person->setUsername($_POST["username"] ?? '');
$person->setPassword($_POST["password"] ?? '');

// Fetch user by username and verify password hash
$stmt = $con->prepare("SELECT * FROM login WHERE username = ? LIMIT 1");
if (!$stmt) {
	error_log('[district/api/Login.php] prepare failed: ' . $con->error);
	die('Something went wrong');
}
$username = $person->getUsername();
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
if (!$result || $result->num_rows === 0) {
	// Do not reveal whether username or password was wrong
	echo "Error : Password or Username is incorrect";
	exit;
}
$row = $result->fetch_assoc();
// Verify the provided password against the stored hash
$dbHashedPassword = $row['password'] ?? '';
if (!password_verify($person->getPassword(), $dbHashedPassword)) {
	echo "Error : Password or Username is incorrect";
	exit;
}

$count = 1 + ($row['count'] ?? 0);
if (($row["verified"] ?? 0) == 0) {
	echo "Error : Your account needs to be verified please contact admin";
	exit;
}

// Successful login: create auth token and store minimal session info
$uniqueId = uniqid();
$authToken = md5($uniqueId);
$currentLoginTime = date("Y-m-d H:i:s");
$updateStmt = $con->prepare("UPDATE login SET token = ?, lastlogin = ?, count = ? WHERE username = ?");
if ($updateStmt) {
	$usernameVar = $person->getUsername();
	$updateStmt->bind_param('ssis', $authToken, $currentLoginTime, $count, $usernameVar);
	$updateStmt->execute();
	$updateStmt->close();
} else {
	error_log('[district/api/Login.php] update prepare failed: ' . $con->error);
}

$_SESSION['district_user'] = $person->getUsername();
// Don't store plaintext password in session
$_SESSION['district_district'] = $row["role"] ?? '';
$_SESSION['district_token'] = $authToken;

mysqli_close($con);
echo "<script>window.location.href = '../Home.php';</script>";

?>
<?php require('Fullui.php');  ?>