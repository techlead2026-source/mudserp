<?php
include_once "chklogin.php";
if ($val == 1) {
	$Use_Title = 1;
	$now_date = DATE("m-d-Y H:i");
	$title = "Script Master";
	
	//define date for title: EDIT this to create the time-format you need
	//define title for .doc or .xls file: EDIT this if you want
	//if this parameter is included ($w=1), file returned will be in word format ('.doc')
	//if parameter is not included, file returned will be in excel format ('.xls')

	$file_type = "vnd.ms-excel";
	$file_ending = "xls";
	//header info for browser: determines file type ('.doc' or '.xls')
	HEADER("Content-Type: application/$file_type");
	HEADER(
		"Content-Disposition: attachment; filename=Script Master .$file_ending"
	);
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
		"select * from script_master where  company='" .
		$_SESSION["company"] .
		"' order by sno DESC  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
	($result1 = mysql_query($qrytrans, $db)) or die(mysql_error($db));
	// echo $_SESSION['company_id']."\n";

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
			$rowtrans["last_price"] .
			"\t" .
			$rowtrans["rta_name"] .
			"\t" .
			"\n";
		$data_sho = "";
		$i++;
	}
}
?>
