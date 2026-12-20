<?php
	include_once('chklogin.php');
	if ($val==1){
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
		require_once('../config.php');
		$Use_Title = 1;
		//define date for title: EDIT this to create the time-format you need
		$now_date = DATE('m-d-Y H:i');
		//define title for .doc or .xls file: EDIT this if you want
		$title = "Credit Note Details";
		//if this parameter is included ($w=1), file returned will be in word format ('.doc')
		//if parameter is not included, file returned will be in excel format ('.xls')

		$file_type = "vnd.ms-excel";
		$file_ending = "xls";
		//header info for browser: determines file type ('.doc' or '.xls')

		HEADER("Content-Type: application/$file_type");
		HEADER("Content-Disposition: attachment; filename=Credit Note Details .$file_ending");
		HEADER("Pragma: no-cache");
		HEADER("Expires: 0");
		// echo "<pre>";
				
		//$s_date = date('Y-m-d',strtotime($_REQUEST['s_date'])); 

		if (date('m') <= 3) {
			$s_date = (date('Y')-1)."-03-31";
			$e_date = date('Y')."-04-01";
		}else{
			$financial_year = date('Y') . '-' . (date('Y') + 1);
			$s_date = date('Y')."-03-31";
			$e_date = (date('Y')+1)."-04-01";
		} 
		
	// Date filter
if(!empty($_REQUEST['e_date'])){
    $e_date = date('Y-m-d', strtotime($_REQUEST['e_date']));
}

if(!empty($_REQUEST['s_date'])){
    $s_date = date('Y-m-d', strtotime($_REQUEST['s_date']));
}


$where = " WHERE company='".$_SESSION['company']."'";

$where .= " AND p_date BETWEEN '".$s_date."' AND '".$e_date."'";

if(!empty($_REQUEST['userid'])){
    $userid = mysqli_real_escape_string($conn, $_REQUEST['userid']);
    $where .= " AND customer = '".$userid."'";
}

if(!empty($_REQUEST['s_id'])){
    $sid = mysqli_real_escape_string($conn, $_REQUEST['s_id']);
    $where .= " AND sno = '".$sid."'";
}

if(!empty($_REQUEST['service'])){
    $service = mysqli_real_escape_string($conn, $_REQUEST['service']);
    $where .= " AND service = '".$service."'";
}

if(!empty($_REQUEST['credit_type'])){
    $ctype = mysqli_real_escape_string($conn, $_REQUEST['credit_type']);
    $where .= " AND credit_type = '".$ctype."'";
}

$qrytrans = "SELECT * FROM credit_not ".$where." and b_id=0 ORDER BY p_date DESC";

// Debug
// echo $qrytrans; die;
		$result1=  mysql_query($qrytrans,$db);
		// echo $_SESSION['company']."\n";
		// echo "\t\t\t".$title."\n"; 
	
		echo "SNo \t Credit Note No.\t Invoice No.\t Customer Name\tCredit Not Type\tOrder By\tTotal Price\tTotal GST\tNet Sale\t CN Date	\n";
		
		$i=1; 
		while ($rowtrans = mysql_fetch_array($result1)){


			echo 
				$i."\t".
				$rowtrans['credit_not_no']."\t".
				$rowtrans['invoice']."\t".
				$rowtrans['customer']."\t".
				$rowtrans['credit_type']."\t".
				$rowtrans['order_by']."\t".
				$rowtrans['amt']."\t".
				$rowtrans['samt']."\t".
				$rowtrans['total']."\t".
				date('d-M-Y',strtotime($rowtrans['p_date'])).


				"\n";

			$i++; 
     
		} 

	}
?>