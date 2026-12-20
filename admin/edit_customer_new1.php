<?php


include_once('chklogin.php');


if ($val==1){
		visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Edit User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	

    $qrytra="select * from script_master where company='".$_SESSION['company']."' order by script_name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $script.='<option value="'.$rst['script_name'].'">'.$rst['script_name'].'</option>';
      }

  // if (isset($_POST['dlt_trans']))
  //        {

  //         $id = $_POST['dlt_id'];


  //         $q = "DELETE FROM agreement_variable WHERE sno = '".$id."'";
  
  //         $rstrans = mysql_query($q, $db) or die (mysql_error($db));
  //                 }

// print_r($_POST);

// die;
  

      
	 if (isset($_POST['update_customer']))
         {
             $er='';
	 if($_POST['c_dob']){
           $er.="c_dob='".mysql_real_escape_string($_POST['c_dob'])."',";
          }
	 if($_POST['c_dom']){
           $er.="c_dom='".mysql_real_escape_string($_POST['c_dom'])."',";
          }
	 if($_POST['col_1']){
           $er.="extra_col1='".mysql_real_escape_string($_POST['col_1'])."',";
          }
        if($_POST['col_2']){
           $er.="extra_col2='".mysql_real_escape_string($_POST['col_2'])."',";
          }
        if($_POST['col_3']){
           $er.="extra_col3='".mysql_real_escape_string($_POST['col_3'])."',";
          }
        if($_POST['col_4']){
           $er.="extra_col4='".mysql_real_escape_string($_POST['col_4'])."',";
          }
        if($_POST['col_5']){
           $er.="extra_col5='".mysql_real_escape_string($_POST['col_5'])."',";
          }
        if($_POST['col_6']){
           $er.="extra_col6='".mysql_real_escape_string($_POST['col_6'])."',";
          }
        if($_POST['col_7']){
           $er.="extra_col7='".mysql_real_escape_string($_POST['col_7'])."',";
          }
        if($_POST['col_8']){
           $er.="extra_col8='".mysql_real_escape_string($_POST['col_8'])."',";
          }
        if($_POST['col_9']){
           $er.="extra_col9='".mysql_real_escape_string($_POST['col_9'])."',";
          }
        if($_POST['col_10']){
           $er.="extra_col10='".mysql_real_escape_string($_POST['col_10'])."',";
          }
        if($_POST['col_11']){
           $er.="extra_col11='".mysql_real_escape_string($_POST['col_11'])."',";
          }
        if($_POST['col_12']){
           $er.="extra_col12='".mysql_real_escape_string($_POST['col_12'])."',";
          }
        if($_POST['col_13']){
           $er.="extra_col13='".mysql_real_escape_string($_POST['col_13'])."',";
          }
        if($_POST['col_14']){
           $er.="extra_col14='".mysql_real_escape_string($_POST['col_14'])."',";
          }
        if($_POST['col_15']){
           $er.="extra_col15'".mysql_real_escape_string($_POST['col_15'])."',";
          }
          
	 if($_POST['lead_col_1']){
           $er.="lead_col1='".mysql_real_escape_string($_POST['lead_col_1'])."',";
          }
	 if($_POST['lead_col_2']){
           $er.="lead_col2='".mysql_real_escape_string($_POST['lead_col_2'])."',";
          }
	 if($_POST['lead_col_3']){
           $er.="lead_col3='".mysql_real_escape_string($_POST['lead_col_3'])."',";
          }
	 if($_POST['lead_col_4']){
           $er.="lead_col4='".mysql_real_escape_string($_POST['lead_col_4'])."',";
          }
	 if($_POST['lead_col_5']){
           $er.="lead_col5='".mysql_real_escape_string($_POST['lead_col_5'])."',";
          }
	 if($_POST['lead_col_6']){
           $er.="lead_col6='".mysql_real_escape_string($_POST['lead_col_6'])."',";
          }
	 if($_POST['lead_col_7']){
           $er.="lead_col7='".mysql_real_escape_string($_POST['lead_col_7'])."',";
          }
	 if($_POST['lead_col_8']){
           $er.="lead_col8='".mysql_real_escape_string($_POST['lead_col_8'])."',";
          }
	 if($_POST['lead_col_9']){
           $er.="lead_col9='".mysql_real_escape_string($_POST['lead_col_9'])."',";
          }
	 if($_POST['lead_col_10']){
           $er.="lead_col10='".mysql_real_escape_string($_POST['lead_col_10'])."',";
          }
	 if($_POST['lead_col_11']){
           $er.="lead_col11='".mysql_real_escape_string($_POST['lead_col_11'])."',";
          }
	 if($_POST['lead_col_12']){
           $er.="lead_col12='".mysql_real_escape_string($_POST['lead_col_12'])."',";
          }
	 if($_POST['lead_col_13']){
           $er.="lead_col13='".mysql_real_escape_string($_POST['lead_col_13'])."',";
          }
	 if($_POST['lead_col_14']){
           $er.="lead_col14='".mysql_real_escape_string($_POST['lead_col_14'])."',";
          }
	 if($_POST['lead_col_15']){
           $er.="lead_col15='".mysql_real_escape_string($_POST['lead_col_15'])."',";
          }



             $folio1  = $_POST['inv_particulars1'];
    $folio2  = $_POST['inv_particulars2'];
    $folio3  = $_POST['inv_particulars3'];
    $folio4  = $_POST['inv_particulars3'];
    $folio5  = $_POST['inv_particulars5'];
    $folio6  = $_POST['inv_particulars6'];
    $folio7  = $_POST['inv_particulars7'];
    $folio8  = $_POST['inv_particulars8'];
    $folio9  = $_POST['inv_particulars9'];
    $folio10  = $_POST['inv_particulars10'];

    $shares1  = $_POST['inv_description1'];
    $shares2  = $_POST['inv_description2'];
    $shares3  = $_POST['inv_description3'];
    $shares4  = $_POST['inv_description4'];
    $shares5  = $_POST['inv_description5'];
    $shares6  = $_POST['inv_description6'];
    $shares7  = $_POST['inv_description7'];
    $shares8  = $_POST['inv_description8'];
    $shares9  = $_POST['inv_description9'];
    $shares10  = $_POST['inv_description10'];
    $name_of_script1  = $_POST['hsn_number1'];
    $name_of_script2  = $_POST['hsn_number2'];
    $name_of_script3  = $_POST['hsn_number3'];
    $name_of_script4  = $_POST['hsn_number4'];
    $name_of_script5  = $_POST['hsn_number5'];
    $name_of_script6  = $_POST['hsn_number6'];
    $name_of_script7  = $_POST['hsn_number7'];
    $name_of_script8  = $_POST['hsn_number8'];
    $name_of_script9  = $_POST['hsn_number9'];
    $name_of_script10  = $_POST['hsn_number10'];
    $no_of_shares1  = $_POST['inv_quantity1'];
    $no_of_shares2  = $_POST['inv_quantity2'];
    $no_of_shares3  = $_POST['inv_quantity3'];
    $no_of_shares4  = $_POST['inv_quantity4'];
    $no_of_shares5  = $_POST['inv_quantity5'];
    $no_of_shares6  = $_POST['inv_quantity6'];
    $no_of_shares7  = $_POST['inv_quantity7'];
    $no_of_shares8  = $_POST['inv_quantity8'];
    $no_of_shares9  = $_POST['inv_quantity9'];
    $no_of_shares10  = $_POST['inv_quantity10'];
    $price_of_shares1  = $_POST['uom_number1'];
    $price_of_shares2  = $_POST['uom_number2'];
    $price_of_shares3  = $_POST['uom_number3'];
    $price_of_shares4  = $_POST['uom_number4'];
    $price_of_shares5  = $_POST['uom_number5'];
    $price_of_shares6  = $_POST['uom_number6'];
    $price_of_shares7  = $_POST['uom_number7'];
    $price_of_shares8  = $_POST['uom_number8'];
    $price_of_shares9  = $_POST['uom_number9'];
    $price_of_shares10  = $_POST['uom_number10'];
    $value_of_shares1  = $_POST['inv_rate1'];
    $value_of_shares2  = $_POST['inv_rate2'];
    $value_of_shares3  = $_POST['inv_rate3'];
    $value_of_shares4  = $_POST['inv_rate4'];
    $value_of_shares5  = $_POST['inv_rate5'];
    $value_of_shares6  = $_POST['inv_rate6'];
    $value_of_shares7  = $_POST['inv_rate7'];
    $value_of_shares8  = $_POST['inv_rate8'];
    $value_of_shares9  = $_POST['inv_rate9'];
    $value_of_shares10  = $_POST['inv_rate10'];
    $muds_fee_option1  = $_POST['inv_discount1'];
    $muds_fee_option2  = $_POST['inv_discount2'];
    $muds_fee_option3  = $_POST['inv_discount3'];
    $muds_fee_option4  = $_POST['inv_discount4'];
    $muds_fee_option5  = $_POST['inv_discount5'];
    $muds_fee_option6  = $_POST['inv_discount6'];
    $muds_fee_option7  = $_POST['inv_discount7'];
    $muds_fee_option8  = $_POST['inv_discount8'];
    $muds_fee_option9  = $_POST['inv_discount9'];
    $muds_fee_option10  = $_POST['inv_discount10'];
    $percentage1  = $_POST['percentage1'];
    $percentage2  = $_POST['percentage2'];
    $percentage3  = $_POST['percentage3'];
    $percentage4  = $_POST['percentage4'];
    $percentage5  = $_POST['percentage5'];
    $percentage6  = $_POST['percentage6'];
    $percentage7  = $_POST['percentage7'];
    $percentage8  = $_POST['percentage8'];
    $percentage9  = $_POST['percentage9'];
    $percentage10  = $_POST['percentage10'];
    $fixed_fee1  = $_POST['fixed_percent_cal1'];
    $fixed_fee2  = $_POST['fixed_percent_cal2'];
    $fixed_fee3  = $_POST['fixed_percent_cal3'];
    $fixed_fee4  = $_POST['fixed_percent_cal4'];
    $fixed_fee5  = $_POST['fixed_percent_cal5'];
    $fixed_fee6  = $_POST['fixed_percent_cal6'];
    $fixed_fee7  = $_POST['fixed_percent_cal7'];
    $fixed_fee8  = $_POST['fixed_percent_cal8'];
    $fixed_fee9  = $_POST['fixed_percent_cal9'];
    $fixed_fee10  = $_POST['fixed_percent_cal10'];
    $on_account1  = $_POST['inv_tax1'];
    $on_account2  = $_POST['inv_tax2'];
    $on_account3  = $_POST['inv_tax3'];
    $on_account4  = $_POST['inv_tax4'];
    $on_account5  = $_POST['inv_tax5'];
    $on_account6  = $_POST['inv_tax6'];
    $on_account7  = $_POST['inv_tax7'];
    $on_account8  = $_POST['inv_tax8'];
    $on_account9  = $_POST['inv_tax9'];
    $on_account10  = $_POST['inv_tax10'];
    $stShareholder1  = $_POST['1stShareholder1'];
    $stShareholder2  = $_POST['1stShareholder2'];
    $stShareholder3  = $_POST['1stShareholder3'];
    $stShareholder4  = $_POST['1stShareholder4'];
    $stShareholder5  = $_POST['1stShareholder5'];
    $stShareholder6  = $_POST['1stShareholder6'];
    $stShareholder7  = $_POST['1stShareholder7'];
    $stShareholder8  = $_POST['1stShareholder8'];
    $stShareholder9  = $_POST['1stShareholder9'];
    $stShareholder10  = $_POST['1stShareholder10'];
    $JT2ndholder1  = $_POST['JT2ndholder1'];
    $JT2ndholder2  = $_POST['JT2ndholder2'];
    $JT2ndholder3  = $_POST['JT2ndholder3'];
    $JT2ndholder4  = $_POST['JT2ndholder4'];
    $JT2ndholder5  = $_POST['JT2ndholder5'];
    $JT2ndholder6  = $_POST['JT2ndholder6'];
    $JT2ndholder7  = $_POST['JT2ndholder7'];
    $JT2ndholder8  = $_POST['JT2ndholder8'];
    $JT2ndholder9  = $_POST['JT2ndholder9'];
    $JT2ndholder10  = $_POST['JT2ndholder10'];
    $JT3ndholder1  = $_POST['JT3ndholder1'];
    $JT3ndholder2  = $_POST['JT3ndholder2'];
    $JT3ndholder3  = $_POST['JT3ndholder3'];
    $JT3ndholder4  = $_POST['JT3ndholder4'];
    $JT3ndholder5  = $_POST['JT3ndholder5'];
    $JT3ndholder6  = $_POST['JT3ndholder6'];
    $JT3ndholder7  = $_POST['JT3ndholder7'];
    $JT3ndholder8  = $_POST['JT3ndholder8'];
    $JT3ndholder9  = $_POST['JT3ndholder9'];
    $JT3ndholder10  = $_POST['JT3ndholder10'];
    $CertificatesAvailable1  = $_POST['CertificatesAvailable1'];
    $CertificatesAvailable2  = $_POST['CertificatesAvailable2'];
    $CertificatesAvailable3  = $_POST['CertificatesAvailable3'];
    $CertificatesAvailable4  = $_POST['CertificatesAvailable4'];
    $CertificatesAvailable5  = $_POST['CertificatesAvailable5'];
    $CertificatesAvailable6  = $_POST['CertificatesAvailable6'];
    $CertificatesAvailable7  = $_POST['CertificatesAvailable7'];
    $CertificatesAvailable8  = $_POST['CertificatesAvailable8'];
    $CertificatesAvailable9  = $_POST['CertificatesAvailable9'];
    $CertificatesAvailable10  = $_POST['CertificatesAvailable10'];
    $Case_of_original1  = $_POST['Case_of_original1'];
    $Case_of_original2  = $_POST['Case_of_original2'];
    $Case_of_original3  = $_POST['Case_of_original3'];
    $Case_of_original4  = $_POST['Case_of_original4'];
    $Case_of_original5  = $_POST['Case_of_original5'];
    $Case_of_original6  = $_POST['Case_of_original6'];
    $Case_of_original7  = $_POST['Case_of_original7'];
    $Case_of_original8  = $_POST['Case_of_original8'];
    $Case_of_original9  = $_POST['Case_of_original9'];
    $Case_of_original10  = $_POST['Case_of_original10'];
    $case_of_name_change1  = $_POST['case_of_name_change1'];
    $case_of_name_change2  = $_POST['case_of_name_change2'];
    $case_of_name_change3  = $_POST['case_of_name_change3'];
    $case_of_name_change4  = $_POST['case_of_name_change4'];
    $case_of_name_change5  = $_POST['case_of_name_change5'];
    $case_of_name_change6  = $_POST['case_of_name_change6'];
    $case_of_name_change7  = $_POST['case_of_name_change7'];
    $case_of_name_change8  = $_POST['case_of_name_change8'];
    $case_of_name_change9  = $_POST['case_of_name_change9'];
    $case_of_name_change10  = $_POST['case_of_name_change10'];
    $Address_Change1  = $_POST['Address_Change1'];
    $Address_Change2  = $_POST['Address_Change2'];
    $Address_Change3  = $_POST['Address_Change3'];
    $Address_Change4  = $_POST['Address_Change4'];
    $Address_Change5  = $_POST['Address_Change5'];
    $Address_Change6  = $_POST['Address_Change6'];
    $Address_Change7  = $_POST['Address_Change7'];
    $Address_Change8  = $_POST['Address_Change8'];
    $Address_Change9  = $_POST['Address_Change9'];
    $Address_Change10  = $_POST['Address_Change10'];
    $CorporateAction1  = $_POST['CorporateAction1'];
    $CorporateAction2  = $_POST['CorporateAction2'];
    $CorporateAction3  = $_POST['CorporateAction3'];
    $CorporateAction4  = $_POST['CorporateAction4'];
    $CorporateAction5  = $_POST['CorporateAction5'];
    $CorporateAction6  = $_POST['CorporateAction6'];
    $CorporateAction7  = $_POST['CorporateAction7'];
    $CorporateAction8  = $_POST['CorporateAction8'];
    $CorporateAction9  = $_POST['CorporateAction9'];
    $CorporateAction10  = $_POST['CorporateAction10'];
    $Case_History1  = $_POST['Case_History1'];
    $Case_History2  = $_POST['Case_History2'];
    $Case_History3  = $_POST['Case_History3'];
    $Case_History4  = $_POST['Case_History4'];
    $Case_History5  = $_POST['Case_History5'];
    $Case_History6  = $_POST['Case_History6'];
    $Case_History7  = $_POST['Case_History7'];
    $Case_History8  = $_POST['Case_History8'];
    $Case_History9  = $_POST['Case_History9'];
    $Case_History10  = $_POST['Case_History10'];
    $Drive_Link1  = $_POST['Drive_Link1'];
    $Drive_Link2  = $_POST['Drive_Link2'];
    $Drive_Link3  = $_POST['Drive_Link3'];
    $Drive_Link4  = $_POST['Drive_Link4'];
    $Drive_Link5  = $_POST['Drive_Link5'];
    $Drive_Link6  = $_POST['Drive_Link6'];
    $Drive_Link7  = $_POST['Drive_Link7'];
    $Drive_Link8  = $_POST['Drive_Link8'];
    $Drive_Link9  = $_POST['Drive_Link9'];
    $Drive_Link10  = $_POST['Drive_Link10'];
    $RTA_Name1  = $_POST['RTA_Name1'];
    $RTA_Name2  = $_POST['RTA_Name2'];
    $RTA_Name3  = $_POST['RTA_Name3'];
    $RTA_Name4  = $_POST['RTA_Name4'];
    $RTA_Name5  = $_POST['RTA_Name5'];
    $RTA_Name6  = $_POST['RTA_Name6'];
    $RTA_Name7  = $_POST['RTA_Name7'];
    $RTA_Name8  = $_POST['RTA_Name8'];
    $RTA_Name9  = $_POST['RTA_Name9'];
    $RTA_Name10  = $_POST['RTA_Name10'];
	
	
    $milestone_date1  = $_POST['milestone_date1'];
    $milestone_date2  = $_POST['milestone_date2'];
    $milestone_date3  = $_POST['milestone_date3'];
    $milestone_date4  = $_POST['milestone_date4'];
    $milestone_date5  = $_POST['milestone_date5'];
    $milestone_date6  = $_POST['milestone_date6'];
    $milestone_date7  = $_POST['milestone_date7'];
    $milestone_date8  = $_POST['milestone_date8'];
    $milestone_date9  = $_POST['milestone_date9'];
    $milestone_date10  = $_POST['milestone_date10'];
	
	
	$case_type_n1  = $_POST['case_type_n1'];
	$case_type_n2  = $_POST['case_type_n2'];
	$case_type_n3  = $_POST['case_type_n3'];
	$case_type_n4  = $_POST['case_type_n4'];
	$case_type_n5  = $_POST['case_type_n5'];
	$case_type_n6  = $_POST['case_type_n6'];
	$case_type_n7  = $_POST['case_type_n7'];
	$case_type_n8  = $_POST['case_type_n8'];
	$case_type_n9  = $_POST['case_type_n9'];
	$case_type_n10  = $_POST['case_type_n10'];


























         
		 
		 // check email already Exists if yes than go back with error message
		 $checkEmail = "SELECT sno FROM customer WHERE email = '".mysql_real_escape_string($_POST['e_email'])."' AND company='".$_SESSION['company']."' AND sno != '".$_GET['sno_id']."'";
		 
		 $checkEmailRun = mysql_query($checkEmail, $db) or die (mysql_error($db));
		 $checkEmailRunCount=mysql_num_rows($checkEmailRun);
		 
		 if( $checkEmailRunCount > 0 ){
			 print'<script>alert ("Customer Email Already Exist. Please Enter Email Again!!");</script>'; 
			 $xyz = 	"edit_customer.php?id=".$_GET['sno_id']."&p=".$_GET['p'];
			 echo "<script language=javascript>window.location = '$xyz'</script>";  
			 die();
		 } 
		 
		 
          
          
            $query1="update customer set name='".mysql_real_escape_string($_POST['ename'])."',"
                   . " userid='".$_POST['name']."', shipped_to='".$_POST['shipped_to']."', contact='".mysql_real_escape_string($_POST['phone'])."'"
                   . " ,email='".mysql_real_escape_string($_POST['e_email'])."',
                       ". "folio1='".mysql_real_escape_string($folio1)."',
                   ". "folio2='".mysql_real_escape_string($folio2)."',
                   ". "folio3='".mysql_real_escape_string($folio3)."',
                   ". "folio4='".mysql_real_escape_string($folio4)."',
                   ". "folio5='".mysql_real_escape_string($folio5)."',
                    ". "folio6='".mysql_real_escape_string($folio6)."',
                   ". "folio7='".mysql_real_escape_string($folio7)."',
                   ". "folio8='".mysql_real_escape_string($folio8)."',
                   ". "folio9='".mysql_real_escape_string($folio9)."',
                   ". "folio10='".mysql_real_escape_string($folio10)."',

                   ". "shares1='".mysql_real_escape_string($shares1)."',
                   ". "shares2='".mysql_real_escape_string($shares2)."',
                   ". "shares3='".mysql_real_escape_string($shares3)."',
                   ". "shares4='".mysql_real_escape_string($shares4)."',
                   ". "shares5='".mysql_real_escape_string($shares5)."',
                   ". "shares6='".mysql_real_escape_string($shares6)."',
                   ". "shares7='".mysql_real_escape_string($shares7)."',
                   ". "shares8='".mysql_real_escape_string($shares8)."',
                   ". "shares9='".mysql_real_escape_string($shares9)."',
                   ". "shares10='".mysql_real_escape_string($shares10)."',

                   ". "name_of_script1='".mysql_real_escape_string($name_of_script1)."',
                   ". "name_of_script2='".mysql_real_escape_string($name_of_script2)."',
                   ". "name_of_script3='".mysql_real_escape_string($name_of_script3)."',
                   ". "name_of_script4='".mysql_real_escape_string($name_of_script4)."',
                   ". "name_of_script5='".mysql_real_escape_string($name_of_script5)."',
                   ". "name_of_script6='".mysql_real_escape_string($name_of_script6)."',
                   ". "name_of_script7='".mysql_real_escape_string($name_of_script7)."',
                   ". "name_of_script8='".mysql_real_escape_string($name_of_script8)."',
                   ". "name_of_script9='".mysql_real_escape_string($name_of_script9)."',
                   ". "name_of_script10='".mysql_real_escape_string($name_of_script10)."',

                   ". "no_of_shares1='".mysql_real_escape_string($no_of_shares1)."',
                   ". "no_of_shares2='".mysql_real_escape_string($no_of_shares2)."',
                   ". "no_of_shares3='".mysql_real_escape_string($no_of_shares3)."',
                   ". "no_of_shares4='".mysql_real_escape_string($no_of_shares4)."',
                   ". "no_of_shares5='".mysql_real_escape_string($no_of_shares5)."',
                   ". "no_of_shares6='".mysql_real_escape_string($no_of_shares6)."',
                   ". "no_of_shares7='".mysql_real_escape_string($no_of_shares7)."',
                   ". "no_of_shares8='".mysql_real_escape_string($no_of_shares8)."',
                   ". "no_of_shares9='".mysql_real_escape_string($no_of_shares9)."',
                   ". "no_of_shares10='".mysql_real_escape_string($no_of_shares10)."',

                   ". "price_of_shares1='".mysql_real_escape_string($price_of_shares1)."',
                   ". "price_of_shares2='".mysql_real_escape_string($price_of_shares2)."',
                   ". "price_of_shares3='".mysql_real_escape_string($price_of_shares3)."',
                   ". "price_of_shares4='".mysql_real_escape_string($price_of_shares4)."',
                   ". "price_of_shares5='".mysql_real_escape_string($price_of_shares5)."',
                   ". "price_of_shares6='".mysql_real_escape_string($price_of_shares6)."',
                   ". "price_of_shares7='".mysql_real_escape_string($price_of_shares7)."',
                   ". "price_of_shares8='".mysql_real_escape_string($price_of_shares8)."',
                   ". "price_of_shares9='".mysql_real_escape_string($price_of_shares9)."',
                   ". "price_of_shares10='".mysql_real_escape_string($price_of_shares10)."',

                   ". "value_of_shares1='".mysql_real_escape_string($value_of_shares1)."',
                   ". "value_of_shares2='".mysql_real_escape_string($value_of_shares2)."',
                   ". "value_of_shares3='".mysql_real_escape_string($value_of_shares3)."',
                   ". "value_of_shares4='".mysql_real_escape_string($value_of_shares4)."',
                   ". "value_of_shares5='".mysql_real_escape_string($value_of_shares5)."',
                   ". "value_of_shares6='".mysql_real_escape_string($value_of_shares6)."',
                   ". "value_of_shares7='".mysql_real_escape_string($value_of_shares7)."',
                   ". "value_of_shares8='".mysql_real_escape_string($value_of_shares8)."',
                   ". "value_of_shares9='".mysql_real_escape_string($value_of_shares9)."',
                   ". "value_of_shares10='".mysql_real_escape_string($value_of_shares10)."',

                   ". "muds_fee_option1='".mysql_real_escape_string($muds_fee_option1)."',
                   ". "muds_fee_option2='".mysql_real_escape_string($muds_fee_option2)."',
                   ". "muds_fee_option3='".mysql_real_escape_string($muds_fee_option3)."',
                   ". "muds_fee_option4='".mysql_real_escape_string($muds_fee_option4)."',
                   ". "muds_fee_option5='".mysql_real_escape_string($muds_fee_option5)."',
                   ". "muds_fee_option6='".mysql_real_escape_string($muds_fee_option6)."',
                   ". "muds_fee_option7='".mysql_real_escape_string($muds_fee_option7)."',
                   ". "muds_fee_option8='".mysql_real_escape_string($muds_fee_option8)."',
                   ". "muds_fee_option9='".mysql_real_escape_string($muds_fee_option9)."',
                   ". "muds_fee_option10='".mysql_real_escape_string($muds_fee_option10)."',

                   ". "percentage1='".mysql_real_escape_string($percentage1)."',
                   ". "percentage2='".mysql_real_escape_string($percentage2)."',
                   ". "percentage3='".mysql_real_escape_string($percentage3)."',
                   ". "percentage4='".mysql_real_escape_string($percentage4)."',
                   ". "percentage5='".mysql_real_escape_string($percentage5)."',
                   ". "percentage6='".mysql_real_escape_string($percentage6)."',
                   ". "percentage7='".mysql_real_escape_string($percentage7)."',
                   ". "percentage8='".mysql_real_escape_string($percentage8)."',
                   ". "percentage9='".mysql_real_escape_string($percentage9)."',
                   ". "percentage10='".mysql_real_escape_string($percentage10)."',

                   ". "fixed_fee1='".mysql_real_escape_string($fixed_fee1)."',
                   ". "fixed_fee2='".mysql_real_escape_string($fixed_fee2)."',
                   ". "fixed_fee3='".mysql_real_escape_string($fixed_fee3)."',
                   ". "fixed_fee4='".mysql_real_escape_string($fixed_fee4)."',
                   ". "fixed_fee5='".mysql_real_escape_string($fixed_fee5)."',
                   ". "fixed_fee6='".mysql_real_escape_string($fixed_fee6)."',
                   ". "fixed_fee7='".mysql_real_escape_string($fixed_fee7)."',
                   ". "fixed_fee8='".mysql_real_escape_string($fixed_fee8)."',
                   ". "fixed_fee9='".mysql_real_escape_string($fixed_fee9)."',
                   ". "fixed_fee10='".mysql_real_escape_string($fixed_fee10)."',

                   ". "on_account1='".mysql_real_escape_string($on_account1)."',
                   ". "on_account2='".mysql_real_escape_string($on_account2)."',
                   ". "on_account3='".mysql_real_escape_string($on_account3)."',
                   ". "on_account4='".mysql_real_escape_string($on_account4)."',
                   ". "on_account5='".mysql_real_escape_string($on_account5)."',
                   ". "on_account6='".mysql_real_escape_string($on_account6)."',
                   ". "on_account7='".mysql_real_escape_string($on_account7)."',
                   ". "on_account8='".mysql_real_escape_string($on_account8)."',
                   ". "on_account9='".mysql_real_escape_string($on_account9)."',
                   ". "on_account10='".mysql_real_escape_string($on_account10)."',

                   ". "1stShareholder1='".mysql_real_escape_string($stShareholder1)."',
                   ". "1stShareholder2='".mysql_real_escape_string($stShareholder2)."',
                   ". "1stShareholder3='".mysql_real_escape_string($stShareholder3)."',
                   ". "1stShareholder4='".mysql_real_escape_string($stShareholder4)."',
                   ". "1stShareholder5='".mysql_real_escape_string($stShareholder5)."',
                   ". "1stShareholder6='".mysql_real_escape_string($stShareholder6)."',
                   ". "1stShareholder7='".mysql_real_escape_string($stShareholder7)."',
                   ". "1stShareholder8='".mysql_real_escape_string($stShareholder8)."',
                   ". "1stShareholder9='".mysql_real_escape_string($stShareholder9)."',
                   ". "1stShareholder10='".mysql_real_escape_string($stShareholder10)."',

                   ". "JT2ndholder1='".mysql_real_escape_string($JT2ndholder1)."',
                   ". "JT2ndholder2='".mysql_real_escape_string($JT2ndholder2)."',
                   ". "JT2ndholder3='".mysql_real_escape_string($JT2ndholder3)."',
                   ". "JT2ndholder4='".mysql_real_escape_string($JT2ndholder4)."',
                   ". "JT2ndholder5='".mysql_real_escape_string($JT2ndholder5)."',
                   ". "JT2ndholder6='".mysql_real_escape_string($JT2ndholder6)."',
                   ". "JT2ndholder7='".mysql_real_escape_string($JT2ndholder7)."',
                   ". "JT2ndholder8='".mysql_real_escape_string($JT2ndholder8)."',
                   ". "JT2ndholder9='".mysql_real_escape_string($JT2ndholder9)."',
                   ". "JT2ndholder10='".mysql_real_escape_string($JT2ndholder10)."',
                   
                   ". "JT3ndholder1='".mysql_real_escape_string($JT3ndholder1)."',
                   ". "JT3ndholder2='".mysql_real_escape_string($JT3ndholder2)."',
                   ". "JT3ndholder3='".mysql_real_escape_string($JT3ndholder3)."',
                   ". "JT3ndholder4='".mysql_real_escape_string($JT3ndholder4)."',
                   ". "JT3ndholder5='".mysql_real_escape_string($JT3ndholder5)."',
                   ". "JT3ndholder6='".mysql_real_escape_string($JT3ndholder6)."',
                   ". "JT3ndholder7='".mysql_real_escape_string($JT3ndholder7)."',
                   ". "JT3ndholder8='".mysql_real_escape_string($JT3ndholder8)."',
                   ". "JT3ndholder9='".mysql_real_escape_string($JT3ndholder9)."',
                   ". "JT3ndholder10='".mysql_real_escape_string($JT3ndholder10)."',

                   ". "CertificatesAvailable1='".mysql_real_escape_string($CertificatesAvailable1)."',
                   ". "CertificatesAvailable2='".mysql_real_escape_string($CertificatesAvailable2)."',
                   ". "CertificatesAvailable3='".mysql_real_escape_string($CertificatesAvailable3)."',
                   ". "CertificatesAvailable4='".mysql_real_escape_string($CertificatesAvailable4)."',
                   ". "CertificatesAvailable5='".mysql_real_escape_string($CertificatesAvailable5)."',
                   ". "CertificatesAvailable6='".mysql_real_escape_string($CertificatesAvailable6)."',
                   ". "CertificatesAvailable7='".mysql_real_escape_string($CertificatesAvailable7)."',
                   ". "CertificatesAvailable8='".mysql_real_escape_string($CertificatesAvailable8)."',
                   ". "CertificatesAvailable9='".mysql_real_escape_string($CertificatesAvailable9)."',
                   ". "CertificatesAvailable10='".mysql_real_escape_string($CertificatesAvailable10)."',

                   ". "Case_of_original1='".mysql_real_escape_string($Case_of_original1)."',
                   ". "Case_of_original2='".mysql_real_escape_string($Case_of_original2)."',
                   ". "Case_of_original3='".mysql_real_escape_string($Case_of_original3)."',
                   ". "Case_of_original4='".mysql_real_escape_string($Case_of_original4)."',
                   ". "Case_of_original5='".mysql_real_escape_string($Case_of_original5)."',
                   ". "Case_of_original6='".mysql_real_escape_string($Case_of_original6)."',
                   ". "Case_of_original7='".mysql_real_escape_string($Case_of_original7)."',
                   ". "Case_of_original8='".mysql_real_escape_string($Case_of_original8)."',
                   ". "Case_of_original9='".mysql_real_escape_string($Case_of_original9)."',
                   ". "Case_of_original10='".mysql_real_escape_string($Case_of_original10)."',

                   ". "case_of_name_change1='".mysql_real_escape_string($case_of_name_change1)."',
                   ". "case_of_name_change2='".mysql_real_escape_string($case_of_name_change2)."',
                   ". "case_of_name_change3='".mysql_real_escape_string($case_of_name_change3)."',
                   ". "case_of_name_change4='".mysql_real_escape_string($case_of_name_change4)."',
                   ". "case_of_name_change5='".mysql_real_escape_string($case_of_name_change5)."',
                   ". "case_of_name_change6='".mysql_real_escape_string($case_of_name_change6)."',
                   ". "case_of_name_change7='".mysql_real_escape_string($case_of_name_change7)."',
                   ". "case_of_name_change8='".mysql_real_escape_string($case_of_name_change8)."',
                   ". "case_of_name_change9='".mysql_real_escape_string($case_of_name_change9)."',
                   ". "case_of_name_change10='".mysql_real_escape_string($case_of_name_change10)."',

                   ". "Address_Change1='".mysql_real_escape_string($Address_Change1)."',
                   ". "Address_Change2='".mysql_real_escape_string($Address_Change2)."',
                   ". "Address_Change3='".mysql_real_escape_string($Address_Change3)."',
                   ". "Address_Change4='".mysql_real_escape_string($Address_Change4)."',
                   ". "Address_Change5='".mysql_real_escape_string($Address_Change5)."',
                   ". "Address_Change6='".mysql_real_escape_string($Address_Change6)."',
                   ". "Address_Change7='".mysql_real_escape_string($Address_Change7)."',
                   ". "Address_Change8='".mysql_real_escape_string($Address_Change8)."',
                   ". "Address_Change9='".mysql_real_escape_string($Address_Change9)."',
                   ". "Address_Change10='".mysql_real_escape_string($Address_Change10)."',

                   ". "CorporateAction1='".mysql_real_escape_string($CorporateAction1)."',
                   ". "CorporateAction2='".mysql_real_escape_string($CorporateAction2)."',
                   ". "CorporateAction3='".mysql_real_escape_string($CorporateAction3)."',
                   ". "CorporateAction4='".mysql_real_escape_string($CorporateAction4)."',
                   ". "CorporateAction5='".mysql_real_escape_string($CorporateAction5)."',
                   ". "CorporateAction6='".mysql_real_escape_string($CorporateAction6)."',
                   ". "CorporateAction7='".mysql_real_escape_string($CorporateAction7)."',
                   ". "CorporateAction8='".mysql_real_escape_string($CorporateAction8)."',
                   ". "CorporateAction9='".mysql_real_escape_string($CorporateAction9)."',
                   ". "CorporateAction10='".mysql_real_escape_string($CorporateAction10)."',
                   ". "Case_History1='".mysql_real_escape_string($Case_History1)."',
                   ". "Case_History2='".mysql_real_escape_string($Case_History2)."',
                   ". "Case_History3='".mysql_real_escape_string($Case_History3)."',
                   ". "Case_History4='".mysql_real_escape_string($Case_History4)."',
                   ". "Case_History5='".mysql_real_escape_string($Case_History5)."',
                   ". "Case_History6='".mysql_real_escape_string($Case_History6)."',
                   ". "Case_History7='".mysql_real_escape_string($Case_History7)."',
                   ". "Case_History8='".mysql_real_escape_string($Case_History8)."',
                   ". "Case_History9='".mysql_real_escape_string($Case_History9)."',
                   ". "Case_History10='".mysql_real_escape_string($Case_History10)."',
                   ". "Drive_Link1='".mysql_real_escape_string($Drive_Link1)."',
                   ". "Drive_Link2='".mysql_real_escape_string($Drive_Link2)."',
                   ". "Drive_Link3='".mysql_real_escape_string($Drive_Link3)."',
                   ". "Drive_Link4='".mysql_real_escape_string($Drive_Link4)."',
                   ". "Drive_Link5='".mysql_real_escape_string($Drive_Link5)."',
                   ". "Drive_Link6='".mysql_real_escape_string($Drive_Link6)."',
                   ". "Drive_Link7='".mysql_real_escape_string($Drive_Link7)."',
                   ". "Drive_Link8='".mysql_real_escape_string($Drive_Link8)."',
                   ". "Drive_Link9='".mysql_real_escape_string($Drive_Link9)."',
                   ". "Drive_Link10='".mysql_real_escape_string($Drive_Link10)."',

                   ". "RTA_Name1='".mysql_real_escape_string($RTA_Name1)."',
                   ". "RTA_Name2='".mysql_real_escape_string($RTA_Name2)."',
                   ". "RTA_Name3='".mysql_real_escape_string($RTA_Name3)."',
                   ". "RTA_Name4='".mysql_real_escape_string($RTA_Name4)."',
                   ". "RTA_Name5='".mysql_real_escape_string($RTA_Name5)."',
                   ". "RTA_Name6='".mysql_real_escape_string($RTA_Name6)."',
                   ". "RTA_Name7='".mysql_real_escape_string($RTA_Name7)."',
                   ". "RTA_Name8='".mysql_real_escape_string($RTA_Name8)."',
                   ". "RTA_Name9='".mysql_real_escape_string($RTA_Name9)."',
                   ". "RTA_Name10='".mysql_real_escape_string($RTA_Name10)."',
                   
                   ". "milestone_date1='".mysql_real_escape_string($milestone_date1)."',
                   ". "milestone_date2='".mysql_real_escape_string($milestone_date2)."',
                   ". "milestone_date3='".mysql_real_escape_string($milestone_date3)."',
                   ". "milestone_date4='".mysql_real_escape_string($milestone_date4)."',
                   ". "milestone_date5='".mysql_real_escape_string($milestone_date5)."',
                   ". "milestone_date6='".mysql_real_escape_string($milestone_date6)."',
                   ". "milestone_date7='".mysql_real_escape_string($milestone_date7)."',
                   ". "milestone_date8='".mysql_real_escape_string($milestone_date8)."',
                   ". "milestone_date9='".mysql_real_escape_string($milestone_date9)."',
                   ". "milestone_date10='".mysql_real_escape_string($milestone_date10)."',
				   
				   
				   ". "case_type_n1='".mysql_real_escape_string($case_type_n1)."',
                   ". "case_type_n2='".mysql_real_escape_string($case_type_n2)."',
                   ". "case_type_n3='".mysql_real_escape_string($case_type_n3)."',
                   ". "case_type_n4='".mysql_real_escape_string($case_type_n4)."',
                   ". "case_type_n5='".mysql_real_escape_string($case_type_n5)."',
                   ". "case_type_n6='".mysql_real_escape_string($case_type_n6)."',
                   ". "case_type_n7='".mysql_real_escape_string($case_type_n7)."',
                   ". "case_type_n8='".mysql_real_escape_string($case_type_n8)."',
                   ". "case_type_n9='".mysql_real_escape_string($case_type_n9)."',
                   ". "case_type_n10='".mysql_real_escape_string($case_type_n10)."',
                   


                   ". "gst='".mysql_real_escape_string($_POST['gst_no'])."',"
                   . "tin='".mysql_real_escape_string($_POST['tin_no'])."', "
                   . "spoc_contact='".mysql_real_escape_string($_POST['spoc_contact'])."', "
                   . "spoc_email='".mysql_real_escape_string($_POST['spoc_email'])."', "
                   . "converter='".mysql_real_escape_string($_POST['converter'])."', "
                   . "lead_product='".mysql_real_escape_string($_POST['lead_product'])."', "
                   . "lead_service='".mysql_real_escape_string($_POST['lead_service'])."', "
                   . "address='".mysql_real_escape_string($_POST['address'])."', $er "
                   . "pan='".mysql_real_escape_string($_POST['pan_no'])."' "
                   . "where sno='".$_GET['sno_id']."' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			

      // ====== Update Ticket Email =====
      $query2="update support_tktdetails set cust_id='".mysql_real_escape_string($_POST['e_email'])."' where cust_id='".$_POST['e_email_old']."' and company_id='".$_SESSION['company_id']."'";
      $rstrans1 = mysql_query($query2, $db) or die (mysql_error($db));
	  
      // ====== Update Ticket Email #END =====
	  
	  // ====== Update stage status Email =====
      $query2="update stage_master_status set cust_email='".mysql_real_escape_string($_POST['e_email'])."' where cust_email = '".$_POST['e_email_old']."' and company_id='".$_SESSION['company_id']."'";
      $rstrans1 = mysql_query($query2, $db) or die (mysql_error($db));
	  
      // ====== Update stage status Email #END =====
	  
	  // ====== Update stage status Email =====
      // $query2="update support_tkt_trans set cust_id='".mysql_real_escape_string($_POST['e_email'])."' where cust_id = '".$_POST['e_email_old']."' and company_id='".$_SESSION['company_id']."'";
      // $rstrans1 = mysql_query($query2, $db) or die (mysql_error($db));
	  
      // ====== Update stage status Email #END =====





        $variable = array('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','24','25','26','27','28','29','30','31','32','33','34','35','36','37','38','39','40');
       $i = 0;
       foreach ($variable as $key => $value) {
         # code...
        $i++;
         $inv_description = "inv_description" . "$i";
         $hsn_number = "hsn_number" . "$i";
         $inv_quantity = "inv_quantity" . "$i";
         $uom_number = "uom_number" . "$i";
         $inv_rate = "inv_rate" . "$i";
         $inv_discount = "inv_discount" . "$i";
         $percentage = "percentage" . "$i";
         $fixed_percent_cal = "fixed_percent_cal" . "$i";
         $inv_tax = "inv_tax" . "$i";
         $milestone_date = "milestone_date" . "$i";
         $stShareholder = "1stShareholder" . "$i";
         $JT2ndholder = "JT2ndholder" . "$i";
         $JT3ndholder = "JT3ndholder" . "$i";
         $CertificatesAvailable = "CertificatesAvailable" . "$i";
         $Case_of_original = "Case_of_original" . "$i";
         $case_of_name_change = "case_of_name_change" . "$i";
         $Address_Change = "Address_Change" . "$i";
         $CorporateAction = "CorporateAction" . "$i";
         $Case_History = "Case_History" . "$i";
         $Drive_Link = "Drive_Link" . "$i";
         $RTA_Name = "RTA_Name" . "$i";
         $follio_no = "inv_particulars" . "$i";
         $broker = "postion" . "$i";
		 $case_type_n = "case_type_n" . "$i";
		 
		// print_r($case_type_n);  die;         

         if(!empty($_POST[$inv_description])){
      
             $qry_tkt="insert into agreement_variable (cust_id,folio,shares,name_of_script,no_of_shares,price_of_shares,value_of_shares,muds_fee_option,percentage,fixed_fee,on_account,1stShareholder,JT2ndholder, JT3ndholder,CertificatesAvailable,Case_of_original,case_of_name_change,Address_Change,CorporateAction,Case_History,Drive_Link,RTA_Name,milestone_date,broker,case_type_n) values ('".$_GET['sno_id']."','".$_POST[$follio_no]."','".mysqli_real_escape_string($conn, $_POST[$inv_description])."','".mysqli_real_escape_string($conn, $_POST[$hsn_number])."','".$_POST[$inv_quantity]."','".$_POST[$uom_number]."','".$_POST[$inv_rate]."','".$_POST[$inv_discount]."','".$_POST[$percentage]."','".$_POST[$fixed_percent_cal]."','".$_POST[$inv_tax]."','".$_POST[$stShareholder]."','".$_POST[$JT2ndholder]."','".$_POST[$JT3ndholder]."','".$_POST[$CertificatesAvailable]."','".$_POST[$Case_of_original]."','".$_POST[$case_of_name_change]."','".$_POST[$Address_Change]."','".$_POST[$CorporateAction]."','".$_POST[$Case_History]."','".$_POST[$Drive_Link]."','".$_POST[$RTA_Name]."','".$_POST[$milestone_date]."','".$_POST[$broker]."','".$_POST[$case_type_n]."')";
              $exe_tkt=$conn->query($qry_tkt);
            }

           
    }




visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
    print'<script>alert ("Updated Successfully");</script>'; 
$xyz = 	"customers.php?p=".$_GET['p'];
//echo $xyz;
 echo "<script language=javascript>window.location = '$xyz'</script>";  
      
        
}
/*
$qrymngr="select * from user where company='".$_SESSION['company']."'";
      $rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
      $mngr='';
	  while($rowmngr = mysql_fetch_assoc($rsmngr))
      {
          $mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
	  }
*/	  
	  	 
                                        $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }


    


	 $qrytransv="select * from customer where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
       
      


		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="customers.php?p=1"><i class="fa fa-user"></i>User Management</a></li>
            <li class="active">Update Customer</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Customer</h1>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

        <div class="col-md-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> Update Customer
              </div>
            </div>



             <?php               
 
