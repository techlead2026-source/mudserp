<?php
	include_once('chklogin.php');
	if ($val==1){
    // $q = $_REQUEST['q'];
$ser='<option value="">Select Ticket </option>';

    $customer_id = $_REQUEST['customer_id'];
$qrypro="select email,name from customer where name='".$customer_id."' and company='".$_SESSION['company']."'";
$rspro = mysql_query($qrypro) or die (mysql_error($db));
$rowpro1 = mysql_fetch_assoc($rspro);
// print_r($rowpro1);

    $queryck="select * from support_tktdetails where cust_id = '".$rowpro1['email']."' and company_id= '".$_SESSION['company_id']."' ";

    // print_r($queryck);

    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
   while($row_name = mysql_fetch_assoc($rstrans))
{
   if ($row_name['sub_ticket']) {
    # code...
    if ($row_name['sub_ticket'] == ' A') {

          $tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
          // $tkt_id = $row_name['tkt_id'];
    }else{

     $tkt_id = $row_name['sub_ticket'];
     // $tkt_id = $row_name['tkt_id'];
    }
  }else{
     $tkt_id = $row_name['tkt_id'];
  }


        $ser.='<option value="'.$tkt_id.'">'.$tkt_id.'</option>';
} 
// echo $ser;


$ser1 = '<option value="">Select AMC </option>';
$milestone = '<option value="fresh">Fresh</option>';
 $milestone .='<option value="ISR Forms" >ISR Forms</option>
				<option value="RTA Confirmation">RTA Confirmation</option>
				<option value="SRN Filing">SRN Filing</option>
				<option value="SRN Approved">SRN Approved</option>
				<option value="Within 30 Days">Within 30 Days</option>
				<option value="Within 60 Days">Within 60 Days</option>
				<option value="Within 90 Days">Within 90 Days</option>
				<option value="Within 120 Days">Within 120 Days</option>
				<option value="Within 150 Days">Within 150 Days</option>
				<option value="Within 180 Days">Within 180 Days</option>
				<option value="Final Payment">Final Payment</option>
				<option value="Legal Heir">Legal Heir</option>
				<option value="Stamp Paper">Stamp Paper</option>
				<option value="Gazette">Gazette</option>
				<option value="Sucession">Sucession</option>'; 

$queryck="select * from contract where distributor = '".$rowpro1['name']."' and company= '".$_SESSION['company']."' ";


	$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
	while($rowpro = mysql_fetch_assoc($rstrans)){  
	$ser1.='<option value="'.$rowpro['sno'].'">'.$rowpro['sno'].'</option>';
		// $qry_milestone="select * from stage_milestone where agreement_id = '".$rowpro['sno']."' and company_id = '".$_SESSION['company_id']."' ";
		// $rs_milestone = mysql_query($qry_milestone, $db) or die (mysql_error($db));
		// while($row_milestone = mysql_fetch_assoc($rs_milestone)){
			// $milestone .= '<option value="'.$row_milestone['milestone_stage'].'">'.$row_milestone['milestone_stage'].'</option>'; 
		// }    
	} 


	$ser2='<option value="">Select Invoice </option>';


    $queryck="select * from invoice where invoice_to = '".$rowpro1['name']."' and company= '".$_SESSION['company']."' ";

    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
	while($rowpro = mysql_fetch_assoc($rstrans)){
		$ser2.='<option value="'.$rowpro['invoice_no'].'">'.$rowpro['invoice_no'].'</option>';
	} 
	
		$cn='<option value="">Select Credit Note </option>';


    $querycredit="select * from credit_not where b_id=0 and customer = '".$customer_id."' and company= '".$_SESSION['company']."' and credit_not_no!=''";
    $rstrans_cre = mysql_query($querycredit, $db) or die (mysql_error($db));
	while($rowpro_cre = mysql_fetch_assoc($rstrans_cre)){
		$cn.='<option value="'.$rowpro_cre['sno'].'">'.$rowpro_cre['credit_not_no'].'</option>';
	} 


$data = ["ticket"=>$ser,"amc"=>$ser1,"invoice"=>$ser2,"milestone"=>$milestone,"credit_note"=>$cn];
echo json_encode($data);


// print_r($sh);
  }
?>