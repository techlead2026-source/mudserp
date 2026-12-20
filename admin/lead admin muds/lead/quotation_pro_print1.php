
<?php 
include_once('chklogin.php');
    if ($val==1){

		$idVal = "";
		$headingVal = "";
		$contentVal = "";
		$qry_clead_id = "select * from tbl_quot_temp WHERE status = '1' AND company_id = '".$_SESSION['company_id']."'";
		$rs_clead_id =  mysql_query($qry_clead_id);
		while ($row_clead_id = mysql_fetch_array($rs_clead_id)){
			$idVal = $row_clead_id['id'];
			$headingVal = $row_clead_id['heading'];
			$contentVal = $row_clead_id['content'];
		}

		if(empty($idVal)){
			include_once("quotation_pro_print.php");
		} else {
			include_once("quotation_pro_print_dynamic.php");
		}

		?>


<?php
}
	 ?>