$qry_pre="select * from customer where sno ='".$_GET['id']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
$row_pre=mysql_fetch_array($rs_pre);

?>

<b>Last Updated : <?php echo $row_pre['last_updated']; ?>
</b><br>

<?php

echo "<br> <table style='width:100%;'><tr style='border-bottom:1px solid grey;'>"
. "<th style='text-align:left;width:10%'>Script No.</th>"
. "<th style='text-align:left;width:10%'>Folio No.</th>"
        . "<th style='text-align:center;width:10%'>Name of Script </th>"
        . "<th style='text-align:center;width:10%'>No of Shares </th>"
        . "<th style='text-align:center;width:10%'>Price of Shares  </th>"
        . "<th style='text-align:center;width:15%'>Value of Shares  </th>";

        
          echo "<th style='text-align:center;width:10%'>Fixed Fee  %</th>";  
          echo "<th style='text-align:center;width:10%'>1st Shareholder  %</th>" 
        
        

        . "</tr>";
$i = 1;

$qrytransv1="select * from agreement_variable where cust_id='".$_GET['id']."'  ";

                                $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));

        while($row_pre = mysql_fetch_assoc($rstransv1)){

      echo "<form method='post' action='edit_customer_new.php?id=".$_GET['id']."&p=1'><tr style='border-bottom:1px solid grey;'>"
  //echo "<form method='post' action='sales_e.php'><tr style='border-bottom:1px solid grey;'>"
    . "<td style='text-align:left;'>".$i."</td>"
    . "<td style='text-align:left;'>".$row_pre['folio']."</td>"
    . "<td style='text-align:left;'>".$row_pre['name_of_script']."</td>"
        . "<td style='text-align:center;'>".$row_pre['no_of_shares']."</td>"
        . "<td style='text-align:center;'>".$row_pre['price_of_shares']."</td>"
        . "<td style='text-align:center;'>".$row_pre['value_of_shares']."</td>";        
         echo "<td style='text-align:center;'>".$row_pre['fixed_fee']."</td>"; 
         echo "<td style='text-align:center;'>".$row_pre['1stShareholder']."</td>"; 
        
        echo "<td><input type='hidden' name='cust_id' value='".$_GET['id']."'>"
        . "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." />"
        . "<input type='hidden' name='id' value=".$row_pre['sno'].">"
        . "</td>"
        . "</tr></form>";

        $i++;
      }



