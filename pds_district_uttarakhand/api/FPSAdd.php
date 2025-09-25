<?php

require('../util/Connection.php');
require('../structures/FPS.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php'); 
if(!SessionCheck()){
	return;
}

require('Header.php');

function formatName($name) {
    $name = preg_replace('/[^a-zA-Z ]/', '', $name);
    $name = ucwords(strtolower($name));
    return trim($name);
}

function isValidCoordinate($value, $coordinateType) {
    // Check if the value is a number and not a string
    if (!is_numeric($value)) {
        return false;
    }
	
    // Convert the value to a float
    $coordinate = floatval($value);

    // Check if it's latitude or longitude and validate within the range
    switch ($coordinateType) {
        case 'latitude':
            return ($coordinate >= -90 && $coordinate <= 90);
        case 'longitude':
            return ($coordinate >= -180 && $coordinate <= 180);
        default:
            return false;
    }
}

function isStringNumber($stringValue) {
    return is_numeric($stringValue);
}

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
    error_log('[api/FPSAdd.php] prepare failed: ' . $con->error);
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
    exit();
}
$row = $res->fetch_assoc();
$stmt->close();

$dbHashedPassword = $row['password'] ?? '';
if (!password_verify($person->getPassword(), $dbHashedPassword)) {
    echo "Error : Password or Username is incorrect";
    return;
}

if(!isValidCoordinate($_POST["latitude"],'latitude') or !isValidCoordinate($_POST["longitude"],'longitude')){
	echo "Error : Check Latitude and Longitude Value";
	exit();
}

if(!isStringNumber($_POST["demand"])){
	echo "Error : Check DemandWheat Value";
	exit();
}
if(!isStringNumber($_POST["demand_rice"])){
	echo "Error : Check DemandRice Value";
	exit();
}
if(!isStringNumber($_POST["demand_frice"])){
	echo "Error : Check DemandFRice Value";
	exit();
}

$district = $_POST["district"];
$latitude = $_POST["latitude"];
$longitude = $_POST["longitude"];
$name = $_POST["name"];
$id = $_POST["id"];
$type = $_POST["type"];
$demand = $_POST["demand"];
$demand_rice = $_POST["demand_rice"];
$demand_frice = $_POST["demand_frice"];
$uniqueid = uniqid("FPS_",);


$FPS = new FPS;
$FPS->setUniqueid(substr($uniqueid,0,15));
$FPS->setDistrict($district);
$FPS->setLatitude($latitude);
$FPS->setLongitude($longitude);
$FPS->setName($name);
$FPS->setId($id);
$FPS->setType($type);
$FPS->setDemand($demand);
$FPS->setDemandrice($demand_rice);
$FPS->setDemandfrice($demand_frice);
$FPS->setActive("1");

$query_insert_check = $FPS->checkInsert($FPS);
$query_insert_result = mysqli_query($con, $query_insert_check);
$numrows_insert = mysqli_num_rows($query_insert_result);
if($numrows_insert==0){
	$query = $FPS->insert($FPS);
	mysqli_query($con, $query);
	mysqli_close($con);
    $filteredPost = $_POST;
    unset($filteredPost['username'], $filteredPost['password']);
    writeLog("District User ->" ." FPS added ->". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost));
	echo "<script>window.location.href = '../FPS.php';</script>";
}
else{
	echo "Error : in Insertion as FPS id already exist";
}

?>
<?php require('Fullui.php');  ?>
