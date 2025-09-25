<?php

class DistrictFlow {
    public $fromDistrict;
    public $toDistrict;
    public $uniqueid;

    // Getter methods

    public function getFromDistrict() {
        return $this->fromDistrict;
    }

    public function getToDistrict() {
        return $this->toDistrict;
    }

	public function getUniqueid() {
        return $this->uniqueid;
    }

    // Setter methods

    public function setFromDistrict($fromDistrict) {
        $this->fromDistrict = $fromDistrict;
    }

    public function setToDistrict($toDistrict) {
        $this->toDistrict = $toDistrict;
    }
	
	public function setUniqueid($uniqueid) {
        $this->uniqueid = $uniqueid;
    }
	
	function insert(DistrictFlow $districtFlow){
        return "INSERT INTO districtflow (fromdistrict, todistrict, id) VALUES ('".$districtFlow->getFromDistrict()."','".$districtFlow->getToDistrict()."','".$districtFlow->getUniqueid()."')";
    }

    function delete(DistrictFlow $districtFlow){
        return "DELETE FROM districtflow WHERE id='".$districtFlow->getUniqueid()."'";
    }
	
	function deleteall(DistrictFlow $districtFlow){
        return "DELETE FROM districtflow WHERE 1";
    }
	

    function logname(DistrictFlow $districtFlow){
        return "SELECT name FROM districtflow WHERE id='".$districtFlow->getUniqueid()."'";
    }

	function check(DistrictFlow $districtFlow){
        return "SELECT * FROM districtflow WHERE id='".$districtFlow->getUniqueid()."'";
    }
	
	function checkInsert(DistrictFlow $districtFlow){
        return "SELECT * FROM districtflow WHERE LOWER(id)=LOWER('".$districtFlow->getUniqueid()."')";
    }
}

?>