// $variable = array(1,2,3,4,5,6,7,8,9,10);
// foreach ($variable as $key => $value) {

//   $folio = "folio".$i;
//   if (!empty($row_pre[$folio])) {
//     # code...
//   $name_of_script = "name_of_script".$i;
//   $no_of_shares = "no_of_shares".$i;
//   $price_of_shares = "price_of_shares".$i;
//   $value_of_shares = "value_of_shares".$i;
//   $fixed_fee = "fixed_fee".$i;
//   $stShareholder = "1stShareholder".$i;
  
//   echo "<form method='post' action='edit_customer.php?id=".$_GET['id']."&p=1'><tr style='border-bottom:1px solid grey;'>"
//   //echo "<form method='post' action='sales_e.php'><tr style='border-bottom:1px solid grey;'>"
//     . "<td style='text-align:left;'>".$i."</td>"
//     . "<td style='text-align:left;'>".$row_pre[$folio]."</td>"
//     . "<td style='text-align:left;'>".$row_pre[$name_of_script]."</td>"
//         . "<td style='text-align:center;'>".$row_pre[$no_of_shares]."</td>"
//         . "<td style='text-align:center;'>".$row_pre[$price_of_shares]."</td>"
//         . "<td style='text-align:center;'>".$row_pre[$value_of_shares]."</td>";        
//          echo "<td style='text-align:center;'>".$row_pre[$fixed_fee1]."</td>"; 
//          echo "<td style='text-align:center;'>".$row_pre[$stShareholder]."</td>"; 
        
