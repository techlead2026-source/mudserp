<?php
include_once('chklogin.php');
if ($val==1){

	$Use_Title = 1;
	$now_date = DATE('m-d-Y H:i');
	$title = "Script Master Details";        

	$file_type = "vnd.ms-excel";
	$file_ending = "xls";

	//header info for browser: determines file type ('.doc' or '.xls')
	HEADER("Content-Type: application/$file_type");
	HEADER("Content-Disposition: attachment; filename=Script Master Details .$file_ending");
	HEADER("Pragma: no-cache");
	HEADER("Expires: 0");


	// if(isset($_GET['search']))
	// {
	// $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";              
	// }
	// else 
	// {
	// $aaa="";            
	// }

	// $aaa="where stage_master_status.company_id='".$_SESSION['company_id']."'";
	
	$aaa = $_POST['aaa'];
	
	echo $qrytrans="SELECT stage_master_status.*, support_tktdetails.sub_ticket AS support_sub_ticket , support_tktdetails.script_id, support_tktdetails.cust_id AS customer_email FROM stage_master_status $aaa group by stage_master_status.cust_id order by id DESC  ";



	$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));


	echo "SNo" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Mobile No" ."\t". "Email ID" ."\t SPOC Mobile no\t SPOC Email\t". "Script Name" ."\t". "No Of Shares  \t Stage 1  \t Stage 2 \t Stage 3 \t Stage 4 \t SRN Number  \t SRN Date \t Stage 5  \t Stage 6 \t Stage 7  \t assign \t Date Opened  \t Lead Source \t Creator  "  . "\t Log created by  "  . "\t log updated datetime  "  . "\n";
	$i=1; 
	
	while ($rowtrans = mysql_fetch_array($result1)){
		if ($rowtrans['sub_ticket']) {
			if ($rowtrans['sub_ticket'] == ' A') {
				$tkt_id = $rowtrans['tkt_id'].$rowtrans['sub_ticket'];
			}else{
				$tkt_id = $rowtrans['sub_ticket'];
			}
		}else{
			$tkt_id = $rowtrans['tkt_id'];
		} 


		$rs_name1 = mysqli_query($conn, $qry_name1);
		$row_name1 = mysqli_fetch_array($rs_name1);


		$customer_name = $rowtrans['name'];
		$email = $rowtrans['email'];
		$contact = $rowtrans['contact'];
		$date = date('d-m-Y h:i:sa',strtotime($rowtrans['date']));
		$assign= $rowtrans['assign_to'];


		$get_status = $rowtrans['stage2'];
		$get_status3 = $rowtrans['stage3'];
		$get_status4 = $rowtrans['stage4'];
		$get_status5 = $rowtrans['stage5'];
		$get_status6 = $rowtrans['stage6'];
		$get_status7 = $rowtrans['stage7'];
		$get_status1 = $rowtrans['stage1'];
		$srn_number = $rowtrans['srn_number'];
		$srn_date = $rowtrans['srn_date'];


		$data_sho='';
		$data_sho .=$tkt_id."\t";
		$data_sho .=$rowtrans['name']."\t";
		$data_sho .=$rowtrans['contact']."\t";
		$data_sho .=$rowtrans['email']."\t"; 
		$data_sho .=$get_status1."\t"; 
		$data_sho .=$get_status."\t"; 
		$data_sho .=$get_status3."\t"; 
		$data_sho .=$get_status4."\t"; 
		$data_sho .=$srn_number."\t"; 
		$data_sho .=$srn_date."\t"; 
		$data_sho .=$get_status5."\t"; 
		$data_sho .=$get_status6."\t"; 
		$data_sho .=$get_status7."\t"; 

		if($rowtrans['add_by'] != ''){
			$qrytra="select * from user where company='".$_SESSION['company']."' and sno = ".$rowtrans['add_by']." order by name";
			$rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
			$rst = mysqli_fetch_assoc($rstr);
		}
		



		$cus1="where email='".$rowtrans['customer_email']."' AND company_id = '".$_SESSION['company_id']."' order by sno desc limit 1";

		 $qry_name1 = "select * from customer $cus1 "; 

		$rs_name1 = mysqli_query($conn, $qry_name1);
		$row_name1 = mysqli_fetch_assoc($rs_name1);

		$spoc_email = $row_name1['spoc_email'];
		$spoc_contact = $row_name1['spoc_contact'];


		//echo $rowtrans['tkt_id']; die;

		$qry_logs= "select cruent_updated,created_by from stage_status_log where ticket_id='".$rowtrans['tkt_id']."' order by id desc limit 1";
		$qryrowrelog= mysqli_query($conn,$qry_logs);
		$rows_log= mysqli_fetch_assoc($qryrowrelog);



		echo $i."\t".$tkt_id."\t".$rowtrans['name']."\t".$rowtrans['contact']."\t".$rowtrans['email']."\t$spoc_contact\t$spoc_email\t".$rowtrans['name_of_script']."\t".$rowtrans['no_of_shares']."\t".$get_status1."\t".$get_status."\t".$get_status3."\t".$get_status4."\t".$srn_number."\t".$srn_date."\t".$get_status5."\t".$get_status6."\t".$get_status7."\t".$assign."  \t ".$date."\t  ".$rowtrans['lead_source']." \t  ".$rst['userid']." \t  ".$rows_log['created_by']." \t  ".$rows_log['cruent_updated']." \n";
		$data_sho='';
		$i++; 




	}

}
?>