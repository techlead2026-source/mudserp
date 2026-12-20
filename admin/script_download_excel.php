<?php
include_once "chklogin.php";
if ($val == 1) {
	$Use_Title = 1;
	$now_date = DATE("m-d-Y H:i");
	$title = "Script Master";

	$file_type = "vnd.ms-excel";
	$file_ending = "xls";
	
	HEADER("Content-Type: application/$file_type");
	HEADER("Content-Disposition: attachment; filename=Script Master .$file_ending"); 
	HEADER("Pragma: no-cache");
	HEADER("Expires: 0");

	if (isset($_GET["search"])) {
		$aaa =
			"and name like '%" .
			$_GET["userid"] .
			"%' and contact like '%" .
			$_GET["mobile"] .
			"%'";
	} else {
		$aaa = "";
	}
	$qrytrans =
		"select * from script_master LEFT join  script_master_bouns_year  on script_master_bouns_year.script_no =  script_master.sno  where  company='" .$_SESSION["company"] .	"' order by script_name ASC  "; 
		($result1 = mysql_query($qrytrans, $db)) or die(mysql_error($db));
 
	echo "SNo" .
		"\t" .
		"Script no" .
		"\t" .
		"Script Code" .
		"\t" .
		"Script name" .
		"\t" .
		"Last Price" .
		"\t" .
		"RTA Name" .
		"\t" .
		"Registered Address" .
		"\t" .
		"RTA Address" .
		"\t" .
		"RTA Pincode" .
		"\t" .
		"RTA Contact" .
		"\t" .
		"RTA Email" .
		"\n";
	$i = 1;
	while ($rowtrans = mysql_fetch_array($result1)) {
		echo $i .
			"\t" .
			$rowtrans["sno"] .
			"\t" .
			$rowtrans["script_code"] .
			"\t" .
			$rowtrans["script_name"] .
			"\t" .
			$rowtrans["last_pricee"] .
			"\t" .
			$rowtrans["rta_name"] .
			"\t" .
			$rowtrans["registered_address"] .
			"\t" .
			$rowtrans["rta_address"] .
			"\t" .
			$rowtrans["rta_pin_code"] .
			"\t" .
			$rowtrans["rta_contact"] .
			"\t" .
			$rowtrans["rta_email"] .
			"\n";
		$data_sho = "";
		$i++;
	}
} 
?>