//         echo "<td><input type='hidden' name='cust_id' value='".$_GET['folio1']."'>"
//         . "<input type='hidden' name='dlt_id' value=".$row_pre['folio1']." />"
//         . "<input type='hidden' name='id' value=".$i.">"
//         . "<input type='submit' name='dlt_trans' value='Delete' />"
//         . "</td>"
//         . "</tr></form>";
//       }
// $i++;

// }

?>
</table> 
            <div class="portlet-body form">			 			  
                <form class="horizontal-form" action="edit_customer_new.php?sno_id=<?php echo $_GET['id'];?>&&p=1" id="addUser" method="post">
                    <div class="form-body">
                        <div class="row">
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company Name</label>
                                  <input  type="text" class="form-control " name="ename" readonly value="<?php echo $rowre['name']; ?>" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person Name</label>
                                   <input class="form-control " name="name" type="text" value="<?php echo $rowre['userid']; ?>" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Mobile No</label>
                                   <input class="form-control " name="phone" type="number" pattern="{0-9}" value="<?php echo $rowre['contact']; ?>" min="1000000000" max="9999999999" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Address</label>
                                  <input class="form-control " name="e_email" type="email" value="<?php echo $rowre['email']; ?>" >
                                  <input name="e_email_old" type="hidden" value="<?php echo $rowre['email']; ?>" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">SPOC Mobile No</label>
								  
                                  <input class="form-control " type="number" name="spoc_contact" value="<?php echo $rowre['spoc_contact']; ?>" placeholder="SPOC Mobile No">
                                </div> 
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">SPOC Email Address</label>
                                  <input class="form-control " type="email" name="spoc_email" value="<?php echo $rowre['spoc_email']; ?>" placeholder="SPOC Email Address">
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">GSTIN No</label>
                                  <input class="form-control " type="text" name="gst_no" value="<?php echo $rowre['gst']; ?>" placeholder="GSTIN No">
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">PAN No</label>
                                   <input class="form-control " type="text" name="pan_no" value="<?php echo $rowre['pan']; ?>" placeholder="PAN No" required>
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">State Code</label>
                                  <input class="form-control " type="text" name="tin_no" value="<?php echo $rowre['tin']; ?>" placeholder="State Code" >
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Billing Address</label>
                                  <input class="form-control " type="text" name="address" value="<?php echo $rowre['address']; ?>" required>
                                </div>
                              </div>

                                          <?php
                                          $qry_cust="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
                                          $rst_cust = mysql_query($qry_cust, $db) or die (mysql_error($db));
                                          $row_cust = mysql_fetch_assoc($rst_cust); 
                                            if($row_cust['setup_custom'] =='Activate'){ 
                                                if($row_cust['dob_set'] =='Yes'){ 
                                              ?>
                                              <div class="col-md-4">
                                                  <div class="form-group">
                                                    <label class="control-label">D.O.B</label>
                                                     <input class="form-control " type="text" id="c_dob" name="c_dob" value="<?php echo $rowre['c_dob']; ?>" required>
                                                  </div>
                                                </div>

                                              <?php
                                                }
                                                 if($row_cust['dom_set'] =='Yes'){ 
                                              ?>
                                              <div class="col-md-4">
                                                  <div class="form-group">
                                                    <label class="control-label">D.O.M</label>
                                                     <input class="form-control " type="text" id="c_dom" name="c_dom" value="<?php echo $rowre['c_dom']; ?>" required>
                                                  </div>
                                                </div>

                                              <?php
                                                }
                                      if($row_cust['other_info'] =='Yes'){ 
                                      $qrycat="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                     $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                      $cat='';
                                      $ipi=1;
                                      while($row_cat = mysql_fetch_assoc($rscat))
                                      { $ipi++;
                                      $v_id =$row_cat['col_order'];
                                        $cus_val =$rowre['extra_col'.$v_id];
                                          if($row_cat['type'] == 'select'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                  <select class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>"  >
                                                      <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                      <?php  foreach($df as $re)
                                                          {
                                                          $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                          echo "<option $d_d value='$re'>$re</option>";
      //                                                        echo $re;
                                                          }
                                                          ?>
                                                    </select>
                                                </div>
                                            </div>     
                                          <?php
                                          }elseif($row_cat['type'] == 'radio'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                   <div class="checkbox">
                                                        <?php  foreach($df as $re)
                                                          {
                                                             $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                            echo ' <label>
                                                          <input type="radio" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                        '.$re.'
                                                      </label>';
                                                          }
                                                          ?>

                                                    </div>

                                                </div>
                                            </div>      
                                          <?php
                                          }elseif($row_cat['type'] == 'checkbox'){
                                              $df =  json_decode($row_cat['value']);
                                                ?> 
                                          <div class="col-md-4">
                                               <div class="form-group">
                                                  <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                                   <div class="checkbox">
                                                        <?php  foreach($df as $re)
                                                          {
                                                            $d_d='';
                                                          if($cus_val ==$re){$d_d='selected';}
                                                            echo ' <label>
                                                          <input type="checkbox" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                        '.$re.'
                                                      </label>';
                                                          }
                                                          ?>

                                                    </div>

                                                </div>
                                            </div>     
                                          <?php
                                          }elseif($row_cat['type'] == 'textarea'){
                                                ?> 
                                      <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                              <textarea class="form-control no-border-radius" <?php echo $row_cat['field_r'];?>  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?>><?php echo $cus_val;?></textarea>
                                            </div>
                                        </div>     
                                      <?php
                                          }
                                          else{
                                       ?> 
                                      <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                              <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                            </div>
                                        </div>     
                                      <?php
                                          }
                                          if($ipi%3==0){
                                              echo ' <div class="clearfix"></div>';
                                          }
                                      }
                                                }
                                            }
                                          ?>
                                <!--<div class="col-md-4">
                                    <div class="form-group">
                                      <label class="control-label">Category</label>
                                       <input class="form-control " type="text"   name="lead_product" value="<?php echo $rowre['lead_product']; ?>" >
                                    </div>
                                </div>-->
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label"> Category</label>
                                    <select class="form-control no-border-radius" name="lead_product" onchange="showProducts(this.value)">
                                      <option value="">Select Option</option>
