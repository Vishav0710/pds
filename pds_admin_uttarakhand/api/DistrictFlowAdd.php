<?php

require('../util/Connection.php');
require('../structures/DistrictFlow.php');
require('../util/SessionFunction.php');
require('../util/Logger.php'); 
if(!SessionCheck()){
	return;
}

require('Header.php');


function formatName($name) {
	$name = preg_replace('/[^a-zA-Z0-9_ ]/', '', $name);
    $name = ucwords(strtolower($name));
    return trim($name);
}


$fromDistrict = $_POST["fromDistrict"];
$toDistrict = $_POST["toDistrict"];
$uniqueid = uniqid("DI_",);

$DistrictFlow = new DistrictFlow;
$DistrictFlow->setUniqueid(substr($uniqueid,0,15));
$DistrictFlow->setFromDistrict($fromDistrict);
$DistrictFlow->setToDistrict($toDistrict);

$query_insert_check = $DistrictFlow->checkInsert($DistrictFlow);
$query_insert_result = mysqli_query($con, $query_insert_check);
$numrows_insert = mysqli_num_rows($query_insert_result);
if($numrows_insert==0){
	$query = $DistrictFlow->insert($DistrictFlow);
	mysqli_query($con, $query);
	mysqli_close($con);

	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	// writeLog("User ->" ." Block Path ->" .$_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost));
	writeLog("User -> Block Path -> {$_SESSION['user']} | Requested JSON -> " . json_encode($filteredPost));

	echo "<script>window.location.href = '../DistrictFlow.php';</script>";
}
else{
	echo "Error : in Insertion as DistrictFlow id already exist";
}


?>
<?php require('Fullui.php');  ?>