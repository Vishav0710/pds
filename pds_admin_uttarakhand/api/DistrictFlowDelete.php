<?php

require('../util/Connection.php');
require('../structures/DistrictFlow.php');
require('../util/SessionFunction.php');
require('../util/Logger.php');

if (!SessionCheck()) {
    return;
}

require('Header.php');

$DistrictFlow = new DistrictFlow;
$DistrictFlow->setUniqueId($_POST['uid']);
$uid = $_POST['uid'];  // Capture the UID directly

// Fetch the district info for logging
$log_query = "SELECT fromdistrict, todistrict FROM districtflow WHERE id = '$uid'";
$log_result = mysqli_query($con, $log_query);

$log_name = 'all';
if ($log_result && $row = $log_result->fetch_assoc()) {
    $log_name = $row['fromdistrict'] . " to " . $row['todistrict'];
}

// Delete the district flow
$delete_query = $DistrictFlow->delete($DistrictFlow);
mysqli_query($con, $delete_query);
mysqli_close($con);

// Log user activity
$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("User -> " . $_SESSION['user'] . " | Block Path deleted -> " . $log_name . " | Requested JSON -> " . json_encode($filteredPost));

echo "<script>window.location.href = '../DistrictFlow.php';</script>";

?>
<?php require('Fullui.php'); ?>