<?php
$qrycat1="select * from pr_category where company='".$_SESSION['company']."'";
  $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
  while($rowcat1 = mysql_fetch_assoc($rscat1)){ ?>
    <option <?php if($rowre['lead_product'] == $rowcat1['name']){ echo "selected='selected'"; } ?> value="<?=$rowcat1['name'];?>"><?=$rowcat1['name'];?></option>
<?php } ?>
                  
                                    </select>
                                  </div>
                                </div>
                              <div class="col-md-4 hideService">
<div class="form-group">
    <label class="control-label">Select Product / Service</label>
    <select class="form-control no-border-radius removeName" name="lead_service" >
      <option value="">Select Product / Service</option>                               
<?php
$qryser="select * from services WHERE category = '".$rowre['lead_product']."' and company='".$_SESSION['company']."'";
      $rsser = mysql_query($qryser,$db) or die (mysql_error($db));
    while($rowser = mysql_fetch_assoc($rsser)){ ?>
          <option <?php if($rowre['lead_service'] == $rowser['service']){ echo "selected='selected'"; } ?> value="<?=$rowser['service'];?>"><?=$rowser['service'];?></option>
    <?php }
    
    $qrypro="select * from products WHERE category = '".$rowre['lead_product']."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro,$db) or die (mysql_error($db));
      while($rowpro = mysql_fetch_assoc($rspro)){ ?>
          <option <?php if($rowre['lead_service'] == $rowpro['product']){ echo "selected='selected'"; } ?> value="<?=$rowpro['product'];?>"><?=$rowpro['product'];?></option>
    <?php } ?>
    </select>
  </div>
                                </div>
                                <div class="col-md-4 showService" style="display: none;">
          <div class="form-group">
            <label class="control-label">Select Product / Service</label>
            <select class="form-control no-border-radius addAttName" id="product" >
              <option value="">Select Product / Service</option>
            </select>
          </div>
                                    <!--<div class="form-group">
                                      <label class="control-label">Product / Service</label>
                                       <input class="form-control " type="text"   name="lead_service" value="<?php echo $rowre['lead_service']; ?>">
                                    </div>-->
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                      <label class="control-label">Lead Source</label>
                                       <input class="form-control " type="text"  name="lead_source" value="<?php echo $rowre['lead_source']; ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                      <label class="control-label">Enter Shipping Address</label>
                                      <textarea class="form-control no-border-radius" style="height:34px" name="shipped_to"><?php echo $rowre['shipped_to']; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                      <label class="control-label">Select Sales Person</label>
                                      <select class="form-control" name="converter">
                                        <option value="">Sales Person</option>
                                        <?php 
                  $access="select * from user  where lead = 'yes' AND company='".$_SESSION['company']."'";
                  $result2=  mysql_query($access);
                  while ($row = mysql_fetch_array($result2)){ ?>
                    <option <?php if($row['userid'] == $rowre['converter']){ echo "selected"; } ?> value="<?=$row['userid'];?>"><?=$row['name'];?></option>
                  <?php } ?>
                                      </select>
                                    </div>
                                </div>
                        <!--------------->
                        <?php  
