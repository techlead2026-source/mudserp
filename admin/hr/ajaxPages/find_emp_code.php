<?php 
include_once('chklogin.php');
	if ($val==1){
		if(isset($_POST['emp_code']) ){
			$emp_code = $_POST['emp_code'];
			$sno = $_POST['sno'];
			$qry4ddc ="select eid from employee where company='".$_SESSION['company']."' and eid ='".$emp_code."' and sno != '".$sno."' ";
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			$rowcount=mysql_num_rows($rs4ddc);
			if( $rowcount > 0){
				echo 'ok';
			} else {
				echo 'hii';
			}
			/*
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$empCode = $row_data['eid'];
				echo 'ok';
			}
			*/
		}
	}

?>