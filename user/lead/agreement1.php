<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
// print_r($_SESSION);
// die;

       // $get_sno_decode = base64_decode($_GET['customer_id']);
       $get_sno_decode =$_GET['customer_id'];

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit']))
         {
	$qrytransv="select * from support_sla where user_id = '".$get_sno_decode."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  // if($rowtransv > 0)
	  // {
	  // $qryupdate = "update support_sla set sla='".$_POST['editor1']."' , approve = 2  where company_id='".$_SESSION['company_id']."' and user_id ='".$_POST['customer_id']."' ";
	  // $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  // }
	  // else
	  // {
                  $date = date("Y-m-d h:i:sa");

	  $qryupdate = "insert into support_sla (created_date,approve_by,sla,company_id,user_id) values('".$date."','".$_SESSION['user']."','".$_POST['editor1']."','".$_SESSION['company_id']."','".$_POST['customer_id']."')";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  
	  
	  //fetch customer details

		$qry_cust = "select * from customer where sno = '".$_POST['customer_id']."'";
		$rs_cust = mysqli_query($conn,$qry_cust);
		$row_cust = mysqli_fetch_assoc($rs_cust);
		$email = $row_cust['email'];
		$contact = $row_cust['contact'];
		
		//lead information
		$qry_lead = "select * from lead_info where email = '$email' and contact = '$contact'";
		$rs_lead = mysqli_query($conn,$qry_lead);
		$row_lead = mysqli_fetch_assoc($rs_lead);
		$lead_sno = $row_lead['sno'];
		$status = $row_lead['status'];
		
		$qry_update = "update lead_info set status = 'Agreement Prepared' where sno ='$lead_sno'";
		mysqli_query($conn,$qry_update);
		
/* CHECK IF AGREEMENT PREPARED LOG ALREADY EXISTS */
$qry_check = "SELECT sno 
FROM lead_logs_trans 
WHERE lead_id = '".$lead_sno."' 
AND visits = 'Agreement Prepared'
LIMIT 1";

$rs_check = mysqli_query($conn, $qry_check);

if(mysqli_num_rows($rs_check) == 0){

    $cnt_log = "Lead status has been updated from ".$status." to Agreement Prepared";

    $qryupdt1 = "INSERT INTO lead_logs_trans 
        (visits, lead_id, user_id, comment, company) 
        VALUES (
            'Agreement Prepared',
            '".$lead_sno."',
            '".$_SESSION['user_id']."',
            '".$cnt_log."',
            '".$_SESSION['company']."'
        )";

    mysqli_query($conn, $qryupdt1);
}


	  // }
    // print_r($_POST);
	 // echo $qryupdate;
  //  die;
	  if(isset($result))
	  {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA/SLA Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
        print'<script>alert ("SLA saved successfully");</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
}
    $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id = '".$get_sno_decode."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);

    $status_approved = $rowtransv1['approve'];
	
	
	
	 $qrytransv_customer="select userid from customer where sno ='".$_GET['customer_id']."'";
      $rstransv_customer = mysql_query($qrytransv_customer, $db) or die (mysql_error($db));
    $rowtransv_cus = mysql_fetch_array($rstransv_customer);
	
	$userid= $rowtransv_cus['userid'];


		// $menu_active="sla";


    
   



  $qrytransv="select * from customer where company_id='".$_SESSION['company_id']."' and sno=
  '".$get_sno_decode."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);


    $gst = $rowtransv1['pan'];
    $customer_id = $rowtransv1['sno'];
    $date_of_issue = $rowtransv1['date_of_issue'];
    $name = $rowtransv1['userid'];
    $company1 = $rowtransv1['name'];
    $address = $rowtransv1['address'];
    $pan = $rowtransv1['pan'];
    $email = $rowtransv1['email'];
    $contact = $rowtransv1['contact'];
    $tid = $rowtransv1['tid'];
    $c_dob = $rowtransv1['c_dob'];
    $types_of_instrument = $rowtransv1['types_of_instrument'];
    $folio1 = $rowtransv1['folio1'];
    $folio2 = $rowtransv1['folio2'];
    $folio3 = $rowtransv1['folio3'];
    $folio4 = $rowtransv1['folio4'];
    $folio5 = $rowtransv1['folio5'];
    $folio6 = $rowtransv1['folio6'];
    $folio7 = $rowtransv1['folio7'];
    $folio8 = $rowtransv1['folio8'];
    $folio9 = $rowtransv1['folio9'];
    $folio10 = $rowtransv1['folio10'];
    $name_of_script1 = $rowtransv1['name_of_script1'];
    $name_of_script2 = $rowtransv1['name_of_script2'];
    $name_of_script3 = $rowtransv1['name_of_script3'];
    $name_of_script4 = $rowtransv1['name_of_script4'];
    $name_of_script5 = $rowtransv1['name_of_script5'];
    $name_of_script6 = $rowtransv1['name_of_script6'];
    $name_of_script7 = $rowtransv1['name_of_script7'];
    $name_of_script8 = $rowtransv1['name_of_script8'];
    $name_of_script9 = $rowtransv1['name_of_script9'];
    $name_of_script10 = $rowtransv1['name_of_script10'];
    $company_agrement = $rowtransv1['company_agrement'];
    $no_of_shares = $rowtransv1['no_of_shares'];
    $rta_name = $rowtransv1['rta_name'];
    $price_of_shares = $rowtransv1['price_of_shares'];
    $value_of_shares = $rowtransv1['value_of_shares'];
    $fixxed_fee = $rowtransv1['fixxed_fee'];
    $client_shall_pay = $rowtransv1['client_shall_pay'];
    $amount_payble_by_client = $rowtransv1['amount_payble_by_client'];
    $on_account_advance = $rowtransv1['on_account_advance'];

    $no_of_shares1  = $rowtransv1['no_of_shares1'];
    $no_of_shares2  = $rowtransv1['no_of_shares2'];
    $no_of_shares3  = $rowtransv1['no_of_shares3'];
    $no_of_shares4  = $rowtransv1['no_of_shares4'];
    $no_of_shares5  = $rowtransv1['no_of_shares5'];
    $no_of_shares6  = $rowtransv1['no_of_shares6'];
    $no_of_shares7  = $rowtransv1['no_of_shares7'];
    $no_of_shares8  = $rowtransv1['no_of_shares8'];
    $no_of_shares9  = $rowtransv1['no_of_shares9'];
    $no_of_shares10  = $rowtransv1['no_of_shares10'];
    $price_of_shares1  = $rowtransv1['price_of_shares1'];
    $price_of_shares2  = $rowtransv1['price_of_shares2'];
    $price_of_shares3  = $rowtransv1['price_of_shares3'];
    $price_of_shares4  = $rowtransv1['price_of_shares4'];
    $price_of_shares5  = $rowtransv1['price_of_shares5'];
    $price_of_shares6  = $rowtransv1['price_of_shares6'];
    $price_of_shares7  = $rowtransv1['price_of_shares7'];
    $price_of_shares8  = $rowtransv1['price_of_shares8'];
    $price_of_shares9  = $rowtransv1['price_of_shares9'];
    $price_of_shares10  = $rowtransv1['price_of_shares10'];
    $value_of_shares1  = $rowtransv1['value_of_shares1'];
    $value_of_shares2  = $rowtransv1['value_of_shares2'];
    $value_of_shares3  = $rowtransv1['value_of_shares3'];
    $value_of_shares4  = $rowtransv1['value_of_shares4'];
    $value_of_shares5  = $rowtransv1['value_of_shares5'];
    $value_of_shares6  = $rowtransv1['value_of_shares6'];
    $value_of_shares7  = $rowtransv1['value_of_shares7'];
    $value_of_shares8  = $rowtransv1['value_of_shares8'];
    $value_of_shares9  = $rowtransv1['value_of_shares9'];
    $value_of_shares10  = $rowtransv1['value_of_shares10'];
    $muds_fee_option1  = $rowtransv1['muds_fee_option1'];
    $muds_fee_option2  = $rowtransv1['muds_fee_option2'];
    $muds_fee_option3  = $rowtransv1['muds_fee_option3'];
    $muds_fee_option4  = $rowtransv1['muds_fee_option4'];
    $muds_fee_option5  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option6  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option7  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option8  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option9  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option10  = $rowtransv1['muds_fee_option5'];
    $percentage1  = $rowtransv1['percentage1'];
    $percentage2  = $rowtransv1['percentage2'];
    $percentage3  = $rowtransv1['percentage3'];
    $percentage4  = $rowtransv1['percentage4'];
    $percentage5  = $rowtransv1['percentage5'];
    $percentage6  = $rowtransv1['percentage6'];
    $percentage7  = $rowtransv1['percentage7'];
    $percentage8  = $rowtransv1['percentage8'];
    $percentage9  = $rowtransv1['percentage9'];
    $percentage10  = $rowtransv1['percentage10'];
    $fixed_fee1  = $rowtransv1['fixed_fee1'];
    $fixed_fee2  = $rowtransv1['fixed_fee2'];
    $fixed_fee3  = $rowtransv1['fixed_fee3'];
    $fixed_fee4  = $rowtransv1['fixed_fee4'];
    $fixed_fee5  = $rowtransv1['fixed_fee5'];
    $fixed_fee6  = $rowtransv1['fixed_fee6'];
    $fixed_fee7  = $rowtransv1['fixed_fee7'];
    $fixed_fee8  = $rowtransv1['fixed_fee8'];
    $fixed_fee9  = $rowtransv1['fixed_fee9'];
    $fixed_fee10  = $rowtransv1['fixed_fee10'];
    $on_account1  = $rowtransv1['on_account1'];
    $on_account2  = $rowtransv1['on_account2'];
    $on_account3  = $rowtransv1['on_account3'];
    $on_account4  = $rowtransv1['on_account4'];
    $on_account5  = $rowtransv1['on_account5'];
    $on_account6  = $rowtransv1['on_account6'];
    $on_account7  = $rowtransv1['on_account7'];
    $on_account8  = $rowtransv1['on_account8'];
    $on_account9  = $rowtransv1['on_account9'];
    $on_account10  = $rowtransv1['on_account10'];



    $stShareholder1  = $rowtransv1['1stShareholder1'];
    $stShareholder2  = $rowtransv1['1stShareholder2'];
    $stShareholder3  = $rowtransv1['1stShareholder3'];
    $stShareholder4  = $rowtransv1['1stShareholder4'];
    $stShareholder5  = $rowtransv1['1stShareholder5'];
    $stShareholder6  = $rowtransv1['1stShareholder6'];
    $stShareholder7  = $rowtransv1['1stShareholder7'];
    $stShareholder8  = $rowtransv1['1stShareholder8'];
    $stShareholder9  = $rowtransv1['1stShareholder9'];
    $stShareholder10  = $rowtransv1['1stShareholder10'];
    $JT2ndholder1  = $rowtransv1['JT2ndholder1'];
    $JT2ndholder2  = $rowtransv1['JT2ndholder2'];
    $JT2ndholder3  = $rowtransv1['JT2ndholder3'];
    $JT2ndholder4  = $rowtransv1['JT2ndholder4'];
    $JT2ndholder5  = $rowtransv1['JT2ndholder5'];
    $JT2ndholder6  = $rowtransv1['JT2ndholder6'];
    $JT2ndholder7  = $rowtransv1['JT2ndholder7'];
    $JT2ndholder8  = $rowtransv1['JT2ndholder8'];
    $JT2ndholder9  = $rowtransv1['JT2ndholder9'];
    $JT2ndholder10  = $rowtransv1['JT2ndholder10'];
    $JT3ndholder1  = $rowtransv1['JT3ndholder1'];
    $JT3ndholder2  = $rowtransv1['JT3ndholder2'];
    $JT3ndholder3  = $rowtransv1['JT3ndholder3'];
    $JT3ndholder4  = $rowtransv1['JT3ndholder4'];
    $JT3ndholder5  = $rowtransv1['JT3ndholder5'];
    $JT3ndholder6  = $rowtransv1['JT3ndholder6'];
    $JT3ndholder7  = $rowtransv1['JT3ndholder7'];
    $JT3ndholder8  = $rowtransv1['JT3ndholder8'];
    $JT3ndholder9  = $rowtransv1['JT3ndholder9'];
    $JT3ndholder10  = $rowtransv1['JT3ndholder10'];
    $CertificatesAvailable1  = $rowtransv1['CertificatesAvailable1'];
    $CertificatesAvailable2  = $rowtransv1['CertificatesAvailable2'];
    $CertificatesAvailable3  = $rowtransv1['CertificatesAvailable3'];
    $CertificatesAvailable4  = $rowtransv1['CertificatesAvailable4'];
    $CertificatesAvailable5  = $rowtransv1['CertificatesAvailable5'];
    $CertificatesAvailable6  = $rowtransv1['CertificatesAvailable6'];
    $CertificatesAvailable7  = $rowtransv1['CertificatesAvailable7'];
    $CertificatesAvailable8  = $rowtransv1['CertificatesAvailable8'];
    $CertificatesAvailable9  = $rowtransv1['CertificatesAvailable9'];
    $CertificatesAvailable10  = $rowtransv1['CertificatesAvailable10'];
    $Case_of_original1  = $rowtransv1['Case_of_original1'];
    $Case_of_original2  = $rowtransv1['Case_of_original2'];
    $Case_of_original3  = $rowtransv1['Case_of_original3'];
    $Case_of_original4  = $rowtransv1['Case_of_original4'];
    $Case_of_original5  = $rowtransv1['Case_of_original5'];
    $Case_of_original6  = $rowtransv1['Case_of_original6'];
    $Case_of_original7  = $rowtransv1['Case_of_original7'];
    $Case_of_original8  = $rowtransv1['Case_of_original8'];
    $Case_of_original9  = $rowtransv1['Case_of_original9'];
    $Case_of_original10  = $rowtransv1['Case_of_original10'];
    $case_of_name_change1  = $rowtransv1['case_of_name_change1'];
    $case_of_name_change2  = $rowtransv1['case_of_name_change2'];
    $case_of_name_change3  = $rowtransv1['case_of_name_change3'];
    $case_of_name_change4  = $rowtransv1['case_of_name_change4'];
    $case_of_name_change5  = $rowtransv1['case_of_name_change5'];
    $case_of_name_change6  = $rowtransv1['case_of_name_change6'];
    $case_of_name_change7  = $rowtransv1['case_of_name_change7'];
    $case_of_name_change8  = $rowtransv1['case_of_name_change8'];
    $case_of_name_change9  = $rowtransv1['case_of_name_change9'];
    $case_of_name_change10  = $rowtransv1['case_of_name_change10'];
    $Address_Change1  = $rowtransv1['Address_Change1'];
    $Address_Change2  = $rowtransv1['Address_Change2'];
    $Address_Change3  = $rowtransv1['Address_Change3'];
    $Address_Change4  = $rowtransv1['Address_Change4'];
    $Address_Change5  = $rowtransv1['Address_Change5'];
    $Address_Change6  = $rowtransv1['Address_Change6'];
    $Address_Change7  = $rowtransv1['Address_Change7'];
    $Address_Change8  = $rowtransv1['Address_Change8'];
    $Address_Change9  = $rowtransv1['Address_Change9'];
    $Address_Change10  = $rowtransv1['Address_Change10'];
    $CorporateAction1  = $rowtransv1['CorporateAction1'];
    $CorporateAction2  = $rowtransv1['CorporateAction2'];
    $CorporateAction3  = $rowtransv1['CorporateAction3'];
    $CorporateAction4  = $rowtransv1['CorporateAction4'];
    $CorporateAction5  = $rowtransv1['CorporateAction5'];
    $CorporateAction6  = $rowtransv1['CorporateAction6'];
    $CorporateAction7  = $rowtransv1['CorporateAction7'];
    $CorporateAction8  = $rowtransv1['CorporateAction8'];
    $CorporateAction9  = $rowtransv1['CorporateAction9'];
    $CorporateAction10  = $rowtransv1['CorporateAction10'];
    $Case_History1  = $rowtransv1['Case_History1'];
    $Case_History2  = $rowtransv1['Case_History2'];
    $Case_History3  = $rowtransv1['Case_History3'];
    $Case_History4  = $rowtransv1['Case_History4'];
    $Case_History5  = $rowtransv1['Case_History5'];
    $Case_History6  = $rowtransv1['Case_History6'];
    $Case_History7  = $rowtransv1['Case_History7'];
    $Case_History8  = $rowtransv1['Case_History8'];
    $Case_History9  = $rowtransv1['Case_History9'];
    $Case_History10  = $rowtransv1['Case_History10'];
    $Drive_Link1  = $rowtransv1['Drive_Link1'];
    $Drive_Link2  = $rowtransv1['Drive_Link2'];
    $Drive_Link3  = $rowtransv1['Drive_Link3'];
    $Drive_Link4  = $rowtransv1['Drive_Link4'];
    $Drive_Link5  = $rowtransv1['Drive_Link5'];
    $Drive_Link6  = $rowtransv1['Drive_Link6'];
    $Drive_Link7  = $rowtransv1['Drive_Link7'];
    $Drive_Link8  = $rowtransv1['Drive_Link8'];
    $Drive_Link9  = $rowtransv1['Drive_Link9'];
    $Drive_Link10  = $rowtransv1['Drive_Link10'];
    $RTA_Name1  = $rowtransv1['RTA_Name1'];
    $RTA_Name2  = $rowtransv1['RTA_Name2'];
    $RTA_Name3  = $rowtransv1['RTA_Name3'];
    $RTA_Name4  = $rowtransv1['RTA_Name4'];
    $RTA_Name5  = $rowtransv1['RTA_Name5'];
    $RTA_Name6  = $rowtransv1['RTA_Name6'];
    $RTA_Name7  = $rowtransv1['RTA_Name7'];
    $RTA_Name8  = $rowtransv1['RTA_Name8'];
    $RTA_Name9  = $rowtransv1['RTA_Name9'];
    $RTA_Name10  = $rowtransv1['RTA_Name10'];




		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
        
           <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Compose / Agreement</li>
          </ol>
        </section>
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Compose/Edit SLA
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">
-->
                <div class="box box-primary mar-t-20">
                  <div class="box-header">
                    <div class="caption">
                      <h4 class="box-title">Compose/Agreement </h4>
                    </div>
                    
                  </div>

                  <?php
                  $demo  ="demo";

                   ?>
                    <div class="box-body">
                                <form style="height: 100%;" role="form" method="post" action="agreement1.php?customer_id=<?php echo $_GET['customer_id'] ?> ">
								<input type="hidden" value="<?php echo $_GET['customer_id']?>" name="customer_id">


 <?php 
$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id ='sachin' ";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);




 ?>


                                     <textarea class="ckeditor" name="editor1" id="editor1" >
                                      <?php 

//ye phle tha 13 dec 2024 ko comment kia hai mne

// $qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
// $tablefollio .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr><th style="width:10%; text-align: left;" >Folio No</th><th style="width:10%; text-align: left;">Company</th><th style="width:10%; text-align: left;">Number of Shares</th></tr>';
// $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    // while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  // $tablefollio .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> <td style="width:10%;" >'.$rowtransv11['folio'].'</td><td style="width:10%;" >'.$rowtransv11['name_of_script'].'</td><td style="width:10%;">'.$rowtransv11['no_of_shares'].'</td></tr></table>';

 // }
 
 
 $qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";  
$tablefollio .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr><th style="width:20%; text-align: left;" >Folio No</th><th style="width:50%; text-align: left;">Company</th><th style="width:30%; text-align: left;">Number of Shares</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  $tablefollio .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> <td style="width:20%;text-align: left" >'.$rowtransv11['folio'].'</td><td style="width:50%;text-align: left" >'.$rowtransv11['name_of_script'].'</td><td style="width:30%;text-align: left">'.$rowtransv11['no_of_shares'].'</td></tr></table>';

 }



// $qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
// $table1 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr><th style="width:5%; text-align: left;" >Folio No</th><th style="width:20%; text-align: left;">Name oF Shares</th><th style="width:5%; text-align: left;">No of Shares</th><th style="width:10%; text-align: left;">Price of Shares</th><th style="width:10%; text-align: left;">Value of Shares</th><th style="width:10%; text-align: left;">Variable Fee option</th><th style="width:10%; text-align: left;">Fixed Fee option</th><th style="width:5%; text-align: left;">On Account Advance</th><th style="width:5%; text-align: left;">Broker</th></tr>';
// $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    // while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  // $table1 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> <td style="width:5%;" >'.$rowtransv11['folio'].'</td><td style="width:20%; >'.$rowtransv11['shares'].'</td><td style="width:10%;">'.$rowtransv11['name_of_script'].'</td><td style="width:5%;">'.$rowtransv11['no_of_shares'].'</td><td style="width:10%;">'.$rowtransv11['price_of_shares'].'</td><td style="width:10%;">'.$rowtransv11['value_of_shares'].'</td><td style="width:10%;">'.$rowtransv11['muds_fee_option'].'</td><td style="width:10%;">'.$rowtransv11['fixed_fee'].'</td><td style="width:10%;">'.$rowtransv11['on_account'].'</td><td style="width:5%;">'.$rowtransv11['broker'].'</td></tr></table>';

 // }
 
 //ye phle tha 13 dec 2024 ko comment kia hai mne
 $qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