//                        echo "KKR INDIA";
                                $qrycat_3="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                $rscat_3 = mysql_query($qrycat_3) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat_3))
                                { $ipi++;
                                $v_id =$row_cat['col_order'];
                         $cus_val =$rowre['lead_col'.$v_id];
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="lead_col_<?php echo $row_cat['col_order'];?>"  >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                    echo "<option $d_d value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                       $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="radio" '.$d_d.' name="lead_col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    }elseif($row_cat['type'] == 'checkbox'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="checkbox" '.$d_d.' name="lead_col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'textarea'){
                                          ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <textarea class="form-control no-border-radius" <?php echo $row_cat['field_r'];?>  name="lead_col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?><?php echo $cus_val;?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="lead_col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%3==0){
                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                 echo ' <div class="clearfix"></div>';
                                ?> 
                        <!--------------->
                          </div>
                    </div> 



                    <?php

                       $qrytra="select * from user where level ='distributor' and company='".$_SESSION['company']."'";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr))
      {
        if ($row_cat['destributer'] == $rst['userid'] ) {
          # code...
           $destrbut.='<option selected value="'.$rst['userid'].'">'.$rst['userid'].'</option>';
        }else{
          $destrbut.='<option value="'.$rst['userid'].'">'.$rst['userid'].'</option>';
        }
      }

                     ?>

                     <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Distributor</label>
                                    <select name="Distributor" id="Distributor" class="form-control" placeholder="Shares"  >
                    <option value="">Select Distributor</option><?php echo $destrbut ?>
                  </select>
                                </div>
                              </div>




















                     <h3 class="form-section"><span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>
                          <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>S.No.</th>
                                          <th>Folio No.</th>
                                          <th>Service</th> 
                                          <th>Name of Script</th>
                                          <th>No of Shares</th>
                                          <th >Price of Shares</th>
                                          <th>Value of Shares</th>
                                          <th>Muds Fees Option</th>
                                          <th class="">Percentage</th>
                                          <th class=''>Fixed Fee </th>
                                          <th >On Account Advance</th>
                                          <th >Case Type</th>
                                          <th >1st Shareholder</th>
                                          <th >JT. 2nd holder</th>
                                          <th >JT. 3rd holder</th>
                                          <th >Original Share Certificates Available or Not</th>
                                          <th >Case of original entitlement/ succession</th>
                                          <th >Any case of name change/not</th>
                                          <th >Address Change/not</th>
                                          <th >Corporate Action involved/not</th>
                                          <th >Case History information if Any</th>
                                          <th >Drive Link</th>
                                          <th >RTA Name</th>
                                          <th >Broker</th>
                                          
                                        <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                        <td>
                                          
                                             <input class="a_dataaa order_list no-border-radius" type="text" name="inv_particulars1" data-id="number1"  placeholder=""/>
                                        </td>
                                       
                                        <td>
                                          <select name="inv_description1" id="inv_particulars1" class="form-control" placeholder="Shares" style="width:160px;" >
                                          <option value="">Select Product / Service</option><?php echo $pro ?>
                                        </select>
                                        </td>
                                        <td>
                                            <select class="form-control" name="hsn_number1" id="hsn_number1" style="width:60px;"  placeholder="" onchange="script_get(this,1)" /> <option value="">Select Script</option><?php echo $script; ?>
                                        </td>
                                        <!--
                                        <td>
                                            <input class="order_list no-border-radius" type="text" name="hsn_number1" id="hsn_number1" style="width:60px;"  placeholder=""/>
                                        </td>
                                        -->
                                        
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="calculate_share(1)" id="inv_quantity1"  min="1" name="inv_quantity1" style="width:70px;"  placeholder="Quantity"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text"   id="uom_number1"  name="uom_number1" style="width:70px;"  placeholder="Price of Shares" onkeyup="calculate_share(1)"  />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number"   id="inv_rate1"  min="0" step=".001"  name="inv_rate1" style="width:60px;"  placeholder="Rate"/ readonly>
                                        </td>
                                        <td>
                                            <select class="a_dataaa order_list no-border-radius"  onchange="get_hsn(this.value,1)" id="inv_discount1"  name="inv_discount1" style="width:150px; height:30px">
                                             <option value="">Select Option </option> 
                                             <option value="1">Fixed </option>
                                             <option value="2">Percentage </option>
                                            </select>
                                        </td>
                                         <td class="per1">
                                          <input class="order_list no-border-radius" type="number" step=".001"   id="percentage1" 
                                          onkeyup="fixed_fee(1)" name="percentage1" style="width:60px;"  placeholder="Percentage"/>
                                        </td>
                                         <td class="fixed_percent1">
                                          <input class="order_list no-border-radius" type="number" step=".001"   id="fixed_percent_cal1" 
                                          name="fixed_percent_cal1" style="width:60px;"  placeholder="Fixed" />
                                        </td>
                                        <td> 
                                          <input class="order_list no-border-radius" type="number" step=".001"   id="inv_tax1" name="inv_tax1" style="width:60px;"  placeholder="Advance"/>
                                        </td>

                           

                                 <!--<td>
                                          <input class="order_list no-border-radius" type="date" step=".001" data-toggle="tooltip" title="Milestone Date"   id="milestone_date1" name="milestone_date1" style="width:60px;"  placeholder="milestone_date"/>
                                        </td>-->
										
										<td>
										 <select class="a_dataaa order_list no-border-radius" id="case_type_n1"  name="case_type_n1" style="width:150px; height:30px">
                                             <option value="">--Select Case Type-- </option> 
                                             <option value="IEPF Case">IEPF Case</option>
                                             <option value="Non IEPF Case"> Non IEPF Case </option>
                                             <option value="Direct SRN Case "> Direct SRN Case </option>
                                            </select>
										</td>
										
										
										

   	

	 
  
  	<td style="width:500px">
	 <span class="bg-primary" style="padding:10px 15px;" id="addrowss">Add Row</span>
      <table class="table" id="addedRowss" style="margin-top:10px">
     <thead>
       
        </thead>
         <tbody id="tableBodys">
		 
        <tr style="width:500px">
		 
            <td class="column2">
			<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" style="" placeholder="Milestone Date">
			</td>
			
			<td class="column1">
		 <select class="form-control" name="milestone_stage[]" id="milestone_stage1">
