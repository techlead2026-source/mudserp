

<?php

include_once('../config.php');

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
  //echo "string"; die;
 
	while (true) {

		$rs = @mysql_query("SELECT 1 FROM support_tktdetails LIMIT 1", $db);

		if ($rs) {
			break;
		}

		$err = mysql_error($db);

		if (
			stripos($err, 'lock') !== false ||
			stripos($err, 'wait timeout') !== false ||
			stripos($err, 'deadlock') !== false
		) {
			echo date('Y-m-d H:i:s') . " Backup/Lock detected. Waiting 10 seconds...\n";
			sleep(10);
			continue;
		}

		die($err);
	} 
  
$aaa="where company_id='527'";   
 $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC"; 
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));

$hold_payment_tickets = array();

while ($row = mysqli_fetch_array($rstrans)){
	
	$qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount FROM stage_milestone WHERE agreement_id = '" . $row['script_id'] . "'";
	$rowre_milestone = mysqli_query($conn, $qry_milestone1);   

	// Reset the milestones array for each agreement_id
	$milestones123 = [];
	while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
		$milestones123[] = [
			'milestone_date1' => $milestone_data['milestone_date'],
			'milestone_stage1' => $milestone_data['milestone_stage'],
			'milestone_amount1' => $milestone_data['milestone_amount'],
		];
	}
	
	$ticket_id = $row['tkt_id'];
	
	if ($row['sub_ticket']) {
		if ($row['sub_ticket'] == ' A') {
			$tkt_id = $row['tkt_id'].$row['sub_ticket'];
		}else{
			$tkt_id = $row['sub_ticket'];
		}
	}else{
		$tkt_id = $row['tkt_id'];
	}
	
	$date_opened = date('Y-m-d',strtotime($row['date']));
	
	
	$cust_email = $row['cust_id'];
	$stage_no = 3;
	
	
	$total_received = getTotalReceivedAmount($tkt_id); 
	
	

	
		$milestone_amt_due = 0;
		$milestone_not_due = 0;
		$total_milestone = 0;
		$milestone_received = 0;
		$milestone_not_received = 0;
		$original_date = $row['date']; // e.g. "2025-08-13"
		$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
		$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
		$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
		$after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
		$after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
		$after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));
		foreach ($milestones123 as $milestone): 
			$total_milestone += $milestone['milestone_amount1'];
			
		
			$isr_received = $rta_received = $srn_filing_received = $srn_approved_received = $after_30days_received = $after_60days_received = $after_90days_received = $after_120days_received = $after_150days_received = $after_180days_received = 0;
		
			
		if($milestone['milestone_stage1'] == 'ISR Forms'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			$qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND 
			ticket_id = '$ticket_id' AND 
			(cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' 
			OR cruent_status = 'CP (15 Days)' OR 
			cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
			
			$settlement_amt = getSettlementAmount($tkt_id, 'ISR Forms'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
		
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			} 
			echo 'MILESTONE Due ='.$milestone_amt_due;
			echo "<br>";
			//======= milestone received or not (merged) ==============//
				echo 'MILESTONE received ='.$isr_received = getMilestoneReceivedAmount($tkt_id, 'ISR Forms'); 
				$milestone_received += $isr_received;
			echo "<br>";

			//=======milestone  received or not end==============//
			$amt_due = $milestone_amt_due - $isr_received;
			if($amt_due > 0){
				//update_stage($ticket_id ,2);
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo "Stage 2 will update to Hold For Payment"; 
				echo "<br>";
				// exit;
			}
			
		}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			$qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
				$settlement_amt = getSettlementAmount($tkt_id, 'RTA Confirmation'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			//=======milestone received or not start==============//
				$rta_received = getMilestoneReceivedAmount($tkt_id, 'RTA Confirmation'); 
				$milestone_received += $rta_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $rta_received ;
			if($amt_due > 0){
				//update_stage($ticket_id ,3);
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}
			 
		}else if($milestone['milestone_stage1'] == 'SRN Filing'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			$qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
			
				$settlement_amt = getSettlementAmount($tkt_id, 'SRN Filing'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			//=======milestone received or not start==============//
				$srn_filing_received = getMilestoneReceivedAmount($tkt_id, 'SRN Filing'); 
				$milestone_received += $srn_filing_received;
			//=======milestone split received or not end==============// 
			
			$amt_due = $milestone_amt_due - $srn_filing_received ;
			
			if($amt_due > 0){
				//update_stage($ticket_id ,5);
				
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 5 will update to Hold For Payment"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 30 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 30 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(date('Y-m-d') > $after_30days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_30days_received = getMilestoneReceivedAmount($tkt_id, 'Within 30 Days'); 
				$milestone_received += $after_30days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_30days_received  ;
				if($amt_due > 0){
					//update_stage($ticket_id ,2);
					$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
					echo $tkt_id.' -> '.$milestone_amt_due.' = ';
					echo "Stage 2 will update to Hold For Payment"; 
					echo "<br>";
				}
			
		}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 60 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(date('Y-m-d') > $after_60days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_60days_received = getMilestoneReceivedAmount($tkt_id, 'Within 60 Days'); 
				$milestone_received += $after_60days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_60days_received ;
			
				if($amt_due > 0){
					//update_stage($ticket_id ,2);
					$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
					echo $tkt_id.' -> '.$milestone_amt_due.' = ';
					echo "Stage 2 will update to Hold For Payment"; 
					echo "<br>";
				}
			
		}else if($milestone['milestone_stage1'] == 'Within 90 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 90 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_90days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_90days_received = getMilestoneReceivedAmount($tkt_id, 'Within 90 Days'); 
				$milestone_received += $after_90days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_90days_received;
		
			if($amt_due > 0){
				//update_stage($ticket_id ,3);
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 120 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 120 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_120days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
			
				$after_120days_received = getMilestoneReceivedAmount($tkt_id, 'Within 120 Days'); 
				$milestone_received += $after_120days_received;
			//=======milestone split received or not end==============//
			$amt_due = $milestone_amt_due - $after_120days_received;
			
			if($amt_due > 0){
				//update_stage($ticket_id ,3);
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 150 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

				$settlement_amt = getSettlementAmount($tkt_id, 'Within 150 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_150days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_150days_received = getMilestoneReceivedAmount($tkt_id, 'Within 150 Days'); 
				$milestone_received += $after_150days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_150days_received;
			if($amt_due > 0){
				//update_stage($ticket_id ,3);
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 180 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			 
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 180 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ; 
			
			 if(date('Y-m-d') > $after_180days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			 
			//=======milestone received or not start==============//
				$after_180days_received = getMilestoneReceivedAmount($tkt_id, 'Within 180 Days'); 
				$milestone_received += $after_180days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_180days_received;
			
			if($amt_due > 0){
				//update_stage($ticket_id ,5); 
				$hold_payment_tickets[] = array(
    'ticket_id' => $ticket_id,
    'milestone' => $milestone['milestone_stage1'],
    'amount'    => $amt_due
);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 5 will update to Hold For Payment"; 
				echo "<br>";
			}
		} 
		 
	endforeach; 
}

// function update_stage($ticket_id,$stage_no){
	// global $db;
	// global $conn;
	
	
// } 

foreach($hold_payment_tickets as $row){

    $ticket_id = $row['ticket_id'];
    $milestone = $row['milestone'];
    $amount    = $row['amount'];
	
	//echo "string"; die;

    $qry_custid = "select cust_id,script_id,assign_to,sub_ticket from support_tktdetails where tkt_id ='$ticket_id'";
	$rs_custid = mysqli_query($conn,$qry_custid);
	while($row_custid = mysqli_fetch_assoc($rs_custid)){
		$cust_id  = $row_custid['cust_id'];
		$script_id  = $row_custid['script_id'];
		$assign_to  = $row_custid['assign_to'];
		
	if ($row_custid['sub_ticket']) {
    # code...
    if ($row_custid['sub_ticket'] == ' A') {

          $tkt_id = $row_custid['tkt_id'].$row_custid['sub_ticket'];
         
    }else{

     $tkt_id = $row_custid['sub_ticket'];
    }
  }else{
     $tkt_id = $row_custid['tkt_id'];
  }
  
	 $qry_verify = "SELECT * FROM proforma_pre
               WHERE ticket_id='$tkt_id'
               AND cron_type='1'
               AND rate='$amount'
               AND milestone_stage='$milestone'"; 

$rs_verify = mysql_query($qry_verify, $db) or die(mysql_error($db));

if(mysql_num_rows($rs_verify) > 0){
    continue;
}
		
		
		$qry_company = "select inv_note from user where level='admin' and company_id='527'";
    $rs_company = mysql_query($qry_company) or die(mysql_error($db));
    $row_company = mysql_fetch_array($rs_company);
		
		$qry_custo = "select sno,name,tin from customer where email='$cust_id'";
		$rs_custo = mysqli_query($conn,$qry_custo);
		$row_custo = mysqli_fetch_assoc($rs_custo);
		$sno = $row_custo['sno'];
		$name = $row_custo['name'];
		 $GST  = $row_custo['tin'];
		 if($GST != 06 ){
        $GST = "IGST";
    // }elseif ($GST == $_SESSION['tin_no'] ) {
    }elseif ($GST == 06 ) {
         $GST = "(CGST + SGST)";
    }
		
		 $qry_agreement = "SELECT * FROM `agreement_variable` where sno='$script_id'";
		$rs_agreement = mysqli_query($conn,$qry_agreement);
		$rowdist = mysqli_fetch_assoc($rs_agreement);
		
		
		 
		 $qryser11="select * from services WHERE service = '".$rowdist['shares']."' ";
		$rsser11 = mysql_query($qryser11,$db) or die (mysql_error($db));
		$get_sac11 = mysql_fetch_assoc($rsser11);
		
		//fielsd to save 
		$hsn_number = $get_sac11['sac'];
		$inv_for = 'other';
		$tax  = 18;
		$inv_particulars  = $rowdist['shares'];
		 $description = 'Follio No : '.$rowdist['folio']. '      Company : '.$rowdist['name_of_script'];
		 
		$p_date = date('Y-m-d');
		$e_date = date('Y-m-d', strtotime('+3 days'));
		if(!empty($rowdist['shares'])){
			
			$query_last = "SELECT invoice_no 
               FROM proforma_invoice 
               WHERE company='Muds Management Private Limited' 
               ORDER BY sno DESC 
               LIMIT 1";

$rs_last = mysql_query($query_last, $db) or die(mysql_error($db));
$row_last = mysql_fetch_assoc($rs_last);

		// CREATE NEW INVOICE NO
		if ($row_last && $row_last['invoice_no'] != '') {
			$nid = $row_last['invoice_no'] + 1;
		} else {
			$nid = 1;
		}
		$nid = '000'.$nid; 
		
		$session_id = uniqid();
            $qry_maxid="select max(sno) as maxid from proforma_sales";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $maxid=$row_maxid['maxid'];
	
$grandTax = 0;
$grandDiscount = 0;



$before_dis_gst =$_REQUEST['before_dis_gst'];
$inv_cGrossTotal = $inv_cVatstax = $inv_cCredit = $inv_cTotal = 0;
$inv_cnvDiscount = "";


  $inv_particulars = $inv_particulars;
  $inv_hsn = $hsn_number;
  $inv_uom = "" ;
  $inv_tax = 18;
  $inv_rate = $amount ;
  $inv_quantity = 1 ;
 $inv_netvalue = $inv_rate * $inv_quantity; 
  $inv_nettax =  ($inv_netvalue * 18)/100 ;
  $inv_discount = 0 ;
  $inv_dis_amt =0;
  $inv_total = 0;
  $inv_for = 'other';
  $inv_description = $description ;
  $check = "0" ;
  $milestone = $milestone ;




  
    if($before_dis_gst == 'Yes'){
        $inv_dis_amt = $_POST[$inv_discount]*$inv_netvalue/100;
        $invamount = $inv_netvalue + $_POST[$inv_nettax] ;  
    }else{
        $inv_dis_amt = 0;
        $invamount = $inv_netvalue + $inv_nettax ;   
    }
    $inv_cnvDiscount += $inv_dis_amt ;
         /*************************************
         * BEGIN insert data into sales_pre & sales_pre_tmp
         *************************************/
      $qry_category="select category from services where service='$inv_particulars' and company='Muds Management Private Limited'";
      $rs_category = mysql_query($qry_category) or die (mysql_error($db));
      $row_category = mysql_fetch_array($rs_category);
       $category= $row_category['category'];
       
       $qry_category="select category from products where product='$inv_particulars' and company='Muds Management Private Limited'";
      $rs_category = mysql_query($qry_category) or die (mysql_error($db));
      $row_category = mysql_fetch_array($rs_category);
       $category= $row_category['category'];
       $gst_type= $GST;
	   
	  // echo "string"; die;
	  
	  //echo $gst_type; die;
	   
	   
        if($gst_type == 'IGST'){
            $qry_sales_pre="insert into proforma_pre
			(ticket_id,customer,hsn,uom,s_type,service,category,description,rate,
			unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,
			inv_for,milestone_stage,cron_type)
			values('$tkt_id','$name',
			'".$hsn_number."','','Service',
			'$inv_particulars','".$category."',
			'$inv_description','$inv_rate',
			'$inv_quantity','".$inv_netvalue."',
			'$inv_tax','$inv_nettax',
			'0','0','".$maxid."',
			'".$session_id."','527',
			'$inv_for','$milestone','1')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db)); 
        }elseif($gst_type == 'UTGST'){
             $qry_sales_pre="insert into proforma_pre(ticket_id,customer,hsn,uom,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,inv_for,milestone_stage,cron_type)values('".$tkt_id."','".$name."','".$hsn_number."','','Service','".$inv_particulars."','".$category."','".$inv_description."','".$inv_rate."','".$inv_quantity."','".$inv_netvalue."','".$inv_tax."','$inv_nettax','0','0','".$maxid."','".$session_id."','527','".$inv_for."','".$milestone."','1')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
             
         }else{
			$sgst =  $cgst = $inv_tax/2; 
			$sgst_amt =  $cgst_amt = $inv_nettax/2;   
			$qry_sales_pre="insert into proforma_pre"
                    . "(ticket_id,customer,hsn,uom,s_type,service,category,
					description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,
					dis_prsnt,dis_amt,maxid,session_id,
					company_id,inv_for,milestone_stage,cron_type)"
                    . "values('$tkt_id','$name','$hsn_number','','Service','".$inv_particulars."','".$category."','".$inv_description."','".$inv_rate."','".$inv_quantity."','".$inv_netvalue."',"
                    . "'".$cgst."','".$cgst_amt."',"
                    . "'".$sgst."','".$sgst_amt."',"
                    . "'".$inv_discount."','".$inv_dis_amt."','".$maxid."','".$session_id."','527','".$inv_for."','".$milestone."','1')"; 
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
             
        }
           
        /*************************************
        * END insert data into sales_pre & sales_pre_tmp
        *************************************/     
        
  $inv_cGrossTotal += $inv_netvalue;
  $inv_cVatstax    +=  $inv_nettax;
//  $inv_cnvDiscount += ($inv_netvalue * $inv_discount)/100 ;
  $inv_cTotal     = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount + $inv_cCredit;
        $amt = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount; 
		
		
		$qry_num="select count(*) as num_row,s_type from proforma_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$name."'";
  $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
  $row_num=mysql_fetch_array($rs_num);
  $num_row=$row_num['num_row'];    
    $s_type =   $row_num['s_type'];      
  if($num_row==1)
   {
  $qry_details="select * from proforma_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='$name'";
  $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
  $row_details=mysql_fetch_array($rs_details); 
       
  $s_type=$row_details['s_type'];
  $service=$row_details['service'];
  $rate=$row_details['rate'];
  $unit=$row_details['unit'];
        $tax_prsnt=$row_details['tax_prsnt'];
        $samt=$row_details['tax_amt'];
  $description=$row_details['description'];
  $category=$row_details['category'];
        $inv_dis_pr=$_POST['$inv_discount'];
  }
  elseif($num_row>1)
  { 
		$service='Multiple';
		$rate='Multiple';
		$unit='Multiple';
		$tax_prsnt='Multiple';
		$tax_amt='Multiple';
		$description='Multiple';
		$category='Multiple';
		$inv_dis_pr='Multiple';
  }
         
        
        if($num_row!=0)
                  {
                     

                      // inserting data into sales table

                    
                      $query1="insert into proforma_sales (customer,s_type,gst_type,service,invoice,p_date,due_date,rate,unit,amt,percent,samt,total,od,status,remark,description,inv_dis_pr,inv_dis,company,category,maxid,session_id) "
                              . "values ('".mysql_real_escape_string($name)."','".$s_type."','".$gst_type."','".$service."','".trim($nid)."','".$p_date."','".$e_date."' ,'".$rate."','".$unit."','".$inv_cGrossTotal."' ,'".$tax_prsnt."','".$inv_cVatstax."','".$amt."','".$amt."',
                      'Pending' ,'','".mysql_real_escape_string($description)."','".$inv_dis_pr."','".$inv_cnvDiscount."','Muds Management Private Limited','".$category."','".$maxid."','".$session_id."')";
                      $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                      
                      $qrytrans3p="select max(sno) as sid from proforma_sales where company='Muds Management Private Limited'";
                      $result3p=  mysql_query($qrytrans3p); 
                      while($row3p = mysql_fetch_array($result3p))
                      {
                      $sid = $row3p['sid'];
                      }
                       
                           

                                 /******************************
                                  *BEGIN Invoice table insert
                                  ******************************/ 
                                  $qrytra1="select email,address from customer where name='$name' and company='Muds Management Private Limited'";
                        $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
                        $rst1 = mysql_fetch_array($rstr1);
                                  $mode = '';
				
					
					$inv_note = mysql_real_escape_string($row_company['inv_note']);
					$e_note   = '';
					$e_cc     = '';
					

					// $cal = $inv_cGrossTotal * 18 / 100 + $inv_cGrossTotal;
					$cal = $inv_cGrossTotal + $inv_cVatstax;
					$inwords = numberToWords($cal) . " Only";
					
					
					//get last purchase order 
					
					$qry_p = "SELECT MAX(purchase_no) AS last_no
          FROM proforma_invoice
          WHERE invoice_to='$name'
          AND purchase_no != ''";

			$rs_p = mysqli_query($conn, $qry_p);
			$row_p = mysqli_fetch_assoc($rs_p);

			if($row_p['last_no'] != "")
			{
				$purchase_no = $row_p['last_no'] + 1;
			}
			else
			{
				$purchase_no = '';
			}



					

					$query = "INSERT INTO proforma_invoice 
					(
						invoice_no,
						sales_id,
						invoice_type,
						invoice_to,
						inv_note,
						s_date,
						due_date,
						purchase_no,
						order_by,
						company,
						amt,
						samt,
						credit,
						total,
						inwords,
						mode,
						e_note,
						e_cc
					) VALUES (
						'".$nid."',
						'".$sid."',
						'Service',
						'$name',
						'".$inv_note."',
						'".$p_date."',
						'".$e_date."',
						'$purchase_no',
						'$assign_to',
						'Muds Management Private Limited',
						'".$inv_cGrossTotal."',
						'".$inv_cVatstax."',
						0,
						'".$cal."',
						'".$inwords."',
						'".$mode."',
						'".$e_note."',
						'".$e_cc."'
					)";

					$result = mysql_query($query, $db) or die(mysql_error($db));
 
    




  

}

		
		
		
	}
}
}

function getMilestoneReceivedAmount($tkt_id, $milestone_stage) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';

    $total_received = 0;

     $query = "
        SELECT credit, gst_percent,invoice_id  
        FROM bank_trans_with_ticket 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
          AND milestone_stage = '$milestone_stage'

        UNION ALL

        SELECT credit, gst_percent,invoice_id 
        FROM bank_trans_with_ticket_split 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
          AND milestone_stage = '$milestone_stage'
    ";

    $rs = mysql_query($query, $db) or die(mysql_error($db));

    while ($row = mysql_fetch_assoc($rs)) {

        if (strpos($row['invoice_id'], 'MMPL') !== false) {
			$taxable = $row['credit'] / 1.18;
		}else{
			$taxable = $row['credit'] ;
		}
        $total_received += $taxable;
    }

    return $total_received;
}
 
 
function getTotalReceivedAmount($tkt_id) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';

    $total_received = 0;

     $query = "
        SELECT credit, gst_percent 
        FROM bank_trans_with_ticket 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'

        UNION ALL

        SELECT credit, gst_percent 
        FROM bank_trans_with_ticket_split 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
    ";

    $rs = mysql_query($query, $db) or die(mysql_error($db));

    while ($row = mysql_fetch_assoc($rs)) {

        $taxable = round($row['credit'] / (1 + ($row['gst_percent'] / 100)));
        $total_received += $taxable;
    }

    return $total_received;
}



function getSettlementAmount($tkt_id, $milestone_stage) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';
	$settlement_amount = 0;
    $query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE sub_ticket = '$tkt_id' AND milestone_stage = '$milestone_stage' and admin_approval = '1'";
	$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
	$row1 = mysqli_fetch_assoc($result1);
	$settlement_amount = $row1['settlement_amount'];

    return $settlement_amount; 
}

function numberToWords($number)
{
    $hyphen      = '-';
    $conjunction = ' ';
    $separator   = ' ';
    $negative    = 'negative ';
    $dictionary  = array(
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Forty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        1000000             => 'Million',
        1000000000          => 'Billion'
    );

    if (!is_numeric($number)) {
        return false;
    }

    if ($number < 0) {
        return $negative . numberToWords(abs($number));
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;

        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;

        case $number < 1000:
            $hundreds  = (int) ($number / 100);
            $remainder = $number % 100;

            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . numberToWords($remainder);
            }
            break;

        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;

            $baseName = $dictionary[$baseUnit];

            $string = numberToWords($numBaseUnits) . ' ' . $baseName;

            if ($remainder) {
                $string .= $separator . numberToWords($remainder);
            }
            break;
    }

    return $string;
}