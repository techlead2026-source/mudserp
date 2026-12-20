<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */ //report_converted_cdr
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Team Lead Summery using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    require_once('../config.php');
    $Use_Title = 1;
    //define date for title: EDIT this to create the time-format you need
    $now_date = DATE('m-d-Y H:i');
    //define title for .doc or .xls file: EDIT this if you want
    $title = "Team Lead Summery";
    //if this parameter is included ($w=1), file returned will be in word format ('.doc')
    //if parameter is not included, file returned will be in excel format ('.xls')

    $file_type = "vnd.ms-excel";
    $file_ending = "xls";
    //header info for browser: determines file type ('.doc' or '.xls')

    HEADER("Content-Type: application/$file_type");
    HEADER("Content-Disposition: attachment; filename=Team Lead Summary.$file_ending");
    HEADER("Pragma: no-cache");
    HEADER("Expires: 0");
    ?>
<?php

    if (isset($_GET['export'])) {
		if($_GET['product']){
				$pro = " and product = '".$_GET['product']."'";
			}else{
				$pro = "";
			} 
        $aaa = "and add_date between '" . $_GET['s_date'] . "' and '" . $_GET['e_date'] . "' and company='" . $_SESSION['company'] . "' ".$pro; 
    } else {
        $today = date('Y-m-d');
        $aaa = "and company='" . $_SESSION['company'] . "'";
    }
	
	
	 $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';

    $userid = "'" . $rsuser['name'] . "'";
    $userid1 = '<option value="' . $rsuser['name'] . '">' . $rsuser['name'] . '</option>';
    $qryuser = "select name from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $i = 1;
        $userid .= ',' . "'" . $rowuser['name'] . "'";
        if ($i = 1) {
            $manager2 = "'" . $rowuser['name'] . "'";
        } else {
            $manager2 .= ',' . "'" . $rowuser['name'] . "'";
        }
        $userid1 .= '<option value="' . $rowuser['name'] . '">' . $rowuser['name'] . '</option>';
        $i++;

        // One Level Manaager's User Found
        if(!empty($rowuser['name'])){
            $qryuserL1 = "select name from user where manager='" . $rowuser['name'] . "' and company='" . $_SESSION['company'] . "'";
            $rsuserL1 = mysql_query($qryuserL1) or die(mysql_error($db));
            while ($rowuserL1 = mysql_fetch_array($rsuserL1)) {
                $userid .= ',' . "'" . $rowuserL1['name'] . "'";
            }
        }

        // One Level Manager User's Found #END
    }
    $rowuser_no = mysql_num_rows($rsuser);

    if (isset($manager2)) {
        $qryuser1 = "select name from user where manager IN (" . $manager2 . ") and company='" . $_SESSION['company'] . "'";
        //echo $qryuser1;
        $rsuser1 = mysql_query($qryuser1) or die(mysql_error($db));
        while ($rowuser1 = mysql_fetch_array($rsuser1)) {
            $userid .= ',' . "'" . $rowuser1['name'] . "'";
            $userid1 .= '<option value="' . $rowuser1['name'] . '">' . $rowuser1['name'] . '</option>';
        }
    }
	

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
   
    //print_r($clead_id);
    /*********************************
     * END Company wise leadId
     *********************************/

    
		echo $_SESSION['company'] . "\n";
		echo "\t\t\t" . $title . "\n";

		echo "SNo" . "\t" . "User name" . "\t" . "User Id" . "\t" . "Total Leads" . "\t" ;
		$qrystatus = "select * from custom_lead_status where company_id = '".$_SESSION['company_id']."' ";
		$rsstatus = mysql_query($qrystatus, $db) or die(mysql_error($db));
		$rowstatus = mysql_fetch_assoc($rsstatus);
		$status = json_decode($rowstatus['status_data']);
		
		for($i=0 ;$i < php8_count($status) ;$i++){
			echo $status[$i] . "\t";
		}
		echo "Contacted" . "\n";
		echo "\t\t\t";
	
		$qrytt = "select COUNT(*) AS total_lead from lead_info where status != 'Contacted' and assign_to IN (" . $userid . ") $aaa";
			$rstt = mysql_query($qrytt, $db) or die(mysql_error($db));
			$rowtt = mysql_fetch_assoc($rstt);
			echo $rowtt['total_lead']."\t";
			
		$statuses = str_replace('[','',$rowstatus['status_data']);
		$statuses = str_replace(']','',$statuses);
		$statuses = str_replace('"',"'",$statuses);
												
			for($i=0 ;$i < php8_count($status) ;$i++){
			$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%".$status[$i]."%' and assign_to IN (" . $userid . ") and status IN (".$statuses.") $aaa";
			$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
			$rowtotalleads = mysql_fetch_assoc($rstotalleads);
				echo $rowtotalleads['total_lead']."\t";
			}
												
			$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%Contacted%' and assign_to IN (" . $userid . ") $aaa";
			$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
			$rowtotalleads = mysql_fetch_assoc($rstotalleads);
			echo $rowtotalleads['total_lead']."\n";	
			
	
		$qrytrans = "select * from user where level = 'user' and company = '".$_SESSION['company']."' and userid IN (" . $userid . ") and company_id = '".$_SESSION['company_id']."' order by name asc ";
		$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
		$i = 1;
		while ($rowtrans = mysql_fetch_array($rstrans)) {
			echo $i."\t";
			echo $rowtrans['name']."\t";
			echo $rowtrans['userid']."\t";
			$qrytotallead = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' $aaa";
			$rstotallead = mysql_query($qrytotallead, $db) or die(mysql_error($db));
			$rowtotallead = mysql_fetch_assoc($rstotallead);
			echo $rowtotallead['total_lead']."\t";
			
			for($a=0 ;$a < php8_count($status) ;$a++){
				$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' and status LIKE '%".$status[$a]."%' $aaa ";
				$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
				$rowleadcount = mysql_fetch_assoc($rsleadcount);
				echo $rowleadcount['total_lead']."\t";
			}
			$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' and status LIKE '%Contacted%' $aaa";
			$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
			$rowleadcount = mysql_fetch_assoc($rsleadcount);
			echo $rowleadcount['total_lead']."\n";
			$i++;
		}
  
       

    ?>

<?php
}
?>