<option value="" selected disabled>--Milestone Stage--</option>
<option value="ISR Forms">ISR Forms</option>
<option value="Entitlement Letter">Entitlement Letter</option>
<option value="SRN Filing">SRN Filing</option>
<option value="Within 30 Days">Within 30 Days</option>
<option value="Within 60 Days">Within 60 Days</option>
<option value="Within 90 Days">Within 90 Days</option>


    
</select></td>
             
              <td class="column3"><input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount" style=""></td>
               
          </tr>
        </tbody>
      </table>
	 </td>

      <!-- Modal footer -->
      

  
	
  
 
   
   

                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="1stShareholder1" name="1stShareholder1" style="width:60px;"  placeholder="1stShareholder1"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="JT2ndholder1" name="JT2ndholder1" style="width:60px;"  placeholder="JT2ndholder "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="JT3ndholder1" name="JT3ndholder1" style="width:60px;"  placeholder="JT3ndholder "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="CertificatesAvailable1" name="CertificatesAvailable1" style="width:60px;"  placeholder="CertificatesAvailable"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="Case_of_original1" name="Case_of_original1" style="width:60px;"  placeholder="Case of original"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="case_of_name_change1" name="case_of_name_change1" style="width:60px;"  placeholder="case of name change "/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="Address_Change1" name="Address_Change1" style="width:60px;"  placeholder="Address Change"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="CorporateAction1" name="CorporateAction1" style="width:60px;"  placeholder="Corporate Action"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="Case_History1" name="Case_History1" style="width:60px;"  placeholder="Case History"/>
                                        </td>


                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="Drive_Link1" name="Drive_Link1" style="width:60px;"  placeholder="Drive Link"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="RTA_Name1" name="RTA_Name1" style="width:60px;"  placeholder="RTA Name"/>
                                        </td>

                                          <td>
                                          <input class="order_list no-border-radius" type="text" step=".001"   id="postion1" name="postion1" style="width:60px;"  placeholder="Broker"/>
                                        </td>
                                        
                                        <td>&nbsp;</td>
                                        </tr>
                                      </tbody>
                                      <tbody>
                                        <tr>
                                          <td  colspan="2">
                                            Total Amount in Words : 
                                          </td>
                                          <td colspan="3">
                                              
                                              <input type="text" style="width:100%;main-height:25px;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly />
                                          </td>
                                          <td  colspan="2">                                           
                                              Total in INR :
                                          </td>
                                          <td colspan="3"> 
                                                            <input type="text" style="main-height:25px;height:100%; font-weight:bold; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly />
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                              <!--table starts-->
                            </div>
                          </div>






















                  <div class="form-actions left">                               
                    <button class="btn blue" type="submit" name="update_customer">Update Customer</button>
                  </div>
              </form>
	
        </div>
        </div>
    </div>




                          
                    <!--add user contact form starts here-->
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
       <script>
 
  $(document).ready(function () {

  // $(".percentage11").hide();
  // $(".fixed_percent_cal").hide();
   var counter = 0;
   $("#addrow").on("click", function () { 

    var counter = $('#addedRows tr').length - 2;
  sNo = counter+1 ;


  var newRow = $("<tr>");
    var cols = "";
  var rtax= "'tax'";  var rquan= "'quantity'";  var rrate= "'rate'";  var rdis= "'discount'";
  var tttt= "tax";
  cols +='<td ><b>' + sNo +'</b></td>';



  cols +='<td > <input  class="a_dataaa order_list no-border-radius" onchange="get_hsn(this)" data-id="number'+ sNo +'" id="inv_particulars'+ sNo +'" name="inv_particulars' + sNo + '"   > </input></td>';

  cols +='<td><b><select name="inv_description'+ sNo +'" id="inv_particulars'+ sNo +'" class="form-control" placeholder="Shares" style="width:160px;" ><option value="">Select Product / Service</option><?php echo $pro ?></select></b></td>';

    cols +='<td><b><select name="hsn_number'+ sNo +'" id="hsn_number'+ sNo +'" class="form-control" onchange="script_get(this,'+sNo+')"  placeholder="Script" style="width:160px;" ><option value="">Select Script </option><?php echo $script ?></select></b></td>';

  // cols +='<td ><b><input class="order_list no-border-radius" id="hsn_number'+ sNo +'" type="text"  name="hsn_number' + sNo + '"  style="width:60px;" placeholder="" /></b></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="inv_quantity'+ sNo +'" type="text" onkeyup="calculate_share('+sNo+')"  name="inv_quantity' + sNo + '" style="width:70px;" placeholder="Quantity" /></b></td>';

   cols +='<td ><b><input class="order_list no-border-radius" id="uom_number'+ sNo +'" type="text" onkeyup="calculate_share('+sNo+')" name="uom_number' + sNo + '"  style="width:60px;" placeholder="Price of Shares" /></b></td>';

    cols +='<td ><b><input class="order_list no-border-radius" id="inv_rate'+ sNo +'" type="number"  onkeyup="amountManager();"  min="0" step=".001"  name="inv_rate' + sNo + '" style="width:60px;" placeholder="Rate"/></b></td>';



  cols +='<td ><b> <select class="a_dataaa order_list no-border-radius"  onchange="get_hsn(this.value,'+sNo+')" id="inv_discount'+sNo+'"   name="inv_discount'+sNo+'" style="width:150px; height:30px"><option value="">Select Option </option> <option value="1">Fixed </option><option value="2">Percentage </option></select></b></td>';





  cols += '<td class="per'+sNo+'"><input class="order_list no-border-radius" type="number" step=".001"   id="percentage'+sNo+'" onkeyup="fixed_fee('+sNo+')" name="percentage'+sNo+'" style="width:60px;"  placeholder="Percentage"/></td>';


  cols += '<td class="fixed_percent'+sNo+'"><input class="order_list no-border-radius" type="number" step=".001"   id="fixed_percent_cal'+sNo+'" name="fixed_percent_cal'+sNo+'" style="width:60px;"  placeholder="Fixed" /></td>';

    

 // cols +='<td ><b><input class="order_list no-border-radius" id="inv_total'+ sNo +'" type="number"   placeholder="Advance" min="0"style="position:relative;width:90px;" step=".001"  name="inv_total' + sNo + '"   /></td>';
 
 cols +='<td ><b><input class="order_list no-border-radius" id="inv_tax'+ sNo +'" type="number"   placeholder="Advance" min="0"style="position:relative;width:90px;" step=".001"  name="inv_tax' + sNo + '"   /></td>';

 // cols +='<td ><b><input class="order_list no-border-radius" data-toggle="tooltip" title="Milestone Date" id="milestone_date'+ sNo +'"  type="date"   placeholder="date" min="0"style="position:relative;width:90px;" step=".001" placeholder="milestone_date"  name="milestone_date' + sNo + '"   /></td>';
 cols += '<td><select class="a_dataaa order_list no-border-radius" id="case_type_n' + sNo + '" name="case_type_n' + sNo + '" style="width:150px; height:30px;">' +
        '<option value="">--Select Case Type--</option>' +
        '<option value="IEPF Case">IEPF Case</option>' +
        '<option value="Non IEPF Case">Non IEPF Case</option>' +
        '<option value="Direct SRN Case">Direct SRN Case</option>' +
        '</select></td>';

 cols +='<td ><b><input class="order_list no-border-radius" id="milestone_date'+ sNo +'" type="date"   placeholder="1stShareholder" min="0"style="position:relative;width:90px;" step=".001"  name="milestone_date' + sNo + '"   /></td>';
 
  cols += '<td><select class="a_dataaa order_list no-border-radius" id="milestone_stage' + sNo + '" name="milestone_stage' + sNo + '" style="width:150px; height:30px;">' +
        '<option value="" selected disabled>--Milestone Stage--</option>' +
        '<option value="ISR Forms">ISR Forms</option>' +
        '<option value="Entitlement Letter">Entitlement Letter</option>' +
        '<option value="SRN Filing">SRN Filing</option>' +
        '<option value="Within 30 Days">Within 30 Days</option>' +
        '<option value="Within 60 Days">Within 60 Days</option>' +
        '<option value="Within 60 Days">Within 90 Days</option>' +
        '</select></td>'; 
		cols +='<td ><b><input class="order_list no-border-radius" id="milestone_amount'+ sNo +'" type="text"   placeholder="milestone_amount" min="0"style="position:relative;width:90px;" step=".001"  name="milestone_amount' + sNo + '"   /></td>';

 
 cols +='<td ><b><input class="order_list no-border-radius" id="1stShareholder'+ sNo +'" type="text"   placeholder="1stShareholder" min="0"style="position:relative;width:90px;" step=".001"  name="1stShareholder' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="JT2ndholder'+ sNo +'" type="text"   placeholder="JT2ndholder" min="0"style="position:relative;width:90px;" step=".001"  name="JT2ndholder' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="JT3ndholder'+ sNo +'" type="text"   placeholder="JT3ndholder" min="0"style="position:relative;width:90px;" step=".001"  name="JT3ndholder' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="CertificatesAvailable'+ sNo +'" type="text"   placeholder="Certificates Available" min="0"style="position:relative;width:90px;" step=".001"  name="CertificatesAvailable' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="Case_of_original1'+ sNo +'" type="text"   placeholder="Case of original1" min="0"style="position:relative;width:90px;" step=".001"  name="Case_of_original' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="case_of_name_change'+ sNo +'" type="text"   placeholder="case of name change" min="0"style="position:relative;width:90px;" step=".001"  name="case_of_name_change' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="Address_Change'+ sNo +'" type="text"   placeholder="Address_Change" min="0"style="position:relative;width:90px;" step=".001"  name="Address_Change' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="CorporateAction'+ sNo +'" type="text"   placeholder="Corporate Action" min="0"style="position:relative;width:90px;" step=".001"  name="CorporateAction' + sNo + '"   /></td>';
  cols +='<td ><b><input class="order_list no-border-radius" id="Case_History'+ sNo +'" type="text"   placeholder="Case History" min="0"style="position:relative;width:90px;" step=".001"  name="Case_History' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="Drive_Link'+ sNo +'" type="text"   placeholder="Drive Link" min="0"style="position:relative;width:90px;" step=".001"  name="Drive_Link' + sNo + '"   /></td>';

   cols +='<td ><b><input class="order_list no-border-radius" id="RTA_Name'+ sNo +'" type="text"   placeholder="RTA_Name" min="0"style="position:relative;width:90px;" step=".001"  name="RTA_Name' + sNo + '"   /></td>';

  cols +='<td ><b><input class="order_list no-border-radius" id="postion'+ sNo +'" type="text"   placeholder="Broker" min="0"style="position:relative;width:90px;" step=".001"  name="Broker' + sNo + '"   /></td><td width="25px"><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel" ></a></b></td>';
  
    newRow.append(cols); 



                   //--- adding new product row
    if (counter == 10) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
    var or='#inv_particulars'+sNo;
    change_inv_type(or);
  counter++;

  (".percentage1"+sNo).hide();


  
  if(sNo == 6){  $("tr.blankRow").slideUp(3000).fadeOut("slow");  }  //----- hiding blank rows
  
    });
  
  $("table.order-list").on("change", 'input[name^="inv_rate"]', function (event) {
    calculateRow($(this).closest("tr"));
    calculateGrandTotal();
  
  });

  $("#addedRows").on("click", "#ibtnDel", function (event) {
    $(this).closest("tr").remove();
    overAllGrand();test_skill();
    calculateGrandTotal();
  
  });

    
  
  
  
//---------- NOTICE FOR CLICK #
var jam = 0;
var sam = "etc";
  $("#rule_notice").on("click", function (event) {
     noticeboard(jam);
     jam++;
  });
  
  $("#inv_emailText").on("click", function (event) {
    noticeboard(sam);
  });
    
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();

}); 



















