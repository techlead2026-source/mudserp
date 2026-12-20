
<?php 
include_once('chklogin.php');
    if ($val==1){

		$itemplate_idVal = "0";
		$temp_id = "select * from lead_quotepro WHERE sno = '".$_GET['id']."' ";

		$rs_temp_id =  mysql_query($temp_id);
		//print_r( mysql_fetch_array($rs_temp_id));exit('here');
		while ($row_temp = mysql_fetch_array($rs_temp_id)){
			$itemplate_idVal = $row_temp['template_id'];
		}

		$idVal = "";
		$headingVal = "";
		$contentVal = "";
		$qry_clead_id = "select * from tbl_quot_temp WHERE id = '".$itemplate_idVal."' AND company_id = '".$_SESSION['company_id']."'";
		$rs_clead_id =  mysql_query($qry_clead_id);
		while ($row_clead_id = mysql_fetch_array($rs_clead_id)){
			$idVal = $row_clead_id['id'];
			$headingVal = $row_clead_id['heading'];
			$contentVal = $row_clead_id['content'];
		}

		if(empty($idVal)){
			include_once("quotation_cus_print.php");
		} else {
			include_once("quotation_temp_print_dynamic.php");
		}

		?>


<?php
}
	 ?>

