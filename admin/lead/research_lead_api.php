<?php
include_once '../../config.php';

$lead_id = $_GET['lead_id'];
$message = $_GET['message'];
$last_id = '';
  
	if($_REQUEST['company_name']){
		
		$company_name = mysql_real_escape_string($_REQUEST['company_name']);
		$qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year WHERE script_namee = '$company_name' LIMIT 1";
		$rstransv21 = mysql_query($qrytransv21) or die(mysql_error($db));
		$row = mysql_fetch_assoc($rstransv21);
		$last_id = isset($row['last_pricee']) ? (float)$row['last_pricee'] : 0.0;


	}else{
		  if($_REQUEST['contact'] == ''){
			  echo $last_id;
			  die;
		  }
		$contact1 = preg_replace('/\D/', '', $_REQUEST['contact']);
		$contact = substr($contact1, -10);
		
		if($_REQUEST['contact'] == ''){
			$numPhone = 0;
		}else{
			$qrytrans="select sno from lead_info where contact like '%".$contact."%' and company='Muds Management Private Limited'";
			$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
			$numPhone=  mysql_num_rows($rstrans);
		}

       

		if ($numPhone == 0 ){
			$query = "Insert  lead_info SET 
			person_name = '".$_REQUEST['person_name']."',
			email = '".$_REQUEST['email']."',
			contact = '".$_REQUEST['contact']."',
			lead_company = '".$_REQUEST['lead_company']."',
			date = '".date('Y-m-d')."',
			last_update = '".date('Y-m-d H:i:s')."',
			research_id = '".$_REQUEST['research_id']."',
			assign_to = '".$_REQUEST['assign_to']."',
			lead_adder = '".$_REQUEST['lead_adder']."',
			status = 'New Lead',
			product = 'ROS HV',
			company = '".$_REQUEST['company']."'
			 ";
			$rstrans = $conn->query($query);
			$last_id = $conn->insert_id;
		}
	}

	echo ($last_id);

	die;

?>