$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>

 <script type="text/javascript">
   function showProducts(str){

    $('.hideService').css('display', 'none');
    $('.showService').css('display', 'block');

      

    $('.addAttName').attr('name', 'lead_service');
    $('.removeName').removeAttr('name');


    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("product").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getservices.php?q="+str,true);
        xmlhttp.send();
    }
   }




  
function calculate_share(id){

  console.log("hello");

  var no_of_shares = $("#inv_quantity"+id).val();
  var price_of_shares = $("#uom_number"+id).val();

  final = no_of_shares * price_of_shares;

  $("#inv_rate"+id).val(final);
}



function get_hsn(id,g){

  if(id == 2){

     $(".per"+g).show();
    $(".fixed_percent"+g).show();
}else if(id == 1){
    $(".fixed_percent"+g).show();
    $(".per"+g).hide();

}

else{
    $(".per"+g).hide();
    $(".fixed_percent"+g).hide();

}

}



function fixed_fee(id){


var value_of_sahres= $("#inv_rate"+id).val();
var percentage= $("#percentage"+id).val();

console.log(value_of_sahres);
console.log(percentage);

var cal  = value_of_sahres * percentage / 100;

var set = $("#fixed_percent_cal"+id).val(cal);


}









 </script>



<script>
  function script_get(obj,id)
{

  
   var pat = $(obj).val();

   var pat2 = '#RTA_Name'+id;
   var pat3 = '#uom_'+$(obj).data('id');
   // alert(pat3+''+pat2);
   console.log(pat2);
    $.post('script_get.php', {id:pat}, function(result){            
            $(pat2).val(result.rta_name);
            console.log(result.rta_name);
            $(pat3).val(result.uom);
           // alert(result); 
//             window.location=document.URL;
            
        });
}
</script>


<script>
$(document).ready(function () {
    $("input[name='spoc_contact']").on("input", function () {
        // Get the value entered in the input field
        var value = $(this).val();

        // Allow only numbers and ensure max length of 10 digits
        if (!/^\d*$/.test(value) || value.length > 10) {
            // If invalid, trim the value to the first 10 digits
            $(this).val(value.slice(0, 10));
        }
    });
});
</script>

<script>
 
 

$(document).ready(function () {
    var counter = $('#addedRowss tr').length; // Initialize counter with existing rows

    $("#addrowss").on("click", function () {
		if (counter >= 6) { 
            alert("You can only add 6 rows."); 
            return; 
        }
		
        var sNo = counter + 1; 
        var newRow = $("<tr>");
        var cols = "";

        // Create input fields and dropdown for the new row
        cols += '<td><b><input class="form-control" id="milestone_date' + sNo + '" type="date" name="milestone_date[]" placeholder="Milestone Date" /></b></td>';
        cols += '<td><select class="form-control" name="milestone_stage[]" id="milestone_stage' + sNo + '" required>';
        cols += '<option value="" selected disabled>--Milestone Stage--</option>';
        cols += '<option value="ISR Forms">ISR Forms</option>';
        cols += '<option value="Entitlement Letter">Entitlement Letter</option>';
        cols += '<option value="SRN Filing">SRN Filing</option>';
        cols += '<option value="Within 30 Days">Within 30 Days</option>';
        cols += '<option value="Within 60 Days">Within 60 Days</option>';
        cols += '<option value="Within 90 Days">Within 90 Days</option>';
        cols += '</select></td>';
        cols += '<td><b><input class="form-control" id="milestone_amount' + sNo + '" type="number" name="milestone_amount[]" placeholder="Milestone Amount" /></b></td>';
        cols += '<td><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel"></a></td>';

        // Append the new row
        newRow.append(cols);
        $('#addedRowss').append(newRow);
        counter++;

        // Initialize Select2 for dynamically added select elements
        // $('#milestone_stage' + sNo).select2();
    });

    // Delete row functionality
    $("#addedRowss").on("click", "#ibtnDel", function () {
        $(this).closest("tr").remove();
		counter--; 
    });
});

</script>