$table1 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Folio No</th>
<th style="width:20%; text-align: left;">Name oF Shares</th>
<th style="width:10%; text-align: left;">No of Shares</th>
<th style="width:10%; text-align: left;">Price of Shares</th>
<th style="width:10%; text-align: left;">Value of Shares</th>
<th style="width:10%; text-align: left;">Variable Fee option</th>
<th style="width:10%; text-align: left;">Fixed Fee option</th>
<th style="width:10%; text-align: left;">On Account Advance</th>
<th style="width:10%; text-align: left;">Broker</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  $table1 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
  <td style="width:10%; text-align: left;" >'.$rowtransv11['folio'].'</td>
  <td style="width:20%;text-align: left;">'.$rowtransv11['name_of_script'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['no_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['price_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['value_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['muds_fee_option'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['fixed_fee'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['on_account'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['broker'].'</td></tr></table>'; 

 }



//ye phle tha 13 dec 2024 ko comment kia hai mne
// $qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
// $table2 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr><th style="width:6%; text-align: left;" >1st Shareholder</th><th style="width:6%; text-align: left;">JT. 2nd holder</th><th style="width:6%; text-align: left;">JT. 3rd holder</th><th style="width:8%; text-align: left;">Original Share Certificates Available or Not</th><th style="width:8%; text-align: left;">Case of original entitlement/ succession</th><th style="width:8%; text-align: left;">Any case of name change/not</th><th style="width:8%; text-align: left;">Address Change/not</th><th style="width:8%; text-align: left;">Corporate Action involved/not</th><th style="width:8%; text-align: left;">Case History information if Any</th><th style="width:12%; text-align: left;">Drive Link</th><th style="width:12%; text-align: left;">RTA Name</th></tr>';
// $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    // while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

        // $table2 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> <td style="width:6%;" >'.$rowtransv11['1stShareholder'].'</td><td style="width:6%;">'.$rowtransv11['JT2ndholder'].'</td><td style="width:6%;">'.$rowtransv11['JT3ndholder'].'</td><td style="width:8%;">'.$rowtransv11['CertificatesAvailable'].'</td><td style="width:8%;">'.$rowtransv11['Case_of_original'].'</td><td style="width:8%;">'.$rowtransv11['case_of_name_change'].'</td><td style="width:8%;">'.$rowtransv11['Address_Change'].'</td><td style="width:8%;">'.$rowtransv11['CorporateAction'].'</td><td style="width:8%;">'.$rowtransv11['Case_History'].'</td><td style="width:12%;">'.$rowtransv11['Drive_Link'].'</td><td style="width:12%;">'.$rowtransv11['RTA_Name'].'</td></tr></table>';
    // }
	
	
	
	$qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
$table2 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Case Type</th>
<th style="width:8%; text-align: left;" >1st Shareholder</th>
<th style="width:8%; text-align: left;">JT. 2nd holder</th>
<th style="width:8%; text-align: left;">JT. 3rd holder</th>
<th style="width:8%; text-align: left;">Original Share Certificates Available or Not</th>
<th style="width:8%; text-align: left;">Case of original entitlement/ succession</th>
<th style="width:8%; text-align: left;">Any case of name change/not</th>
<th style="width:8%; text-align: left;">Address Change/not</th>
<th style="width:8%; text-align: left;">Corporate Action involved/not</th>
<th style="width:6%; text-align: left;">Case History information if Any</th>
<th style="width:6%; text-align: left;">Drive Link</th>
<th style="width:14%; text-align: left;">RTA Name</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

        $table2 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
		<td style="width:10%;text-align: left" >'.$rowtransv11['case_type_n'].'</td>
		<td style="width:8%;text-align: left" >'.$rowtransv11['1stShareholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['JT2ndholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['JT3ndholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['CertificatesAvailable'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['Case_of_original'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['case_of_name_change'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['Address_Change'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['CorporateAction'].'</td>
		<td style="width:6%;text-align: left">'.$rowtransv11['Case_History'].'</td>
		<td style="width:6%;text-align: left">'.$rowtransv11['Drive_Link'].'</td>
		<td style="width:14%;text-align: left">'.$rowtransv11['RTA_Name'].'</td></tr></table>';
    }   



		$cust_id = $_GET['customer_id'];
				 $qrytransv_milestone="select * from stage_milestone where cust_id='$cust_id'";
$table3 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Folio No.</th>
<th style="width:20%; text-align: left;" >Name of shares</th>
<th style="width:25%; text-align: left;" >No of shares</th>
<th style="width:15%; text-align: left;" >Milestone Date</th>
<th style="width:15%; text-align: left;" >Milestone Stage</th>
<th style="width:15%; text-align: left;">Milestone Amount</th>

</tr>';
$rstransv_milestone = mysql_query($qrytransv_milestone, $db) or die (mysql_error($db));
    while($rowtransv_milestone = mysql_fetch_assoc($rstransv_milestone)){
		$agreement_id= $rowtransv_milestone['agreement_id'];
		
		$qry_agree_det= "select * from agreement_variable where sno='$agreement_id' ";
		$row_agree= mysql_query($qry_agree_det, $db);
		$rowre_agree= mysql_fetch_assoc($row_agree);
		
		
 // echo $rowtransv_milestone['milestone_date'];        
        $table3 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
		<td style="width:10%;text-align: left" >'.$rowre_agree['folio'].'</td>
		<td style="width:20%;text-align: left" >'.$rowre_agree['name_of_script'].'</td>       
		<td style="width:25%;text-align: left" >'.$rowre_agree['no_of_shares'].'</td>
		<td style="width:15%;text-align: left" >'.$rowtransv_milestone['milestone_date'].'</td>
		<td style="width:15%;text-align: left" >'.$rowtransv_milestone['milestone_stage'].'</td>
		<td style="width:15%;text-align: left">'.$rowtransv_milestone['milestone_amount'].'</td>
		</tr></table>';   
    }




	$table4 = '
				<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; ">
					<thead>
					<tr style="background-color: #A6CBFF;!important">
						<th style="width:10%; text-align: left;" >Customer Name</th>
						<th style="width:10%; text-align: left;" >Document Type</th>
						<th style="width:10%; text-align: left;" >Required</th>
						<th style="width:10%; text-align: left;" >Prepared By</th>
						<th style="width:10%; text-align: left;" >Expense (₹)</th>
					</tr>	</thead></table>';  
	$table4 .= '<table style="border: 2px solid ; width:100%; text-align: left; border-collapse: collapse; ">
					<tbody>';
	$qry_regulatory_expenses="select * from regulatory_expenses where cust_id='$cust_id' and company_id = '".$_SESSION['company_id']."' ORDER BY id ASC";
	$rs_regulatory_expenses = mysqli_query($conn, $qry_regulatory_expenses) or die (mysqli_error($conn));
	while($regulatory_expenses = mysqli_fetch_assoc($rs_regulatory_expenses)){
		
		
		$table4 .= '<tr>
					<td style="width:10%; text-align: left;" >'.$company1.'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['document_type'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['document_mandatory'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['prepared_by'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['expense_amount'].'</td>
					</tr>';
	}
	$table4 .= '</tbody></table>'; 
   
   
   
   
	$sub_company_id = 0;
$sub_company_name = 'MMPL';
$sub_company_logo = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPAAAADQCAYAAAA5+eykAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAAFxEAABcRAcom8z8AAP+lSURBVHhe7F0FgFXV2rXr1a8iZbdPfe/ZSqeJLbaiYGABBrYogohFDtMBDDFdwMB03Onu7u68E/fOvTPrX98+c2XUgSc+xBdu+OacWyf23muv9X07znH4Pf36aWhI/mOQuwaantZCq6bl9psQ22HArvJWfJpYjFeiSvDYgXzM9E7HzZ5Z+Ov2ZFzglIgJLmk42yUDZ27Nxh+2F+HknZU4dVcVTnItx8k7KnEKXyvbVcH3h21nOU51LcNp/M7p/OwPrgX4yzY5Rjombk/Hec5JuJjHvnZnBiZ5pmNeYDaeiyjCu3GFsCuoR1hrLzINAyjjtdfzWjtofTQTbRBDyn5Pv236HcA/SVIpNbPsaUngZ+Rrs9qzmABTvjQ0yO+bzICZ76ofaRXcrLZaxa/l+8ndRnjXdeLLpCIsCMzATP9SXLsrB+c6Z+JPTrk4eXsZTthdj+M8GnG8VzNO8GnBCb6tOMG/Hcf5tuE4n1Yc59eB4/3acby8FpPX/pqdwPdPGraTfdtxCj87xYf73m38jL8NkN+3aOYtxtdePIZnE45zr8PxrqU41SkbY10ycalrGm72zsOjezPxfmQetpW3I5ygLjQCrbyfftoATQM0732Qr8z8cIh3PTSIQWYOs0U+UablGXNliL+QjJN8GpGRWn793iwcSfodwD9JAlytMpmGtxpITXzdywproJkxwDfNg/yUNjhgZL3th6mPZjDDaB5CJ39Szl/H9vViV00rPk4oxr1eafiHazYmOOfhLy4FOIXMeZwHQeRJAHl3EJydPzJ5b6Qd7rOfayN+6zvieCP3LSbA9mhVTP8nl1yMcczCNdszcadHGt6MzIVjSS2C2/TINA2ikffbx3wxDzF/BvtgMPPVoJEANjGvzDAQ0NL8DUg+DjKf2NANEtX8iFnLPOYL+WdgLv8O4Z+ffgfwiGQhhIOMwarEiic0IpsBmpngHBKWMVMMD9LM/RhgZe1hxROJmW8chH+DHmtzG/HMgTzcujsN52yn7HXJp4ytw2leXTjRuxsn+unJol0/AMzxBNVI+yHwfl376blHANmPasC/lkqgHid51+J0j1L8ZVc2xuxMxjWuibjXNwfvp9TDtbITyf1m1DEfJC8GFEfTYRjspumZh2zoCFwjM9fAPDUwx/uZxwJuaSxV/vOPajB/Tz8r/Q7gEUnqjSYHJfHvECWhyEIF4uEPyTZKJvKFMIowbRm33o3tWJ1egkcOpNOnTMJY5wz82bEYp7vW4QSvVpzk30PrJ9PpCYROnOrXhpMoj4+nvD2UjQa0X8tGO7/FTvRuJnAp53ndx/v14YSAfkr6XjZCXTjdvQF/3F6OPzsV4Fz7VMzyzMCy2GLYl9Yjh8pEgEwe5l82dkN0JMxkWOajANlENhY908e87GeTKeCV7FYF8Xv6Wel3AI9IUm+EebW/BCml3tCQkdWLLMEKN2CUqjioeEVYJrTTgNUZ1ZgfmIsr6S+OdUnBH3fm4XSvGpxC0J7m1YPTPfU4w7MFp1KOnubbhVMolU/xbMUfvJr4eTMB0nYI+y0APNp1tKlrP8OTjY63Hifxfk507+Y9dOFUjw6czHs5nn70iT58Tbb+w65qnOWSg/O3puJO7zS8H1sCv4YulDNze1TO0v0YGMCQgSg2MG8H+mA09TKP+R6pVyT17+nnp98BPCIJgDX/S6iWco8A7mONaucriRo30HJYwVwr27AoNA/X7SJoybR/3FHGitzGSiwMRVnsR4nsy0rupcdprPCnefbgZO9eVnQDAWHE8b5GnMD9EwiIH0vXkTYa0H4tG+38FjvBr5Osy3vb06XshAAC178Vp/uyEfJpwkkqyMb7DujFcWTmE3zJzl7d+KNrDc6yz8LVW9Mx3z8D69OrENPRiyrmYwezWU/f12gykY0lNk8AM/d/x++Rpd8B/KOkVSANygM0em+quyemx4A1eQ24b082LnFOxp9c8nCqey1O8SdwWaEFtMeLPPYhQ9FOUttublmZvY0ECc3PQOuj9RDoIqUJiFEAY7HRgPZr2Wjn/94k4r2HbLyXqmAvv7+Hxns+ya+DDZVYO06mS3Cy5AXBfrxvD4/JhooK5FSC+Y/Mh7+4VuACpzRMd0vGUkpsj8Y25DFfJZptFBdFRbPEF9Zy//f089J/LYClElgqgmX/oKnwFI37fEO5uNxKIEX8MunKkIrURDvQ0oP3WOGm7IzFuG1Z+PMO+rUeDQp8AtoT9hCorMzHk4VOpAw9mRL5ZG+yFCXlcWRhAfWJimnltTC0dOe0kLUah33gH4FlhB0nv1HG39FO+N7IijyXxeS8Yid5ixFEImmH7QRK4IPfleOOPI4cVxoRMdn/6TWIncRjnOTDY/kSxJZotdwjWfY4bxpfn8jPT/bRfOWT5FqkMVMNFVnZr59g78PpPM6fd5fj7G05uGpHFJ4KS4NjRTOKzBLxl8QyGexjWUjcgS/5vhSQVlbyV0pI+0jMktTrkW/8D6X/WgALOC0m8U2tEkg0mWY0o58tfjcrRN8gASsybnAQvZRyXeijVB5CUFMP3ogowjXbkvFnSsDTvCpZUQmq77tbtMot3T9q+wttJFB+aHIOAQcbAYLkJG5PFpMINj87gewnQSWxkwhAaTROoUkDIiAWMGvAFnDJ97q4ld8etJPIlCcOmzQ4o1/H6Nf9c+zQv+/EaW7VOHtnAS7cloCH9qVga3k9yk0sF+W6UFKbKKeNBvSZ+uk7D8BAUA8NEMAK0AdBLKaCXzTZ/19L/xMMrJpnSylLU99H2Ub/S8+dniH+ZasvceVm2n4y7pKIAvxtWwrO2lqIP7vVkTVq8Gcvsi4r3siKPdJ+Wkl/no12LDFhyxMJwhOG7UQC9UQBochuaUT8+XuC+DhK1uPUexrbix0nXVSyz62oAE0JUC3wexazAPt7gB/DexM7zb0dZ3g041SfSpzhno4LtofjoYAUOJV1opJqWga+SJ9wL8tGzz2jlJ24yoJeSVK4Fju4+Z9L/9UA/j5ZwEsTuTzArVmNGtIGBkpXx76uPryWUIrrt+ZgrFMWTvUuxYkHKEMDe3GapxGn7+5jxZPRUIcwVsojt4NdNT82kb6aHB6OBvMcxwtY/QhAv2ac4kv/27eO1oBTfBppTdxvIUvTF+V3T6bcFTuFMv0USttTlbTVJLDYCfyOJq81G+0aLCbXOfr1/3I72ZMS24ONyx42LPvlWivxx+25uGhbPh4Jycf22nbUWQpx0EhCNisQSzGqwhUgS8BCjK8tX/1fS/+9ElpGSVkcI27MMtKHEs1sHqB87h/ufwQKus1YHV+Jv7un4JQdmTjVvZGs0IIT/Ztwgj99VInA+hjo70kf7vDQxZ/YvwLgYYD+xARo9B8lIKRMmJT+cAD9Sn+C2J+/5bklgCSmgCj7BLgwr/JrvYW1JSLO7/N8x3N7vD+PJcys2Hn42PRVlX/+k2vQ7NcAsAxkOcVHj1O9unC6JyW1pzbk8xR/XrNnKS5wTcWrgXmIqetSY8f7WYh6Sut+ATLLcZD+8aCMrBlm5N8B/F+WVJ+iGPeNZvq6AlwWvvi83Sz1XL7/dWkzpnllYIxtGk53rcEpe8lwgXUEAJnLow+nuxlxihcrd0ATmaKelVkA91M5KDZaJf05NtqxxDT/t4/WS/Dpycas4GTjU7xbuC9S2kDp20cWIygpR09wp1pwY4Pj1ozjdrfSCDw3YXAynTf9XH73VIL6dJ9WbsnQSjqL1JaoOBsn2R/lOsRGu+6fY6Mdy2IyZvtUNg5/4bWftaudbgpZ2UtcAzLy3l6c6tmI/3POxj92JuHN5BJEdfehjWUmZaeXaDULVuIZFuTKZnj3fyr91wLYkkRh9RK4eu5JMKSLrwOae/BEWD7O2p6GEz0acJpfnxqYoKK2e4R1yWQyaIEVX40+Ihsf79/Iinf0AayZ+LGaL6tM2NOrnX5iA07dVY3TtxfjDy65OHNbDs50SsVYlyyMd87FuS7ZuHh7Fq5wzcA/3DJxo3sGbvRIx41slP7hnolr+N6lO9Jx3tY0nLctExO2Z+Dsren4v63Z+COl6hmuJTh1Z5U6zwmewrLDUW91DbweZaNd78+z0fLJYspFoJ3i24FTqXJO4f0rf5wN1QneTWRo6ZISf70Rf9iZgcnucdiSX4talmEvoSpDMM1KT2tJiPh3AP+HJc39YbENmUaYzIThZ/xwUPlM/SzsfjUYI52S69PUElzpkY3Tt+WxxW8hE1Ae+/SrQJEaUTQM2uNk5g4ltGyPl75OVi7lK4pkZuXSfF9WRm7lc1VhZf97uSmVnzJV/U4aheHfyIAHP5HDIlv5uT+N5z3erQ4n7yjDGQTWma4FOJ/A+/uuONyxPwdPRRVjWXI5VqRW4NvsWmyr6sDu6g64VbfDv7ETQW09iOzqRYy+F7E0XW8fwrkN4Xt7WjvhUd+OndUtcKhqx9eFTfgkvRLvpFThuchiPHAgl+CIx8Wu6Th7ZxH+sK0AJ2wtwom7a9iIyP3L9YrMFtkt3UK8dkrzE0SeU/ZKd5K6D96nBkwx+ZxMShUh0W15rYCp8k9mQ0n3luQV8yiAtofHkEEiPJcojRN8Gghe5omcN8CAk/w78Ae3EoxzScarYdlqRpQEHI1SA4ZkfLUJBpa5iQWv9TaMSHSlVL34L4X3fyyApThkRpCJgJWAlExRG6JMFh9XprHJcOUBFmw/Pd1WFrRfXQfm7c3AH13ScJwnK9Ewy/yYGQ5lEkw6WXxjX6nUBKO/GAEpU/kUc0rllkoor8U3FYZpVyb9pyfw+6fskel9zfT3GnDGrlqcsbUE57AhuWRnLm7anYZnw4qxKrMOjuUt8Gpox4GOLqSyJSrjvcqABwnCSpJ7lyr5Y5NhxGISUR9plvfl9/JatjKGW0aWFVGOxnR3I6CpDdurW/FVXi1eiSvFDJ80XOuRhfN3ZuL/XAvpYpTjDLdanEZQn0ZQnuzRjZPdqFK8tOi2RMml4ZMhlSf6ULJ7s1EUiS/yn0AWyS4jto6XaYxUNCp2wHwdzUbLf9UgstH4s1Mxbt6RgW8za1BKd6h3sBcDJgPdJPrGrAsy7FXyYji2JcEPZo688zuA/+3SIAtQglUyv0CKyMgyMqhWmO0wgSzBjyzzEFaSva5ziMUYlzyc8U8GTxzKhEFOpcyU/lVV0aQbR3XlSLBJWEbrqlHs6t+Jkwn0P3gTpN6NOJkV7zQy7F/Iruc5peAm1yTc652O5WRWt9IWRLb3I7PfhBpeb68yAxse6RMFenhvvbxHuTcZsST+/AC3UkFHM2EfqaqjGvNG9YPLwAmasFY3TdwKGY1s5BlFnoqvWTxgRmwnGby6GatTSjF/Tzqm7k7CZZTjY7YW4o+7mnCqWzfO8GjFGV5N9M1FiUhDpgH6JMk3eS0BNRnwIkzMPDyRDZoWWbcolZ/aaPmvWSdO9+rAmTuqcZF9EhYGZkPXIX33LPHBHprWeMs/yQfJD9Wg8R7l/v8b038wgFkkgwZWSBmEQQDzpZjMPZXqLeDd36bHgwdyMGFrDv60qxGnUR6f5C+BIZG3o1eeQ9mJBOHpntpACgVUkcLDfbEn+kp/ZjVO9qOvTBaWyO/prNB/3l2Hs1wKcCH91smeuXguogzr8hoR2tqHwgENKALSfoKnj6A1DvXCPNTNikjBb+rmzfD+DH0YGjCqxkqAKyBWU++kUh7S5HPNRrzJ/2zYBiWCq6kVmRapKj3NbOJ5aFLlpQG0MLpspZutnL+P1/fDubIdr+pKcfueEvx1WzbGOufhT9srcLpbExst3rvIYB+qDJ9a7gvbCoiZ3wrE3QR6jxobfqJI71HyWWy0SLjFJOJ+akAvlUAn87YE03akYFtRPZrUNYvLJPeq6Y0h3oHcjdwV3/2vTP/RAJaiGaKPK36QVEIDmUqKromfWeXW45adCfiLWxFOlgH2fmYygPi6Rw5eMWn9lVyUoYPKR6Y0pp8mTCsVVkB8ik8rK3I9ztxaikucsjDdMw9Lo8vhQf8zod+opLBIV5GxCiRsgGSgQi/vQQAsnVsWEzYUDpYp7mbeldYsaQyrjDXykKby5qemZlUpk8ZAjPlGk/yTxqGPvxXrJwhkqqTM0+1nnsrIKAkbyXvSMNbS0k1m7G3owmep9XggsAxXuWTgT7ZZOGNnNU4nu0p/9Il0FU6WgJRIZ6qSE+grn+LVh9M8WA4yDHOUfBYbDbiaSQS9Tk2kOC7ApCaH/Nm1Glfax+LN6ALkGcxKTfTJQgJmNjtDnWywelQ+/7dC+D/aBzbyn1nmmNL6zAYV2EhhIb4TkYsLHVPwZ7dynES/8ziZv0p/7BSvLpxKGTe6PPsZZmENVsiTfGQ6YD3+6FGDP7g34JTdbfiLczn+RlZ6PbIcO0qbkKHv4zXJOh68Pl6jebihEeazmGJDgkSIQwXdaKIohGlFSssYMQPBJqBVSW5cvsvNaHa4amoWYPK4AmKeWbGTWYJ+0kcu0pwVXVbLMLNRGeL1DskkfDMVgZlbaShleqVZVtOwNComBegSynH/2i58klyHWT6FZOUCnLKtCmfursGZsjaXezXzv5kNnja542RPgxoe+mPgWmzUvKdJ4Ot07xqyeJ2S6sf5GpW//RePBpztlIEHfVLh1dyjGsouXv8gAQwzIa0G7BwuZ/5z0380gA2ssSZWPGEQKaJ9bT2Y65eGPxO8f/BsZcsvkd8WStsOyl8WvidZVCTwKJXjn5mqXCrazOMSvKd711OWV+FPziUY55iJ232z8HlWIyI6jFQAWqBIBdFMZFRWegm0mQb6MWgicEX2E5Rq4oSAU6St3BHBRAQrE19VWFHMRBNwakl9U722MLJsf7w/mg23Eup8slaXAFpORxyq9yVaOyRjjhXXCjvzugmEAVkmR65T5LeJsKeZzRI8JKvzvgZMstSQ1kWXzkKxLuvEU8EFuHJrNoFVgDN2FDPf63C8zNqSYJ+XAdokiOF8/ZGNlv8WEwl9Eu1kgvkkbzakXuK+tFKyt+Ivrvn4245EfFtSjwpeiywUIEFNydb/1vSfzcCseANs/aXiuFW1Y5J7Fv6wvQQneDazkrDAZQyxdwt93xac7tXKllsqwaEjz6q7gxVMBkqobiU2ANLtoQZQeNKfY4U5hT7dqWRcWYDu6q2peC68DNuqulBCYMp1CBaGlFNOTFDP97PySGCqnxdsFBAo3pMt+YtAMpLNTASKgEOADe4rEAnY5CaHN5K0l9o/AY5ZAMbjHVk6eDRZr0rWrTKzkRFAyimZnTy2BniJKVDQqCGMsj/ctqgA2ADfl/fke9qyQ7wONqRybeLXSyO2t9mAtxJqcLN7Dv68rYiSukWt5CHdURKd/n6GlvjO0i2lGlexQ5eRdFlJDEIALMNET/KiRJfF/9hIn+Tfhj/tLMWVdvFYnVqJYl6f5P2gVBTu/zem/2AfWCqTSU24d0rJwbW2YWo01cm+lGiyGBsLWPokTyaQBbiqxZbuHNVXO3rlkDHCJ1HmneLViVNpJwXQ5yVrnEYQ/4kV5Q9u1fizSz6udM3Ei1GV9G07UMlar0FIQMc9AlFpYJHGrNBmMpkwrYmfiT8rPqcAh5ggcxHYJhMMph4Y+/l9QcQQRSkBdTjWGOTxTfIdHq+xuREZGUXIzKxAemYZsrJLkZtThuzsEmRlFiE9LR85OaUoKalDTU0baqtb0dbSA323AT09WsPx49oty91IA6LkPK9JNS68ehUEE7Cq71u2Fvtpkm/IYndhXQN4J7kZN3mV4WwZlLK7gmBlGanhnHoVXPyjuyx8QPDSV1b966OVz2GN5e0v48E78eddLTjfPg0vh6YhpUsmq/wO4H+/xBo+aOqmr2PEuvgsXG4biT95yjxdtuR+0kUhwaou5bdK9FP1RXJfpt6NXgFowrj+Engha3tp83hPDugkgOvxlx35uHZHKl6OLsa+pm40sEL3sIp2spZKV49UdmFQ8RWHhuQTWeZO24rvKB3TQyI7hblIY2YCWnzbbsrTXv4T1jLyOMKqg5TcCieHSPKZBUfFRTXYtN4HVhuCYW0VChurINhsDoT1pkBs2biP7+9V+7ZWB+BkGwq7zfuxwzkSu7fr4O+VhLCgXCTHV6AovwHVVc3o6hzt3BJ208Y/ibTmVdIsiJB9acIIkh+8L/lCdUQJSxGODn6e1mPCqlT6yW6Zak7wKZ41zONW5rcsPdTDhlbiFU0EtgSsRimfw5jyj2X8ugwKCTDg/3ZU4+YtYfAqbVDRfmmC/hvTf66EZi3rN+jRbupHMV9/mtWAi7am4XS3WsWkmj8lW5Fo2koZUlFkmRttSKQlsjnCyLQnBLRofZUE/HEe9ThjVx4u35mEhZFF8G/uUwESo3i4RorEgU4CdxAGUY+su6qLRoInBK2syGjkX+FgE9lMZKlyMxW1Siy6li9KMNCfjrY2Hbp6axUE5Dey1Jt4xYdK0liYqGHFTy4vbYTNpmDYb06GnVUK7LckwMEqXpn9Zs0crOS9YeNrR+t42G3SwWZjJLasD4O12Mb9sLPeh23OwfDzjkVCXAHy8irR3NRFQSHXbEmCboEDGysFXDEB9UgQa61LP90Kg5GKwthKh5T5NdinRsQl9ZixNr0Wt+yIoX+cSsatJei0hlbcle9nYB2BySiv0zylV4DmVoFrt2bAOacTjbyUDhnc8zuA/72SFEcvC6efQBaQSAT6y5QKXOyUhj+40+dlJZDB8idIZaCPdbwA2Kt3GMA/rQDH0WSwxh/JuqfRXz7RrQx/2JGAu0PS4VHTjmaeUCK30merRb9FfpJVCUiRlxIY0vpPpXuGICRoDQRZHyWont+QpfFkKD5MxRjQh6Cjagvasj5Ce+yLyAl5Fh21e3lTfYqVZaaUfPtQSc4pDYUApbW1By4OYXDckgS7LclwsE7kfsJPzInvizlu+fHnAug49b6DVRJsN+pgvSEcWzYcIIPvhYPNfuzxS0ZMdCEqylrR22u5Ml6DMLK4BFQemllArJl8Ll190g0lJm6E5v1LB9kQdF09WBSfg3N3xeP0nYUEYDNOo38so7pGK6PDmTazqxenuVfhyu2R2Fpcz3PIZQ7SXxe35XcA/1slKQ7VXym0Zu5lXe5GK9/9Ir0Bl9inY8yOKvxpdx39qybFrBIsUWtVHSIKLUx9slc7f1eLc52yMdkzBZ8V1yJZmF5O2M+/JulT1FY7lhUWBUJSjYWJpEtFg7L4tqwwJum+aMHgQBUtD8bOCLSV2qIu9S3U6h5BXfgsdATdDHPoP9AQPgX6ajv+sgMDZDsjK7o0CIdOEr2WDhzK7z4jtjoFwXZTJBxsCVQ7glIAqUxj24Ov4whwMrLaaiafq/fI3g5W6XC0SiOYk2EvbE1w22+JIaAjsenbEDYQYXDbGYOw0EwUFdehWy+NmHZF4hoc9KdlKwwt0ek+lU+W/JJckobMOCTTBI2o5Cu/+k4s2JONCxyTcap7GWSmklJOo5TTIY3le5IHVdiOFGwprVVMr5aJp0IzSiSar/8b039wEIsVZLCTjCX9pBJsIXuZ9KhgUX2R2YDzHApwtitB7FVPn5h+lXT++4mvNNIHtgznk8AJJfPuWly4LRlLdKVI0Q+w0lEGkjkGlEwmo6q+UoncihG0rLAStdWAKxV2OAk7DpXBqA+DvnwTupJeQWP4vWiOmISOyGvQE3kpDFGXYSj8MpgjLkJjzPVk5PX8YZt6YoFaUoYgPnQi04ufzO/095vhvotymAB2tCd4bQhYxbI/NWFne2VJB03AKmadQIujEbQCaFv5nuwnwJay204xfDysN0fT5w6BFWX79q3xiIrIRU1lE/ro3x5MgmqRrdJfTJBLMI/5pVhaqQsD85NbAss41MOGuA+lAyZ8k1uP69wTcdyOchXcUgNmvi+rQ5sqO48WXLw1EVYFjWrkWC+By+YQnVJWRubl7wz8ayVmrERph/9pXRLkNYLGfFgW4mcsfJFj0ucqgSEZYNDHSi2Rz1XZnbjCOR5/8cjHST51qv9QTXj3byfTNuMED/Gb+nCyXx/O8GzEn8i60wOKsLW2HeX8vfQxK+dWHpmiVUOacK0MyJARPmRAkYzijxJ00kU0JBJ5oAT99T5oz1mB+tgn0RI+Hcawa2COuhJDuosxFD0RQ1ETgKjzgciLMBhzIWX0tWgrWsOWoEPzlSnP1VMfDpG0CLHmd0q9DN2fC5v1ZGD6vU4EnIMyDbDavvbaniD8HrA/MPrONrG0SFq0Mge7WPrEMbRYymgN+HaU3HZkZgG+A816UxyBHMTv7IWnWxwy06vR3q70CpP4/f1UIz0sTuaXjIySPOM1S6OnmFsVL0ud3xH3RICX2tWP56OqMH5bJk7fVcHGV2ZryZxmmQiiNcQneXfiDA9t7a/j9zTR5y3FRa4F2FXUrOrCoJH1h2UiVyK5JGtpqYwaNQ3xIyEDCULylVyTfNVi/+bp3wLA0hfJNpkg0AY5EBGUoISmdDYeaWLNkEZAnqb3eUYZLqQf+wePGjV29lTpC5YghycLX9Zq9u3DSburcN52jXUT9eLfUi3zmsR/laCUGnTBaxMbGuJ2iLKQABugZtQko/T+1sJkzKUf64X69PdRF3Y32kJuQH/E1RiIuBSIvoB24bBd9L0NRV0Ec8y56NZdik4CHsZm+om8BZ5n6DAA1mq+XKn2nfDgHNhtjIbT5iRK4GGGVWClfc+0stWAqJkAkQxLxta2ZF8FYtn+aF99d+RvRxi/52gXhy2bIrBpQxCcnUMRqctAXRPVhMofaYjFD+5iroqmGe7jVvdgQctwkpdMlUT4d3m1uMUzA2e4FOEMKTuyrDYts1lNaPijWw9O53tn+JbjMhcd7ArbWUZMJsvxf24S4Ep+83fSfSYti9RB1kVtGuK/d/rNASxZrYYjSGELcNkSyuwR6X+kNv5B+f7cJIUxMNirZvd8mt6K853z8Qf3RpwhAzrcybyewGmeZN7thbjaKxnf1misK6ONDCw8w6AMw2NlG+qm9fLqtP5cLSBDGSiKTDXtXbzOBHTWb0RD8vOojbgHHdFT0a/7G8yRF8McTqaNJtOOAO0PLIrfISN3RF2AltSlzAj6y2QkYeDBwwJYMkUktvad9OQq2G+KUhFmJzKqo1XqD8zBsi9S+nvf9+BW7SvAp9FSCUyysgKoAPcw4BUjwB1saTaU73aJsLYKx8YNAXB0CkREWCYaaglcBUy5ZnE2ZLCHXLtkoJiARKCnFbRgT3xlWfzdv60fTwTm4BKHdPx5dzNdIBNOJROf6iW9BP04je9d4ZQBx+JWsrc03NLgSkxCWPUIKo7qGZDrsDSKwt0yBEQ89yM4zm+QfnMAS9lKdqk8ZLkKZjuYaXoWwICA+BckGShhMnWyMTaggYf4PLsZE7an0h+uw6meXZRcHRjjmIf5+/OwT9+Pap5PZgLRaVWtr2JaczeZQyaqyVBCwpcXKjDWJvkR2L0l6C7fgaq0xaiOnQJ95GUwELQDkedhMHI8BiNo0edRNgv7jm5DBPAAv9ulOw+tPM5QX4E6n+qKklbisEkyTCockJ1WDduNIQRpFEFKyUsWFhM2lui0ExlY+cCUvyMj0gffpxG8dpszaemwtxIgWxj78AAW4Mp3HKwpw9Xv2GDYJMGGvvLmdQfok4cg+EAmGhtkiXwtKRb+HihyD3KvB0Esyquf/jFLAAWUv6sSK+gO5eKUnW1kX5YfVdSJnlW43DUD9vntqlNuyNzGP1qeifsl9nOTpYFR471FaRHMWkOjxnHJh/+26d+CgZVQ4R+JZOoJIPFsVRsoElY+O8Ik1aNLCmGABWDqoZwewscFtZjgmok/7CjFRNdYLE+pQjHPOcATCNuJeDaJdJLyYuMhrbkavyzjgE3y/B4jQS6D/AvR1eSC2tRXUB82Bx2R/8BA3OX0ZQWs5xKY3FIqm6Mvg1H3VwzorvwJcA/apRgkwPsTLkB5xIPobYnhydk4SCU6XAXkNSu/TeUSUFRQjy3rfWC7KQC2m/fBeuMB2NA3FZN97bVsQ2GzIVL1AdtvokTeTPYleJ3JuM62BK412Zf+sIONhYHF/gkDiyk/muC1IqCs2AhY8Vhb0jVW3xzLawuGk10IoiNz6CMLKCRRbUm0XXXFSQ0QAKvMFyGmupxk5W6pCTIs065cjxt35OKPzqX4w64CXLI7ErZVjQpiAjyDkui/DGxGsoYsCmAe6qBrpOc1SZ3gFalG9JfUwGOX/g18YGYRS0wmJUgAykwfBtVNGCyrY2MoTEhJeQStqSTJdgmIGGUWykArDOYu1V2xKqse012jsLG0SpPMgt5+ftssk/eGyH2CDJ5LNvxcTJh4aEjWrqjEQHs46nI+RDllclPU5egngyLifErliTDFiD97EVn3EgVeU/RVlNLXEsRXEaijyGfaEI8xqLuYAJ6Iysi70d8SyvOQ9ZkPasG2QyW5PpGLSuIZ0dHRg9yscgK5FpXlLagqb0VJYQPSU0oJmjSEhyQhNJhGJtzrmwpfjwS4OkcSYNL9RGCvD8Rm2pbNwbCzCacslkBWzD/3fy2mACzgFwbWwKuYmO8LiB35HTsrHaw378dW5/1ISy2BUZ4xyiQu08Hyle0g3R8WC+9PrX5FZSQPlpPA5IHmPtzrk4ub7A7AvqKOwJY8Enejn4rt8H3nh0qitKXbz8SjGVDMbTOBLI0Ly141LIcph3+D9NsDWPLHaEQP/c5ukVX6XmR9vBl7H34d/ekF6isDJpG1Pz8j5btmFko/C7WXFdzI4xt6WNFZEYp6+tDOz/so00wGrVtI+FdFwGXIowKFxvwCEhmWbx5IQVupNZqjHkNzxM3Qx1D66iZQ/kpE+QKC8CIYYy6FSXcJ2ZegFnAKC+s0+zFwtWAWGTiSAOb3e2LGoDbqDvTWBfB8bVrLf7g2ixenAVjYWiK7Ghh+VuJvBwiejrZe1Ne2I4fAj4/JQdCBJLi7R8DObi+sNtME2Jv5mpJ8VNBaTPnOw5Fs2aqgmXymSWvt8xQCmJ/ZxMPWJhSbrXzh7RXKhkYaxpFJcl38WANdKZlKSf6Vxt0gY7813zi1ow8RlU0qdNgvMQuZ3igBT2bBEVSR75PUlSG0orYtBOGJX6OzP5Xv9jL7ZTSc1IXDFcRvn44dgIczWKawSVxXTKSutHES9u82sHhYcRu2erFe34GoMZOQ9tAr6Mkr5o+ki4hg4+9Vy8g/Ms3ukOUlJyKTy2wfgaQUrhbelR25EIly8wr4gQwEkXW1hqSGGHkNZGvptxSBOsTWuKfFB3XpL6I2/GYC9mqYyLoiewWAQwLGGIKWLGomeM3cmmIIWsrpwRjKaR0BHn0uzFEiqc8jwCfyOxdw/wrVtdQTfCM6QyejOXoe6pI/Q39rBitvL+/v5zRY8rnkoEWCSpJAjuwLuIfvVfb5npbT8vrQxzWwHOobCOrsKuiicuG+S5g4EFaU3taU3NIP7GhLv9o2CXbW0jdsiWILWAWoAl4xeV+AL58JyJP5XTHNZ3awjYG11V4ewx8xkbno7tJ8eQngyQCVIZqZcJUBLapsVL8Tv8A8+R5O3FfFLO9pdHm4W+NH8k/yQfJsWLoriWxAWfsB7IpZDKvAe7A38zO0m4qYq7I6CusDr0EznlmOb7F/kpfHKh0zAKsgM/NAFh6TEcJqWB0zRa31pCb2knv2RyHqhvtRfs5MNE6cjcQJtyHi/hfRm5LNj03oJYiFpKULVEZh/bLsE+ALrFmQUtmlYETCCcvTZNidMJu5Lx8dRbaoiZ6Pxohr0UtQan7rj9mUJr4vWXSQADUJiAlQAemg+Lj83MTfmeMug153BZrCrkNz5J1oinwKbclvoq98I0ytBzBkKONlyLpOAj4BIq/pmCYB+A/P2d9rRm1VG1KTy+HtTYlsRx96SxhsraMIvmF5rbqbhllaMbGwsIWBZTuayaAQNg481qZ1AXDbGYGKchHJAgsBjni2I4Nc/zpYRLGoCD+PZWIZDyifuRV1HXHYEfsabGPmwSZ+DjaE3ovgfCs2H3TjpOFTJoqI1yDZI5ehykbA/z8EYJkPK6CTQJGKsErAiIBUc2eZehJzoJu1AAVjZqF7zO1omjAbZRfORdrYqYi/ZxH60rP5LWa/cVABWH7+y5JUBpGdMjRjWAtIY0LwiOCWCmRs16E1dik690/GQOhf6eteCWPsoXxZSmYBsO5sSmKCPPwK2jUwR/4VhthLCdpL0MnXreGT0Rj7GOrT3kdn9Q6Y9DGsE/k8Xx2raAt6WaFkKR2Jc6ub++U3+AuTlIMGFGH/AekHH1E/jXxdX9+B+LgieO6Og61VmBpiaU8gOlrHQI2plm4qAthiMthjdADTrMjgm6P5nWjK6xA2CAGIj8/jeS0oEeCKCVDE5Nr+hUTQyX1JWy1KzkhXpbw9EO66xXCOvRe2cbfDIelOOCbeA5uQR5BWtZNnbCWINabXGlQpE7kW2f6L13OU0jEBsBSHpS2V6KqA2EA/R63HxIozWF2P+GffQdq4megZewd6zp6JdrJw27jZaD93NvLPmYK0uc+hPzVHZV2PgP4XN4D8reou0AIVagQXW/xBmXQ2VIbuql2oiliI7pCbgdCJQMj/UQZfQGaVgNNFo1s0ZXQkgRtxKYbCL4I54hL0x/4VrXHXoDZuKuoSF6GtYA0MLXt52hKeu5v50Q89G7I+Xo4Mb+hhIyLrYlED8KLEjnUFkcyUSirn1SLEZlEj3A6Y6GeqstJSX+8gSoubEbQ/HVudwrBl434COZyg1UHGT0vX1T8DsAS47DfxO1bSzZVAMIdTqgfA3zce7a3ie0r6MWj+hcQ6J3VPlTn/lXbEYGfsC7DXTYZ90k2wS5oBm8RZsE+eAvu4aXCJeBIlbUHMFc2dEl2kdX3JtXE7snX7DdMxA7C4oFQxSn1IxLDNpGdLSCB1d6Pww68Rc+ls1E6cg87xs9E6fib058zCwJkE8LjpaJkwE5ljJyPh3pfQn5TFuj2InoHhAf9HmpGqOWVrzJ+aqN8H1WqM1TD3JqIx52u0h85AT8T16NddioFY+qwx4zWGjb6Qvu5FBy3m4u/NTCbujziX/u9E9OnGozXiStRE3ImGlHfRUbEdJoMERipZiWSIvbC+1pipYZOiKKhEtNFe2mBNVcuO8Lb+9SQntADGAhoxS7+oljTH5eDFNTX2ID6mELt3hMNm0x7Ybg6GMyW1zGqykymNhwCxANhRTZ4Qswwy0anGYJtTIBsITVJLhFoaEZNMEFExjF+SWM4S7BL/mo1neUcstke9CbuYO2Cfch3sU6+DXcoU2CRPg13aTXBIpkXfDs/Et9BqzGEu6NWY+wHpnwelt3QnHuv29RDpmElo1S3CeiHA6ST7yoJt6O1D/TYfxF4xB1UXzEbTOVPROm4qmifOQOfYWTCeOQddZOK682ai4sLZyOJneXNeIFDSCQCZZHDkrbKSUSrQw6po5jUIeFv8UZ+8DLXBU7Uuoejz0B93MfpoxpgLyLBk4mgB8egSWgZs9BHsHbGXozZ2Muoz3kBXlTcGuxt4fIr0ITIr2dYkwy+ZDRoImBFkOPR3E81s1U30+4TllM+lybZjn+SkYlI7R4JYgC1JPpORYmxs6HJocWHts/a2HqQk5WO3azCBHAD7zSFkZfGTDwVgbZCJo1XKMIAJaGuyt00M2TgUtpv2IjWxRLwslUTCamD+ZRmjuUg1BO8euMe/AqfY+ymZZxK0t8AudQpsUybBJvUW2KbdQlBPppSeC/voeQjK+hzdQ8XoHeqBQS3mJ0G2/0EAK7ZkYYj67eXdy7rEfVGpCJ/6BIonTkcTfd0uSuWeMZPRSaAK6zZNmEM2JrDpD7eNn4WOMTORPWYqYu9biJ60DHXcIy1OCRANqCCJWAuMbcGoj1+M5rDr0KsjEOMmoj/mPJikeyhKuoOkm+g8ZT8E7oVAlNj5MEVeSuaegobYBQTuVgwOlPA8PTASoBLplifpDRilj1uklwBCaiXzgM682SSD/elOMGM04PKOVHDtt6whkqtiAs4fg1kaGDEtCCijxsyD3TQBswBZj3hdHrY5ykCSCPrKAtifgtjBOpaApak5ydqIMPGjnfieE2W13cYoWK33QXhoEv1iDcWWPPolSUa4VbZHwk33PJx0UwnQW7ElfhJsE++AddJdsCaIbdKug20qJXXy3bBLIIATpsE++G76w7tIF73Q1uSWkXJUSv9zDMzKK9PH1JPl5I3qFqQ99TbSKZHbJhKgY6ejgwzcNWYaATxdyeimiTPRPIHAHTeLwJ6JTrJxxbkzEH/RFCTOW4DetDxVz2QctTQMqq7RpJClA0m6GES6i0A1y9hmyjDJeFllcWioFIambWiOfQqdkbfSx72UzD4BxriLuC/DHMm4ETIskgCNOReGOJp0GdHfBVkalMz9EZejJfxG1MQ8iY7KnRgypPPkLbwkmUon4Si5Z7oJCgtS+TTgasCQJNepeVc/rJbyueU7v3VSF0+zXLfch6WxkU/lnjRfWfVND9+IADkiLBc29I23EIwy1FL6gqXryU5mO9nSXybbavOSZU6ygFpM+o6FjcWHjsHm9Xuwd08SOrvEvbCcT841UqVo16gNf5T8lnJm/g9oakuGRJZ3RGGX7nU4Rs+GU/INSibbUjLbJM6BbdJsMvAUyuhbYUcf2Ja+sEPyTPrGZOK4udga+SzKO8N5VpHgckw2xmpm1fcX8JulYwZgOpwEE9sv8WOoFMs37kTkhTPQSvB2nDOdvu7Mf2qtZOV6yunK86cjdeJtiJj3InpiyMR0JgXAcmjxK+WZSbIGsxrDzAI3DHVjwNxB8iNwZW4o6tBZ64KqqHvQHfV3rbtHdz4G6cMO6ibQx5X+WzJv5EUwR15CSS0DNy7CgMhl6QeOuBD6sMtQHzUbzbkrYOiOYvWWFaDbVev845FF/0tJA5ZWsU30F8or2uDpkYhN64PJxhK9lr7kBILX0n9sMWHmkVthbemSSsCGdXvh4RmNtg4JPqoj8xzijlgaRNlKgEqT9+qJHSSLgQFZWLYZpS2h2B7xChyi7oNz4jQ4Jt9Mlp1MAE8ncKeqfRW8SpZ92cprsalwSb0dtpF3wD/lXegHRVlpDdigUnG/fdkeMwDLGk6SzUPGIXQHJSPyxodRcf4sdI2fhnay72iA7aB1jiVwh9lYZHUb99vGzUAzJXXWuXcg6O5FaE3LVa2xFK8IOfUsHJ5MClOWU+sflLWrCCzxNQeq0Vm+CRVRD6It9gYYJSBF/3ZIN54AHkM7G2YCeUBH0AqwIy/XuobCCOTwC9AbfiVaydiNKU+gv8WZJymjTNazsnZxSznJll+8BS1J5RL730xq5hbvX5bhSUoogbN9OKzWRdLnzSDDDk+YkGi0MgEsgfvjKYyU1jZbdNi0MRC7d+nQ0qRJdclXbbKBKnGaQEv+SuMhf6XhbkVBUyB2Rr0K58j74RQzEy5Jk+AsoE0ieAlQ29Rbh8EqwP2h2ZGBbeOnwIks7BzxGBLKnHmmJt6XkMC/RzomAJYs7WVrbKAvOFjdjMTHlyHtbM3XbRt7M9rHzzgkgLsI4GYCVwJZLfyenlK652xux81GASX1/jlPoS0ji8UlA9/UNACClWc0SQHLiB69YmZSMMu8Ei3Fm1AfNhf6mBtgiCbrRo2nPzs8sorARcx4SuYLYYi9hHa+AvMgJfNgxMXo1F2L6vA70ZS7GuZ+HQ9aq/xaYlZrlcm8Mg1SIyD5I02W2P9mEpdpgP69iqwzNdR3wc8rhSAOg+1mAakAV5tAcRDAMjDEMg6bvrCs06X86Hhs3hiGXdsj0VQv8lUaaBmnLoMqybpS7grUiiaowMzoI4BDc+xhE/QEnHWz4Rx/Gxzjb4JDIgGaNGsYwDcRrKMDWMw2gQBPnAw7Sm+XyAWU0qE8+v9YEEuqco/ISoMZJZtcEHHZTDRMmI6ucZPQMnESWfXwABb2FQC3kqn1BG87Gbhw4lSE3XAf2v1DCM5edLNtlLGzKkkLKV0Gg91kfrbO0kj3NaO92ApVutth0FE2k2ERTfCqlTHIsLJihvTnUibLKKqBGJlkMAbdcWeihz5xc+TfUJ40H90N23hsmd8kEo53JpFssZ8kuRZhhn+f1vpYp2ElrfLKAmKjcRAx0Tlk1f1q7rCtVSzBLAD9MYAtwzAF3MPG71hvCMLu7WFkYpmeKGUgy92KDy6RDhmI060pL7OJyqsHDf258Ij7DI4R87CdoHUSECcRnEkzhgF8C4F6aAA7JN8Ge/GNydpWkbPhk/Qeeswyau7fo2E+ZgCW6twbl4HoKQ+j8NxJ9Gcn06aQXacdFsBijQRww7kz0T1ulpLUhedPxf5rpqJimweB2cfGwagi22ZpJMiE6mFcg2RfEwtXoqOUzd0lDqiLvIfMe63qtx2kZB7SjVOrYgxGXkUmluGP9HkJYBmUIb6uMWEi2hMvR0n4dFSnvwNjbxDvooaFJ0Ex3pM0w5TPMEuXityhmNytiDnZl0KW7f9oGgaw7MjoO7ME9Ibzo6CwDi4uwWTV/cP+sAB42P/93j8WAIvMtnwmkeo42Kw/ADfXcHS2aT6xKu8heQyMKC4ZIimNtwyLlUmielR1pcItbhl94HnYljwTW9MEsJNUEEuCV6MBV7PJBPAtBO8tsE4jiFNnwCbsfqSWbuM5ZODP9zf4m6VjF8Tq0iPplY+QOf42gnAS2ieQfcnC7WNno2PsrFEBLCY+rwBY/N+eMbPQOHYaoi6+BQUrPucxu+nnDKJbACXj4wwSdZbF0vuVzy0DJIB66BsdUKGbi57ov8EYIuCdCHPcGNpYSuQLYNZdpmYNDVI+D8YII19GuxR9ERehOmIaGvI3wdxbQVzKoA+pLDK1X+aqdrJSGjAokbPv2VYqqOaNjajB/6NJ8kPyRQv8mEwyiWB4DDpTbX0H3Nx0BLH0GQtYJWg1DOJhwH4P6GHf2G5TLBw2x8CGTOzvFQ/98EQIiQqb2JCr9cREfZn6VPnLY2skuJhR7wsnSmDH2OlwSr0R9gSlbbKw8GwC1RK8+imAHZNvVX3EW9Jo9Jdto+diZ8iraO9OV+f9rdNRBbDme2o+qIE2KP6gLLHB1OTujf1XT0PNeTNgPGsa+s+epnzfpomzFEhHA287Gbd93FyytPQDTyMDT0f6mJuR/OwbGKypUlDpk5Zd5AxfyEaGycnsXoNMThioQ3/tNjTH3YmeWEpjyuWh8Msply8j+54HU9w4GOMmwEhf1xgngasLYAq/SnUjdZGZhbG7y3awQjSpPl0LLsXPku6KYY97uCGWD38H7g+T5IeUkpYfqnuPKknZsBPZ1WVASFAKrGUNaqs4glMWApAAl0U2jwCymt0k3U7aQn2b1ski9MnQ60WiyzHlHFRgMgSUlUEtr6POI3PN2xBTZAf78NvhmHgbHJKm0xeeQ5tJoB4KwJTQSdpnwsL2IrcTZsAq5A6E5K/mMZswIMsvsaFQ67ep80sA7diV/9EFsNwDTbYCYJmIzbzDYGUrYh58BnFkzupzp6Pv7FkwnDUsjymNDwfg1nG3o2U8t5TaReNvRdyt96M3KkGdTzxP6ZOT2Q0yTbGfp2P7TkD3koEb0N8SiNqYp9EddR1Z94Jhf/cSxa5DMsVPQEzGNemk7/cSGKMvhT78ErTTB66NuZPg383rb+extdU4fk9HLwmwTMOP/RS1FHogFZu/3acGcThbZxC8EtyyBLiEmUf4yLIdfm8j5XRQUKaKUUpDqjUQBJS05iOAJPWkYyAX/slvwS7ydjglztZALP7wj0A70tR3ZJtyM5n7Fu5P5Xu3wybyQRQ27mfz1MXrZ2OhxgpLwy5jAP5DASx+odyHNLwyXlk8ElIXaja6IeqCSSi4YArqBbDnTFe+rID00ODVPmuaOIPb6aiZOA3hl01HneMuIteoJuTL+VSfH2WSzA/u4WsVj5TlZmX1jOTX0RQ9CX26q+nXXkXg0r+l72tW/bxkY1lRQwFaJPNfMRB1ORrJ1HWJj8DQ4MeDtfBGpEmQIImlD/L3dDSSNsBCxrNrwS3xdpLiymCzcR9sKZHtZY0tBd4fg3jYPx5maLstMaqLKTa2hIzL48gADqoy1R/8vUsj70uIsxO13QnYqXsF9jGzFCjtU7U+4dHAKyYM7KB84ZvhmHIrnOkHOxLAtlF3IyDpQ3SZymFkpTerWVQy0EMmxhy7dFQBLG2e8kiYZ2b6hTIuxlhQhuTpz6HinGmqO6iRsrlhHPfp17YToAJkAar09f7YWibMoE3l5zOQTr+56K01QFunJl6lxZXWYhjAhDB6ZYSMnNVQirbU5aiPuAn6mHNhVqOn/k7A0teNHUO5PFZj5AgCOEKGQ0og63J0Rv4NVSkPw9gRwMrQS3kEsrpIdOk20Cra7+loJYkga/EEDcTSGgOZ6WWw3RKkFpB3tJEA1kgmHmZhkdQEtIN1Ki0Zsna1tVUY8rJr1THk2FqDK7VRo2azkcAaEHFrRkaNDxyj7oNd0k2wSb6BQD0cgGnDwSyJSDsKoCm7nSi/nXmMjGov1nsJnErtb+PxpWtLu5djkY46gMXkz5Bomr4+FHxhhdSx09E1RmYYaaAVIEvXkIBUAXiYbX9s0m3URsYuGjcVydOehjmpQDUMagwMwTUkwSMJivCEhkGJQraz0S1EV4Et2sJnoz/2UgzGnQlZaA6RV6sRVwNx5xDA4whqAjic4I2cCGPMRWiNvBYN8Y8RvOE8Zgdk+K1EtvspkdTKDMeyWf2fSMKMUlsEvBLYkgCXvAdkZ9XAxjpQPW1RRm79AMQWn9gSnVagllUwY7HNKUwtYytJBu58D2BpHEzcJynLKfrRiJC8VbCJmg17AehhItEaeMUmaVv5vvjFidyPnQbPhHfQYSrjWYR9O3kfsiiedh/HIh1VAEt2SYBRBRnpAxtT8hA3eT6qx86AfuwsNQijW0BMwEpUWYCsRleNkM0jTcZA10ycRek8Fy0uAWwQeEyWhTC7LHYnUkktQMbXam7xQAl6iregJewB+rMErI4+r24sATyB2wvp714AQ9xEZeYosnLEJTDHXKJGZFUlPov+tn28eLKCgUckYAdYCUwEsBo2p4Ihv6ejlyQ/DwJYzCSRY5appIzMCmyx8oedTZQC6EEQC2AtQS2LaUC2+jYUPm5J0HfJcYUFpUZqLe+QaHQqNlFtEoCs703CDt2rsNfdRaBOo43OwhpwxQS4lte38TNKavrDTtEPIrnckWdp4kkkeCbulnLk1Hl/7XTUACyXq7xE5tlwLwEKV1kjZfxUtJ+rRZqFbUeC2NK/K5+NBK7ldcf4WcimfM5a/CnViZ5tnHYOWSdJ5hIbmVEKzHIyCTQ1RaAp/Cn0hVyjosxqxlCkzByagKHYsRiIlUkJF8Ao83zp/w5FXIHuiGtRHfMwelr3s1GQfmMeShU2j2qU4IRIPVm943cf+OgmC4A1U5MhhplYuUF8Ny6+EFab9tPPjYPDDwBM0KpuJRn0YRl2mQwnq3SCOBhRYVk8Dg+gziEFKoxM4CrJLgM/2FiwYU6pcoN96COwS5RIswD4p9FoC2B/COCblf+8Je422Oqmwyv+ZehN+eo8sn6XnMPScPza6agCeEAqu3LmKT+zSxFz6xOoGzsbzefPUsMgLQMzOoYDWCKhNWDPQtME+Y7sz0Dj+TNQdd4UVNLvjbrufvRFJjM71EQusq4UhqyrJaNt+tDPMuo3kjG7S9GR8An0oZNgVtJYRlqdr4ZHmgjYgZgLCeCLuZUJCvSLI8aoh4zVxMxHX+sBXnE35bn4TtxVKJbS4L66HeF41Uwc5SRsIJVXzjtIecetROaksnErkwGEj4RH5OzSVaJdkKiO4W4T9Y54YUbmDfOHb8h3te9L0r6h3pF7shxC3lbGP1ptP8bp+wv4iWmPKjWzQaVwisqB9aY9cLAiWDdqS9Vq/cICXll0Tze8L6xMKb1JVtLch4K8Oh6Dt8pMUlM65YXKFa3BGGR5yzKygfErsTliGmyT59AfvgPWydNhkyoMK3J5xk8ArZmAfdgSb4VdxJ1Iq97Fo/fBPMASU/Jd7uXXT0dVQsvQQnUDvSYUrLRBwrjZ6BgzBy1jp6F13OGGSw4DmHK6+6xpZN4ZqLxgOhLOvxWlX9tKZyE6yY59KszIrFEVWyQ0WVc6701N6C5yRmvQPTBF/pWgpX+rAHyuGnEl0lkbrHEBZLVIWWjOqLscTdEz0NvgwCuXwqbsOeYymQ2DRGOHASzBD20yhNykvCcVj769qZP32MbGsRWGngb0dtViwNCu1IE8uGtIHq8qPpjasuLznwxq0PpALUmYQVwNAb7An7+V80sDoiq1VPB/j6Tdt4CYV0nJG7w/BVvW7YeLTQoBPJKBZcildCsNR6b5nqNtDOyswrDNOQJtLQYeg3kqZfuDe5T7ltFzzahqDoVzzBNk4bthkzIb1mlTYJ06CXaqu0gAfLg+YoJchlnGzoJX0vtoHyhVbsCQDN89RunoBrEkEsfKYUguRPytT6Nq/F3oPGcO9GdPRyfl8GgA1kw+o8zmvuGc2TD+ZQYKxk1GxN1PwFRdo8Y411Miy+NWpE5KYypZJGtjycJjxrYANMU+hZ7wv8Ek83jjCNIYymZ5LpH4ulFXEMyXsjnXpHRf3JVoDL8TPSVWvN48GIaayFz9WuDtmCYBlcamAid5GJjmA9JkyaHOOtTn61Ac74HiuB2ozPRFTX4oqmjtNSkwtxPMDbVoKM5AU1kSuhty0N9ZhUGjPGzEUmmF5bWqq86h/knzN/KffHJsGOPnJFny1cyGy+IP9/UMwt8rAVvW74PMHda6kyx+sGUbDztrmWMsCwXEY8uGUIQeyFZiSnvO1EEdI0lbjKCb+dKIsMKNsI68B3apNxG8NxDI02GXNFPJZY1pRwOwAJy+MwHsKNvwR5FW7snj8ZhqZN6xSUcVwLIkmwyHqvrWBemUzm3j76Qsno1e7sukhNHAK6BtJbhFRsvr7rNmoO8vs5B4/nTUePir43aykncStfKMXikD6T2SIQC91IuD/bloSnsTHRE30K+V1SHPI9OeT7k8huxL/zeS/nD4VRiSPmAyskjpuqhb0JS5ihdcpUbS9LE1NskyKccw47VE2PC+LOASGSxe/oChEfUlCahN24vGlN0o3P8lsvw+Qlv2Vugr9qE4wRllidsxUJMKc20O6jL2I2X/FuSE26MqYx9aK9PR314OU38LT8H7Er+SFVaGmYrzIRM7JY5gcQx+fNfHshtktKQ9T1gALD6r1qi2tvTAdes+bNl4gCDV5LLWV3xwkIcsEiBAloe5OWyWiQ/7UVJYp36vuquGjyesLiJHGw02gNqeTGyNfp6AvBH2aderIZZ2STKp/9BTDQXAdkkEegpBnkLJHXMHfBM+hN5cKaWqznks0lH1gWWEsKm8GknzXkLZmBmUzbPRMHEWfV4Z73xoAMtIK8XC9IFb+b3Ss2cg9/G3qXBYAZmEcVVgbLgRlfP0sjAGze3oLHFFUxilc9TlimFluRtz9CWqu2hQJ5HmawjiK/j5hTDG/BXtUZNQmbgY5p4k5S/20WSlI1mrWs0uOoZJeyatFDeZUR7YPUjmNNejOMMf2WF2KAnfjIKg1SgNWYGmxLUYKN8KQ4UbGjLtUJtsy9f7MVgVAmO5HzrytqMzbxcM1WHorU1Ac0kkSjMPoL40AW112Wipy0NTfSFamsqg72pEX3cbBvrIFsafyr3fGsCachDT1Ij0OEgqL6+FnU0ALUJNgHC0GQ5sKQCLXywAToRaKG9LGmw2hsF9Zxh6uoWBxXUQAIvLcvD+ZLefrBlfZge7yOlwFDAKMP8pA0/5fjKEzCm2S5gGp8jHUNC0n1cursyxSUeVgdlsom3HPsRcOAv1slTOeDECmDL6cBMWhIGlS0lW3KieMB1Rl89Fp2+4ahTMMoBCKFfqmZG+L1tNtX7yUAfMXeGojXoRPWE306/VhkaqmUbRF5CBx2NQQB1Bn5i+ryH+IrTH3Ia66IUwtIWzOFvUg9T6pCVmC6EeLar46BgmuUEFYvFD+7nfhHLK5JR9a9GeaY+ysJXID12B1lwrGKu3o7fMGS1ZG6EvdIChbCf6S3dBX+xIIWGP5uzv+HonhupDYGqKImXFoK1kL+qyfQjoCAw0xaG/KZHSOxYdtYnoa85GZ00mqnPj0FGVCzPB/O+TVMnTNCCrpyiofSApuQAbN3rB1joc8qQHLTItLCzSWkxmLJGZycAOW6JhtW4vYiML1W+l21FFutWx5BxiPAPzv7k/E7tjX4Y9/VkNoOL7SvfSoX1gm5TJtGmwGV4Uz153J4Iyv0TPkGVAya+ffhGAtds+mL5/3dKJnKc/QP6ZU9Ch1rKail4ZwHH24QEs7CvdSU0TyLzjJiHnpfdZAbsIKlZrJf1YmCoqa6bYFfiyhTPVkHU+Rmv4DBhCL6V8nkDQXgBT7HnapPzYiQTwVfR/L4cp5hzoEy5ETdTt0Je58EL16Bvsok8t0pkNBBseAbAswPLjezu66adHlweZS2UdMLSiujACsf5fINnrHVSGfYgE94Vk23Xob/Qg4LzRVeGMmsQvUBm7Cu251qhOWoPqlI9QlfIOimPegb7IGf0VfjDW7cVgI9m5fh9M1XRDGgOVGWv80VbqjvrcnQR1EAYao1Gf44/yZA80VWSis7MTA8cwAPPPk+SXOBfCxHJdJvQbTNizNxZWm+TRLHE/kNBqu8WyQF4inGTig4zoItjramVJX2kv+1nc4oBp+c531MIDBjboKWwkbcPnEZwyB3iyktGHArAdmdmGbC3+sjXNIY3v6WbAJXwRavRJcqofpV+nZh0xgEXOSpBc3FHFiANmdMtC5Exd4ZGIuP5uNBK0ffRlu8ZOR+e4aeg+Z5qKNo8GXnm/kyZR6EpK6ISr70ZLQLAIJ8pb9ZATqEn5/UYYWdm71bSxRphZQXsIXnPE1RgSplVzfC/Q+n/Vulbnwhh9OQzRsjTsWLRRRtdnLqfslucSSnaKz6kVoOSt9vpXSHJssqz4W+oRpuKLSRRYTqtOSE/U3I2GsnjU5fqgJtUaZVErkLPnNeh2Pov2AkrlFn90Vu1GdcZ6NLKFr4p9H2URywj0R5Hi9whyQp9HY84amBo90VHqiu4KV/RX7kBz5ibUJaxFd9YGtCV/jfb0DZTZDmjIsIW+3BOmhmACPRJ9FcHorYolqDPQUET5XZPLa9LmOKueBTacwlpapHw4l6T8f506OUqScx48YUtTF5wd9sJmcwhBGg87qwSysSWgNdJk1lIifeFoBO7JVPmtzSIjgOUFy0Uk+pCap9yPTmMBPOOXwC5mmlpq1poyWqLRowFYM5HY4gPfQuk9CQ4Jc7El/BFEU47LA27VtMnhS1f5x/w82ll2xAAWMhSFLyOi0D+I/gGZf8sLNZqQt/obRF40CW1k276zpI+XfvCEqegaR0Y+RDdS+9gZaBtDqU3Q546ZitTHl2KosQm9rOj9ZMZeZrTZxEw39KuHbMtTDAcH8tGW8jFMIX+nf3ulYlnIeGcZuKEALIM4zleDNQyRl0EfdQ3qdfdhoD2QGSgV89glaRikf1Y9B4qlKc+GMnNfNReUbj2d9SjKCEd9fhDd32C0ZdmiNPxDlIe/i9q4TyiXbQliR9RnSZDqA1QlfIxK3TKkErw61zvpIz+N+pS3ydSrCF57tBXbo6+KUjtvI3JDlqMg+G0U7V+GJDYGuQGvoT5xNaoTvkBXqSMGGiivq7zQUbgL5tpQGGqjyNDhKMkMgb69ihdvUnECqXrS2GlXPaIKHu3a+DOSZZhiZmq5moIoi8HbE7zasjujmwzHtNsSivKyVjmCYuHvAaxAJvEHKZ02JFXYwyHqbvq3k8mswrSjAVczNdFBupKSNQA7Jc+FbcxDcI1fhl5TKc8lyy3JOeSKJRfFjm6mHTmAedPShgkDDxoG0T2gjYYarKpH3D0LkDdRloedrZaAbeb+PwOwLFAnAO78v1lIvXAu6nf7MyNlQTITBvrJwwPCVpS6Zj16mefiqfaz4jWF34PBSGHfK2iXQp4UKCtJDunOV2ZWE/PPgyniStRH3EUGc+SPa1W/6bFMUuEl6DbswlM9kNdU90g/BvvqUZcXgdJkb/q5PqhNsEXh/hXI9VuKmoj30J3xBVqSvyCLfklgr0dFzEcE4AdoTFiOwsAFyPKbj+KQZwnS51AevQxNaWvQkb+BUtkeHQXrkOr/MlK9FyHVfQFCbe5B3PZHUBH1FirjP0Bt+ip0lm5Bbca3KI9fg7aCbWgt8UJp2i40V0RD31bCi+8li0i1k3zXTNV5buXOht9Rr45V0hYD4DUxCwP3pMJqfaDWtUQprXziUQDsYJOEzev3I8AvTp5hxyTgFZObISuqCLW4anq0DCRjR8xC2MXPoF97uJlKMqlhFgE8YxjEt8ExeTp/dxcco55BQX0gS71DqRctw6Th0ZrCo5l+AYA1JpERUcLG3bJoGW++evceJFw8B/Vk0q4xs1V0uYkAbhs/lRL58ABunzgX1f83A1l3vwJTcwvaKWtkov5gP3ObBTVEABspSWTG0RBB2Jy6HN3hV8Msq0Yqk0d+XqgktJissjEQO4EAp+8b9jfKzvfYEhazvNjU0Ic6lkkGVVA7wKBkqCX1YKCvApXZAahN3oHeIj8MEDwNMeuQ6/MWCgngyuA3URO5DDm+LxF4TyKbYMzb9zIqo95AbcwSFAUvRFXUy6iLf43vLUZ9/NtoSvwQ1fHvozH9M7LyJ8gPehUFgYuRuINSe/fjSNn1BPICXiKDv4uiyOX0nT9nw7EOjQRxU/ZGMvg2lKXaorsuFKbOXJh663gD0ldqYIMtXVHaPShTQLL0NR+7JGDTwAA0NHTBxTEI1pvCCFSLLzw6iO2t5ImKgSjMt3QrHQSxBMn4Bv9LY9UKXeEWWIfdDgeZxH9YAMuCAAJi7hPAdomTCOLZsIm8B/vTv6J6LOeVMo9UhglgJICmXfvRSkfuA7PghFGUkuE1qchtRwcyX1uJ/LOm0t+9HZ1j5YkKElUmG4+bio7xUw658qQAuH78bMSNn47aTbtU+9QiVcaSwfR7ZSSNgd6wPEW9t9EPDeF3YzDqQjKv9oxeiTIr5pWhk2ThQQK4X3cOeimpa8Jmob/Vi1fZKfBn2UsFkBw9NkkKTApRprcZu5tQX5yM5qIINOT703ddh+yAFcjwfg/tKRtRH/U5YhyfxIH1dyFo4x1I3PUoknc8jjDru5Dh8RQK972A3H3P0wcmsA8sRJnuNTLzR6iOXYqG+LcIzmcRu+NhlEe9icakj1ARvhSlB15FlvezKA9+Dak7nkaR/xuoj/mEIP6EjQeldN5m6POs0JLxNVl7I/RlzjA37UVvXQg6a2JQXxKNjuY83ofMtKHzxPIfkhUvFGvRnZEg4DFNUkOk0dCAEB+XD6tNgWpxvFGBO2wOW+Jguykcvp6J4rnwfqR+kXUHxM8X94DHY7WQxqquJwnOYc/CLo4y+ZAzlQTAMzVTAD44Zto+bi62Rb+M2r5YHlXP07BxoJRWMv0o59cRA3iA/2TAhrDv8D2jNyMXsTc/ghpK546xtxOUGoAliKU/ZyrBO0X5w6MBWEZolYydhrAZj8NQVKXGNvcwb41sGdUUM1YU2ZdlcoAcNOe8g/bwG+j/yrOKLqC/KzOOxO+V19wXQEedj96I8wmISWgu/pwXWchM7Ff+iDZv8xgmaYjMvTB1VaEibQ/S9q1HVYw1gbgajXEbyLIrURHyIRp1nyHDfRFCt9wDny8nIdrpAaT5PIfEnY8h3vl+MvMzqAx/HSWRb1DyvoP6zE/Rlr+avu8KpO15HuURryPV7WFEOBLsvs/R730FBXtfQrrH08h0p8z2fQFRW+5FvudLyPR8AQluC1AU9g6KaZWRH6Ba9z5KwpahLvFz1KV8h/yotShNtEEer7U61xcddUkw9dAvlgCQqCO1nK4lmnuskygBrW+3s7MPrtvkyYbCwqODV8yZMtqBvrDNxhCUFTerowyaB2AyCnQFzsLCrNesHwOkkKDMr2AbeScBKUGs0Vn44PRC2RcA02SfzGwd8TBSauURpZ3MLqJEGg3JN6Ugjh6BHDGACSdCiVfDclMXxlS9zQsJ589Gs1r+Zi5tDgEri9BNR488sGzCFL5HX3cYtJaItGXWUTa/k/f5elYK6Sagz8t7HCBoZXiFNBeyVI6CcEcAqqNvR3/0VTCHyiwjAa+MvppIBhY7T2PkiAvRE3I15eQzMBqimXGdrHdsbQ3aWl2/dvrhGejRdzWguTAKFXFOKAtbgyzPZUje+gqy3N5AttdilO1/ExXBbyF199OI3/4QMjyfQO6eF5FB2Zyw83ECmxLa+2kkuT2G0silaMxaCX3lRvRUbUZT3lpUUjq3ZaxAyYEXELP1Pkru+UhzI+BDlxH4C5Ht+RwSnOdj/zczkMnjhVrfiSCbO5EZ8DxKQsnQfguQ6/88wf4U0ryeQ6rvy0gLWIK6tPVoyrGFvsKH178HVZmBqClMxIBegkEmAlga1dEALDnwa+azQE4G2EoDAmSkV5OFDxCoWj+wWiBvhJwW31iev2S/ORk2GyKxf08yfWFRkVQSrFvimYqjozVOrH/cFlKFOEU8BnsZJqkA/NNotGWS/8E5wwJofi9pJmx192Jf1peU0ZTsPMe/DYDFD5KglVyGrEOF7l7kvP4ZCs8WX1emDWpTBxW7jhWwCvPKI0Knq6CWvCdrYslc39rzpqHi/KmIu/IOtO+PIFihGFiefiITFwaIZLNMGZR+O3M52vJWoj30BjLshcPsq0Wb1QJ1sRNhjD1XPeNoKOIa9IZSARStY97VQZ4MKFEPCShIkR/1qqXkvsxw0QI+RqkE4i/yurubCymXA1Gdup3+qhXS3QnaXa+hwP1NRG16ApGbHsLer+cgcfujSCNQCwNfIJu+gY60laglM8Zv43cc7kes84MI3DCDLPsYKgjipqxP0VG8FjXpn6A5eyW6clYjf++LCLe5G9E285Dq+hiKA15AMRuCwj0vIMn1YYTb3oVEbuO3PogY5/sQ7TgPBQELed7HkOB0H1JcHkLitoeQ7vUMZfmHaqy4vswBxnp/9FXvQ2u+J7JCbZEdtQvtjTI4QmqBtK4CYstWTMYZSy0ZDdz/apLSk1w28IwSPSaUe0zwdIsgWMNUwMpucxp9XtowgNVgDytt1JbDZoLZJhJVFTLxn8w71EOTspNphno2SiKpTeg25MJftxRO8bPVKCu7hBkEKLcp8kiWqWq4pQbkn7KzRK7tkuZga/QLaOiRR8uy/vE65bhCSto9HJ10xAAW31SmuSkAy+vcEsTNfAqV59DfPcRwSVmIXRala5ZlZPlaloeVsc8N585A3vhbkfnI60Bdo2pTZX0hWTyhXwAsGUvQyTNZjT06VEU/g77IvwFRAlwNvOq5vbIYO/1eAbEsD2uK+AfaIh6HqWMvr7edx2GGsbUV/0OE11FPcny5TjmN7ErV6mlGWW4MKrMCKUVdUBlng0y/D+H/1b2Id3gWyY7PI9F+AQLX3om9a2cj1ulBxBJYSbsfQ5jDPSgJXkLf9SXoXB5Dtt8LqIl6GxleTyN596OUv/OR5Pc0SugLN2R+jO7CL9BCIOfuW0RwPkQA34O0HY8i3uV++tCPINf3WWR5PYkoHlfneC8ire9GLBuFSDJxjvtTyCNgY/mbZMeHkbHrCSRRthcELUFV/GeoSfka3eU7yMLuMFZ7o7vIg/LdGxVZoeiXx6eqWiAUM3JrAbC8/jWSHFeAMMCs186RnVGOLZv3kG3j4GSdTZ83/YcAHjYZpWW9IQJR4QXqd7Jym9RmbSuraUivh9xDA1IKN8IuchYc6ec6Js8keGXElQBYph9OJ1gP0Ucs3yFz24XNR06tD4/Vo+qI1AvpYTma6YgALO2GLFQny9qoe2Rq9gpC3CVz0XD+7Wos80/Bq1nr+GnKBMTiD6vldQjijAlTUfmtdPEYIU9XUMNeCWBZpE6FFlS/SwO6qp1QG3U7+lR/r4x5JgNLwEoCWFHDfcG6CTDHnofOiFtY0b5hnuXRn+5REpxNKwtGHnU2fOFHM0nG8LCCY8XGZIaepnxUU3LWZ3ijOtEZ9Un2KD6wkgz5JCKt5iPe9nHEWD+GgC/vQND6exBG/zRky13wXjsZgZvmICfgJWQELEbMzicpdV9Ee8bnKjgV5UqJve855Ee8giLdG2Tij9GWswKl0W8g2esxFO17Aak7yea7HkWoze1k77sprV9Cmuej2L9hKtJ3zEei44MI23A7fD67GcFfzUAcAR296S5kuj6FbPdnkEXfuzb2YzSlreXx16OjxB6thVvQVWirhnAOkI17amLQWp0GfZdEdYfBxEyQfk5VVSXiqjLk10o8FxsJYTXJ8r5eE9x2R8HaKgIO1mm0jB8BWFsET55FbLdJhx1bw9GlHpYm9cECYLIxASwsDLSjum0fnKPuh2OcTGwgq6ZM0sY+CxMfCrw0NUpLHscSeS/Cc9bxuOJzC3gtf49eOmIAy8wgk5E3qK5mECUfb0DemGlonEDpPPEwwyXHy6isqWg8dzKazqdvfPZMNJ05C8l/ux89iRksfsoWqQhafiqpLgAe6KdU6stCTeIraNVdD2OMPIhMHrgtMvpC1d87GPVXNWnBHDUeer7XFD8fpt4YXm8Lengc5UMLPapKdXRbQJWGASw2ZOpHX2slOisS0Jzlh8bUHejI3oWu7O1oTtyMkn0fIXnbQgR+dQc8P52KXSumwmfNbHismoqAb+YQxPcgllK2IvRNtKavRiH92GT6sY2pn6I5cyXKYt5GTfL7aMpeQem8Aq05n6Iu+V1UxixBftAiZPo+BZ3zPIJ3LlLI1Kke85Eb8AzSfaQb6UH63g8gdesj8P98MjzevxFhlO8pdvcjYv1cZO9+BqWBr6Ak6FV0Zn2B3qJN0BfboI1M1Jr/Lbrzv0Nn9npuHTFQFwRDUzxaa5LR213Jm+/h7csYdW2oh7YmM3d+tSSNhETDRaVpJ8rMrMDmTfuUjFag/QGA5b1k7WHi8p7VAbJ2mfqdVDj1vCM2vGpJWrWAoZ7uXDH8U9+CbcRc2MXfRvDKIu8agEcD7kEjeGWEVswcuMUwL405vFpxB0VG/4YAliS+qUl0Im93qKYeaXe/jJozp6kglUSeRwWvGD+XgFbzxEmov2Aq+s6ZhXKCOOOp5WzsuiXr1CJy0jBIyF3ks1kAN9gJQ6MvGqLvRl/sZTDFyCNRKJ/VPN+LVX+vUXclhsKvhjFiAurDr0VLwVe8vhY2CdL9pDoIhpNqdbTdo5ikoqpyMTNv+jpQlhGFsiR/NKR6wlC0B/p8DzSlOKMt3RklIauR7fMm9n13Fw5suAc7CeKtH94G+3euw+5PJyPK5gGkuD6OsqDX0ZjwKVpSP0dVzPvozF0LfeG39Eu/Q3/FRrQXfo2WnFVs2N5HYcgrqIxaivrE5cj0fwbhdrfjgPUMpHg8jNy9T6M4ZCEKg59H0f7nKNXvURJ6P4G7b/UshH97B5Jt7oNuyx3Icn8CTTFv0f/+EPrcVWjP+QKtWWtRl/ElGrO+hLF4PWp1HyB3zzK0Ztsyn13RVhyA5lJZCLCB+UB9ZgnSaFXkV0py4OEWU5WndqLePhN27YqG7RZ57vDwAngKuMP+sIyTVjOVUugnh8LPOxoGCbqoYwhopXGXkJbsi7PVhcQSR9iHPASnpBmwIQPbqKc5iP97qP5hzSSg5Ujf2SX8ERS3BPKIzBs2aioecxQz5ogBLBW1Vx6RwczrjUlG0tXz0EIgyqobLeNGf0yoCmoRwIazp6B9wm2oOe8W6MfMQNa4WSjcsF3djwS0DUSCma2pzDgyELwSwAIq0ZK3Gu2UxbKihll3LszCvjK/lyDuix+D3rhLMBB2JQxR56M69i70tcfz6kQsS+usMa5k2dHLth8mAbAiAUqv3vZGNJakoacyCcaqWJgqwshYXmjLdkd5rD0BZ4um1M3I8qfkdVuIcPsnsP2Tadj6/iS4fjgJAfSHc8iESdsfQ6r7c2TRZ1Ee/jYZ/Eu0ZqxBV9636C+3QlfJJkrnrwnuD9GQ8DHqEz5AVexypNM3DrWfjRTPR5Di9TBy9j2FdP9HCfIFqNK9gkyfJ5Dp+SxCN92LAAL4wNo5CFh5G2X9HJQS4PX8TnMi/V8yR27wIhREvIaKuE+RsfdNtKd8gfrI5cjyfB4VkQR5sS0bKSsqgV1oKAzCoFF84mEAH8TVUU5yYA1oGoB/eBJdTCE2fCePapEodMIhAExGptR2tA1AU4MsfiBJjqMdW4vwaIAub4nBtvCX6AffDuuUqQTxbAJYnuagLbszGnjFHFOnwUGeABFxJ5LLnHlkeUY1FYpaXODoZcyRAVjOy/P3KnlkQpOLLxImzkDT2doyOKOBV0wALNFo05lT0DnhVtSefytaz5yKjL8+gM6ETHVgebaR9NPKmGEJZqm+ZtkzpdKHfBE9UddiKHqiGqQhI69kMXaZxNCfcA5BfB4GIi9HF9+ry3gdJlMrZGkuJZflyYFEmFz60cu2H6bvAcxGp7OxgoyUhoH6bJhqU+mLHyB7unPrj/YCP7LmbrTlOqFctxIZ/q+jYP87CNoyH3u+uRf+a+9E1JaHkOe+EHvpm/qtnYEDG+9CZehb6M5Yi7a0L9CeuRbdlLS95fbozNuIiqiPURC0DDVxH6I9ezWB9QYinW5Hhs9jyAp4AmWRL6I4fCFKuc3Z/zRid9yHCMf76Ys/iJ0f3AJvsv6u5ddiz5c3E9g8d8CjbDAWICfwCUTunIfMAwvRU2zH469DUywZP+RNJG57GPl7X0YbWbk29nNk+H6AaM9VqM6PZCZIBWX9UC6L5M7RTgJcC1v+sJUQn7u+oQeOdpGQh4lbZidpy9FqYHa0SlMAdpK1pDf6Iylem2qoJTmWdPWInBZ3ywz9QA38qITsSQwyddA6eTblscwVPhyAp8I2cSockm6FY/QsBKauZE1ugtFsmQl19NIRA1gWraOrTy1tRNGSb5A+dhaaxs9CNwHaqbqMRgexrMjRT1+5bQIl9PlTKZ+nInfe60BzM7OqiwA2q4d/y1KuEtCX8MIQ2tHX5IfauDvRHUuQ6ibAFDce5lj6wJHi9xLUMhpLNwYD9I2bdDPQVU1GV5XIkn6VWvTDxFMMkX37OmrRXpGCXpq+MBZ9JVEEmTd9WXt0F7ihq9CXasIdrTLuOH8Lugo2EFRLEeo4n7L3Uez99m5E2z6BqM2PwW/1DPiumYxE5/moD3kbrTH0eWNXoCV5NXryN1FGO6AtfzOltBWqU1ahKeNztGauQMG+RYjbeh8Sd96P4gMLCMYXUB75EsoiFkPnchd8196EUOu7EOP8OII23oMEh4eg2zQHe1bfhKD101BOP7oq8hVk7X0eJWTblqx1LKP96Cn3oZzfhPyA17D3u5nI8l5AFbGQ7L+S7P81G5INSPXfhO6afGaIDIVlE3yU/T0tSXla7IdJW8AO2LcnDls2BimgqtUsCV7pB3YUH1ht4+kHx8JmYyh8PFJhlGWEea3qQXWKIaWB0K5dant0jjPswu+CQ+oNw91IM+kLH56BtfHR9IMTJmFnwkI0GvJZt6kJVd/50UtHLKGlA1z81aGGNsTf/Qpyx89B08TZwwAeHbxi0v/bK5MWxk1B/YQpyB8/HWVvfo2hfpnhK+sIsUAIYhP9KHk4hZrtNNSMluxv1IiqfgLYFE0QE7zKD5Yn58tMpEgZzDEWvWTlhvhHMdgby99JARy7JAxs6u9DZUE8WkujKSmDUBZFwObtQX2SE/L2r0ZL+jaysB9Z2AM9ZR7oLnaiH7mOTLcMkVufhv+6eXBbORNun86C98rbEWElfbJkwz2voj74TTSEv4uGqI/QlvwFegs3oTXvG1Sm0kct2YLuKjsY6xzQlP0FCoKXIsf/Zfq7i1EY+DwyvCmfAxeoQR6xzncjZOMMpO2SgSEvEOiU6bufRGngIvrdD/Oz2SgJfAlNCe+hIekzdOZQque5QF/mj+6yABjLPVEc9BHCHR5F/r6lZPcPeZ+fojNzC9pSbZHm8wXSD7jApG9kOQqTDWfQMUqWqHdBfhXsrA7AcXMKHKwkGi2g1eYIy3pZMoPJwTqSjBwOJ9swNNR1qN9pK39YpLkl9aOgPhgOYQ/AMeVGAlceS/ozAKw+oyXdBqeYh1HSFqPiOmrc9VEklSMGsExikLapLzkXUTfPR8mE2QrAXf8EwDL6SgDcO2YqGXsaUi6chZbte5RUlsH+onZhklfy6BTpR5TXlWhKfhWdUdfDHHWRWtdK9fNKJDpaRmJdAESNx6DuPLSEX4+W3I94cfKMnF+j5T986u9qRVW+Dh1lEahK9EB13E505LijKGIdSiM2oSN7N1nYG/oSb3QW7CSYt/E9K9TFr0HuvuXw/fZeAngOtn8wFdvfm4LwLY+g9MDrqA5ehvK9r6A+fDlayXYd6V/xODxeqRXaRUZX70BH9S7oaynTq3jOIgc0pn6DGsq+/P0vI93rcQL3Lujs5xKg0xD43RSkuz+B2ui3KbEXIcnrSeQFv4jGhLfREL0EaV6PkU2XwliyGV05Nugt4PGLfGBuioS5dh9qEzahLnEDapM3oSZlC5qzHKgwbAj6TSiP+ApJ/mtQlxvBxpgV9ZgDWCrREDrbDdixNRr2m5IJ4CwCVfp/LQBOICvruI1SAzq2bAhEQlyBulaZqaQ1AgcvXAaLNPdnY3f8y/RppRvp5zGwZtoYabuoO9Ua1P2DJCoF4KOXjhzAvLchyuhmjyDEXjoXNRO05XDUqKtDDuSQfmB5tMp0GOgv1xLEsTc/CGNGkep9U7ekGj7tWa79aoibCX3tMZTFd8IQeRWGwmV9K232kTlGBm8II48jiM+BSXcZailx9HW7mONtWkT4WCYWen9HPRqLolGZ7IasA1ZozfCAocwHDal23N9JNtuNlkyCNteVvqozOoTZCrjN2IC8vcsRu20RUt1ehf9X8+DzxZ0It34Eeb4vomL/a6gNWYI2+rjN8Z+iOekL9JW6oL/WB30N+9DTEIz2qmA0le7DQGsc0B6B+qzNKNatQJrfC0jcNR8R1rMR73AnYu3uRMLWB5Dj+wwBvBQVuiUo0b2OqpTlvJ4P0J3zDipjXkJp9GI0Z6xAU9qX6GWD0FHshj5ZwaM2EPoi3lf1Hugr97Cx2oOuUvr2Obwnugm1MWuRc+ATJPp/h85y+pYjyuHX7ROWJF00EiSSriVWldACbFkXDbvNqWTjZDjbEMTcioR2EhBbCYh12PjtXvh769QcF5HSav7ucJLIiURjeobq4JvyMWyiJfo8bXgxu8MteDdZDfqwk2g1AW+jm469aavoBzczS46uOjxyAMsf6tu8j79TgzBkMXZ5gqAAWGw08GoL12mBrD6ycPGYydA9/DJ9qzbeFLEreSb3JQAe7KSSlta7Aw308Zojb1BP0EcYARwp615dQiOQycTmGAHwOPSGX0M/+WUM9KTy97KO8q9dWX6cBtFYnI7K9L2oz/AiCLZCn+tDBtuFTgVYNzSlO6Mp1QYdWbZoy7Dm+87oJwu3p60jS76BSOdnkOmzBLFbn0O620vI8yNwI95Fyb5XUBe2FO2JH6Em6n2UhL6H/lI3mBpiYGyKh7kjA+bOLPQ3JWOwNQ1DLeGoY6NQQp+5MvYD5AW+iORdj6Bkz0JUBr+ChO0PImbrPTzXYygOWUSF8DLqUt5Da877lP7LUJP8OmpTlqEx/X20Zq1ET+F6yn0XAtWdAPZHX6Uf/XcPAjQQxpZ4dLLxaC/Zg95iX7SmWSlJ7bOZzO6/bThvtPTrA1iSiT6mtqBccWEj2TWI7KuDLeWyg3UMwRwN200RsN4YQjuArY6R8HJPJAPTP6XrO2CUwT7S6hy8VqlPA3TxogrtYRNxh1rwTo3A+icA1ph6lhr8YRd3C7wS30CnqYw1ZaQ8/9fTEQNYtR/tvUh+5k0UnTOJspmSeOK0fwrg5uGF2+XJC9njJqPg8w0ELDOc+aW6etSMDRnbSg9YnoJvKkVt7jto1V0DU+TVABl4iGAdiL0QA9FXkYkvw1Ds+ZTVE9AVcgPa8tayIWhEnwQKhpf4ORZJ6uXgQD8qM+n75gWRYQPQleUHfZY/fcPd6CvyomT2IKPZoyVtPToy16M9cwPaCeSuHDsy6lrk7XsLsTsWINl9EdK9X0JD3ApUhL2Lor1vUO4+g5qwN9CdtgJFByhxfV9FX5k3BlvSCGCCtjMD6M0COhPQXxeEnnLK6AJK3NTPCMJP2Gi8j5y9C5Hi/iSKDyxG/M6HEGY3C+keD6A6/AXURb+GzvSP6euuQmvuSrTlfI72PPrsmSvRnL6SIF5DJv4aLVlWMFTuRn81XYBSWSgvDOa2ZPS3J6KzPhYNWXvRXbgbrZnfQee2BNFu39AXtnTRHBsAS9R4SEWQTWhr64Wj3T58940HNlt5w9F+Lzx2RyAsJANJiUUoKKhDS0svDASujCpUS80q8CpfTo4mhySry+JOAyhoDaYUfoAyWlvs3eGwS84KgKfANmkuASzzhP8G15gn0dCb8dsCWG5JKd3qZiTe/TzqzpmiglIycf+fSegWAliehdQsT9m/iGD22KtuZUAm7cvgZ5EuCtAEL7cD+kSUJ89HR+yVGIi6GkMRF2Ew5hxt4ToF4CvUk/QHwieiPXQqumtc6a3IpH+JRGox7F8nyXEprriR9aKkYva2NSEr0gcdhSGUnPvQnemHjlQycKY7gbqDlX8rK7Y1GhLXoJ5+bGf2OjLxFjLWBtTHfYaSkHeQ6bcY6T4vUoZ+iMb4T5Dtv5g+8DJUhy2jG/E2WuPfR3XUB6hLWIXBuj1sRJNhJgP2NYShp1YkrTsbEBs0ZHylQCeT+luzV0JfuAYVsfR3972E2vj3eP7lqNO9isbol9CiexkdcUuJ/fco5b9GJ1nGWLkNA5XO6CmyRg997bqEz5HKRiNzrwze2IShRl/0V1E2l+1Fb30Mff809LSnQ18dT+B7oC75G2QHfoConR+irjiZeSWsJkMsf/0kU0VliqMa9cTKpYvOQHR0JrJzy1Ff34LevpH+p1yRDBYSyX0QvNJ9pNXyQe7LoCWZ/W5GbV8Ktsc/B7t46QOWINXPAHDybO6TgZOug0PEPJS2RfCII/yKo5COmIEldReUIv6Geeg+czqax88hMGcr/1bYdTTwyqqTHWPnKl+5hrI78e/3oicuS+sulyVuBMDCxMwymcSgQFETgLqoGZTL8ogUCViJie8rS+fIIu0EdNwE9Eafi9qo+2CgvywTHfuHCGEy+dEGsBxNy3opZFmO1ox+WVGSaqGvpgC16YGUmvspJekXZvqgLc0dLekuZDJbJS0lUpvt+yZSPBajKWkNWfhbdGZ9i8qw5SgKXIr8Pa9R6i5AS/xnvO8PkeX3Eupi30UvmbA9/kPker+A3IClBKQNDFXuZMsdBMw21KVtYgOxgQy6noy5Gs3Jn6El+XPUJa6iKtmAptzv6Jd/isrED8iua9Cd9zU6yLitCW+iJeYN2jvoSPwUvXmO6K/0h7l2L4xVVBBFrtDn26M31wY9tPrEr5G9bzmlvy3QsAd91QfQWxcDA2V7f2sCG5JgGKUhKXJDTew65O1/F/kJ1syecmacQY3e0/KPf6X1+9WSHPvnHN/yPe27mkL40Xs0WQxfFmPoMRXCO+ldWMXcTnBqk/dHB6/YVDUe2inpZrgkkK0T5mBL1B3QldjIEdWxj1b6RQCuDdUh9qo50J85DU0C4Ancl9lIh+wHPgjgsglTkDz1KRgLajX/V0AgGoblKu20DH2Upwl0lW6j/ztFAVUb9yzbg2Ae4ntGGfscczkB8SKGpJ+N/wyyeLdIaK0MjlqSw/0AwJRrRoJ4oKMJHfnx9CP9CBAf9NEf7CnYQ+b15utdrNDbKZttoM+2oVz9gtL4I+6v43fWEWyfI8//VZTsX6ZAK/s1Ee8jeecCJO5+FrWx78GQ+xXayMhFe95ASfAHqEn4CmWxa5AdREYmG9cRsG1ZqyiVP0Jj6ntoSfkELamr+R7PUeaM1kIHNOZshr7UFr3lTugstqfU3Yy2zDWU9KvYyHxDUNoQvN4YqAsGWsMJRKqIUk/oS3bCVEF/u9oNhoodPN83yA3h8XMcYajdD0NDNHobZI3pWPQ2EtDiI1f4sYHfjobktUgJXY1aGWbJ8jSJRFX592sD+OglDcCiIHpZ4lUIY+O3KfpOSmMyb9KtBPFo4BXTAOycdBMBPI0Avh1bouciNP9r3v1vOZBjOOXa7kDUBZPQdbbMLJpNFp5N9j0cgEVea6t05I67DdlPvQM06cmXzCCRLswkCR0LA8sgTen/lX7O9uhb1LBJtVid2h40Wch9gEBuj7oBnfmriP56ZjIBRZ/l1+pG0qqdNDPiFbFCmgfQXJBGpvRFTcx2spsHZeYOgniv6gNuzfFEe842Mp412smU/bnWMORvIqt9S/CsRH4gwUuZ3JG8Gp0pX6AydDll85uIdHiEPuvzaIhfgZbEzxVDV4R+QCbcgtLI1cjYswzFYW8RhCsJ3A/QkLQcVTFLUBu3jDL9Qx57LXqKHWCo9kRH8W5ufTFE1jTVBRB4Phio3U1w2kNPMPeUb0NPpSdMTaGU5bEwN4bBULOPqiIArUXu0JON++oD0F/vA3ODDyoS1qEsfr0CuKkxFIbmeHQ3RKG92p9uTADBH4jeCm+6Ew7I1q1FeowLDF21qnwlBxWM/2MAPAQj1aE2uKMFydUu2BxxL2wSpsBRhkmOCl6xHwN4LqxjZiEw61PWmzbt4EcpHTmAqQAyP16HpHMnKcncec5sAlMWsRt9HLTFOsbN4XY20idORuGH6wA9/V0eTgZ4q+ADX6mwPX0SoyEHLRnL0KP7BwF8/veL1Y00WQdL1n1uiZ6FLjILzF2sGoPq95bZKUc7yUwS6WsUAEt1HOjtREN6OGqCnVHo9wVaEragKOwrNiie6Cs9gPrk7SiP/Bb1ui/RmvQtfdvVlNdfkYG/RFX024jd8SjBSeBFfoAc38WI3foEMr1eRLbPy5TUr6Ms+B3Uxaygj0y2jVmFvkIZ0vgVf/sZejK/RHvqSjQkEMCJH9FWULavRWvGOnQW2NJPdUM/AdVPphykvJVAWlnMJrKjCxpTvqMk/oIsSV85jUogy46SmNK/LADVKU78rZ9ad7u/YT+6Gg6gs57s2sTX9ZTXNfTvi3ahKsUB7SXeMDRGob8pHN21vuiqYuPAc+krfdCQZ4eKVMr6Il8M9lQz88TXlMEdbPrUiohanv67J7VelgqKdqOoLRBbIh+FbeIMglJW4xgNvGIjATxdW2Indjq8Epeg18y8OIrpyAHcY0Lu4s+QSyDKFEG9WoFyNlomHGYsNK1j/FyCXR5aNgWlW3YIkWl9yuqfcC+lr9oa0dcRivr4h2GIvnJU9rVYf+QVaNDdx8oVyAtjRksFkWltwuhHOUl9Uwucq8ECGom015bxOv2Qs/VjRHz1OPI8liHZYymZ0YU+7i7k7vuSknmNGkPcGLcS1Tr6npStrSkrUBm+FMX7X6X//gEKKY8TXJ9GuN1DSkYLmLMI5EyvF1BKVq6nz9xCYHblWaE2YQ3aUr5BT/p36Ehdi86Mr9GVQ1YvdIG5zAc9JR5UBTugJyBNLZFAB1mVAKxLtkPegU8J+C/pd79P3/pLFAe+gbw9S+iCfE35bYP8kK/UogMNiRthrHQnGPeik4za2RSB3hbK5bpQvhdGht2LiuStqErfiY4SX7QV70JTgRO6RW4T9H2U0h0VVCRljtCX+5Clc4kE6d6R8cUsI5M0hCob/zOSVCe6ZlX6ODjoFsIuYTZB+XMktPjABHDCLNjETcGu2IXoMGgLCRytdOQAbutB7qNvIn/sbWqVjb6zZSG72eqxKJaldH4C4PHy4LK56DprBuIvno5a/xB1KIlfqQnUCrgSPxZeM6K3zQe1MTNhVE/Xt/i/PzRZVqePAK6LexTmXol2CqikC6Gdx/u1upHY2FA29/X1o662AfmJkSjeZ4d9798Lr8XXI9flOSS4PIPcvR+hPPwbAvNTVIV8jMboj1C0fwnKI95Bd85aVEa+g/2bbkeOzwsqaFXPz7PIunvX34kgq3sR7fQYMjyfR4zLw4inL1wRtwKdRZvRLoEqGT6Z8iU6U79Bd+Z39KU3ozPPhsB1h7kqiOwXjJ6mSAy0J8DcEY+htki0529HU8p6DJTJ8M31KIt4FzXRyynf36Bkfwv1cV+gJGgFsr3eQon/m0jdtoCNCBuY6K/QRWlsaE9ETzOtLoayOZ5SOpaMHYH20mA0ZrmiMu4blEvDUmCPVvq/BrJxT+1OtNPXrk2zRUd5HEz6ZmafhC2pYMRj+o8BMC9USUUz6vuz4RL/Kmwoh50poR1TRgOv2A8BbJ8wE7bxk7A96nHUtCVohz1K6YgBPNTYgaw7XkT5mFspneXZR7IGlgynPDSA2xWAZ6P97BlIuOZutMfIOkHCaDSWpEwCV083V01dP/qa2aJH3wZThKw0+VPwanYhesIvR3PGKzxIkZI6GBQAd/IoI7sLjk4S9u3u6kBddSVKSkqQnZWLxJC9KArYguAPCeAXr0HhtueQ5UHm9FmGDK93ULb3YxT4LSE4FyHb/0U0Jn4Mfc5XBM/7CLO/nyBdpIJWVWHvItblcbh8cD3cVk1B/Panke29CAmyThZ/W52wAhWJn6IsVh4x+hVZfA396rXoyKBcz/0O7fSNu4p2w1wXDlNrMn3OLAzqc2Foi6Os9UNrngOBbg1zrSsZdDf9083ICnwd6b4v0V5DadgKXstSpO98GWU+ryLe+kEkOj+FBLc3oC/zYEOQjN7mdAI4EeZmGSySSjkdj6biIFQnO6A2/itU0D1opUJoJxN3FrvQ97ZHBxuc4ohVSAm0QnlWFAb6ZMyxJp/VbCWmY9E/rJKcRs6lzqfpPss/LfrCf/xM/n2f1C6vVwF4CB2mEuxKWA7r6DlwSj4cgDVzSroVTonTtMEfiZNhH/IA8mtELY44x/dptPf+efqnAFY3NSKTjRU1SJ76GDrGTIJ+7BQVmKo/V/zgGWq88+gAljWip6LmnGlInPQU5Vup4lpLj5v2tAeZhWTgiy41z7Qj/FbKZG3ZnFEBrDsf3eFXoSnrCx6hEaZBPfOaXM6MloVBf2mGSBp5v7K8Snt7O0pLy1BSVIjy4nyUl5ciN68AugP+yPfZgsS1zyBi5e2oCFyOSt1KZJLFCv3fQXXQp8j2fB1pXotQFfEeWhJXojT4LaR4LERpyNsqcNWZvBrVBLDO6VH4fzMHUfbzkbDtaYTZPIhIu4fpI79Bn/dd1NLHrUn6HB0FBEnuRvq7X9EH/pK+8Hp0Z1ur7pvBZh2GurPpUmTB0JJD3zSWPmoAuiq2ojnPHu1F29FbtQsNWZtQlfAFcgLlWhbTB+c1+7yJKm6bdZ8jY9dCBG28HzHbXkZ3vivMTfHoqU9Df2MaTG3p6GuIR2t5KJrLgtBe7K4e/SLPbeoosUFr/kbUJn2BpkSZargCralroHN9DZHuX6KxMp+NYDcGjBJoJHBU/OOH9etXS6rLj7XNTAUwqM0TV89M5j95tohaQJHqSltRhNcjFZR1ScKq6vrUWy0IoeqxjroTVkk3kGXl2Uijg9dBPaJ0uupysk0Tf3kG7MPnI6N2Nw8sj/cZWUflZKqVUK+OJB0xgNtSMhF33Ty0j7kN3WMnE7izFIBlnatDA5ifnTsdFedMQfLcF2CqaFaXa7EfAridvt46dIbfogE46hAAjj6fIL8WzTnf8fpayJAWAEvW/HIAW+5Vth0dHQRrOfLz8xXrlpcWo6qsCOUlRcjOzEBsgAcSrFcgYfXjiP7yLmS4v4j0Pa8jigAs9FuGrF2LCcYFqIl8X01EkGBVqtvzCLa6DxUh76AtgfI58j2UHVhKwN6PaMf5KJbRV27PIXDdXfBbO0cBW7ftMWQHvoqWzLXoKbWhZN5Mv/ULNgir0ZHyNZoTycLZW1k40QRYPPoaE2FsSkVPTZg2ZrrKFW05DmREZ9SmbCCjE/xZBFrsF6gI/QSdSd8RcOtQnyD90p+gIuh9BHx3H1K8lqOn2IN+bTQGCVxzayrqc/eipSiIx9ahl9aS74X6LLJuqSvl+1a05K5DLu+nOGgZ6uM/QS/LJ9N3OfY5fYCGijw0NzejubGZQO5SAcxjlVQPBf+qh5wTvAJiAbOAWj5T3UVirIuqDohCkP3vASz1ohO6AhvYRN5FAN+ophaOBl4xDcDyeBYB8M1k4GlwiHwEMUW2PI48yvU3AnDV/khEXTZbjcCSZx4JgBsm/nMAt5GBC8++DRkPLQEa5CkJ2mXLJUt0Vx4a2ifvmuvRnL4CHRHXE6QSrJKIM7c/MC0K3RJ2E7qrd/Aiu3mNffztvw5gSQaDAVVVVSgqKlLALS0tHTaClyAuzs9FRkwkwh3Xw3PpI/BcdDNCV89Cru/LKI96n4z7AuIdH4f3p1MRZnU/6qM+QgP93OJ9S5DpSYntQUnt/RKyKKETXB5FkT+Bzm2c08Mop7TNp2/svWoqdn58G3QEddLup5ER8CLqU1aiu2gjG7hNaEv9Gt0Z36AxdhX97U/RketE92Y/QbUHhoZQGGqiybh70FW8C135DugvcEZz0iaC9iuYSreiPOxTZHhTKez5ACWU+j05ztAT4BXhn6MsREaCvYvq+E3oq9jDIongsaORFWKNaI+16K+MAkRGl0ejOdcXLYVebCj2oKdqt1pooC7pU+TuXUQAf4iujK9RHPwZGXjN9wzc1dGF5qYmNBHMktfHIglAxdRKa9wOSUVRJn0KB+GjmhQLeFkvZfKBBmD5oAuRVDtbwu+GtcxGSh0dvGKyPrQG4MmwTb2FMnoa7MIfQGT+ZnWcYwZgS7Kcqto7GAmXSJfQFHSMn6wizE0TDi+hO0RC8/t550xCweLPAL0sD8/LVfkkGSVeqzwjnzdgKENdwhsE8NWUyTJg46ddSIOUz4MxF6EuZDI6a715nD6WBY/I1lTGtA5Y1mX6GUkKRxtGpyV5Rq4AV0xAW1ZWhoqKCm5LUUIAl/J1QXYWkvZ6Idp6JdxfmouvZp+FuE33o5USuSVtNfICXkH0pnvhv5L+rMN8FPq+imL/1xBDeRzG9wt8FiPa9mHEOz9Kv/Mp1Ie9xfcWQmd/L0oCFiHL/Ul4rbwVe7+6HaUEfWPMB8gOeEEtcNea9bXq/qmMXEEJvRZN8asIlDXoLXKCqc4LvZVuMFT7Y7CebFwbRZD5oCvXAV3pW1AetIIq4HM06NZw+yUK965A8f7PqQbWEmhOaE61RmXUlygK/gSNyRvRmErWLvSGoWo/mjN2IjeYDUe2N/QF+6iiePxyHRuIQPTXBKOvlo1HlQ96K7ahr3gjmpM/QE3Me1QHq8ju65EZbIPa0mzo9T3o7uxGT7cebXRNGhoa0N396zxcXMpVzCTSWZZoUcu0aDCRGiJCto2MXDtgRG5nO8ILc1HZ3qZVHfmeMLIATV6rKqJHZrU7GfgB2KTKhIbDMDDNLpkSOnmqeoK/PQFtEzYP0UWbeTgZI/5bAdjZD6kXStfRZLSMn6QA2jJeA/CPgWsxAbA8Iyl73CTkv/0lr10mafGyeb0CYGFgWUZWDeIwFqEt41V0yVhnmayvFnH/sXy+EKboi9EUcy+MreG8bf6TlQR5XFFFRwJg8XEtKqO1tRWFhYWaXKZ0FvB+b+UlKKZ8Lq6oQk5GBpL9XZG3Yw32vnUXvr1rLNKcnqa/ugyR256Az5rpOLBmFmI23ovUrU9CZ/0QMnc8hySnJxC95UEUei5GrO186GweQMaOJ1Dg/RxtAfK9nqEf/SJqQhYjddsjCPxqFnI8FvA+30Oa5wL61oupTr5Ga9q3qIpagQaCt52+cFf2BnTmbEZviQNdii0EkScZMxaDTUnoLvZHW6YDSvZ/gpDN9K+3L0SO79toT96Cxnj60+lOKAr9hqD9krJ3FdLJynE7XkJd/DeojNmIwvBNaErfgXKdLfSFPhiqCUVxBGV8rh/ABmKgej8G6gLRVxOI7soA9Fd5UiXYkoU/QVHYMmT7vYq6WIlS70RZXjK6yMAC4K6OTtVYitXX1x91EFsaZjPBOzBAFuV7AplmoxGF3R3QNVTBLTcFm+NDsSZ8P94L9MYyD2dElg0vscPfi9xWkw/kxwpbvchv8odd9CMEJSVy8s8AsFpH61Yy8jTYRtyDoKwveTgJ5v1GAK7csBMp46ejeextaCaA5QkLMpDjsACWyf5jpyCD38/76FterzxCisfkNatghgKwSBladzpq4h5Hd8xlMAt4o34MXg3A0sXUFP84hnpT1W2bCERpYTUAj8ycn5fE3xXWtTCuAPiHICaAK0qQV1GJtLQUVmJvFO/+HN5LpmP7i9ehwk8eLrYUezffh10f3YqQL2/HAcrqiPXz4PnJbQhbdzfC19+DqE33IXP7s0hzeYrbp5Hp+hgiNs1BstMDyHN/HI1hr6Ip/BXUBS1GxrZHCepn0aRbTtZ8Hy30e3vzbdCWtg61MZ+T2dagL4+SOmc9fdrv0Jr5DWpSvoKh1g+DzUm0LDJyGPpKd6M+5isU+C9FNBuRJPrmNdHfUumQFRNlRJYnikO+RJ7vu/TRX0Np0IeojlqNRPd3kOH3OcG4VY0q6yvbh77yvahOdkZDxnaYaw+Q5X3RXrAN3dIHXRXI8wWgq8QV7bmbkRf8Jt0M+vVBn6FYtxXF2QkKsPpOPUHchba2NgVcvV6vQNzXd/SGGSrwSp1gvWrjOUPKi+GcmYRVoXvwfpAX3gh0w8tBu/BiiDueC/HC05FeWBjsBq+SLAUlUXNKPv8AwH3IayCAox4lgOXh34cDsCwtKwvADwOYW4foefBL/ISHktFYcpbfAMBV32xF6jlT0XgOGXiCPDZU6+c9ZBcSTQDcMXYa0im5C1ZbqeMoAEveKF9DZC+BzLMY2hMoDx9AX8ylGIw6DANHXoKG2Cdg6snUsln6pNTCeMwKOfDPTHJukVgCVguARTr/lIGLUVpZjIKyKqQnpbDi70W601vY+MjF+GLeWKRvfwk1YZ8gxuVpbH/neuxa9nd4Lr+RTDwHO5ZfB/cPb8a+NbMJ4nuR4vQkYrc8jDi7h1FG37bU93nk7X4MaVvvRUXAM2gIeRFl/s8g3/NJFPk9i4aoN9GdulKtCmnI3wJ91ga0JH6hotC9Od9Cn/st2jPJzNKtJJMdagPIiDqYCOD+Oh1l8E50ZpOZczbRP38VCQRp9r7PUBlvA325Pwaaw1ERbYUsr3dRSd+4I/UrFAa+Q997GWoit6Cbfm5X8T4YKg+gp8QPZfHWyAj+gmzvRN97CwojPkF9pj3PuY8s7A99hRv0pc5siD9FQeASRG9fjAOuBHF2ElVOO1oJXAFvZ1eXivB3DW9FTgtbHpXECmtxjZLycvCy11Y8f8ANL4R74blwTzwX5Y3nYnzxTLQ3nojxw/wEPzwethvOeUmqbsogBbVovACLdUTDlgH5jYGwj3wCdimzDgNgy3OSZP1okdq3cX8yHGPugV/yR5TmvzKALYe1JE1iyg4l9Je2SB8zlT7tHDRPlPm92hjojrHyvKPRAaye2DBhFjLHTUfFBm2it1yqyl45NkEs8ll42diuQ23EAxggAw+JhFbdSCNBLBMaLiaAL0VbwvMwUXL38XfyYDTJA+W38HhHkizsa/F5R7PyimIycxEqi+uQFZ3Myu+L+K2vYf3jl8D2+X8g2+11pG5fhP1f3w6XZVdi65IrEPTFTNocbH/z79i5/AZErLuXwH0U0RsfRoLNk0h1eQY1QUtQvfdllHo+gXKvx1C751nk7HyQ/vVMRNrORJzL3aiPWsI8WYqK4Dd4z5+gO02GbdIHTvoYnakfEdifkIUJZErX3nJX9FXT7y0PJCNGEVBh3PqjkUBryd6MxjQr1NHXrU6xQ036Ngy1xWKoPQlt+QH0rV3YCGxBuu9igncRCugjN8Q6oT3DB7Upbugq8MUgQVoZvxGpActRGfcF2pJXoVb3Edpy2BhUeKCzzIPn3oW6zA1I9XgZOX6vI8D+WWzdRD8/M41M24qG1ha0tLWofO8gcAW8st/U1ITeXm1C/i9KrEtCAqLkpHLJUz0EFjFVpXg1cDdeiPTB8zofPBtL4Mb6YAH3n4um8fXTLM+nglzhQpWgHDASghpbIK9E0VElSgUra4uBc8SzcFQT+0fvRhLwOifSEqbTZsA56Tb12l53B/zTPiTBaA+H40Fpkv7dASxGAGcRyNVWO9UxDwXggY5YulYPwiAPKRMGPhSAIy5FZ8qLGBwogaypNSj9ezyoAFiOdySpuroaxcUCUAlWjQ5g8YHLK0tRQQCnRsQiwd8W/uufhPsHM1Ds/haqQ1Ygx+t1hGycRxDPROh3cxD81RzsIhvvePs6BK2dO7yQ+r1Isn0SpR5voNxnCYq9X0KJ53Oo9HwKDQELULTrISTZzYVuy2y4ffo3eK+6AfFO/M32h1EZ9IqaG1wcuBhV4TIJglI3/A1k+y5CZ+Z3MBC8PaWu9IHd1cPIeqvDaSEw1u1DT6Urukpd0JjlhAEydHWqM0riHfhZBDrKgtGS54PeUl+0ZDigSrcWVZFr6F/boTnRgWpjKwG/E01ZO1GbbIP84M+Qtfcd1CesQrOMJNN9Dn2+i5qO2F3qh85iL5TFbUKUy4sId3oOHpsXwttlLfIyMlBX24omsnBbB5l32AdWQB42AbGFOY84jQJg4fPUlnosDfbEIrLvwh8B+HkBMJn4Kb5+JtgV23ITDwPgAVR3JWJr1HNwTJRHq/yPATibVm/noY4pl/tTAPdjoDse9dEyDvqS4SVjLXaRZgSvmDHiEnRnvMLCLhPeZob/cgBXVlaOLptHWnkpKquqUFJYhZToWIR7WiFk6xLk+ryDYr/3kCaADPkQub6vIdn1SeR5PE+p/AQ86Q/bv3IFPD+4FTYvXAbn16+Fjgxc4bOMwH8NcZTSunV3IWnzHch3eQAx62cg1eFuHFg7FRsXng+Xt/4K909uRLTN3So6nbz9QSS6PkRmfEcBOM2NPu3uBejIWI/BKg+C0BX6ku1qbm5v9X4Cdz/9Ul/KaGfKZTeYGoNhbgpBW5EPqtMI+LJAfrYHVUnO6C32QH+JN1pTt6I5yZEAdqQEXon6VJngEIjWvB0o032DkvDPkB/4Jj97gyz9OooC30VrihUGxA8u9kVz1i7kR25EvNu72P3VE1j3wWPw32WDvKxsBeD2jl50ddMPpv8rJhJagCyyura2Vgs6qQp3hGkEgAVvstKpyOE8fTveCvfFwkMAeEGMD57QeRHAO7A9L/mwAG7oSYdrzCLYJwhYDw1gJ0pmp8TptBncv029tou5A37pvzGAq9bYIOOcaQTwXDX++ecAWJ7C30rLJgM32HuqY44GYFmw1qRPRFPsowrAg5TQAl6t6+gizQjeQTLxACV0T9ZrZN5S9A+JhGah/0IASwDlnwG4tIzsSwAXF1UgJS4ee3ZZwcf+TUTveBPuax6E+1cPIsV7KWJcn8O+9fcgyXUBou0ew5bFV2LDcxfD79OZ8PhgKlyW3AifT2YTuE8hw/kFJGx5EpFf3409H92C5C33IsflCcRa3Qvrly/Hd89cBoc3/gFH+tMRW+7DgQ1z4L3mZiQQwHW6d5Dh+SzCbO5FbeRHatK9sXw3OvMd0JK1WU36N6iVOvzJjH5k5t1oyd8NfU0wJfUBmOpD0Zrrjqa0HWjL2I2KyPWUyg6oj7NHWZgtOjPc0Ju3C8UhnyEvdA16ysnO2c4oj5aZVCtRG/0R8gNeQYbXc4h3fQJZPq+jNETWiN6E3OA1iPZ4F3vsX4fNp09h9TsLsNdzBwpy8tHc1EHmNaC7q4fg7VLgtfjA0gvQ0tKiAPyLWHgEgKVyCYBlymphXzeWRwUoBhbAPkvAKgBzq15He+HJmGEA5x8ewM19WdgZ+wLs4sT/PbQPPBLAzgS6vLbR3Q7/jI9+WwBXfmGNTIJWA7CswvHzANwydoaS0A2HYWABsLk7gQCePwxgeYSoSOiRo7G0Sf3iA+szX2Uh/esAFukm3UcC4EP5wcWlEoUuRXFZBdJTU+G+3RZr3nsWa5fdizWvzsC21Q9jj/UCOH06G1tXzEC4/VM4sOkxrH/xGnz73BXYs+Z+hG14Ak7LJmHTi3+H+8d3IHzdk9iz8h54vDsFzq9ci6hv70e600Lsen863rt7LFbOvwKrHrsUmxb/AztXTMe6xZfC9dObkee/GBUhyxG0+V6eYx5qIugX079tSF+PUgFXAgFX4kwW9kJPhZfqF+4t8yIDB6CjYj991L0w1RxA7v6vKMU3oCPRHvne76E04GMkuLyFNPeV6Erfhd5cVwJyHYoj1tDH3YbC8LVIp9qoiPiMrPsOMunjxm59FB5fTILrxzdh/8b7EWL7FHZ//SCc18yD1WcPYcXrD+KjJYuw39dHDUVtaW0jgPtpegL3oHwWEEs+SyBLgoraEwKPMI0CYAFjUZ8e744G4GEGfjbae1hC/3MAN/SmYwcZ2C7+0AD+qYSeRCMDRxPA6f+RAJZlZSmhRwBYLvWnADbA3BWPBt0j6P8ewOL/WgBs8YUvgDniYnSnvQSTsRh9/yKApbUX8Iof/GPgWqyEDJxfVojCsmLk5ecjOiwUX374Fh6aejVef+RG2H/2MDYsn4MPn7kSth/MhPe38+H7zaNweGcmVj91BTYuvgnO787m/lX46KGL8NXz18F2yVTY8P31/M22Jbdh7+f3YetbM/HB/Rfj1RnjsOzOC/HmXefhmxdvxEqy8fKHzobXN3ciw/t1eK25E64fTUWci8wcWkJWXIHCqA9QHPk+amI/RWP6d/RFnVGVaqMm3xvK/dBXtR/66mDFvkP0kbO8P0Gux3so9noPum8fRZ7zS0ixX4xEl6XQZ7igMOgLRLgsRt7+z5C5dwWC7F9A/K5lyA34AEm7Xkfyrlew57t7sem1v2L9C5fD45OZ2PLGDfjihWux4d0Z+HzpbLzy5CysXL4MkcHBqK4qRWtbI7o69ARtt2Jdkc0CXhlimZSUpBhYRmepwRdHmkYAWB6Qpx6Sx7fzutvxdrgfAew9KoCFiZ+KowVtpw+cdFgA1+hT4KpbBAflA/88ADsl3gqXJH4mEjrtg18fwD9OP5DQq22QfY4w6hw0jZ+OLpnUL4vZEcCjgVczApzgzZw4HTVWO9Qx1eWrYzLDmTn0Ynn5lNCdUWSUe2GIog8cIQCWx4lyqxPfV9aFvoq+8VXoDbsajamvwmyUR1aID8wMVw2BWc1y+rnJ4mv19PQcHPM8LKVHbssrylFUXoyC0kKyMcGcW0BW8cVHS1/BmwvuxRdv3IWlj/0dL827AJ8uvAGb35yNjUtmYNWC6/Hho1fj3Qcvx1v3XYyl91yIxbPH47Xbz8Xy+y/Fxw9dhnfunIjPHrmS9lcsmX0+nr7x//DkTWdjweQJeGnWeXj9rgvw/Iwz8c4jF2Lryruw7bO78OkTl8Lq9RsRsvlRJO18ASWhy1EQsRxl0R8iO2ApEr1fRV7YJ8gIWoG2/K0EsDdq0raiMc8b5vpgdGa5Ip0+aobrUmQQpLHfzUfC+scQ+tXD8Ft1P9J2CxMvZyP0GCKcX0HszqVw+eQO+Hz7GBJ2LoHn2gewc+Xd2Pbx7fhq4dX4+pkrYPPKTVj15JVY9uAleP3Ra/D0/f/A80/wOw62SE9JQV1dJQHbhM52iT53EMBtin0FyNHR0cjKylKvJRL9i/xgfl8ALKYALKPy+HZaSwOWhHhhUaQGYAGsgFhFocWGfeJng1yxLSdR+c2yqouMT9AGKwiIeTzW2srOWGzTPQsHAvPwEvo2OCZOI3jFNAA7CIBTjwWAR+SbXPbIjKz63AZZZ89A8zmz0UxwyoO65Wn7hwOwMHT3+GlIO3cyitZaq+OovjZes2SSDKNU62MRwP0de1EWfif6oq9WT2IYiLmY+5ehK+IatITejOawuWiJfIAs/TTKcr6C2VDIhlEbwKHNK+HRjqDcR/pa4oPl5OR8P/5ZtiNZ2AJoYWoZUllcXILklFTs8XOH1do38ebCu7Fg3nV4eu6VeGbWJXjs1nF46MazMX/SuXj0tnPx0M1j8cCNZ+HBG87E45PG4cnJE/Hw9Wfjvmv/hIeuO5v75+D+v52FeX/9C+699izc/48xePjG8Xjg+rPwwHV/wYKZ5+GVeZfj5bsuxAuzx+LLF26A/fIp2Pn5XATbPo4U39eRF/gugq2fQKDVI4javgBxbi8h1e8tZO77CLE+H6IyxVkN3Ej3+5Qy/2Wkk1FTXGTo59MI+uoR+K68D9av3Qy7ZVOx+9P7YPXGVDZG02G1fDY+efZafPHSjXBaMQ8rF16Htx+5FGtfnYR351+Gjx6+BJ8/fjXeuPsSPDnnEjz94K149eUFsLG1U+AsLilW8liYVvK5ra31e/AGk5337t2r8ly+I4xsNGqrRR5RYl2S3wiAVd1iJRMAx9dV48UDblhI8IqpriMCV4D8jICZAJZI9AsHdmJrVjz0/I2alSR1Q0wBWP4PorT9AJyj59MHlhUnhYVHB7CMf5bF3e0JXMeUW+Gcwu/G3AmfZAuARzZQxxDAlWvtkXLWVAJ4jhrA0f0zAdwxdgrSJ9yGwpUbBbUiTL4HsDwHWF4rAHeHIy/ycdTppqAu5HrUhs9BY9wjaE59GS35n6G72hF9rf4w90bD3J9DhdOpCkqGzJnRoZkaSnlkyQJkqVzCxOITC1gto7JGAvj7fVpFZSW/U4aMzESEBgdg93Y7fLf6fbz32rN49al5eOLOW3DPbZdi2l/Pwa2X/RmTLv8Lpl31f5h25f9h0qV/xC0XnY6bLzwdUy7/P0y+9P9w0/ln0P6AqZefielX/AUz5buX/5H2B8y+5v8w46o/8v0zcNd1Z+GFuy7FG5Tbny64BlZvT8Jeq8exf/MT8F59N3atmAW3VXNxwOpR7NkwH35k2P12LyIn9GvkHvgSezY9i/2bnkGq6+sIptzf+f5MOL81FVav3YbVz/wNXzx/Mz566nosf/QfePfpW/HSg9fioSnj8eDkcXjhvr/i+XuuwKMzzsWi+67Bi/dejRfvuhzPs9F6cd71+Hjpk3C2+wb79+9BWlo6CpiXNTU1CpzSTWQZgSV56+npCWdnZwXy7OxsFYWWkVn/CoDln2BBPW2Bb4dWFGNh4E4sOgSAn44hMxPEC/e5wpUMLGOk1UwpOT2PeZCBB1HYHACHiAfgEC8A/jFwLTYCwHztlHqbArBd9J3wTZYotAzk+K0AbLUdieOmo4UM3DZulnrqoKw6qVaeHAW8FgC3nTOZvvNtKP7gW8WYkrEqbyTT5bGLAmS+azDkojR7HWpyP0Z7+ZfobXSjrA4iZSfx+yW8mlZ+SyYeyvrR9H3liYZ9lN9meaZhG62dx1T8fkRJFfzwfYqEE4AKkIVtZX/k8EqLKblNMJeU0X+uqkNBWSVy8guRkpIGXVQ0gvfvh9eu7djy3Sp8vPxVvLbwcSx47B48+cAcPDZvBu6bfTNm3XINpt1wJaZefwWm3/hXTPrb5fj7Jefi7xefgxsuO1PZ3y78E645/4+4+rw/4qqJZ+DKCX/EdZeMwbRrxuGO68ZgwdwL8f6Tf8fGN2fQV74SKx8nMy64GhsW3wCX92bBeskk2C2dArcv6Zdvfh7W783BRr72WvsI9q17AtsI3m8W/R0rn74G7zx8GSXw1Xjl3r9h/tSLcc/NF2DetL/i4btuwfy7b8VTD0zDs4/MxItP3oklix7CR8sWYPX7i7F6+Qv47uM3sNthA2Ijg5GTSyUzHBCUmV0S6W9sbFSMKyCOj4/Hpk2bsGrVKuzcuRPh4eEKwHV1db+YgbXZQ8MMzLolj0oRZRdSVYLn9+9SXUg/BvCzlM5Pi3yO8sJL+3fCpzRL/eb7qY7iB0t9UtdiRk6DF2zD76EP/E8ATNa1I2hlTLRjyi38vjwj6R4EpH16bAGs0oiMrHb1RvwFs9FyNgFL1hX/VwJUhwNw+1j6yhOmIW/MbSh9+2siRGNciTVpMqWP+0begpHbTr5Zx09raY28FFmsTh5oqq24LwEKI38iT3SQq1IN5SDflemEQ93MAx75yPPhJ0l8MJF7AlIBslREi7QW8FqYWEwm+5eWV7HCVnC/HKUlBHRBMQpz85Gfk4uMjHTExcUiJDgIewP84Ovtjl07tsLRbgs2rv8GX61Zhc8++Qgff/Ae3lm2DM898wzmP3APHp43DfPm3oa5027C7dNvxR0zJuHu2dMwZ+ok3HbdP3ANgX71BX/B5KvOwpOzyYB3XIpnZ4zFS3MnYum9l2L5Q3/Fuw9dhfdonz91A759bRZWLLoNr91/GZY/dg1WvzgJ37w6nQx+PRuAf+C9p2/Gc3dehoenXYR7Jl+GubdchQfmTsILzz6Ojz96FxvXfa2u2cXJFrt3boWPtxsC9/ojeN9ehAcHIiEmEtm81+KSClTWNqG6pl4xqoBX8lIAnJGRAVtbWyxZsgRLly7F119/DTc3N0RGRqp8/lcBLPXDAuABEoVM3AsozcMLwYeW0CqgFe2NV4PcEFRVPEwuwxVMgUsIQahsAIWtvrCLuBv28dNgL7L4J+C1APg2xcAS0HJIvhmOlNJ2UfNwgG7frz+Z4cf5NiIjawIOIPKCmWg7axb042Yr0MpTF0RCH/rJDNPRMX4qCs+8DUWLVqhHs0gmyeWqVlOePzMk46kMSk5LFFl6EeQRo9KPJ9ln4r6abC0rK8hiWixgswK0HInfkvWwBvlbfixxh381WSqPRESl4glwRVaLybBLAbFl5FZ5WSmqyopRVVqMipIiVPDzikJ+p7AAJQWFlJClyMsvQW5eEZkpD7kEdh6BnZOTjczMTCUzk5KSKSMJ8pBw+Pvvgxelpae7K3a4OhIwdnCws4G9rTXsbG2waf0GfPbRCjz/zNOYO2MyJpO9Z990KW6/6QLcfdv5uJ8AvPOmCWTn8bjv5nPx5MzLsPiev+PVB2/CY9x/cMqFmD/jUjw26wo8MfevePbuf+CFB2/Bogdvw+N33oCHb78JTzw4F28sfh7ffLkKW7e6wNcvAEHBIYiIjEJMbBySklOQmZXNeynU7ie/AEVUKxLgK6uqQV1jCxqbWhRwJa9iYmIUcF999VU8/vjjWLhwIT7++GPY2NjAz8+PDVycUjuS1yKhf8mYaOFfGb1sAbDUIeE65/Q4LDywe1QJLQz8bLyfGmL5WuAuBFcWKygJgLUqIOCyPCjAgIxaV9hH3aG6keySDh3Ekon8GoAnwSGFAE6cCpuIexFRfCzmA1uOa0kjARwUipir7kLH2XPRfbY2A6lp4j8DsKyXNQWlZ01C5gNvAM3dCnZy2TKdUKYSyoT+fuh5G3oljQeYgX18f4CIlPWoxGQZFLUcimmAPq+EviTmLJlLG34kizzGQ5ZKORppJAP09/eryiijtgoKClhpc78HclVlOWoqS1BZTuAOT/ovE1YWIxuXllSiuKgcRYWyLA8reAlBX0ImV4xewoagXB23vIwynaYYvKiEgJBn+BQiLy8fWQRLOtkrNS0NifEJiAwJhYebO7777lssXfIKnnz0Pjx491TcNfdG3E2p+8gDszD//ll44j7avKmYP/d6zJtyDebefCXun3Uj5t85FY/Om4nnH78Xb732PD56+xV8+OaL+Oz9JVi76kNYW30HL6/dBGwYEpMS2MikIis7SwX55L6V+yD3XlGNinJeOxuz6tpq1DfWoq6hBpUVZUhPT+MxvLBmzRo8//zzePDBB/HQQw9h0aJFeO+99/Dtt9/C1dUVBw4cQGpqqmoQpRtJXJhf0o2kzd4dBjCxIL0RAmD7ZB0Z2H10H5gAfibOl+954439u6FrqlHQEmn3QwDL1oiYQjaikXPgSKAebjLDDwCcfBNckmfAJvx+BOdt4HF+7fnAB+utlkZU5LakVCRd/wBa/jKFfu001cerphTSZH80AEsXUte4aagaMxUpcxfCXNFsgZ1q6WRiv/YIKXm0t4QQKKmZWSKph1QAQfwFMSka6XbSGFkKTM0WEVP9v3yH3xv2sGn/evqxjJNgl/hxUtmk2yMlJYW+WxaZWVsrq7q6CpVVlShjpS4lGMvoF5dRWpdTWgtwS4sJXLJUBcEtJtMUywjiUgKiTEAtslxkuHxf/V6Mr8nylsh4MVVAPs+ZxkofFR0N/wB/ODs7YN13a/Htui+xbvPXsLbdBHsHG9jZbMaGb9Zg9afv4tMP3sIXKz7Exm++hO3mDXC2t4X77l0I4O8PBO7FgX2Uw0H7EBEeQh81huogA/m8r6JiUR5UEyXSTy4uRBlqaqooj2vQSHlcT9lbxXsuLCpAcmoivCmtv+U53ly2FI888gjmzZuH+++/H0899RRef/11fPTRR/jmm2/g4uKCPXv2IDY2lo1UnpLaIp9F9fySkVginzUG5m+p1uTRNzVs8NfHh2FRqIdiWdWNJOC1AFgsTkDthSUH3JDW3aLBiL+XfmCtI0rqmNQ8PaILNsA2chb92sM/H1hW4pDPHdV3tOco2UXeh4SyrTyWpUGwpP9v7y0DrDqyruHf359XZuKGu0PjriFC3AjEcAgaAvGECCFKCNJ04+7uLu1utLu7y+2+betbq05fwmQaZmA6TOZ9pqD62jl1qnbttaVqV5V4TE+9/TY3DuBbpOrULAQNehX5f+mDzIf6G//X/n+HI/eBoTSlBea/zyXMFfcMQ/p9g+Hd7wWUe4aZgYIiEYVmL/9Yhf+HJIFaGkKjqdJGPj4+NH3PG00iU1HaJDIywoBcCyVS01LNKGxyMsFI5r/Rf3Zkh2+trPfKv//9bz8nGHNeGlGCJCgoCH5+fhQoAeZ9IDW1Pnt5e8PNzR0XL17CpUuXzHsPmqve/N7H19fUVWZ8CMtQORpIUpmOOXE9S+3QQJTakJZm+bT6LNDpGWfOnMGGDRvw5ZdfGr/25Zdfxrhx4wxoX3rpJUykTz9jxgwsXLgQS5YswYoVK2iWb6bgOGrAq2fqGaKn1gSLtrfr/ypJ41ow0P1UB7X0WStL8dXVk3jj4l5rrldm842Z373utg9vXt6DxZcPIrK84URFllVD5VFLpeJIlUjHqeAv4EwAu9CvvRmArXXAgwlea1fKtf5DsMqnl/Gdo9KPN5TWNOm2AVyTkYuA0W8i+95+yG4AsO0v1oJ+7VDZGICL7hsK273Dkf3gUFzpNBol53yNXNMeDNpn+T8VwDKrNZepgRoxswAipty5c6dh0L179xpQa4RVjC6z22F6CtgChICgbEzoBgA78o2A/f33DnAJ2BIiDrPWgJ+aXK/yKfW9gC6zX9nhx0fTR9dvuuZGoCqrLjfWT2Wp7hJUFy5coI9+BC4uLvjss8/MYJTM4xdeeOE6aPV+/PjxxlSePXs2Fi1aZMD9008/wdXV1QxanTx50oBXwkJtku+rqaU71b5Kuk13KiRIWyxV8tW/MAsLju8yZrOZ820kT/TYjzcv7MLXHqeQoQFRUxj7WADW4KhJ1L91CTjotRBrrwzD+oCba+DfA1gHfa/he+fzTyE6/XRDeU2TbhvAKCpFyPj5SL6vH/Ie0gHfw63TGR4YYtb93gzApdTAeQ8Ng3vrYcjaedIQSbLtP1EDKwnEGinVgIt8YzG6gCHNd+XKFcPk27dvN5pJGkfMu3r1ajPnKYBr4EbgdnNzM+B2+JYCksoSgByvDjA5suM3CQ5lvb8RePrOAT7H/TdmRxk3Cg2BVFpXLoHmZFW3Q4cOYevWrabemu4RWKdMmWI0qjSrwCrz+NlnnzWf33rrLUydOhWzZs3Ce++9ZwapvvnmG/zyyy8GuGq36CJBJ2EgoaA6aFpJ4BU97yiEsiEJwOIrA+A6TTbW4Xx6HGad2GHM50YBLB+YAH7n7E6sDrhifGbDjRLS1OK116ck65BXEYQ97jOxzmMY1mmfq1sA2Nm/AcDaSsdvGDVwP2x2fx05ZYEN5TVNun0AV1bj2uzPEXF/PxQ8OJimswavtEtlQ0x0YwBmNgC+d4g5WiXhJ/oBpEsFKW4O97Zk3n9ckqaQFhbzKQBEoJA2E2MqrleMKk1z4MAB4++tWbMGP//8M7777jujkT7//HN88cUXhsn1nYCuUVlpty1btmDXrl1mEEh+4qlTp2imnzPaXKDXPKqeIfALDHrv+KwsE1nXSMsJkLpPpq4inlSmwKRnCFgCqASM6iRtKT918uTJePPNN/Haa68Zk1haVYNQen3llVcwYcIEo3mnTZtmzGNpWpnIH3300XVtq/Y6LBFZJufPnzejzTLZJaxEL5nNEoKO+Oc7MZ0diUqTMJOvqt00qjUcij0xQZh0artZsPB34DUAPoQJBPD0s7uxNzLIuHZmfEUDqCynVtOSpk40oIuvYOvFiVjvOQSu/n0I1H8M4I0E8BqfoVjpORDbvaairCbJ1LWp0u0DmOIp4stfEPhgXxRT6+Y9qHORqIXvHWziohsDbyG/L6EJLU0c8EA/hM9fCtojMPtgSQP/hwJYzKbpDgeIxYwO/1CmqXw7gUmAE3ik0WQ+SqsJpCtXrjQjsQKwwPzpp5/iww8/NNpLYFCeN2+e0Xx61fcC2AcffGCyrhVgdJ/MWb0qa5BIo7y6f8GCBZg/f74B5fTp042GFDg1jSMASpsKjA6gCpzKmurRoNMbb7xhrhdQNQWkuqgeKl/P1nOVpaG//fZb0x4JIY0uHzx40LRbAkRCRnPAslKkdUUn0UsjztK8js0F/5V0HcANW+EUMa8Nvoq3z+3EmwRqYwBWFNYEz/149/RuXEiItYasWI5mRrSpncBrDZ6WIC7rCDaeewEbzSn9vW8JYO2Ftd6vD03oIVjrOxyrvYdhX8B7VFqKcWi6dPsAZor8dRN8H6EG/stAsyNl9kPDUXHvIJSaM4IbAbBeCeBi/h5GAHu9Ps8cL6pUa06t+88zoR1JTCfmq6qqNJqkuLjITIUoIEFAdmhkmdbSijKvpYmkCcXgArSlCV2wxnmNMTelvZYtW0ZQfI3PqaEFyA8EyPffN2CcN3eeGSyS1pO5KmA5wCkTV1n+p0CqrPcCq0zcG7/T9cq6V+UI5CpXoBf43+fzBFSZwrIUvv76a1MvgXT58uVGAEnLrlq1yoB23bp1pi3SuLI8BFwNkqn90rgy82Xey+WQwNOAlQRgU4BXSUUIaiYYgGZ0RlUpvrp8GG9f3mM0baMA1iCW+z7MPbUbIbk50k8ErwPAqhfLNH5xAQLjN2Lz+eewzotA9acJ3RAq2TiApYF7GwC7+I2iBh6Oo6Gfwlafa+raVOmOAJx15irc2xKQ9wwmOIci8xGtShoExwn9jYL4PprQNLNjHx4Et+HjUR0Wb4hkszvC1P79SbWQQW+kMD9Z01TqQX6hzHqK0Uy+4Z/msmtralFdaUdlRSVKyitQUFKCQm3glpVrfE4xrwPMMiGlmT08vXHhshtOn7+MUyfP4+Shkzi85yD27NmDLTu3YOum9dhKYDu7rsYva1Zg9S/L8ctymuDLfzQRTAKT5lhlsmp0V1rcoRH13qHVb/xOQHT8pnt0r7SnrABpUJUrgEqIKAuoAqiCMOTPy3qQby/BI1NcVoWyfFsJJS1MkJBS+2SBqM0SZIqDlpuhnTe08utG4Dryv5pMOVLDWpnGz0H5mZh/ZhfevLrPaFoHaDV9ZLKZSiKwr+7Fp5cOI7lSRrfMZ00eCcASznyvvkUezoZ8C9eLI7HeVztx3PxYFXO4mQG3/GS++g/HGrfROBv2PflKQRxNl24LwA4Sl1+LwaV+LyD/niEov28gATzQnFRogHqTnE9zO+vhYUhi9ur6JEovuBtC2XTUpIj+J0jqdGt+ug52St9qmlC1rBsFcEOWz17H78QgVsCAZLNcgWr+VlvF+2y1KKuuRQnNQltpBaqKGrRyfp5hYsegkwI4oqJjERwZA9+wKPj767SHYPhf8cGlqxdx4uppnD99HJcPHca+4/ux49geHN+9Bwd278TWPTuMiSowSeNpYEzgUpYWVJZvKzO9sazfdM369evNvfLPlVWWylUWSJXlK0ujCqQCqAa35Isr9FFTZvJpZR4LsNK2msLSiLwGxeTjqs0ylTW/K3PZ4esKvHc62nyzZGCrIIFKayudw0mRmHp+NyZSw05w238dvAri0HywyXz/zsVd+MnnNHLrNAIuEa4YP/Uv32mlG+uZT991j/8CuBjtqymkhh0n/w68yjKt+5m5YOfA/sacXnv+afjGbGKJinNounTbGthIqJQM+I6bguS/9kfpfYNpQg/GLY9WMXkoch4ahvSHR8Ct2VBkbD9syqsk45P//xRJ2tScm2PWJipLAoNmDzN/rzFmlXx3AdzKArvCTvS7Qj/NbbynhvfWVdWiVlq5ssowr0xsmY6aepI2ysnORnpGOhLTUhGbnIRoMn1EbDSCYsLgGxkG/6AwBPkG4nKANy76esD/0lX4UVtfvnjRmOECknxMDXDJZD1x4sT1LLBp8KuxrN8c1+k+gVJZ2tNRpiPrOQKrBsMEUgFUmlUj1vJnBVSNYksoydKQgBJo5UaYPaDZZpnK8nOldQVeAbcpNO7v03UAk/ZFLN854ComX7AAfKP2/RsAXz2Ad05TEEb4QOda1tTSpXMAmEXpLGOF62ZUBGOz22S4+hCg/wSA1xkA92MdCGCfYdh0dTySC3SsbtNuYH/bAJZZgaIS+E5aiNB7eqPogcHIJYAdU0iNgVffFzMr0EPHsPhTW0d+8jM5vppML9j8OZJkbp2mDTTySC1KpJpOFDg15SXZ7MiK9VK2NLb2XtIBqQS3xLbjIhah6DCHxtGrmFhaSEwtU7KUTF5aXICC4lxkFGchtTATabl8zchGUkomEpNSEJ0cT3DHIDEyCkmhUYgKjUBYQxy1BoYcgRvSgI6s6SAB7vdZ3ys7rtN9KuPGrPIcWc9w+LACqrSq/HuBVL6sBJEi0xxglaBSdoD299pWwG1qzetIBsCymPg+nubwpxcJUAL4DQ+azw1BHL8HsEIrZ5zYhlMp0Sipk1mvYMzfAKz+qyXoIrKPY92VV+Cq+Gf5v7cEsLWIwYXXrQ0giD1HYYf7dORXBrD9/2YNLJMSNdWIXLYCXg/1JSgHmyAOrQm+FYC17DCXAC54YAQi/zIIXs/OQF16DmrMAMGfI6nrtaBCx5Nq4KKuihCtInTtxXyl71JF77iSyKxqyHZHrkJ9VSm/stGikPplYZp9oDYQI/w+iYm1ftlO6V5VwTJL2KklhbSuclFXXgAUlwH5fGZ+DuoLslCXl46a/CwUE9j5eflIT8ugprPmeeVbC1jKmkO+naz7HVnAdGR9dswpa7RYYHWs4xVQZUU4NOuNYJVwcmjZP0LD/qOkUWPxUzlpfiU3BbPP7CRApX0t8/n3AFZwxzuX9+OTcwcQVlpgYu8FYOlc9ZuaUMfP1cjClahf4Xz5CYKTGlXAvAWAzRJCA2CtCR6AVVcex17PD1FWG8t+Jz81IWlu34RueHj+8dPw6jAcWdTAMp/NNNHvgHsjgKWBs2lCa9lhzj0j4dbjOZT7hanEpmzPv5RUEwXPSZNqAKuutAjh+3ci/JdvkPjTV0hY/jPily+38i/LEccc/8vPCPnxe6SeP0lpXcp7qXVkxhHAMqUJ7YbS/z7VUBjWlpQhcec+RC9dioSfv0H0L98i7oefkfTd94j7+QtELV+CqGVfIGXrRtTkpqGksoL4rri+m4VAJXNVWSBzaMV/Jut+R1Z5N2aHVnWAVdaCA6g3msOO7DCLHfnfkRS7XEUQ6/DajeFemHx2G97ylPY9gDcb0cBmUcOFPXD2vYxsuk42gZdZOtdoYKryegWE1MfhgO9CuLiNsLSqjgy9FYB9B2GDttChqe3Ca1dfGYfToSsoCCiQWV5TptsGsEbk7HT2q2heBfQdh7T7BxKUQ1Fm5nn/Hrw35sxHCGZqats9j+NysxFkXMsP/tMk8p2m/mQ9iwWr05JxYtJEXOzRHhHd2iCsVweE9uqIEKeOCO7dEUG9O/B9e5zu1g5eSz7hDfmU/uVkIva8yuGLTOybJQkMW0IUzr/yMry7ssyereDdtw18e3XCte783LcVPPvzc/cOuDRqFMr8PahlaIJLc9MMd2TNQzu0oUMj/jNZ9znyjeUp3whUB1hlCv9+5PjfBdbGksYvBLwkO83n8/sx+TL9X8/9BK1GoK1R6L8BMF8nntuFHWH+ZhsdzYhIA1snBrNtAjDpnVcRgN1e0+DqPZQmce9/DsA6D9jfCS7yha++CP+0vVQJxRQQfwIA19RQr9APuvrs24i9byDKtKzwviHUxI0D19qVcoQxofW55J4RCCboQxcto4rSNBILbuADvRA/bGzDn7vJH3oWLVpaYeZDWXgQTj4/FhGdW6O8Y0sUdWuBgh7NUczXkm6tkde9DfL5ObpHC/hOfwN1GdYxL9p6QIJA1rTmFOV1SLMrtkemuZ0aWt+ppXke53BlYH9kd+2Agm6tkNejNXKYC7q3QKHTY8jt2QK5Hdrj2ohRqA5SDHkdKnnzjQCS9lN2+Nn/bHbc93vtqfz71Nh3f7Yk8Gm84kJmAmaf2E4AawHDfkz0aYh3NiA+hAk6E8ld88MHMPf8AVzLz1W3UwBYnGesL7XXMCHdxfSDWH/pGQPOtQEDTJSV5np/D1xHFoC1oZ185bV87+o2EbFFlyh8y1Ens6wJ0+37wBRLdXbqFUpw/y9+QhBN6Mr/RT/44SEm1vn34FUWgPMeGGm0r2KmCx4ciuR7h8F/7BTUpqRZwGnIknrWPKwe1vD93UoNz7ceSVM6ORInZ07E2V7tEUUNnOnUBhk9HkV+18dQ1KUdsnt0Qlavlojv+TDcxw2D/VqAqbcGvDQbQeFtYgrsBFwZdbE6kGhBOQFs5HCtDTHrfoVfzx4UDJ2RT01eRCDn92iDHJab3PVRRPRohaCeXeD39huoT0s0flqVhf7r6ffg+2fz/2uphgDOJvf8GngFk0/vxqSr2m3yAF723osJnnvxljZvJ3Bf9TiC15knnduLHyhAbXJ5TPpbjSEa1dYX4kr4coJwFIHbj1ln/g4nUHU2UuMAtvIggnwA1niPxBavWciwB9Eiq2ySzSZuTLevgdkoaRENZKXvOgLPx4ah4t4RKHqQAKYv3BiAlQvuH4FSRWMp2IPXpVNru3V9BoUX3E2510lnpN71l7ubVAG1j2+MH2QrQHlMAFIObID7pBcR1Lc9knu3RGaXR5BD7ZvdsyM1JIHWqxncR/dHpc9VU29pAW0qXq9RbANgTTdVEMyENpnFmGu6JisJvlMmIKpHRxT0asvypNXb87UNUpzaIfyJIYj/6UPkndmH8muBqLeXkvaEPsv7b/r7pPnaaFsxFl/U6LJj4EqhktLEe/neAvDrnkcJ5iOYfHwHtkcGGj3xG/P9BmAJ8RJ7HA55LoLL1YYVRdcBfPMR6N/yIKxxexzHI76k8ZxIAW43gr0p0+0DWFm2IRm93CcIbj2fRQ61adF9g6xTCBsBr5VHoPyvw1HCawsI4vx7R8LrkeGIX+ZsaPY3WpdZPKqY1LubCDrqRq0nFYjttZX0/xQ5Q7822g8+L41CJAGb1asFMpxaEWhtUdi9FbVyC/gMdULF+ePsIO0swpLYGIFYbZD5rKExVFcS0PKEFGhQi3LPSwgc1g9pXZojr9djyKRwyKG/nU4NfG1QD1Ts2Upa5PBa+mWUBBqk0eZ9Zprrv+l6clgT4qEjsaGYdHq72ah9vKfCJ3WM6G8AfoMAnkjt+86lA1hwYjf8inIMy4mff0t6L26sRFzeOWy6+CZcPRVdRX/Wbxhcff8xgM2Cft9hWHvpOfimbmHvZ5MX6KGbhzVdum0Aq1mKoFKqz86D36tzEPGX/ii4ZwBBeisNPNwC8H30h/m55L7RiOL7kFfmAdklZv69kkxqGijNRc6X/3gjWf/oROeATECQSVJSgpiIK7bVbHBWXYGk7z/FtW5tkdO7FVL6CmytUdy1NXJp5gb26YzsXZtZf8HNFGa0bxUboL1F6uoJ62o7bFU1KBG67SVI+PEbRHRtg8JuzQjgB5Hdm/4uNXBi11aImPA8kBKLQgqPQlKBxaKWBKlVOdYT/puYjP+uzH9p1TZ8c/kY3riwGy/RdLYAvJ8A3k1A04zWfDD937fcDmPyqZ342e00cslw4rEb3Qr50rW12kgxD54Ja7H2wtP0a/vD8mkJXuZ1OmmhEeAqy3RWEIcrzedNl99EfMEFievr5TdlugMfmH/InOaVmjj+mzUIfGgQ8qWB7xvyd8C1wGvtXFl2jzT1MOQ+NALF1MAZ942Ad5dxKDsfZDjdxo6oln9H/jTmpyyau5jEBhqDNEzBBho/Vg1VpsuQt2MDoroQqF2bIbFfMwKXAO7SBvk0ecO6tUfKyp94gzQ4r2cZAnAl35ppKa26qqYe5vc2+kI1sdfg9cI4JFIgFHd/jGU8yNwcBfSBYzq3RNyHs3l9Oc1tCgQNZ2s6uqaO5ji1b1M7Uv/ByYCC/5VOp8Rg6rFtJsb5VYL39QYAT/Tcjdc895vzjwTgSQTwtOPbcSYpyigks9rICGp90GeNZZehojYO+/zfg/PVEQRlL6zTIn6fEWZLWc31NgZe5bW+vC6QgPcYg32eC1BSE8PyyAymnk3L1LcN4DoxM3lRRpzqU7TvDPxbjkDe/YOg9cA3A7COIjXal2Z25sMjUPLAaOT+ZRh8Hh6KyKU0FYtrSTBtYEJCNmjhpjY3/pkkoaFMS5dgoR9cX82OlUSxI3P7FsR26IqCzs0Q3+ch5PVsheLObQnkNojt1g6RSz6mIJLkViE0eVmQACydaXb6J+2sX6uQt38XPHr3pv/cmWZ4MxT0fAiFXZujtHNnRHVuhdivFvOZigqyo76qEnZq7wKym62GLGfCvf6bbtRodtLlR4/TePvcLkwggMc3rD7S6PNrXrvxqlcDgN0O4Z3LB7Dw/AFEKGjGCAAC1oDYdBv7XtxdhpQcD7hcfBXONJ9d/bubRfzrfEY1ALjxpYTKZkM7AtjFbQzcon5kH+bxGSxS5VsGe5OlO9DAYk6+8r3YqDYsHv7D3kDSPYNRQg1rbfRuhU1q2kiAtfaOtr6XJs59aDiKHpAWHo7YewbC98lZqEvJRTkRa1NsNHnUzDc2tcf/j5KIrIapE9mb0qWa1jfSk75t8soViO3UERnd2iB6eDdk9G6Hsp7tkN+9HRJ6dEDAjLeBggzCTMJHA1gNA1aS7nb6vSSY1qiiIAtRc+chvFMPpDt1ojn+KIroW9s6t0dRp7YIplme+MsPJLDireUt11AQyPRmfSQRKkQb1o4At/N7TS0ZxhDhSDPVvYKfbbzP9BdpagbVWJ6utplW8XsJAloF5bxP18vHNrt6KptWq0wKLwmwhnEPMbn8eslxw+z8QtepjipbFoy+02P5wQhhreUxNJQ/QSLUk5YSYpX1NpTVsTZ6hiRmg9sk+CjO3DqbyHpVfWSc6fnmD7MEZFWtnloP37hIzD61G29dOYB3rh7G21cOmbleLRd81ZtamK+vE9ATvA7jjbO7sCbUk7Bi2WyIZYKTdqSD+q1Gu57KfI50xRptIUvzeZ1/H4KTr75DaUJrBFrxzjdkBW74DjJZvzlTC6+98DyupR9hhatYXT6HNVW7mzLdPoDV6Ib3rBGZyY6Ihd8j4q/DUHHPCJTda2lhLVxQlvbV+UmNRWnpuwL+5tNyDPJOXBIJUc1OFG7NvCm1nvWQu5jEJcwiuGEax/PLbYj94hNEdW2JpH7dkTJlAuL6d0aJkwPA7eH9yjjUpkWwHbxfVWc7SllChRZHVFD7siiF+VUHeCNg1CgkUptnD+2F5Cfb0fdtA1vHLshj+X5OHZG7a7dpejmBqsguFaH7K0Qbgk5rVQUU/SalrD2zxejWYgtq/eoaVNnly+kaVkWdxtdqXiwf3GyTT1rXULCU8cdSlieLQwytcFltnl8lYVCr59uJdfYIgVbHe80rP9fbtQEdf+e9GmGtobCx8zexqZ6rUzNqCdaa+jJ+JrRtkoMUZPRV7XTqbby3nESqZOMke4Rj1dWyWnivAarKNvuTGoyzWNbB/DFLOCtZxxI27ErcNSw+tRdTTuzCtAsHMJlm8kQz56vXI3iHn838r9t+zDy9Ex556cYyMu4J/0tcm07jew3S5laEYI/7LLh4S/tK2/79oFXjAB5s4qXXegzADs9ZyKq4xto5OElU11ObLt0RgEVMCcdaMoBS1p7jCKY/W3KPwimtVUkK6lCW9jW+7w3AvTGXUBOHaqH/B9Q4VWQCMQ/LlFRVFIzh4ruZ+HzlvwNwUTGC352KyM4tkDCkH7I/W4y4kX2Q060lCnq0RUqPdvB4aiQqIvxU8+sMKW1nV+ALBa/C2OvqqpDu8it8u7enMOiIzLeeQ+b4fkhRkEjnjsju3ho+fbui5LS1b1hlNe8larVUURueSr/rABkzDaV6iUTM0nR8pHmG9BtK+amEzM+31rBXQzv4tZSpvtP5AKZO/CzAiu4mmYKtF2XpDM1tX+8THUZldHYJyyeweb+A71huqX/SYTZeU62TNjQgxN8qWVgFs8b4TWXVCBXFqinkVE0x1bRrHMKIQX6mkGGWUDJKmt+pXyyflb/xeSWkr1YSRRUXYLOfO949sQOvX9hFk1lm9GG8c+UoTeeD5hTCaWd341fPcyiUlWGUhaOXLSKKjuLAiMxDcD37rAVIAvT34L0VgPVeG9+duraEdE5jzVhr1ddQ0LSyydLt+8AkmGEedZp4hI23aYvT/m8jnUDMp9msgSqZ0so6/EwaWGCVGf37rIX+GQS4e7+XYQ+KNs9Q+Ybh9JC7nAyhDbEbGEX1YKrLyoL/hBcR0akFro0cjOJ1axD93GikE3j5PVohtQeBN3IgSjwu8GreSWYTM1B3kU6ajmqQvdnJCJ40HpHdWyJsqBNyf/wIYc92Q7JTa+T07GiA7D96EMp8PMXmJj63tpIayC64VKOM2suWlwN7TgqqlTOTUJ0aj5r0ROZkVFGzVFeyV6QdqYWrqypQJbM+U9fEozqN16XEms9VuYmoKkyncCmizKKfXc4npKeiRlvL8LrqrBTU5GaiJos5k2Wkp6MmNR3II/RpZgqkljEsk93SnDUGxNTmlFgWgCvYfulkAYOptBhVgb5I3LIR4T8vR+Sqlcj1vkgw5fI+CoTcHNRm5xDRGi0gyAhSspylfZmlPMQbgpyjr7S8U+GrekYpv3fPS8My3/OYcmYP3r6wnwA+YkaktbB/zvHtcE+JN3WpJX3sZGJLvwtk6n8ZSxk4GfQ5XC9rxPnmvu7NALyeZrZGroMztpA22aw3gcLKOQbLmjLdAYAtgBmXiPXKYuPt1BIJs75HyAMDkf4ogWlioy3Na51eaJnSjQKY12rDO7/7ByNp2QZ2nKWBJVkNgJu2vf8wOR6nVzGEg962uFj4PTOcWrMVQp4dh+oL5xA8/lkk0XfN694cmXwN6N8LBYf38SbLkhCAdUqEGNgKn6S5d/YAfAZ0Rzg1d9iU12A7th1+IzogiYDO7NPRvAY+Nxb26AgjQMTGAn65zEwyQpF3MNwnzULg+Bfg9+bz8HzjCXhMGAu/Cc8g6JXncOGFFxG9eSMJKJ1kQ1GgH85OngK/8S8jcMJz8H1zHHzeGofQCeMQ/trzuPDmK0g4uxPIjcL5L9/HaZYT8NqTCHptLLwnPAX3t19G8MRneO3j8H7tCXhRiAW/Owvxv65AVZgvEVXM/qpETl0FLQPLfBdzaDdH+ZIy0+UWyWevz4xD1A9f4uroEbjSuz08e7WABwXXxcf7IOrb91F+fA/Oz5iJqwQ2SgsM7apFNyl9Q0tLf0l5m24xnWSB2NKhvJ4g0e/5rMPp5Dh8cuUE3jy9CxMv78Wkczvx7dUTyKLprqQNG8rMXTIDrFIlZpMKrmDTpdfh6klgGvP5dgA8CC6ew7DDbTqy7Z4svdC4D0b6NPBSU6Y7ArAYSqaZ3heRCGp63sFLcG8/HHHNhyL3EUVd/WY6W0C9Sb5vKMr5e/JfBsNr2Duoi6f0FW7ZcXYSWiS9m0lPc2QxRZ0kFVNJaDB8RvRERJfm9HVfASIj4Td5AqJ7NEdej0eQS2YM6t4J6a5reLPOepIm4ltyXh19UUWwwZaP+C/m4VqnVvDsTrC6rkLxmcMI6NseGV1aIr13WyR0bYHwN15BXUaqqYN8QQnMYhO8UYPMI2dwpJMT4jp1QErXdryvBdI6N0NS1zaI6tQOZ5q3ReiHX/BZ1vEdWcdO4WCXvgjt3A2JXVsjmcImqTvv6dgKcW3a4WjHDojavAr1sX7Y//xInDe/P4KsjvchqcODiO3WBjEdH0B45/+DgF73IbDHwwjp/BgCe7ZB4NP9kbZ6GerTYlnPMhQStBaApWnYZhsFl410EJDjw+A39y2c69MB7r27wLd3B4QP6ITQbs0R24t1p0sRN7Af3Lt0xXkKCBTnWMszBX5Zt2Qya8BM/WL1j9VJ/KPM32QNyB83jjQrIopFVZZjW3QQPji7H/P2b8LZlBjjNshE0gyDpumkgcV0KqGGGvNCyM9Yd+kpbCAwNYDVGHiVGwUwv19zZSjOhvzA5ySwDXIhWB+BWHVr4nRHANbOE8oaUNDihrpq5ox8+D8xASGP9EXmYyNQRt9WIJYfbAazbgJixUXn3T/ALHDwavkUEjYfE9/RrNMUjDzuu5fYnOvMoWymftRgpnxPd/gO6oiIrs0QPH0GkJGNax/MQ0SPZijo9SjyejZDWOcOiPnmKzJQOVmiAcCUdDWVGsYgphKC4f3sYCR3aA3v0Y/DHh6F7AN7EdazA4o6t0GmAEwBETd9MiUGNRBrIZNU2C3ln7L6MpTFRyDgo4Xwe3IIIp06m3njAgqD0F7tWfYwBL0/F0VnL9DsrqDWrkNpXCL8Pv0Enk8NxzWntkjrSXO/V1tE9eyMsOfGwffDj1AUdo3Py0fwhhXweOlxRPZqieyezZHB65P6dEPCKy8hbPZUBMx5E/4vjmF9O1IYtEW8Uxt4sJxrCxegjia5fD0zLMLGakS7umF1Tz3BGPb5QnhSOPnQwnB//Wlk7dmB4lNHEfX5AngP6s56dURG93YI6tkCYR+/BxTQbJcZLgBbssv0h4Tq9WQ6jH8asga3zDWiGe8ztGMfaJwqKi8XJ0MCkVmlUW9+oZE/MwBnYC9Ks7AyZJf5Yufld+Fy5XEDxpv5v8qNAdhVI9aeYxCTf5I8kEfXx0YBpMqzEZJEN9a/CdJtA1iKRPQSQ4q1rwc68H/Sjy5we3QgsqmBC2gSl947COX3aOvZ4TfVwjo3qYjXSlNH3j8cPi/OQX12oQnYryTl9Tz+N8ysrPcmXX/TdElFikHMhAhFfj39To106umFJw8g2KkVosm4Scu+pqlfgsTvllIbtUJWr+bI7U6N1rkdQuZMIx9oRSrv4q3ilUptBMDuzDi8Eb592iOifWvEEDiwVSHV1RWRnVtSg7dGZq9WiO30GGI+WsTyFf7B9orYZEa13VYnQNDbrC5D1sGt8B7ex/KbqY2DJ7wEW4Q77yvg9Qr+kL+sQSxWorQQthA/BE0ZTwuiNYJ7URB9MR/VidF0+OyWb2m0A41Jb3f65E8gvjc1r/z6x4eiJjCQICxDrVbtxMXTytgAr6fGshwKAqd28NWiji8/BwqtVT12O4HD59fS8pANkX5yE7wGdaE27wDfl59CZYgbv2cSccoLkbRiJfx79kQq2+7t1AzRK39mnYuIMRv5gC23usDw3d8lfXdjZhJfGrZUw4yWaRCm/N5YQnqj782XGqln2+ieVNOD9ohzpu87Eq5eAuUoAtWaMmoMwFrr6xLQi7mvWZ1kBq/chmCP97vsqyzWg2JcFph5TkMjHJVsonTbAL5VKvO/hsvdn0XmfcNR+JD2iR4A218VnXULADNrO9rcB4cg48Fh8G41Ctn7T5qmkv+uA9gav5Ovw6QvmpYOJlnFiuz06iiZNWxaZcBXhawtvyKc5mVk587IWK8jIsuRt3EjQrp3QRqBna+R6C40K994HvU5SaYsYb+KWVMdKE5D8II3qb3awt+pOwqPHDIcGff1Vwjv8BBSnB6jIGiFcGngX76zuPAWqSrUH0GPD6b53paM3xGp39BsrivhczVgJMuBNeCzNZZgbU4OpDmvQEiHVgga3BtlgWdNOfIvNTosi8GkzCxETpiIGJq2ccz+b76I2uJs6zfTKiY2KmfvDniN7o3IQTTLaQIH9umJ0stnjeDSJiVyG+o171uSDa/3xyO4E03v3t2RuYP+ucJBCSAd7F6vo2UjExD07HN0A5rBi1o9fscOPoPCyhw7SzdKQOd/8UJTp3pZCtUl7Ao70svDsd1zKlx9epq1vOu8R1+f820MwGbPq8CecNa2OUYL98Xa86PhE7+zofQ/PjUZgI1uLClBxNTPEPOXgSi4ZyAKH7C2mtXphY2BV1kALrlviDGzcx8cgYj7hsHv5XkEgQl5cLCM0UACsIBt0h/RmSbLoNLGOmQcmvEaiEFdGcK//gDXurVAcLfOyN6tE+bsKD56GEFkynSn1mYeN5Xa2fv5MbDR51JSXUupPeUKVF4+A9+RfRDYtTnCFOecGI/6kjL4zZyKGDJueu8WyKDGCyUYUjevNfffPNWjwu0c/KmBNQoe1bU9Mtf+wq81I6oxYcvQFIYrCF4tYzOBKGt/pI/ZEmGvPoP61BBeQe1DIivARCPKMoHrEuJx7fnnkEA/OYomb8yCmSxE0di6RlqKrzaWl5WCqG8Ww6NfC2T21ZJHCqZPafqWl1JgWOarVHtpgDuuju2HSJbn9+wo2CMC+XtDOfKcdSg774n9eCFCaD77DuyK/NNnWHkKHgpRCVMLwOSwP6DPlUzsM/LhFuOM1eeexHpNBZmgjZsv2heozdY6/gOtFUra6M67J7ZenYCMMtH27qQmA7AAJk+i5PBFBD42ErkEpbSqzOei+6y1wDcDsEapHYv98/86Er6PjETBjhMsVSakRK/6z/JUBIo/qB9NuRrRVKCCooPqaAoaE7Q8BwFzJyOSAPOnpsk9cYBX1qHM4zL8hvVDMpkzt3trpBLEXmMGosTzAgsiHFiWple0AULaV58SEPR9e7RE4opv+CXhkJ6Nq889SQ3WEplOLZFGARA4uCtyju1RdW6R6pFzaAd8+3dBCq0CP/q/GbvW8dsKYkbQMOLU0KuM4K2qYy2o7RLWfIfTBHzMx/Npvmfz15oG85nv6DKIwjXXghE2djRSe7ZEeNdWSP52iQG/RiN0BHsxrYkS+nT19nIU+16C97g+9KkfRCzBd+npobCF+lEoEBCmk2qRuH4VhV5bxNGy8Hj7eVRnJRqBYWOurC+n0UphQFqlbfwV7r1aIIDWQam7p2mDnXWXJSQtKUCbaSMV20TJMaWjga8smze2e0yEi4e1WMEA10Rf3cwHbgCw33Bq3xF8dYKLWx9cjv4BNgrShqKtOjs+/AGpCTWwhgDIAmnZ8HtqCqLvH2hFYxHAxfeNuimAlR2/Ccxlfx2O5P87DKEvzEZ9SjpdFLIOzVhtAucYhdSz/giSqEwT0UQQqFOFXTtNq7qcOARPfhVhXVvCZwT9eq/L5mpbdCi8nhiKZIJCO2mk92wN30E9UHz8AHnShnIN4KjM1AREvvQM4ju1gNfYASj11f1knJhY+D05Aok9HqMv2xoZXTvCa0QvFHpa5u3NUw0S1/2CwF7tCLTm8KR/mXfxEGnDulLQSWM5LJZy+s3VdeVUsyWI+eFTnOzZBomr6GNqflaANYJRAlJ/a1DsdhGhQwcgrVszBBPAWS5rzBPVEEVbKXyjmO8V2onSXETOnkCz/z6CuBn8+nZE7t7NqKfvahal8Nlx332JhHYtkUIrw2/KC6hNjREWDcCN+cw6K2Uc2o6L/dohaPhQVPlZFoy0r3SwCeqg1r4e3NFESYNddgqbKhTALfZXrL0ynJp3kFkyqL2cXQJ6wpV+7s0B3A9rfbXQgYD37o8NV55FQuFFU8Omq+WtU5P6wJpCkPmW5LoN7o8MQDa1qtmJ497R/wDAI1F2j/V7Ln3l/AdGwYM+dLYzfQkbO65KHai5RYvZ/igtTL6iRiKL6Fl81SCUGdBKDkXgC08gontbuD8xAtXhQeba6qwk+E94Dok0NTWIldG7DXx60pxdv5oVlHnIAsiphUf2wW9AN4TxmpD3aJKWaYqHTfP1JsNSg/d8xJjg6V06w+vZoSiL8Da/3zTV2RD9zcdGQ6Z2ewyeo3uhOOiSAa0EkAaHZESL3as0ylpDM7UgCyELp+Nsjw7IUZgmrzADN7Q0zGSd/HSyctbxQwh06oqs7gQw25K/W9cyGU0in7QSxTUClp5Tg7Qfv4Jfj+ZI660BvtZIWPoJkVdk6qJR3sgPFyOpXQtk9WgGzzFOqLp8mo+RpUAK1lSyvhaA86+ewLGhneD7xOOoi4wx3wneWpwpgapjaM2rym3CJH5NLLmIzZffwnpvalIC1plm8doAalcB+KYnMAjAzH46OoWfPUbheNA3FJiZLFPzyncnNR2ASdfaCvp6qj79u6BhryHjrzp6ZRQK732cr40DWAEeAnDlX7TdzlAkNRuGrIdHIJomuNuw8ahIyTJl19Fs0zSBpScsEDd1cgCYfywA6y2/tUX7wGvkAESR+X3HP4+6pBjDwDWlOQib9SYSOjVDDsGZ3psmdo92iNAGdzXa3o6poADR9O88aZK6E+CZO7dcr3zhuRMI6NcFqb0fRV7XNkjr2JkC4SnUZERZF9wsVZXi2vvvIqo9feeujyL0FdIv3r8BNPy9wWyzFgHIly9CXXI8At5+DVe6d0HRMfqYTLJqKqkltae12cye4Eyhfx9AnzqXAA7r0xklJ0+Za40ZSE1eX1dGoUDQG7O2BkVbNtMP7ko3oDXSOrdC1NwpdDnIxNLQNjsiFi1GbHv6990fQlCfNohbrPXfiYbWmh/SSi+WjMoIL+x6vAcuvPA0kJpuSFRuAKx+13WyLoyo0Z3/crpuPtNSOhW0BC4Xx8HFcyTW+PXDmsA+cA7sRQA7GaA2DmDlwWYk2lVLDd3GITxbQpTWW10hSzYt/MNTk2rgejo2mheW5E1Y5orQvw5B6f8mIO+3TmXIM9rVmhOWuXxjNnPGfM1+ZLg17cT3Qff2R/hXqyjRq1FKCWzXJKOKJ/ENszZxEnNoXlBZHay9rOzUduV+ZxEw0smY0EHv0rQvyCFbyTKwIYpgjenc3IRT5nXvQC3bFiHvzwCKCtiV1NKhYQih1vZ1+ivcXh+Fmth4Mo1lCuYcOoCAHm2R3FfRXARAx47wnzSe96byzgaUq5nMqo+jxbUF2fCf8joSu7Sk+d4cQVNeRm1OsnExpM/M/LVcAGo5gbiObaiNDkPgM+Nwrm8f5F2xpnF06kAVQSEPV0eIaFQ47uevENaFGrNXK/gN7IMKLw9zrVUPlqnxAX5QC/Rl4bGD8OvXixq2DTI6NEP4m69QaKWRfcnA9kpEfPU5oru0Qmnnh2iW09wf2ANRH81lfYJ5vzWYpfjoutxcJJ84gOzLFC42LSoVBSxLQhaFsrTlnSaLfhJSeiKfx/Lo0SMq6yxcrz4NF++hcPEZSo1KrRrQ3+y+4XKL849c/AdhdQDN7QCa0e4Dcch/EUprMsn/FJqko2hzN1KTAlhWmBHMfG8Lj4dPv/HI/D+DkfXQEJO1xFD5RgAXM9+okR1b05Yw51CDe3R7FkVnPQxjVmpaooLPsCtkz2KhJk3s1Or6cjK0je/pQxLAGrrJObUTPoPaI4R+XPjHn6O+vIQamjViQ5PXOuMaTdk8AriwS1fE8b3fjFdQl59rfs/YtAXB1Mo+vf83wr5bAJTQs9O0DpkpbcM6BHdrjSRqpjz6wMkd2iN07iya2NlqZEOdrOzQGErVqUnweOlJJNL3jmcOnEetp8APAlasr0AFjeBqWaAMCjkeVcFe8B4+HOceH4WSiFBTjhYgWCPLBIrkBU3byE/mIpraN6lHSwQ+OQbVkdq720qqghS8amaAxVR47jiC+/RETjdaIB2bI+LN14BcaVBxQQ0S1q2Ef+cWsJF2MqPDBnaEuxPp8dJTyN6zE3UFRaakOgp9I7SML/5bW5sqSaAZ8cbyNbdvZz8X1ITjgM/ihvW+OnG/cbA2ljX6vDJwADX2QKy7/DRC0nax9uUUlnyEiH6XUpMOYkljyfTUsjT1dux3LvDSyQ0PjjCLHP4ZAP+Wh6LowZEI+8tQhLxExk/NMyYtFDFfpRHePwDAZLrqehsfQUeA9TfPI4DjNvxME5iajr5u8k+/sKHy4SyAZe/fg2AyZHrPVijo2gU5nVrB++VRqMyMJ3cXInTyFIR2bgbvkW1QcvEgzVk1gQXXlCHsM01NtaEJ3Qa5vD+mUzvEf/M52ycTTIzM1NBI89IA4qrIa/AZNxJJ1GiRBEbUlx801EnihnqG9Ff99Nm6pRZFl07iQr++8JjwMupy0kx5ArDoKI1t8FacjyC6BHE09+NZdvjEV1Cf9tuB1LpHtZIOuw7g04cJYPrMBHwSNXfYpIl0aDPNs1Vkhe8V+Dw+EHFdHkNmv7aI60Orga/RXegTd++EawvmmyAT1BbSMiEAzHiHVXZTJgNgaRcWrZF6evvwTnTFukvPw1VbwN7SVP77bLbNCRxE8I/Efr/5KK6LMJabYxD0bqUm1cCG7g28YAR6XALchk9A8v8ebBbwa6qoMQDrs0zrRvP9YxD58Fjk/bhdlEcFO8Gxp3GTJ3K71r1qukQdUaOA7yqaWd99jMDuLRBA8zhj/SZeRjNbAGZ788+dgt9grSZqg/xunVHWoSV8R/WAjT5phccVBA3uTw3dDCHUytJMCnLQ1BJKsuCrWGr6vpn0H3NosoZ2bYdUlxUs929NML2TeWwkO/8XuV+GzzAnpGlFU4/WSFz5A6+gJqUJpHXU5jwfmoq6xyKTHXmHduF0z67weXcSNbyWsrMow2wEjC7i//qMVARMeN6AN5p1jp0/kwjNUwGmDsoGwCpXoGfKPbAdIb06ItOJ/m/X5giZxfJp4guEOrERZTmIWvE5LvRpy/q2Q3m3tijp+jBKut2P/E6P4lqHdvB47gnknT/AgkvM+mRL6DRtEnhNZJbqjlIkFZ/HFrcJ9Hs1z3t74FVeRxPamNwXX0RIxn7ShVaZMZ/Fmw1rJO9CalofWD6qFBPrb1YT0W9NW0ETkuDNu1++7c0B3FjOpy+c9cBwZP6voQhzGo9i72B6LZUoI3jqiIQbzcomSSxO0yqKjjV9LW4tz0f4B7MQQe2ijevyDxziZZp+0BIDoDTQG55j+iKxV1sD4PKOBOugtig6uROpP3yDMJrIfn3bIWOLC0FCyc9nVKjemXEIef0Zs8Agh9pXPqdvjw5I36sgEeo3A1bL75XPqZ0nzKbg/J995CD8e7dDVvdWCHJqj9St63gVr9GyRQkWPseay+a3wll9BTI3rMapbh1xbcn7RsM7Qgqvh/rpOdHhCHvxKST3aIEIaffPeS39WNFCWloCWoLZxL9LEvFz+sY1ZnQ+3akFQnhf5CcLTeimaKejVmvrymHPi4TPoukI6NgNhW07obRbS2T0vg8FPR+GrWNbJHZoC89nRqLc96pV3z8gKVijulrirQxl9ZE4HPA+nHVUSoAO6r5dACv+eTDWuz2FY0FfoKgmXhzjeBKzNDCJcxdS02pgSV0xvUAsScqXuoQ0+I6ZgoS/DkDhTQDcuAnN63T9YyNQeO9wRDL7TXgf9bkFRtMYBmrqxAqL6aX/DE+LR/PSETr9DcTTv/Pr2w1l5y6we2pZB0opXlOZEAnPF0YggUwsAGt/q6j+zZH83gzEvfIMgro9BJ8XRsEeHWO0l4ITdH9tYhhCnx+F1C6tkU9Nmk6z1W9QDxRcPMZqNPikRluInPJV+V4HqpE3El3WIoQmaRY1XmD/rsg5esDQulojugKwgvSNsKAbIKFaXYbE777C6S400ZcvYUeV8jfLvDZb1TagpszbHcGjhyKNwiSse3Mk/LqU19aYkFDHfLGyNFm9QkztdYj98WtEdWpuIskCe7dGyopveQFBzwttthrYjGlfiLqUWCQv+wkeA4dZI/UDtbNna5Sy/XbWK4yWiP/CuaxE0x6/6UjGJaqtIPlSEZjijE3uT2ON9wAzEKUBqcaBerNMwNPs3nBxAqJyTrHMClprJKbMdPWWTPW7lJoUwPK/zCI21r+evqr2NRILZm08iGj6wgX3WgNZ/yyAtdTQbBj/6AikPzAaPvSJU3/cxgeJqf4AUS1eFyj5VgpQwrQ6LQEBrz2HhHaPImzkINT6+LGLKM1rq1CrSK2sJIROeQmJ2p2yWxdk9n4MMQMeQ8rwwUjo1x2+vR5A9OfUSpU6pJJmbrVWzVahIsIHAWMHIJMauJAATiHwA0cPQGWI1pDK3FN9NNoug4YAJi2N0GLlYn/4DpFdHkG2ADzYCTYfd+GaWtrSvory0lpaGXIy61Cah2uL5uIcTfR0+vMy4rWFr9rIJ5mylQpOHYN//17IEIDp02bsWMsnsx/5WPWlAbDuEaLtzKU2BC2cjfgOjyGtZzP49WmF/J2uvKqaDC3BwzpV0Z6p1KJ+vlaVocjtHALpZ/vQb47s2QnpNL+Lu7UyUWxnHx+GkhAriKOpk3GHYENawUVsOvsSNhKAa6h5f/EdDuuco8aA2njW1JGz+2CcCv0KpfVJJAWpSLLXU6jreNo/xL27SWpSAGtYyTCNEUYaBBIDkgUKShD80gKE/5WgvFfAHUjgMptwy5svdFAuuk/nDxPEvCbjnhHw7vQ8yk77m+dJu8gcVZa/pSWOMg0ViMHH3nYyYOH9itCp4P0Cck1kDEKefQLhHR9A0CtPoiYx2QIUAawIsfriAgR88S5CejZHYddOJqIqvs8jyHBqh2QCxm1QLxSeP8eKVVHuVBLHmrSxo8TzLNwG90Raj7YoIIBTu7aC17NjUZ0YhSoygBSpKqR5UG1OJ4GlPao0Uhz+6ULEdHnUbAjv+fQwVMZFm+bW6HeZz1R/0vPamlfudHV6MrzffhXne3ZA1t6NFCCVNLelnSWopN2tlLN9PUIJ3Kxuj8B3YHdknzxMU5jGIcspYx20+Z2IXEPhbJbupSbD/6WXkda5NdK7PUC/vAtKfNzM+uX6SmloPlzMzXuqKHQrjOgrQ21uIjJ2boTbs08SxF34vGbIcmoJ9z7dkX74oFWZO0isEukgLlRMoDQ/aUEpJXkjU6awMhqHfRdgzRUdTtaD5nM/OPsqEOPm8c7WaYRD4KzoLHNYtxPWeQ3DlqtvIqsohM+qZPmyfMRzGiizLJu7lZoUwDcmM++mbP5Rup/0wsX245Bz7wgU39MfOQ8PQA6BqUPPNP/bGHgdOY9auPAB5vuGIZQ+8cXn3kVVTLphPG3MXUzmNqfhU2jINFSAwp0k3SUAEwnUlhaAy928ETB8IEK63o9gzbfm5hshJRPVaERbOUJXfooAp0fN2ty8Hm2oVR5Bbo9miKdWDps0CXXpGWTkcmrfSiMY6ljznOO74dm/B1J7tiGAaU4S7O6vvgh7VposU7ZH9VAd7AQEGZEgUgBFfWkOAme/jZiujyGpWwv4vfU8ajI0b6zLNS6gxQvaxZLUURnkK1tyDDxfHQfPIb1R5naKWpSChD+bcTjrEqZapK+kZqfJn931AXiNHoRCPy8WSrAyy3oo19QWwSgLi04MSj2vwHfoMPrMbRDb/X6ETngatRkZpl+yr3rC58cfURgaap6h9mhkXOEtmnnWgFXRqUPwHzUYiQRvavdH4d2tA1L37jC1uZMkQ8La07nctFEj4dUEllY0aVPei6Gr4HzpCQu4gU5mrne9b2PAdWTNCVvHqTj7D4Oz2VaW5vPFp+AeoxBTRZKxT8yUn0XFu53+MADfmNh/tNrsiPx0Bfz/7wCz3U7GI0OQ+qgCOBQr3ThwrewYvR6MYoI4jRr7zCMDEDRnCZm5AsUkoE0itoJZzCVTT6rlDpK6wJiT/K+RYtU7/8BB+NAUDiNjx86fQjGuLWTE1/Qz5fDTNMzY9gvCej6GHPrB2b1aIr/noyjq/BhCe3ZE1tpf2c+lZPpyalBt6apSKxC75jv4O3VGZi+dcNgKsQRw4MxpqC3OI4AlkHgdi1cstraOlTaVWVxPk97njRcR26sFojs/itB3X2edsk3dFXaoFT7aaaKOQqyGkkAWUEVcMNyeovUyaiiqw7z5O69k2VKolpPDRL81fskHiOz6MLXpw2aaqkxzwKyGLCpFa9WyLjIPy3RPXTmyXJ0R2qcn4nu3hGfvRxH7zSf0Ya3BvbClS7GlfUekbqXLwyfUaHBB63JZDlmez+bDi3IR/cViBPRogcwuzeDfrSNSDm43999JsgAsDcjn8b2x9Ouo8ZGNoLTtWHfhVTh7DcdqalXngIENpvOtzWdzlKhZcURtzM8uVx/HLve5yK8OohVC14BCSQA2kWf/hnT3AMxUGZ0IjyETkPl/FaghYA5HGc3qWwG44P6RZkFE7kODUfoAtcK9A5FC8Ls1G4SUn8gcRTZqJ+oDMTg7TKPfddXUAY6H3kYSM0uzSGNI+0pF5axdY3aQDO32GOIXvwuUlJmp6Fr6OzXiEGq7giObzQhsZq92yHRqQY36MHI7NYf/40NQEeBuSi2vt6GC5cmARl0xwj9/D9e6tkUuNbCOaAnr0p6m8ccErspnG8QPvNSceSvTjO1TOTWRIfB8bizizLSNFv9Ppzywor6kdXWIWo0G2KgmzVGwFDdF/hdxcaATAl54DnXUxjUs2EzXGEBJYzGVFyNm/gxq9kep2R9ByJsvozo1gbSQUJTAkmAz4gFFdQRpUSripr6DhHYtkNS7NS6O7IWCsydFRGPmR304F5fat0bWqh9ZBn1uEVWSTyBrAJcWUOQd24vgPp1Q2LkNgrp3RdZJrfS6s0QOYJZGpJjQM1jfGmQhIfcYNl59Bc4eQ7DGrw+cg/rT/1XU1dBbmM+/ZYFYI9XrvMfA9fxEhKYfE1VZf3EJhaUm99VZ/4Z0VwCsZMxN+iPp247A/7ExKP6/o2C7bxRKCWQNZjUGXmWdqWQ2iKcZXXL/YJTRJ5Y5ncz3F1uMQeqGAyxbc7caomjQoPxsceXtJcPOZCp1vgCh+dKULz9GEH280O4tDFOiXEatmqKxYaV6FF0+BL9+HZHeuyMyejVHRvcHEdmlBSIXzye4ilgWAWz0o57AwitzELVwOhJYriK4dEhaQLdOiPz+OxYnk5ngUuG8VIsMfpvPrUWZ12V4jRmK5N5tEN75EUR/PIOA0TPUdmlg7S5BatDsNdFQtSVIWL8cp7q1R8S82WaKx8Rx28hwWtLI1uhR9empJnAjoUdzxHR7FCGz3jaDXxqlliyRRpcfbyPTVlGrlZ89hLDBTsjt3BYh3UifhbPoz+SYetQWZ8Fv6svw7PQo4r5cwJuLjUUjuqpK6ixVUc8tpp8d07sHcju2RdCggSi6cp7f3mlSz4gTaCmYfzbklAZh3/lFWHtlLNYFEKxBfbA6gCBuALC0a2OgtfIgbAigj+zTDy7eg7H20os4HrAc5XW5xhqyuMSR/x8HcD19VDO3WViGoGmfI1TAvWckih4aaUalGwOvyQ8M5e/aFEAbxvM9v1OsdNrDI3D8gX5w++I76NTzSnKHsdLIFgpOuJNkAZimMftCXYKcRERMfR1Rim+mnxr5MZmxQgvcxIyacxULUnCEu8Hn6SFI7N4JWQR6Qp/H4DGwMzWzNSAjP0x+rDU6yafkJ+La9PHI6NTSnG6YSQD7OfVAxvZtpg4l1BwmnpnlC8DSkXqmgh7L3M7Aa2g/pPRsbfzgqE9mEsDagZIlm6HQMr5RoImuZ/0yEnBt2ls42bU1on9cqouMBVGnRbk0mzXcpVQTG4OQcY9T+z6G8O6PIfqT91hxbUuvf0wajKqh8KIlgXxqtfnvIqJbMyT17YhLw/uh/Mopglzig/BJjYHvi2PNgJj/5BdRxzqoDC3uKGe76rQFiLYqYasKdm5EQs/u9IM74/KzY1EZFcnv7zSp39UeM8zIZ9qQVxaGI1e+hOuF57DBbJHTp2FgalBDvvUcsNnnWa9eY7D5yhwkF4WS1hSOZqpFvfI/BMA6QaBao7ZkhNLACFwe+Cpi7xlkppW0DW2j4FWmttWOHTKz86mNsx8ejRTmQGpk/6nvoSolgdYiPTQbiUjO1AiuZvssaN1eEqua4H72hbqjKtIPXk8NNacuBHdvjXCzEJ4aSOxRa4ONvrZ5Tm4MvN54FvFdu9Cf5bX0B91fG4Pq+Fi55WZwTWarLBDZj9UZUQicMA7ZnVqguFtLZPZoC9/+fVB2Whuh1aKQAkna0wrLs3RkGbWwhmIqfC/CZ3h/pLM+8V2aI3T+W6yTtWOGNaxMCJEeWjCvNpQdOwS3Pk64OqQHSs9rjpkySDMEOuKBbdD6MaUKP1/4DxuI1G4taG0QmN99wU7T2HMDY5Ku8oFVatbe/QgYwGv7tsTl/q0R+dMSPijblCSQVoUEIPKJJxDTqRXcRw9E+YUrRjlqI/ksUs9up8kpM782D2k/L0FEl7bw7t0OXp/No4tiLbW88yRRQUdIlhRNW+20kVsegP0+78H14hPY4DUQGwhgxT5b/q1ioBsH8Tp/+scapfYm0C+Pg0/KDoqEcjOtZiwSNep/AoDFNNpWxoSymbbWI3rTLpxuNRi59w014LTWCw83/m7WQ8OR98BwlOqoFmlp/UYtrXnk9IdH4tLDQxAy7RPUZ+ea8hVNVK+yWa615NCwc6NJv8jXNdueij3VGVQqOhyrmAytXaWMUWnLR9ryZfDr2Q1pPbsijL6qz6RnUJceYe5XHEMJmVqGMWwZ8F4wBbEdu9D/7YILfVoh/JdP2egSFBKwZfTJtUdUjUxhPr/0win4jlIo5CMo79ISJTRDA/r2QMn5g3x2OTRMZp0HbK27lWugXTO0AL4qMRzuE16gsGiHxK5t4PvUYFQFECBkIAWXaOVRNQWAoUBYJMLHv4JLBLvX7FdRn2NpQk1J1VVSS1eW0621AFx8+gi8+3SjMOmBa126IHvFD6x/kRlTsIIUmGtYt4un4f7sMwh26grfno/g6tyJrFMUUVtmYgCkgSt9vRA6bBjSOrdDYM8uiP/ya7Oskl6jOVVC/rfm0JEehdB3xiCk12O4OLQv8s6coWVj0ehfS6TV9X8CWi3yKkNw0PNjuJx/0myX4xLoZFYSOROoLkYLW5uyb/Dtjw1+TrxGG9URyATwusvP47jPt+ThdCPEHLtfWsLCkf896a4B2IrR5TsKLbMNbX4RImZ/gcC/9kc+AVxCkJYya044+yFqWwK4/K8jCOKRxmS2RqKHw+ee/giZ+gmgdcINSQMtjtjcfyZZ1xN67AzNUUoh1AhkRRQI2YmwJ/giedO38BjVE3E9aeL2bYW0fvTzaOaFvTcDFRcJmKQ81FdSf9HcVWTTta8WI6ZDO2R1boPLTwxAmd9FNrSCDG0noPgAnTaQmQ6btw/i356KpHYtqX0fo8ZugYJu7RDaqxOiPp2H2rhgoqmQQoGwZR0FRRvJZlqn8E1bHoKXvI/gri3NHlrhTvSF570Ne5gXJUM+zVs9JwulF91o/k+Gd/eWuDK8G/JO7+X9LI0FmW6ggKipZnk0k2EvRNKvn8Ovd1ukUgCF9+iCuA9moj4uwIprzqPejAtC2sYf4Pd4fwK8HXy6d4XfG6+hItSPiCVsqyoIYM2K0lq4dA4hg/sil2Z7cu/2NLH7IO/4Hj6/hM+lwJCPkp6HzJ+/Q0C/VrhKQRb64ft0WQqMtaL6NWkS/eoLkVXqhYN+i7Hq0mi4yrcN1IKEAWZTOi3Md/UZSRBrb+fe1L7SzEPhfHUUtl6ewXtJC+PJSz1oLP3Pke4agGWKCcDSeNqsW6PG9X6x8Bo9GRH3DETxAyNg++tQsw1t0f1WLqF2LpDfS1BLK3vfPwDXJn+M+qQsS65KK0ga0iwXKP+ppM5kPaoJjjqZ3jpwm1/W2sqQt3EbYt+ZDP/nHof3wK6I69YKRTRxdW5vdvfmyO3VGX59u8Bj5DCEzVmAMl8/lqGaAMmrliOiQzPEd34EIe9NA/JyaWaVob46H0mnDiNw4Tz6om/Ca+xwRHTtjGL6vyU9HkN2r+YmFjqjZwdEOnVHGLVb0Ly5KPVwZ6mauqkz88Lyt2uoAWWkFp2nWTy8J+IpAHK6PIywHq0Q+NJTiFg8D7Gff4Twd2fRzB4BXwLoitPDSPyB4CgiOGTPa3CLL2JAW2oSotf/ivgPZyJ4VHezN1de5xZmkz7vIZ0QNOkFxC2ci7hZ0xD88hi4DWgJ3y73wYt0uTZ7Dmoi4tV0tpFan/5xKYWZNJ4WTgQO7G7OjcrltXG0XoIfH4CCFV+h4sxBFB4/hIRFixHQuxf8O7eCF+tuCw8xQqpGu1masYKmTGxznc64yEOWzQd7fT7EygtPW4NYQU5wVqa57Ow3smFkusGk9ubn868iKH0n6ZVrLKD/kQBW0mimOkbMWEIG0kCKbMOCIx5kiGcQ+yBN6XuHoYoALr9XkVqDCF4FcAw1vm8gvwub+inqUrKNFV5GhlYRAvBtha7xJk3JaKuZepqPGh3PkSFckofwKfMQ2LYrYp16I6VndxR06YTSzh2R17UDgdYRmX3aIH5gG0Tx9XzPtohaSzOTZrdS8rat8OjyGHz6kWkP7TaugnwwFMcjcN40uBHcsQRcnNNjyOwtrd4MqX0eQqbTI0jr/Qg1cTOUdWiF1E4dcIYmb9BPX0nSGAEhAVVN+tnrtcyRWqA0BxErv8PlAZ2Q0a0Z69kCCTSnQ53aw9upJQL7tIN/p/Zw79MDcUvfo/YPJ8vRZFacqOaGRS7mzFNncYC+d2ibR5DS4WFzwoOmv9LpB4dRqAT0bIegTh0R3botwlo3w5W+HXF1wtNI3LSKfn+G8XlLmKvob+osJLkkanjiVlec7NUOUcP6IW6AE+Lat0Am/eGEjs0R0787AqidfXt2hnu3NvB6+QmUuZ1jp2gjf8JD7lCTA5jFk46aqzUj01UR2OfzKVZdHEuwUvsG9TBBGqv8B2JNoOZ8+1ITD4HzpTG4FLmCdySxZRSe7AOJPoqD/2kAJtjM9IwihOpRyo4qIwXMYDH5MeX7jTjTegSSHhtFk3kIyu4dTK07xJwjXPDQKPjcNwBRs5YAiTTneK81MGSVfNuJvKFjL7XmV6OqkvjajLWmOBceb74DP/qkEb0I1B4tkdqlmWHqRJqrydRm2Z1b87vmSGG+rMX025azQIU11CP9/AXsGdITp8ePQXVijJpsdXNBHHwmv4oQHZ3SlWDt8giyOlHLUdNpxDex62OI7fEoy30Exe3I6J3b47L2n179rWFqRVtolF0j0IKIwjDN9FBZMRLXrYDv2MEIoT98TdM5PVvCu++DuDqwOfxeHIfsLZonzzfMV1FHDVxDYpPmwrFSpocHTrz9GgKeGoSIZ4ch+IWRCH5+FO8lzalx/V56AiHPP43QV59F1OLZyNyxDVXRSUIsm1fHUrWrpMaxNebLemmQq7YaCUcPYffTo5C6YTVKjuyF/9uvwrtfVwR1Zr1IT3cKB48RfRA4fxJK/LW9D+vFOkmwWK0j8Zo6sXDhT7JBe3FkVvjjoO9i+rfjaDL3ozndl5q4H1YH9jI+8drLo3EkYAGKq7XOVxs4UAAYwaLRbeU/oI53kO4egEk0RQhVkYoyBxUJpJF4w0u5xfCf8yWuPDYUmQ2LHWQypzw6El4PDUHY9E+NzySSCfQKAdRgxx2RkDfJfNeAjzSazj5iUXRXS+Dx/RJcemYA/F8YTFN2EMKfHshMgDw9HNeeGo3ox5/AtbFjETz6cZx54VmkeZ427KtIqaqMTCQf2IvMq2dYvrUzg8qttxfB65dvcOGZ0Qh8djSCnn8KUWPHIW7M04h+Yiwin3wcoePG8DkqfxTCnnoC5/k+8+i+huqSWajdBA7FRddQglXSBq7WA+wlqAr0QfradYj+fAkiv3gPMT++j6xdK1EbFUSgab8rTd1Ig1dQFjCT5ppiMnPL9jJUZccZn7823g/V8YGwx4fAHheKmphQ1MaEMfN9bjytFW0yoPYwS/CycXX0n6trNGWlUd9K9mclXXcKxbx8VIeHoq5Ug4z8nBWH9KN7EPnTN4j67lPErv0WhecO0s1IZvvKKUxZL3UstaTZDdQ8qSkT66rBJzPYyaob3ilBVrkvjnhpP6yxcPUaThAPoTbuD2ePkdjtNhu5/F02Rg0FvXV8qhquEzPofomR/gTpLgOYOkShZxqHr2RH0R/T6fU0NFETlgi/MZNxTVNL1LppzP4PDkHIjM9Rn5iJKnJduRhPHUBimvBCq/DbSrqH/chOtBbum1UqNtbPboO9MAW2uDDYxbSRIaiJCkNNdASqY2JQHRtD5g5HVVwk7OHRfE1CeWU5bASSQirtGnSq1PytTrynPqokw7B98rwqCnNQSR/PFhGIikTeq6WFkZEsm+UTJNWxIaiOCza5iuApT+B3RToNQcwsv1Ijn1oIIJ+Y31KFVldXEM70PYUmzWaU89VGg7aqmMQUcKuo1wh60leBadbuG7yP9dUCBUnQumoxoqVNNNssE1ifDID0h89S0XJZzGJ1+rjStKKbWdIpCSx1blZB2YyALuNnE2fN8o1vzHqaPhfzm37XQFAFW2LRyl7NPtDCEAlTtvFOF6LcOsnorTDPEAHVfo1/CJx5FddwxG8RVp99Eq4+Y+DsMxwb3MYjOvs0fxfg6WpReysWXQDW3ttaDNJApX97aloAG5XDhrKZiojSzoXyGEx/SPTJJJTmEAORufmj+UpxsrwNpW7+8Oz9MmL/MgL+DwxH5NTPUJdGyc9rZHrLdHYUI7Y25d5xsuqp51r14J/bTKyGaY5WXpmFGyxL36nNxi/nZ7Lsv5BUud+y/pqkZwlA5l/DVw1ZSd8JiEaX8UsTEMJXfW/aLBDL8qjRNJqAbUhg7v99efpeTbF+UB1UrkrWr+Yr5uslm8t+u5yfje+pX35L18tt+KDQx+t33XhhUyYjtdkzrIsWOZiBTzOXW4fiqkgc9FgMl/NPwOXSi/BK2kyY5lGwqO5sl6mjVcz1ev5JUpMD2BCIvSD2MnOZhpHV6Q3ynVLakvpkHvl3RGQZmTGPGkN35e47ja1dnoAPTeq6xHRqFpZG2ksTSD6o59XfIv0f1deNJXWZLAVlaSTzfFXgbzr3PyOZuXISUUJQVFcWoP5fTuJLM3/LtkqP6lV9amQHuauwMgAH3BfidMgPKK2nJVZDU9kw3J87NSmALS30WzaI08gEzSmzyRpNJLNtK1nGHABtfDuaZTWaTyXYZWYVlCL1ki8qkzJo1hIq2oVCElOUVnnMehGg7yZ5xeDWJI4ZPDfPF4j1vZr6n5R+A7B1wr4MQjH0/8tJoFW27ATr1QIy+5CmXV1dMQoqr6HQHkdLz2YsEx2tw0v+1KlpNbDAquwALnO9CSzmexHDmtCkb9TgPzWYcmY0i9fpSMoq7SbBongl79d0j3w/+aoO/8giPD/dXdryuZYfaHW6wCtNbPx35v+EJHpZmoe0M7RnzRW1ZZef98e3wgj1f1OS0DKBRMYHFq+RB6UY2KdyjRXHXaulh1Qq0hVmfzd+92eXzk3vAyvrhWDTcjv5whp5riJ4TcST6MJLpcWUNaRRSjgWEQo5fE3mt/H1pUirLUNmTRE/F6GQOqKSJo128ZfX55Cmd5O0JgilkpaEnRBgB5MPjBZ2mNT/CUlMrP6wFkqoLeRcO3uhRgD+T2nFnSXtnqI5f4WG2thWOwWWGWiThWeCmyWWG7JBMHtXCzfuKpfdfmpaACsJvGQUaUhtbKL42By+phlwVuJaXT6ulMVhX4Yv1saexbKgfVjstRGzPNZhkpsLJp5ZgdcPf8e8FK8e+hpT932H49EeBIrD/NbyNoL3LktGbdWjiZRcCpE8s7OGBtUoSIjk/wRfSUkks6LQalFRV0Vfz4ai+nLElqSiqOqP2Uzu90maX5rvrvaf2k13TPH4ueQj7RmSSV4qpxCrp5atr1GAjASYZVtZ3CsA//mFWhMDWOaZpZEUuJ5A3epTnoHdSX74PHAXZritwgtHv8CofQvRc+s0tHJ9HW3XT0TXtZPQccM0dNz6Lpw2z8HgjbPRd9tMdN85A8/s/AQHUn2QR11dKR+aRDYa5C4xgOMpksVnylLw4cGN2O13xWy5Y7pXqlj5T55MDdU55FEdOK4VxJG1efjhym6MX/cJ/DOtA8UaS7rN3K8/DU294a1Jv/+s9Pvvqqj5tLTSGtj8/dV/YOKjtM+ZYrX9anLx6bntWHZqJy28CmMdanrMRAqaf2b4lZnv1fA7Tb9v/O9SU7W+6QDMDtGmbfH2HOxM8cAivy149eS3GLljEXq6zEQ7l8lovXESuhyYi3Y7Z6Lv3vexIGAH1sRdwv6UIBxOD8Op3EhczIuCe34UAkri4FcWA5/6VHwTdACLz25COqWmsXAoHAWof4W+jSd1mjQqy2aupr9earejhE+6XBaPp458g2E/z8OBcF/JZ8tjUPzvn0hSiw3N7hlmDILahGB1/KuiD6P5aYU+RtISmnvBFX1+nIrP3HcgpyEktLEkN8emxlaSPrY6CgBr1ZFZUmwsEL7yZ7lGfGt5UewnG01U7eFdTGFxPN4XHxxcg5AyrejhBX+A0NMQiVx5WcOa767gB50WYo6oraxCcE0WXr38E7p8/xrWXNwOG+lgYgsa7m+ypKZJgasuLF88JatHR9YfjPTEKo+jyK0mBdkX8sfFS8p3IjCaVAMn15XgvePO6L5iKtqvmYy+m+bgpSPfYualtfguaC9WZF/G69c2oNWW6Xj9zHKEsWutWFqLIbSqtYSNlJ7VwJVOp9uQeAEDfpiKRcfX0fxRD1mEUdxsU7OAylNdzOAjn6G9jxUucbk8Hs8dWAKnX6fh12tnkMUrRXAxofZDUmjenyVJc5gjVTSA2ABgx8ZrNfR3K/gaWVeI2RfXo8fy6fjcazfi2Q9mq5+bJMOE/Jm8ZrYeKyWn2Vi+NhLUOVVWlJIFXPGgShKYNeioLQPO50VizNrFeHHbVwiszDIDgebCJk7qM+12W04alLGO5drInXXQo6LrcjH14q9o9etEzLvqjCRaH2ZMQG2zbm+ypPJUD/GSGTyr1bnK1dia4A6nX2Zi/oHVyLWXobaCpjv9b4WUaCzl3w7gtLpyfHdlH+ad24CV1KznimIRU10ELfUuYz5QEIDee95Hv52LcSg7mIQm41NK63g6O7lDcbU6XUBRMiXUsWcKr2Holvfw+g52fCE9aBJDgtsolz+AAVSk9JApmw9SZFFARQJeOrYE7Ve9ie/99iOGtSwkp5hrTATEn0sDC0UyUaWFzflRBLDqCIJY4aNx1AOz3Tajg/NsLPbfSzeHrokZXbwFQcVd5DKZoHnsI2m2+ir1nfS9BB6FhOkUc7Who8SaJqpiKjLw8r6ltMLmYUO6H3J4kSGXEN7UieVWsv2qp+a2FZxTwbbH1pfgHV9ntFn1BmacXY3Q+kJSQYOs7Ee1QxZBEyaRQdON2ktbjZXbdzLTH73Xz0b/vR/jSkE8yliv2gqbsQ6Mxy2gS7DdZmoyAIsGWpOrQLNcVlma1fRRA2/7lyXiuZ2fwmndHKyjia1t2GppnqoB1dVaXCBwssE2GwlrQ2hdHp46thROW+bhcFagkeSKeJKuU4P/iAOwZNqZ0wwoVKSRAuuy8PqpZei88nV85rMJKbUlyKuzocwMfPD5aqCZ2mrg3D9DkjYkgDW/a0YMNP3GrPn2dLLVJ7670WXVLMz23oFoiithk/adue9mSYDTQK3GNcooCGrVR/ZKpFE4hxSlsL8tX9JsvEeNXEv6aPovhXcsurQO3X6djm+jzvL5rBdJpXnXO2HWf5RMiCnLrVafEJgKFY2rL8OcgF14aO14vH3uR0Tb843Gs7H/FEZbV6Vpo1sIrztI4qMK1UExrOwFX3syxuz/GD02zsKGHE8qtGrykGU+69nkbHPPnYzrNO0glubUWAdVW/5RFZminJ9jqkvw6unl6LJ6Br4PO84GUPqx4pqDE3BlOpvtVjUfTLOngAzxqfcudHCdiR9jTyFNDFJF3Sii87J/Ze/nWyWRT+VXUHOF1efjHQ8XtFj1FhZdcab/nceusPa2UuCJZA350Wi8ppbg/1ISgKkNFZwhANtJtzIKxGxCdUX0WXRfOR0zTq9FWE2haaviU4XdW7GwRRO5LSxbc6PUHuk1Rfjo3EbM3Pk9omgWl5IudQRQXSXdH/q9MhnXJJxFrzXT8P6VzUhijYzVQokhYXALeXHHSfU0gkHB2FWV5CsbloYexaMuU/DCia8RZE+jaavfLKGkGQRr+qxpKyMgVpmN7auQU1+EGe7OeGTt21gWfsTQyUbmkRJyPJa1MP/upB5NCmCZLWZxAushPzKfVAql8TzXZyearZ6M+e5bkMmrRGh1pgS/ri3hPWZRAaWWHP2N8e7o/9MMfHR1E/3NCpTWEcAkhhhEwDHgN4Rv+lRJ8MZRUy0K3IM2KyZj1gVXxNUWoJJmvWSlAvBlnhqmZ2bV/1T4dZjQ0sBa2SMNXEB22Zbqh94u8/Hqoe8RUJ5JRmal2UmyJKyW3bwRsi/UZzoQXDuQpFCrfeWxG72WT8OKwENk0jIzLaVtarU1kba+v5h3DaPXzcPE/Uup9XKMma3nmZVgLOyPmEUwU3pVbAnroNDctTEX0Wf1LDy7/0v42tJpWtOyonAR80n7KdTXrOpq4qS2VbIO2hppbdgJdFs5GW9cXEl3hYY1neMaKirVVXS1qKA6sE7m9fZSkwJYiw1kkhmLkll+xsroc2jvMh0vHPseIfYs+hySgPJRaMaIKdihGgRhi41UOlYSi8HbPsYbe79HvC2LF8jEIejpd4mBVLY5ZoRAU3NFAEf+Z5N17W93WtJPb+XjleMbWgltnGfinVOraT1QjvP7coV1NqhdeX6qv7LsAANkvpr0W7HX63fDr3+TrCf/doUjm9T4LdevUR3U5TdepwETSRbtPSYflATjt/XwL07ByG2fYvieL3GmPNEMFFaXk64EksSgwK5/v08GZNbDJNl4obX5wRL/fei2ejoWBO1ABOGq8QqzpJK/ax/LoGq6Hnu/xNOu7+FqfiRvpUNCd6mKgLGxA6vJ3JqPvrH/HOnG942mhgsau88MjtH9kUDanh2A7utm4ynykldRrDGbC6lQ8s0e1Zr3JQV5uUWhv80m/c2Hv0/mp5tdw+/KSbQT+RHo6zwHY7d/Ao/KNDNQa9wHmqcavRdZLaqrkD8BgGUCa7Jccc30EnEiO5E0OjAAACqnSURBVBR96MP22jEHpwpiDBGh3RDZAAcA1AqNxqGyEjH1BXjx1E8YuWExvAolr6RFWJIYkZ3uGPHUethySk4xn0CvUwO0rE7rPeVHS1vcLOknaX5dqxi6mvpy3q8SWDVml5iT6E2f7eUjP8OnKp+sycv4eE1HmKV7bKNGeIvp45XwsyR4DS0HhZjUGI5Q5j0sUO3VYndFkGnhhuomy8NiXlodtCLMyfQUTvpNjKd7dK8qpGsMiHS9rA7eqzZr4/cyPl8bxWsQpo7mmp2Ma5eAk3w0/UADmv56Rl0hph37BU5r52AP+6OA9+sUf8PsTKyqcV8EYrPGWs/lcyQk7bR1laW0SGhj/jnHn0L7bVPR9/QH+CLlED732YKvzm9EYF4yf7eCdpZ57UXPFW9ha/wlMq34QeazgKXzkeiCsJKaVhGY5a7IrDWRYXwvOhrBdLPEeslvVESZ6O0gudpUbuhcjats58ht72PolvdxJjfS6kPeoxF47YpttLAZJmb/CfCaWqNG1o6mpg/1eNGngUZWd7APRBw+X/0gkphVVBJG6jv+JteKlTe3xVSl45X936D7pvexNSecyszIFmOZNmVqWg3MmmvrWDYRfhWpGHfoK3RZOw2r6AtR97IjWXuCV0HiAq+AJOrotDtJ7q/8DqDT6plYH3OJ3SxzS5P+8ntllpOh+CriGS5W1v3M6hyzPI6gtIL0b00l0VkSUP6PjuMsI4hzyF5HcoIxYP0svLrzC3iXphqG1CFgIrq1ClSmDzuMPVGrKYpqMkMNs9az8vkaiNDIo6ED7+GlvF5118pdMgjrqu/EB1bTxYz8opLUoIYXUwrA8ib4Vr+aLBALwMpmnloS3EbmIzEEVtWxUsKtoWwxkDaSTyR8loQdQO8V07Ey6Ci/4/38TXQX+XiplflZXWPqxaw6l7GiBaRPPu9JYlk+tXn4NccNXQ7Ox1/3vIOWu6ajp8tUPO68AO9s/RbeWTojF7iYfA3Dfp2HmVdceZ+Ok1Gl2AZWSjQoJ0B1WJs1zSVaUfAReKq8ttC1Yu1EncaT+tmceUQCmflkPtSER/I+3RlQloBn936GfpvmYkeGNwUW+Y7tkXViRubJI/Lj69l/inXWSLW91s4sYayyLaGgOsitUF9oRFn8aUaV5capy3iNtKzqImunQvWnEqphWfG8epHfVnRbPhXfBGvM5zfaahyhKVOTAVjVkgaTOMyrK8ZUD2c87PoOFnlvJzis3RWlPRVLLFAa85M3qVEi0PHsSPRdPR+zvbYhTTKT12hUUcwl01xSVCa33ovZxKRidt5ufaFOaujYfwRgw6QqQ5kAELOfKAnE0D3vwWnzXJzMDbVYqIp15bXSUOosAUAMqMEhgTmRvnEiGVtTZBaAyUjsXV0nCW0qx86uYaddF1jkVaMl+VYCQhpKnQ6bfEhZLlYbjaDifQKwYSS9M+3kK69TG0QT+evxfL7Ms3reqLEEzf+yVOzL8kOvNTMx74wzUuiRWRaB1U+yDBoeYcpSPZXFo9K+mubIYVv2hXph5vGVePL01+i4dw7a7JyB588vo5txAHszfOFTmIoUanrt9xxiy8Crmz/Hy7uWwqcyi+BXPZj4R89Qu4yAUrsIHmliLe23BnR4Aeutf2rzzZK0oCwhgdGqN9vMulL3IqUmF2+fXo5mLpPwc+JZM3Bngjkq1Td8hKQqta62KCrhb/LVs0m51PpCAp2WWDV72kjP611n+sxBM/WZ4Rn+KCXAogy9ilnjAvOrxI8d63Pc0WzDVLx9YgUS7YWWtGQh2p5XNGjK1GQAFig1UqlmuESeYAPewqgTXyCoqmH7VzEuGyAJp7himYGSRmLCkKoivL77Bzy59XN41GTQD7UjqiIbAeXZNFUt4stXFgHEqJqO8KvOx850f1zMiEAJfWQHcI1kFpVvltQ5NAvVMdKIqm9kZSZeO/wZOm56G85pV/h8lkSfrVamPq8xZWpqhDfnsIv8y9LwJa2Fp09+hwn07c+nBZkOriazmOAFSmPFgZsulenPcog5IzRMmWxQQk0JfvU5jj1xChOtRLWOg5F0F4PwmdJYAqy0tNpVyTZWGVO0msxSgfCaTKwJOIxXjn2L8Ye/hWfWNdKJmqSGeo6vcfZsPL/vSzxxaAnO2RPhQYtoS1YAVkRcgHt+Aukq7aOHCVhWn4jORqjyvSwN+cqrLhzEyK3voc3mtzF4+1zsydQUYCnrZfma5aosGbmAVsxsd1f02jAbh2jJSChHVBchuDQHpUZrWkxvTHcSQqEjgdWZOJIZisvsQ42UyxwVnY0vf5PEkkgPXqdrhDJWWkepZvOJH3tsQjuXKXgvZBdSSSO1ycZnaWcUM+1HgVxDa0dhpH71Ofgm6DDeOfYzJhxcik2hp8m/FAN0R3StsXhYvLBnmIVZfZxDHtDYjtw5SWkJ6tD6UhwsDseFvBBcKA3DuKNfoPfW+ThbEGGJIqJWFrssUFl+TZmaDMCKeFFjLuZHY/C2hei6dRb2Zfsb6cV+MZSQ5NI1MjF1Al8hGT2FnfGZ5z70WzUHW/N9EUQA/+p/EM9vX4KXtn+D5EoZQWTiKnlQdYiy5+PrgCMYvPNTdFg/G89v/BShRVoqYWkkSWZWhu8aT2JO1bWKWZuuJ7CGH55dj14/vYGvr+1BJkuRf6n5xHJynaJ6qmRu2avI0Ha4Jrph7OaP0d11Nh7bOw+PrpuMb/32EoQyB8kgbKzY2zc3EZu9TiOpLJeg1vGcdcitYtnVlUZirwo5je5LJ+NH/xPIIDNLc0sdGt5lEwyQWQcxkgIyymoqCBJmEvIoGWXC/i8xeM0UtN01FW1d38D20GOseQWfU0YLpgTvBm3D/9kxFSO8lmPqRVc8tfFz9Ni4CO1+mY7X136O+CIKVj5LWkx0k0Y22l80YrvrbNTqfGY0a/uWrzOab5iI5RGHSQ/RgjdR/ajO2bWVxkU4E+GG3qum4tPYg4ggi2+L98Sr+37AS2s/g19mkhEOApPl91ZiV/RVjNv1JXo6z8PYFe/BLSbYtN+MMRgiNJ5IDWZdo3oSVBRoWaz96rDj6LR2Mt689CutkmIDbFkS4j/RUhFPFXR5tOLtZHY4xu9ehj7rF6DztvlosW4q5p5bS/+YthXdI4WA6gC3gJQIhBdm0ASXUK7C6YQALPc9ikjyoI39XMiaHEwJxHN7v0XnrfPQefd89D76AbptnAHnsBOGX6rJOzLhtajHmM8Smk2Yms4HZt1Sa/Px5okf0cp5Cr4NO8ZK09Qxa3zJiAIvrxGjaLG0JLFW9+xJDcXAjQsx89p2uBS64fXDS9BpoxY6TMb751yoXcvJljJ3bPAuScCUAz9iwLp5eM59BdrunksmWYqEKut0PjGiBkc0T3mz5PCFdHpBNu9YGn4EnVdOw4ILrkivLyZj8DcSuYKdbxia70tqNKdYjpWBh9F7/RxMO70ChwtC8GHmaXTdNtesrBKjSENL3BzKCMMzzh9hwq+fIKQ4FcnUTis9j2DJ4Q1IsOchhqbe83s+x5ANC+FemIzc2grWSV4XBZCpo+E/fqc3lkCy1VeZKbhtyR54fMvHeHbzJ9iQdhXvxG1Fp83TcTbdz2jMTObNWZ5otf1dPLhrJoYc+QxzLm3EphgvrItzx4JTrvj8oAviy7UuRwLCFG/6x2EuGu1jV5srsS3VG93XzcSb539GVF2+YUIFY8gHlBWVz97xsiXguW2fYOLZ5dhaEYi3+Np+0wy0pTacuOdbXCvOMtpQWjmYlsFHZ10xdtVcvHx2BYacWIqBdJ28s2JYB7ksMqBZeKNJ37NX1Md8q/oquGR3sjf6rp2Jcce+hFdlsuQfqo2w0NX8REWhs5nlkzsnuOGJ1Yvx5pZvsIH99lNpAIG3AF8F7qfok2YH+aIa22Ov4unlc7A+9jIuVKVh4eUNGPzdVLyx8Qu2IcNo+KUB+zHQeQ6mHF+Ob+NOYUTgKvyvbZMx6eJKZJGXNNptp2WlY26kva3ILNa9CdMdAFjkYcc3vFMyJhdfnUMPocPKtzD+3K+IqaWeIRGlkapqNCJq+TpiEDGMTIn46mK8cXA5+h/+GBOvuWLYvvcw4Ogi3LNnCp69+jN/l/mtlTM2HMsNwZNbPsKTOz/BRhJ9dYUfeuxcCJeYS+wW+ZGWn6nRVOusVvYE/yvpxZE14KHwOqXjad7o4ToDo458Cd+qTCGGXKnRSEXSsByaSbU0ueQrrQg+hq7O0zEvcDs1XCmlfiFmXV6DEesWkEFTTHnylQ8QvH3XLcJTu77GxbxYxPLa9313oNfymVh0Zj2S2ZU7466g+5rJWOSz1UjpKjKXGZwhHaUBVTsackaQGLubZqX89L3JXhhES+Xl/T/BQ3tDk+VeurAcT9OEjqalon07t2QGYOihj9GX/vwvMccRYEs2jKvN66Upi+pKkVdfRv/WZkxJCSgNLIrLFFijNlgj+XYEV6Xj2X3fYMT69+FWFG/RlzQp4eWlEi683k7zcZ6PKx45MBfvBG/EMweXoPepj/DIrskYeegTHCkIRy57XS5FsC0bE/f/gF7r3sWvCWexl7py2LFvsMBrlxn3MOMIGgwSo98kaURfUkcuhmjlU5yOcVs/wYBt83CwIIDU1u6YNXQRKDDU4eS7eloJ5Sx/R7ov+ri+h6nHVyOULloyW/RdxEl0c5mBrewTjTUIaAczQzB0y0K8dOVHfJV9Bv3OfIm/rH8bw7YvwuF0b9a6EEu9dqPX6mlYcm0/eaGI9S/AMxd+QsfdC3GhOIrlCLisC/uuRjHjZEkpD8t6UMWaJt0+gOvsrIgOqobxf+xV8g1pQuWHovf2ORi6+T1cyo81xCU9mMWY9JZokiioXt/LV5a2WH3tMDrSt2q7azqeOvUllqafxMgjX+DxE8twqTqd12pwoBynsoLwBDXOk/u+xiWa2OdKE/HMti/xsfs+muAaQeQzaHpVsOPFZIZAZASjVvh8aVwT2MDf9F5mXEBZOp7YswROG+bjVE4of6PG1eoQVrCY18gMtldVEM9l2J3khi5rpmO621Z2XpUxh1aE7oPTL6/jJ9+DBhzSn+4E7OCNH+LJg/RJK9NpGtfhi/BDaL7uHTx7ZCl9/QJq3zJMPPgzRm9ZjKAq62T93ydDNtKqln6hpjlsrNSZoiAy1Ry8sfc7hJYVsmxgaeAedF89GSvjLiOezPJz4FF02jobf901CZ0Oz8HG9EtkNQKOJUoDGtXekKTnBJPr39jFaDpMnMKV7c8h5D713Yauv87A6ihr+aQZuVcxLKealpUY/kSKJ5l2Ov56fCYGHFyIz6L24UXvFRiwZyEO5ERQm4FWAX3Oygy8ceB7DFn3PtbnBOIiWzDp5M94iwI8qKbE0vwEXm0t+eQWWqqa/WwsOFY0nWbt5PPr0G7lJLhGHTfCsIS8phFhBYto/28BXUOoF0uC8cSWRXht7/fUoHmkC7Av1QNDVk3BpOM/I65aIwvVFORZeOrg1+h5YD5evPYzOh+fhQd2TYPT7g+wJdUNmkVfG34KQ3+cg2UhxxDPz5qGXB8k5TUZH4UeJJzJOzSdb2ZJyIUziyxk6UiA/gvptgGsoX5JSvmI0lTyD2KrczHh6FJ0WP0OlhGUNJgMQxsOEavQ/Ktjx2jnDSPxmc6VxaP70ffx6KYJeOPM99haHYppnuvw5PpFOE3nP5XX7oq6hI8CN2HUuS/QmxplZ2mgMVfHr/8YSy5sRmJ9CbVOFZLL85BHZtfor7SXAGy0sBhB0pqfxbCmTkx5dWWYe2E92rjMwtfRp1gGRYVhDPmx1DK0zSQQNMUQXJiI0Rvep3m2DBE10sWg+XwNTltmYQq1TTLdBjF3pC0dr+5fhmG0EC5T6xWQvb+NOIZWBFTvDbNxPDsQ6azBT2GnMGz5POyIuMpub7yDlSTsamnmaxAtrKYALx/5BiN3vA8vCp5ctmZ5KDWH81S8QMEQQdY7lhREn24WWm2bjqFnl6Dbjhl4YdenCLcrDkuCS62/hflWw9+ZhXHNqZ4pvoYBG+bgtRPLEakTD/m9dkQ+nxUNr4xo3lCPSNbr+RPf4Z5Nb8GJWte1yAtL44+j59oZWBdzzvTHlewwfEZBMPHs9xjkPA1rMi/hgC2G/PIDptMPjSmzjsnJsRUho6rYWDsSDDdL0pAV1GoaQFsTehodfp2KmVfWk7bkLvKmjpmtlOXHjtLAp0z+NFoc007R9do0DxdKZEnUwZcCdsyBzzB8y3xcKYojZeoMX8zz3IKW22ah3X7225nF6HR0DlrTVVtL10WUPFYQTAtrAd67sIV8bqOYq8Cl4nAM2r4AI3d9BD/ygaY8xXOlJaXYvn075syZY/KmTZtQUaEWqH8t8P6r2vi2ASwzT26ZqC6mz2ejviNo26+dhLdO/ICAmkwUELCSlBa/sIIEU53xI+nUs3FltVWY4OaK/2/fVDx/5Xt41aRhWcwp9Fw1A9upTdQ5h1M9MXLnIvQ9tgD3HHgb40JXYIF27NjwEVwCjpJ4Zca0Phzrhg92/YKwghQDUDGgzE9rOoIVVV3l2BCMlMvmt+1R59CV5s/EC2sQTQlq9k6mU6fYc1kHxsGj9JZ/9cmlHRiwdgEOFF5TY5BMQDxzmn7+pqk4RglO2COKOnn2hVUY6jwb+/KDWGYZlgbtQ+dNM9Fm8yz8EHSUT6nB0eJg9N8wF0su7zBBILdQNKSxpks06l2HL4OO0VybiZ1JXoaBvUpTMGTbAvTaLLPxGhkLOFkUia67Z+KJs1/hqC0Wsz1dMMh1DpkrqYEEFJ4Gyo0nhYjK/5R81aDafI/16L52CramebE1VlcquOZZ+oCbQi8QnMAPUWfxINvX9/gX2Fkehr0FtBJc5+F99y2sdzV8SiJpbXyMAQfmoNXeKRjj/g0WRezEK5s+xrdntyHWnk/KVcEnLxyLd/yEs3HBhv7qw5slWVlymS6xPwZueBdjd35A0KSZLtOJhwqWkI9OjPPVWlizgW5WbwL9u9hjRuCXMS/y2o5HXCdhabTmx9W+WmwmX7ShAGy+czqe81qBScl70W3bXLwffJAKhbxeV47Z59Zg0K6PcdUmGwi0AvLw+rkf8dDGSVgSup8cKXFEGmZk4JlnnsH48eOxZcsW7Ny5E2+88Qaee+45ZGfLLmEd6V7efQ1M4lSQwo4Hny2OoL+1CH0ogY5nBxmQKmROK1PEOTIjTNgazSMt+NdAwU76nu02z8bgo5/hij0Rp6mNR235GO9cXAvFrLhlB+OlTR/gxeA16Hb8fXTYMo1m6Wf49PIWXM2JYieApnMt1saewdjVc7DS/wgKdWYQEaj6WVM4gqsFaI2a6vBrGsTwLqfftfs9DN2xEO6lsaygRsS1DtkaBJOG5Y3GlDxeEINBtAiWeOw2miG1vggfBexCi43TMNV9LVL4WQN1P8edQTvXd7A26gRi+M1c+rY9j3yIHgfew4TT3yOcloIvzeXnD3yKl48vxbUashHreSsAa85czHypNAkjN3+MD85uMMyu4zld0q/Sj5yMH8KOk94aOKvHt+FH0J1+2kZqOE2z/UztP5DuwaWKZFNeDS0gbfZ+s6SorkrST+TyLEnAkE1z8DYto6S6ItKzFv6VmZiwcxk+POaCZPq9p0uiMHDHh+i2/UPspJ/rX5uD8YeW4ekdnyGgPp/+cx7GH/wGL3v8iKEXPkezvdPR68hizDy3FhfigkRi9jTN2PwAPLVtMRacXIWUShr7Gnn6HV0cWkqvEmxJtHomnvseHTa9jW0p53k5Qa1+J80ERgk5iSodeuNblY2ndy8xdYuspXLhFS5JF9GZ4B938EsE2NNNm31KUjFw3wd4eNvbeNt9ObZXBGPg/s/xxqlVfJ6WtwJH8yIw2GUOll87YYRmNp/0aeheNN881bgM58qiSGN1bD2mTpmKhQsXYunSpXj77beNBo6IiMCSJUswbdq062b0v5puG8CaEtJ+UOX0NTLrizHlwkq0cJ6ExZ5b2Sh5rUyqF98IPJZWpGkq0UixGF6diTHHv4TT+tm4mBdGBqzGPK+t6LppLtZXhWN7hg9ed16ET/x3YE7qYTy4fQY+IGi8KlLImDKdgDjaR4t9j2LQpvexjIwaa/Qby1fYH5+rqR+NRssLkRyRaajDzGLqszHt6go8sPkNfBG9n8/W+HaVGeTxpzl4KTcel1LCkVKSTS1kw6KAPeixiT5yURivqsNPkcfRetcMdNz5Lvan+xBQtZT+bM+uTzD82MfYXR6MeedcMHz3p5gUu4cakcIl5yIZmsx8+Fs8uf0jXK1IIp1qSD+5ICLWTRLrLab5ktK/H7X2mdxwtRCXiuIxctsizD+/CtnsA5H6XF4UhrjMxgfn19DfLKP2q8XnvjvwxPaPEVxHVmNZOuJUZyvdLCliSgsRxPhrr51F15VvYHm8LAfgWmUWXjmwDG8eWY60qlxqtVLMuLgGneg/OsdcIR1B7UVQuMzADxkX4FacgLd2/oBJh3/Bz/meaEv3Z+z5H3C8NMqYnapzPv9upos0ZgPBe3k9YikMNchm5mt/R5ffAGwJ5jXXjqH5ujfwqt/P9EE1P0A3ijmcZVwpScbhlFAE5qUZ4eYaf8msaluRfMW0/nSWLzrum49mFIDO9GGLaJmkUfhPvroBD9CqeuXSD/CpS8Yy311wWvsuTlCIK2mAcEbgLgzaOg8+FPxF/Pwj6/HoVmnsmZh1in40e1bCIy6WfTRiJAoLCzFs2DB89tlnGDt2rAF0eXm5eR8bS+XRBOm2ASy/V6pfcT0rU89Tk87EyK0fwJemmiGzeofqS2a2mEFE01eKXdZM7uqQo2i75k38fO0gPxPQZZkYue9jdKG2esl3DUa7zMe357YgkOSfSyZstmka5l7bCTdCyrM6Ddujr+Lt7cvw7JYl2JXqT9NGx1razeCUCbVU//OPRnU1rSPAy18v4rt1yWfRfsskDLn8BTZX+mNrpju+oqk75fQKjCPoBqyfg4HfT8Gy0xvI+Bl48dhSdNuzAC6l3vgxZD+e2PMxRpz5BIMPvw+PWhMvhk0RV9DRdTr6HVpEP30xntz2BfYVRWCqxwa03zUbC9MOELxfYSz96ItkBulAzSGW0CKR6X7TRPql0mQbf/YH9GA5m8pCsCsnFE9v/ADvHPoW0fTHxedJpOGbJ5dj1Pr58C1IMLSOp8Z/hb7xDJp76aS5/Ppq+dRGBDSezBQOLRWVOvvqOloUb+CbxEPYk38N7+z+AW/s/QZutniKh0ocpXvTZ810zLm8xgg67SA6+fhytN0+Ey95LMdLmz/CWzuWwbsiC8vCz+DR9TPw9MWf4F6TbKbQDqf4Yzqvf2btQqwPPE1NprlkugwUzBLEGkS7MRkAN5DqKs3ygdvnofOeufilxB176Zb8EHYY8y+tw4v7lmDw5vfQ5xcCatsPFNiF+NBrC9rsmI0vM65gR6IXXtz7Cfpd/BROO+ZQ8IWb8QuXuEtouX4mxhxdCq+yJAqCXDy1ZTEmnvweNM4NA6dSAbx84Rdam3OwtcADP4YexUDXuRgfvA599y3EwvOrKTgVpwdc9vDE88+/YOo7evRodOnSBW3atIGbm5v57qWXXsL58+fN+3813RaARcNyqf4aO6JpMg078yUe2TAZK0KOU/KQASQ9hVhmdYEZPGHW+1Le7VeYimfWLcbU0z+R8fLY9TU4mx+NQZvno936aei9ZT6W+e2naVpMTULf2uMAujpPRuutUzHw0Ad4Yj8BtOk9fOS2CWFlGn8mbcl0mu6RYNFoq0xfcaxC4qR9dY1WE4VVZeClU9/goR1vY+DpDzHmxGfotHUWWm2YhsFbF+C5w1/g2Yvf45UT32FTzDlqzTS8TOC1pFTutJfA3jIXa1MuYK73GvSkSb+7MID1r8NKr6NoQwC3o7/71PFluFSeggjWf+z2z9CCwq0tJf2zuz/GmcIIXs8KkR+o7GAjgE3QyS1SFM3QZ44uwSNb3kabA++j7ZYFePP4j/CrTGJbawkmwDnWDd3pz68IO2K0mgTElbIY9N04B79EnbLMSTKg3IRbTs9UUfvZNI9sx3S39Wju8hb67JiHvpsXY9rRlQipTDX6JbI2C28d/I5m70dwq4g15nVEZT6e2/kF2qydhM7rpmHeRVcEVWabIJ3VCVfgtHkBBf0MDNr7Psbu+RDD1s3FTAqdS3nXDA1NhJ4yzWPrzKJGAMykCLt33Z2Nmet0/CM8eXIp+2I+2jtPwYiNC/DMoS/w0vmf8CrN5VX+R6kRS0xdmm2Yji47PkDftXPxefQ+LE7YjZ7kt7XJVxFQl49xez5D581zsCcj0DznWG4YtfZkLI3aa6wsKYBMWjszz6xAG5eJ6E6N24PWxhdBB3CgKhLD2C8v7v0cobQSVdOYhESMHjPGaODBgwfj66+/Nmb07NmzUVJSgieeeALx8fGmXf+qGX3bGljhd/Jj18SfRxsy99gDnyHMrvABVt2ic6NJQN4Udhlj1nyAUxlh5rsqaoVw+lhf+R3GN1f2witHkb0K0dM8np3aOQsfem6iNvkGE498j6/99lGLxdKEUzTy3yfH4/UqTUzaG16QpjxFZum96V08TDC02jYF/fe+R2ZwwfY0D3iVJ1JrFSGBLUtiLmANMsisy/wPYPSWD/HywaU4mKaQRzs+C9qN9ssnYoLrIkQWxuFCpqKivse3gUcQY9feFDWIqS2gRN6Isds+wwdXtiPIlsN7pXFZITKDslwL5Zsl/ZJNGnzpvQ99ti/EEAqYz8OOQjojn78W0uoIs2fRLP8Q43d/gTQ7TUnepM0SfqE/PGjLIpwtaTDTSCwJtsZo5kiKatIijdL6ahxIDcZzB76nz/4d1kRcIPMqjkzmdR2u5sfiyZXvwzn8nHGZNOCYTe2045o7llzYzXtDaM7aDM21mV00Tfhfr53E+KPf4SXS8cMrW3Ei+xrtqwZ//AbtaqW/+WCSA8AVVTaMo7vy6IZ30Gb7u+i28z28ev5XrI27DI/SBGg4L4k9kF2nseFamut2bI52x5Nbv8AYWljros4Yv3VHqhu6rZqG/q50caJOYtqx5fg24gTpalFodeRZtF77DlbGHSU3VBPAdta22syKPLlpMR7fsRi/RBw1zwoj/849tRZDfpiBXdFuks8mTZ82HTNm8Ltdu8ygVXFxMdauXYvp06dj3rx55hqB19G2O023DWA9VPNtCw7+gs4/0hQO18geTaBbRD8pSbpGFGfgfGYkpbyOk9Q8Z7XpZO0XrWB4Mb8C+7VCx87ftftFLiGtQYtEo5U1B1trtJemfG6WRBJ1hVE4zBo5T7Tn4evzmzDnxC/4lX6lF/0Y+fDqGDO5TuZVGJ3CCFFGXVlZhVyasP50DRIVOsc6ymP2r0zD0is7sPzERqSVZpBlbGYuMF00qKYJaKtAQa2NmqrADPwk8i7FVhezXdZyPZbP+kjg3RLA/Elb96RVF8O/KAHhlZo+sqGQdJbpLUb5MegItc9krEo8y5pZUUShNYV4YddnmE8rRUEj5nAuPlLkuhWvKLRUS+psdrsZQQ4hbUJrtXcU601QE92mXzLtRTibGooICqvyOs3vqz+qjYUlIaV5Z7NQQtNStipo1VYZy0ivLaZLUERKaXCRxWmw4hb1aSzp8nWBxzHr6C/40msnjhSFI4ywK2SZsrQENsUz18mXZl1LKQBTSAMPWmuelcm8UuuWq5BFF2NtwAl8csyVSiMKCXWF1NblKNU0BB+yIdYDbX6dhI+urGP7CWD2g71au5qUwrMkHv7lSWYcQKdQagxHO20eT/BDSjXFkvjXXoP8vDy88OKLZuR527ZtZjrJMQqdn09bifSWK3rXAVzDB4pZtrkfw/wDPyO4ir4gG6JTGG5VlxoSQSPSApaNzKBBE2nzOsWK0iTXgnA7rxGxNKFfpxFlBfiTGBo5UySXgsGVjRKTuX6LpJFJs16T16szFRygUdhSdqKiZMjuJCI7TINrVE/1VTSV+Cy7Fu6XW1kg05SFWYBeaTcRPho2EqPk1ZSiqKoclZX8hg03YXIyQyvssLHuRWyPTHfNWVbw2bpGTK3BAXWaBthU/s2SCflkm60PqiM1Fmml42d0V2QlXZiNizD25DIEkp0UOSVgLL92BoPWzcfx3BDWXUE3lithimoorrFUwQvKJRjZBm0Ho5kGCQkxYz37wRy9os0Y+KphqFJxAemnrY0U3WaW6anOZEwzHUW61tn4O81yBYiY0x9ZFwNsrQq6dff9TXIwuf4W1lVQsJaxbVYAkdn/SrzARkoImxMHJST5Kl6S1SOBon6Tn6/N+EzACj+bA1rJi3JlFLhTTT7Q3LFXeQ4mHfkVqzwO8nu2id/Vsi1mnpl1MJsFVlF4sS9qqJ1FebaW4KXAIoBVvpKU1saNG82o89SpU7F161bDL0oCrwmGUX3/hXTbADZrXdkJpfQJFDSvfYe0672W/jXQ+e+SvtZ6S1Kbmq2agNWp+CKeGJMdoO81+W4AyoaRoGZrVKkNgYuXqP8VLlktU4+/GXVzi2SFU4qsygKQgEwGYv3V38rqZ/GSiQxj1rRGAR+mQAYJinLeo6kIa+COQNCzq8ScWhxej1KVJ9u0it+zfnyUwZoJcOHvYgYt8TMMyO+M9hVzs0zBkK1WVRtNukfBF1o6pwGoGoLXMAbpqIX1P4YcQW/6dC6pHqSlZUUEVaRj1KaPMfvKRlo0DVYOyxGwVTdectNkYpxZHbPKRm1kWw2dWG/1k3FaJNwIZgk+LYrXZgsCgMxoCQq1zyyEIF3Uh2bOlqBRkWq6uk1b+VhC+OZt/326DmC+SlCqKdbqImW+Z7XEI6bCojOvE21Nnxua83vexI+mn7Q6jJUw9DDCjW8Vr1zFvqpimdm8MI0Fl9AfV/de71teo2fr1fCtfmCWsCJR+F+WIwHNfKv5Xcdvt7rmn013BGAtyJfk0zawlUYyk31IPLa10aTvzbaZIiQpJvmkFTma7jF9IzqwLSKm5JO8IxFK/SEC6nvdqmtMGaZT/kHjTY+SqCxJElL+mxhJ8SXCtsl8L6VoLc62Bto0h6zF+2ZhPp8hgDt4QPWS0ibPmvfy86QAVEF1hoSOpLkBp7hFAki/816TzQuvbcg3p5iSyrLWy2pj+RKWZxaC8H1oTQbG7PkYE4/8hJR61Zx+KH/94OpmDHd5D+cKY9hq0VZTaQKT1V6+vWnS9Zp6uw5C3qO+kACTByxtZdpkBJEVnqrrBV5NsZnfRCjdyE5VeaqvZgLUj6K1ssIxtWrrdgB8YxLvGP7g7aZfmMUj+l6kVjP1XnV3fKcqiQbqLw3qqVt0ofpO32lwUbxo1pvze2GTH3mB+tW6Tlll6NlW2aQXBZs2I5BrZAk8tdkaw7lb6fZ9YDWerZBZIcbSPryilIiin26WRAhdqusMMPnBSGb+dmNnNAg1A2xJf0l+Y6CQWDKFxTwCy62kF2815epVrKTT+CUd1Ql6/nUAK+uZhuEEGP4laMw+z1KlkqyyDnifNJmY0lggDXVVeQa4vK+aJqy9ISvqSTt96MR5/aZ6qLYszZRhwKsGKt8kCaqKGzPbpPJGrehS7LkYcHPceXRf/Q5coy4YJtV3WzP8MGD1DKwMPkJmVKNqqP20OT5pxXslqNiqmyb5jTVmXTWpLTqwBqqrEaispzSqPptqs/EOTSsgK+u9tb6YFzCbnUOkpeX700w0a3LJ5GYr1WrCWkS9g2R4h1lAMpkVUniuhK0BFb9zZAewdZ1Aqiyhogg3U01W16ySYpu1maFWV+keI2zIKNqhQ1kH1csUN9qfNwnIUkhVvM98z3KMcmCh5h6WdbfSbQOYbTDUkeKV7BeADa+r78wVjSQ2WIjSvQKlKYMtNquV+JuaK2JaaG7I5noRWoMSBBUlncOXlf+qrGIbS/peHWhYxDxUFeQnfaGPeiaztKqAqTBClWiBl2xgAMj3bKSyYVKxNF/V4aqeaQMfIkY2Zi5ZRVn63rrfei/hI8ZXZonmVeAwHMSybpakaeXjSbIbFNHGK6+xm5HyWWdXYuSmefCr0PAfEFRdgLE7v8KkE8tNdJgkYD39qzLWS26AzM1/BGAJDAkeq74ilOrH/6Zf+Eb1VdJ3kl6ShAIyO864JrzQTFOpTbpW/dzQd2YnTz1B16gP6SveKYD1CPGKg01ES1MHNtASsg1VMNXjZ2b1mcBtxiGYJTyvC1D9Ll+e2eIty5qQlaDZFv5yPZtFFmp7Q7sNH7IMBy+p2eaPHn6X0m0D+L/pLiXygTBizHS9qagyu1ZcKkvEkB0f4vWzivwpRFRdLqadWIUnty+BZ7mWS/xtEk/9N91Z+k+g3X8B/GdNDQA2gRjUBlKhMv/2p/ijt+tsPHnua7gWeGLauZUYsX4RdmUFGR/eaMf/pv8x6b8A/pMmWXcyzQRa+WCabtBAy9HkYAxxnoOuW6ah26bpZv31phQPE7SggUVtePff9D8n/RfAf9JkAExlqsES+WWaejPRabZcLDi2GmM2z8fU08txIi/YTCsp8MVsvSvV/d/0Pyb9F8B/0kRj2AyemYEfglhBLiW1VSbqKLoqD54lsUiGVkRXA1VVZhRRJrS09H/T/5QE/P+sf8qVjn8p1gAAAABJRU5ErkJggg==';
$sub_company_full_name = 'MUDS MANAGEMENT PRIVATE LIMITED';
$agreementIds = $_GET['ids'];
$scriptIds = explode(',', $agreementIds);

foreach ($scriptIds as $id) {

    $id = intval($id);

    $query = mysql_query("
        SELECT *
        FROM agreement_variable
        WHERE sno = '$id'
    ", $db);

    $row = mysql_fetch_assoc($query);
		
    if (!$row) {
        continue;
    }

    $service = $row['shares'];
    $agreement_ref_no = $row['sno'];
    $sub_company_id = intval($row['sub_company']);

    break;
}


/*
|----------------------------------------------------------
| Get Sub Company Details
|----------------------------------------------------------
*/
$company_id = $_SESSION['company_id'];
if ($sub_company_id > 0) {

     $qry_sub_company = "
        SELECT
            short_company,
            logo,
			company_name
        FROM company_invoice_master
        WHERE id = '$sub_company_id'
        AND company_id = '$company_id'
		AND status = 1
        LIMIT 1
    ";

    $rs_sub_company = mysqli_query($conn, $qry_sub_company)
        or die(mysqli_error($conn));

    if (mysqli_num_rows($rs_sub_company) > 0) {

        $row_sub_company = mysqli_fetch_assoc($rs_sub_company);

        $sub_company_name = isset($row_sub_company['short_company'])
            ? $row_sub_company['short_company']
            : '';

        /*
        |------------------------------------------------------
        | Complete Sub Company Logo URL
        |------------------------------------------------------
        */

        if (!empty($row_sub_company['logo'])) {

            $sub_company_logo =
                '/storage/sub_company_logo/' .
                $row_sub_company['logo'];

        }
		 if (!empty($row_sub_company['company_name'])) {

            $sub_company_full_name = $row_sub_company['company_name'];

        }
	}
}

   
   


$cruent_date = date('d-m-Y');
                                      $vars = array(
                                        '{$tablefollio}'=>$tablefollio,
                                        '{$table2}'=>$table2,
                                        '{$table1}'=>$table1,
										'{$table3}'=>$table3,
										'{$table4}'=>$table4,
	'{$sub_company}' => $sub_company_name,
   '{$sub_company_logo}' =>	$sub_company_logo,
   '{$sub_company_full_name}' => $sub_company_full_name,
  '{$name}'       => $name,
  '{$date_of_issue}'        => $date_of_issue,
  '{$company}' => $company1,
  '{$address}' => $address,
  '{$pan}' => $pan,
  '{$email}' => $email,
  '{$contact}' => $contact,
  '{$tid}' => $tid,
  '{$c_dob}' => $c_dob,
  '{$types_of_instrument}' => $types_of_instrument,
  '{$folio1}' => $folio1,
  '{$folio2}' => $folio2,
  '{$folio3}' => $folio3,
  '{$folio4}' => $folio4,
  '{$folio5}' => $folio5,
  '{$folio6}' => $folio6,
  '{$folio7}' => $folio7,
  '{$folio8}' => $folio8,
  '{$folio9}' => $folio9,
  '{$folio10}' => $folio10,
  '{$name_of_script1}' => $name_of_script1,
  '{$name_of_script2}' => $name_of_script2,
  '{$name_of_script3}' => $name_of_script3,
  '{$name_of_script4}' => $name_of_script4,
  '{$name_of_script5}' => $name_of_script5,
  '{$name_of_script6}' => $name_of_script6,
  '{$name_of_script7}' => $name_of_script7,
  '{$name_of_script8}' => $name_of_script8,
  '{$name_of_script9}' => $name_of_script9,
  '{$name_of_script10}' => $name_of_script10,
  '{$name_of_shares1}' => $name_of_script1,
  '{$name_of_shares2}' => $name_of_script2,
  '{$name_of_shares3}' => $name_of_script3,
  '{$name_of_shares4}' => $name_of_script4,
  '{$name_of_shares5}' => $name_of_script5,
  '{$name_of_shares6}' => $name_of_script6,
  '{$name_of_shares7}' => $name_of_script7,
  '{$name_of_shares8}' => $name_of_script8,
  '{$name_of_shares9}' => $name_of_script9,
  '{$name_of_shares10}' => $name_of_script10,


  '{$company_agrement}' => $company_agrement,
  '{$rta_name}' => $rta_name,
  '{$price_of_shares}' => $price_of_shares,
  '{$value_of_shares}' => $value_of_shares,
  '{$fixed_fee}' => $fixxed_fee,
  '{$client_shall_pay}' => $on_account1+$on_account2+$on_account3+$on_account4+$on_account5,
  '{$amount_payble_by_client}' => $amount_payble_by_client,
  '{$on_account_advance}' => $on_account_advance,


  '{$no_of_shares1}'  => $no_of_shares1,
    '{$no_of_shares2}'  => $no_of_shares2,
    '{$no_of_shares3}'  => $no_of_shares3,
    '{$no_of_shares4}'  => $no_of_shares4,
    '{$no_of_shares5}'  => $no_of_shares5,
    '{$no_of_shares6}'  => $no_of_shares6,
    '{$no_of_shares7}'  => $no_of_shares7,
    '{$no_of_shares8}'  => $no_of_shares8,
    '{$no_of_shares9}'  => $no_of_shares9,
    '{$no_of_shares10}'  => $no_of_shares10,
    '{$price_of_shares1}'  => $price_of_shares1,
    '{$price_of_shares2}'  => $price_of_shares2,
    '{$price_of_shares3}'  => $price_of_shares3,
    '{$price_of_shares4}'  => $price_of_shares4,
    '{$price_of_shares5}'  => $price_of_shares5,
    '{$price_of_shares6}'  => $price_of_shares6,
    '{$price_of_shares7}'  => $price_of_shares7,
    '{$price_of_shares8}'  => $price_of_shares8,
    '{$price_of_shares9}'  => $price_of_shares9,
    '{$price_of_shares10}'  => $price_of_shares10,
    '{$value_of_shares1}'  => $value_of_shares1,
    '{$value_of_shares2}'  => $value_of_shares2,
    '{$value_of_shares3}'  => $value_of_shares3,
    '{$value_of_shares4}'  => $value_of_shares4,
    '{$value_of_shares5}'  => $value_of_shares5,
    '{$value_of_shares6}'  => $value_of_shares6,
    '{$value_of_shares7}'  => $value_of_shares7,
    '{$value_of_shares8}'  => $value_of_shares8,
    '{$value_of_shares9}'  => $value_of_shares9,
    '{$value_of_shares10}'  => $value_of_shares10,
    '{$muds_fee_option1}'  => $muds_fee_option1,
    '{$muds_fee_option2}' => $muds_fee_option2,
    '{$muds_fee_option3}'  => $muds_fee_option3,
    '{$muds_fee_option4}'  => $muds_fee_option4,
    '{$muds_fee_option5}'  => $muds_fee_option5,
    '{$muds_fee_option6}'  => $muds_fee_option6,
    '{$muds_fee_option7}'  => $muds_fee_option7,
    '{$muds_fee_option8}'  => $muds_fee_option8,
    '{$muds_fee_option9}'  => $muds_fee_option9,
    '{$muds_fee_option10}'  => $muds_fee_option10,
    '{$percentage1}'  => $percentage1,
    '{$percentage2}'  => $percentage2,
    '{$percentage3}'  => $percentage3,
    '{$percentage4}'  => $percentage4,
    '{$percentage5}'  => $percentage5,
    '{$percentage6}'  => $percentage6,
    '{$percentage7}'  => $percentage7,
    '{$percentage8}'  => $percentage8,
    '{$percentage9}'  => $percentage9,
    '{$percentage10}'  => $percentage10,
    '{$fixed_fee1}'  => $fixed_fee1,
    '{$fixed_fee2}'  => $fixed_fee2,
    '{$fixed_fee3}'  => $fixed_fee3,
    '{$fixed_fee4}'  => $fixed_fee4,
    '{$fixed_fee5}'  => $fixed_fee5,
    '{$fixed_fee6}'  => $fixed_fee6,
    '{$fixed_fee7}'  => $fixed_fee7,
    '{$fixed_fee8}'  => $fixed_fee8,
    '{$fixed_fee9}'  => $fixed_fee9,
    '{$fixed_fee10}'  => $fixed_fee10,
    '{$on_account1}'  => $on_account1,
    '{$on_account2}' => $on_account2,
    '{$on_account3}'  => $on_account3,
    '{$on_account4}'  => $on_account4,
    '{$on_account5}'  => $on_account5,
    '{$on_account6}'  => $on_account6,
    '{$on_account7}'  => $on_account7,
    '{$on_account8}'  => $on_account8,
    '{$on_account9}'  => $on_account9,
    '{$on_account10}'  => $on_account10,


    '{$stShareholder1}' => $stShareholder1,
    '{$stShareholder2}' => $stShareholder2,
    '{$stShareholder3}' => $stShareholder3,
    '{$stShareholder4}' => $stShareholder4,
    '{$stShareholder5}' => $stShareholder5,
    '{$stShareholder6}' => $stShareholder6,
    '{$stShareholder7}' => $stShareholder7,
    '{$stShareholder8}' => $stShareholder8,
    '{$stShareholder9}' => $stShareholder9,
    '{$stShareholder10}' => $stShareholder10,
    '{$JT2ndholder1}' => $JT2ndholder1,
    '{$JT2ndholder2}' => $JT2ndholder2,
    '{$JT2ndholder3}' => $JT2ndholder3,
    '{$JT2ndholder4}' => $JT2ndholder4,
    '{$JT2ndholder5}' => $JT2ndholder5,
    '{$JT2ndholder6}' => $JT2ndholder6,
    '{$JT2ndholder7}' => $JT2ndholder7,
    '{$JT2ndholder8}' => $JT2ndholder8,
    '{$JT2ndholder9}' => $JT2ndholder9,
    '{$JT2ndholder10}' => $JT2ndholder10,
    '{$JT3ndholder1}' => $JT3ndholder1,
    '{$JT3ndholder2}' => $JT3ndholder2,
    '{$JT3ndholder3}' => $JT3ndholder3,
    '{$JT3ndholder4}' => $JT3ndholder4,
    '{$JT3ndholder5}' => $JT3ndholder5,
    '{$JT3ndholder6}' => $JT3ndholder6,
    '{$JT3ndholder7}' => $JT3ndholder7,
    '{$JT3ndholder8}' => $JT3ndholder8,
    '{$JT3ndholder9}' => $JT3ndholder9,
    '{$JT3ndholder10}' => $JT3ndholder10,
    '{$CertificatesAvailable1}' => $CertificatesAvailable1,
    '{$CertificatesAvailable2}' => $CertificatesAvailable2,
    '{$CertificatesAvailable3}' => $CertificatesAvailable3,
    '{$CertificatesAvailable4}' => $CertificatesAvailable4,
    '{$CertificatesAvailable5}' => $CertificatesAvailable5,
    '{$CertificatesAvailable6}' => $CertificatesAvailable6,
    '{$CertificatesAvailable7}' => $CertificatesAvailable7,
    '{$CertificatesAvailable8}' => $CertificatesAvailable8,
    '{$CertificatesAvailable9}' => $CertificatesAvailable9,
    '{$CertificatesAvailable10}' => $CertificatesAvailable10,
    '{$Case_of_original1}' => $Case_of_original1,
    '{$Case_of_original2}' => $Case_of_original2,
    '{$Case_of_original3}' => $Case_of_original3,
    '{$Case_of_original4}' => $Case_of_original4,
    '{$Case_of_original5}' => $Case_of_original5,
    '{$Case_of_original6}' => $Case_of_original6,
    '{$Case_of_original7}' => $Case_of_original7,
    '{$Case_of_original8}' => $Case_of_original8,
    '{$Case_of_original9}' => $Case_of_original9,
    '{$Case_of_original10}' => $Case_of_original10,
    '{$case_of_name_change1}' => $case_of_name_change1,
    '{$case_of_name_change2}' => $case_of_name_change2,
    '{$case_of_name_change3}' => $case_of_name_change3,
    '{$case_of_name_change4}' => $case_of_name_change4,
    '{$case_of_name_change5}' => $case_of_name_change5,
    '{$case_of_name_change6}' => $case_of_name_change6,
    '{$case_of_name_change7}' => $case_of_name_change7,
    '{$case_of_name_change8}' => $case_of_name_change8,
    '{$case_of_name_change9}' => $case_of_name_change9,
    '{$case_of_name_change10}' => $case_of_name_change10,
    '{$Address_Change1}' => $Address_Change1,
    '{$Address_Change2}' => $Address_Change2,
    '{$Address_Change3}' => $Address_Change3,
    '{$Address_Change4}' => $Address_Change4,
    '{$Address_Change5}' => $Address_Change5,
    '{$Address_Change6}' => $Address_Change6,
    '{$Address_Change7}' => $Address_Change7,
    '{$Address_Change8}' => $Address_Change8,
    '{$Address_Change9}' => $Address_Change9,
    '{$Address_Change10}' => $Address_Change10,
    '{$CorporateAction1}' => $CorporateAction1,
    '{$CorporateAction2}' => $CorporateAction2,
    '{$CorporateAction3}' => $CorporateAction3,
    '{$CorporateAction4}' => $CorporateAction4,
    '{$CorporateAction5}' => $CorporateAction5,
    '{$CorporateAction6}' => $CorporateAction6,
    '{$CorporateAction7}' => $CorporateAction7,
    '{$CorporateAction8}' => $CorporateAction8,
    '{$CorporateAction9}' => $CorporateAction9,
    '{$CorporateAction10}' => $CorporateAction10,
    '{$Case_History1}' => $Case_History1,
    '{$Case_History2}' => $Case_History2,
    '{$Case_History3}' => $Case_History3,
    '{$Case_History4}' => $Case_History4,
    '{$Case_History5}' => $Case_History5,
    '{$Case_History6}' => $Case_History6,
    '{$Case_History7}' => $Case_History7,
    '{$Case_History8}' => $Case_History8,
    '{$Case_History9}' => $Case_History9,
    '{$Case_History10}' => $Case_History10,
    '{$Drive_Link1}' => $Drive_Link1,
    '{$Drive_Link2}' => $Drive_Link2,
    '{$Drive_Link3}' => $Drive_Link3,
    '{$Drive_Link4}' => $Drive_Link4,
    '{$Drive_Link5}' => $Drive_Link5,
    '{$Drive_Link6}' => $Drive_Link6,
    '{$Drive_Link7}' => $Drive_Link7,
    '{$Drive_Link8}' => $Drive_Link8,
    '{$Drive_Link9}' => $Drive_Link9,
    '{$Drive_Link10}' => $Drive_Link10,
    '{$RTA_Name1}' => $RTA_Name1,
    '{$RTA_Name2}' => $RTA_Name2,
    '{$RTA_Name3}' => $RTA_Name3,
    '{$RTA_Name4}' => $RTA_Name4,
    '{$RTA_Name5}' => $RTA_Name5,
    '{$RTA_Name6}' => $RTA_Name6,
    '{$RTA_Name7}' => $RTA_Name7,
    '{$RTA_Name8}' => $RTA_Name8,
    '{$RTA_Name9}' => $RTA_Name9,
    '{$RTA_Name10}' => $RTA_Name10,
    '{$gst}' => $gst,
    '{$cruent_date}' => $cruent_date,


    '{$fixed_fee_total}' => $fixed_fee1+$fixed_fee2+$fixed_fee3+$fixed_fee4+$fixed_fee5+$fixed_fee5+$fixed_fee6+$fixed_fee7+$fixed_fee8+$fixed_fee9+$fixed_fee10,

);

						$qry_ag_temp = "select * from agreement_template where service = '$service' AND sub_company = '$sub_company_id' AND company_id='".$_SESSION['company_id']."'  ";
						$rs_ag_temp = mysql_query($qry_ag_temp, $db) or die (mysql_error($db));
						$row_ag_temp = mysql_fetch_array($rs_ag_temp);
						
						if(empty($row_ag_temp)){
							$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id ='sachin' ";
							$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
							$rowtransv1 = mysql_fetch_array($rstransv);
							$row_ag_temp['content'] = $rowtransv1['sla'];
						}
							echo strtr($row_ag_temp['content'],$vars);
	

                                  // echo strtr($rowtransv1['sla'],$vars);



                                      // echo $rowtransv1['sla'];
                                       ?>

                                      </textarea>
                                   <br>
               


                                   <input type="hidden" name="customer_id" value="<?php echo $get_sno_decode; ?>">
                                   <center>

                  <div class="form-actions " >
                <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Generate Agreement</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>


</div>

                                  
                            </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once("footer.php"); ?>


<?php
}

	 ?>


  <script>


    $(document).ready(function(){
var save = $("#save").hide();
var save = $("#reset").hide();
    });
    
    function change(){


      alert("Not editable , Agreement already Approved !! ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }

    function chang(){


      alert("Not editable , Agreement already generate !! ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }
  </script>