<?php 
include_once('chklogin.php');

if($val == 1){

  $customer_id = $_GET['id'];

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$query = 'Select * from customer where sno = "'.$customer_id.'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data =  mysql_fetch_array($rstrans);

     $customer_id  = $customer_data['name'];
     $email  = $customer_data['email'];
     $lead_service  = $customer_data['shares1'];

    $variable = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ','AAA','AAB','AAC','AAD','AAE','AAF','AAG','AAH','AAI','AAJ','AAK','AAL','AAM','AAN','AAO','AAP','AAQ','AAR','AAS','AAT','AAU','AAV','AAW','AAX','AAY','AAZ','ABA','ABB','ABC','ABD','ABE','ABF','ABG','ABH','ABI','ABJ','ABK','ABL','ABM','ABN','ABO','ABP','ABQ','ABR','ABS','ABT','ABU','ABV','ABW','ABX','ABY','ABZ','ACA','ACB','ACC','ACD','ACE','ACF','ACG','ACH','ACI','ACJ','ACK','ACL','ACM','ACN','ACO','ACP','ACQ','ACR','ACS','ACT','ACU','ACV','ACW','ACX','ACY','ACZ','ADA','ADB','ADC','ADD','ADE','ADF','ADG','ADH','ADI','ADJ','ADK','ADL','ADM','ADN','ADO','ADP','ADQ','ADR','ADS','ADT','ADU','ADV','ADW','ADX','ADY','ADZ','AEA','AEB','AEC','AED','AEE','AEF','AEG','AEH','AEI','AEJ','AEK','AEL','AEM','AEN','AEO','AEP','AEQ','AER','AES','AET','AEU','AEV','AEW','AEX','AEY','AEZ','AFA','AFB','AFC','AFD','AFE','AFF','AFG','AFH','AFI','AFJ','AFK','AFL','AFM','AFN','AFO','AFP','AFQ','AFR','AFS','AFT','AFU','AFV','AFW','AFX','AFY','AFZ');
       $i = 0;
       $last_id = "";
// echo "string";
       // print_r($_POST);


       // die;
       
       foreach ($variable as $key => $value) {
         # code...
         $i++;
         $check = "check"."$i" ;

  if ($_POST[$check]) {

    
         $inv_description1 = "shares" . "$i";
         $stShareholder1 = "1stShareholder" . "$i";
         $JT2ndholder1 = "JT2ndholder" . "$i";
         $JT3ndholder1 = "JT3ndholder" . "$i";
         $CertificatesAvailable1 = "CertificatesAvailable" . "$i";
         $Case_of_original1 = "Case_of_original" . "$i";
         $case_of_name_change1 = "case_of_name_change" . "$i";
         $Address_Change1 = "Address_Change" . "$i";
         $CorporateAction1 = "CorporateAction" . "$i";
         $Case_History1 = "Case_History" . "$i";
         $Drive_Link1 = "Drive_Link" . "$i";
         $script_id = "script_id" . "$i";
         $RTA_Name1 = "RTA_Name" . "$i";
         $follio_no = "folio" . "$i";
         $price_of_shares1 = "price_of_shares" . "$i";
         $value_of_shares1 = "value_of_shares" . "$i";
         $no_of_shares1 = "no_of_shares" . "$i";
         $milestone_date1 = "milestone_date" . "$i";
          $shares1 = "name_of_script" . "$i";
          $broker_name = "broker_name" . "$i";
          $inv_particulars = "inv_particulars" . "$i";
          $name_of_script = "name_of_script" . "$i";
          $no_of_shares = "no_of_shares" . "$i";

         $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id='ticket'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);


$query = 'Select * from agreement_variable where sno = "'.$_POST[$script_id].'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data1 =  mysql_fetch_array($rstrans);


  $vars = array(
  '{$folliono}'       => $customer_data1['folio'],
  '{$name_of_script}'        => $customer_data1['name_of_script'],
  '{$name_of_shares}'        => $customer_data1['no_of_shares'],
  '{$price_of_shares}'        => $customer_data1['price_of_shares'],
  '{$value_of_shares}'        => $customer_data1['value_of_shares'],
  '{$mile_stone_date}'        => $customer_data1['milestone_date'],
  '{$first_share_holder}'        => $customer_data1['1stShareholder'],
  '{$second}'        => $customer_data1['JT2ndholder'],
  '{$third}'        => $customer_data1['JT3ndholder'],
  '{$certificates_avilable}'        => $customer_data1['CertificatesAvailable'],
  '{$original}'        => $customer_data1['Case_of_original'],
  '{$any_case}'        => $customer_data1['case_of_name_change'],
  '{$address}'        => $customer_data1['Address_Change'],
  '{$corporate_action}'        => $customer_data1['CorporateAction'],
  '{$case_hiostory}'        => $customer_data1['Case_History'],
  '{$drive_link}'        => $customer_data1['Drive_Link'],
  '{$rta_name}'        => $customer_data1['RTA_Name'],
);


    $description =  strtr($rowtransv1['sla'],$vars);

// print_r($description);

// die;
    

         if($customer_data){

            $qrytra="select * from services where service = '".$customer_data[$inv_description1]."'  and company='".$_SESSION['company']."' ";
          $rstransNCE = mysql_query($qrytra, $db) or die(mysql_error($db));

            $get_data =  mysql_fetch_array($rstransNCE);
              $_POST['cust_id'] = $email;
              // $_POST['cust_id'] = $id;
              $_POST['subject'] = $customer_id;
              $_POST['department'] = "Legal";
              $_POST['category'] = $get_data['category'];
              $_POST['service'] = $customer_data[$inv_description1];
              $_POST['p_level'] = "High";
              $_POST['description'] = $description;


              $today  = date('Y-m-d H:i:s');



               $qry_tkt_id="select * from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."' order by tkt_id ASC";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['tkt_id'];

                  // $qry_tkt_id1="select * from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."' order by tkt_id DESC";
                // $rs_tkt_id1=$conn->query($qry_tkt_id1);
                // $row_tkt_id1=$rs_tkt_id1->fetch_assoc();
                // $sub_ticket=$row_tkt_id1['sub_ticket'];
				
				$qry = "SELECT sub_ticket 
FROM support_tktdetails 
WHERE cust_id='".$_POST['cust_id']."' 
AND company_id='".$_SESSION['company_id']."'";
$rs = $conn->query($qry);

$max_index = -1;

while ($row = $rs->fetch_assoc()) {
    $parts = explode(' ', $row['sub_ticket']);
    
    if (isset($parts[1])) {
        $alpha = $parts[1];

        $index = array_search($alpha, $variable);

        if ($index !== false && $index > $max_index) {
            $max_index = $index;
        }
    }
}

$next_alpha = $variable[$max_index + 1];
$value = $tkt_id . ' ' . $next_alpha;

                  // print_r($value);
                  // die;

                // if ($sub_ticket == " A") {
                 
                  // $value = $tkt_id.' '."B";
                // }
                // else if($sub_ticket == $tkt_id." B") {
                
                  // $value = $tkt_id.' '."C";
                // }else if ($sub_ticket == $tkt_id." C") {
                  // $value = $tkt_id.' '."D";
                // } else if ($sub_ticket == $tkt_id." D") {
                  // $value = $tkt_id.' '."E";
                // }else if ($sub_ticket == $tkt_id." E") {
                  // $value = $tkt_id.' '."F";
                // }else if ($sub_ticket == $tkt_id." F") {
                  // $value = $tkt_id.' '."G";
                // }else if ($sub_ticket == $tkt_id." G") {
                  // $value = $tkt_id.' '."H";
                // }else if ($sub_ticket == $tkt_id." H") {
                  // $value = $tkt_id.' '."I";
                // }else if ($sub_ticket == $tkt_id." I") {
                  // $value = $tkt_id.' '."J";
                // }else  {
                  // $value = $tkt_id.' '.$value;
                // }

                if ($tkt_id) {                                 
            $qry_tkt="insert into support_tktdetails (script_id,broker_name,drive_link,name_of_script,no_of_shares,sub_ticket,cust_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date, company_id,agreement_id) values ('".$customer_data1['sno']."','".$customer_data1['broker']."','".$customer_data1['Drive_Link']."','".$customer_data1['name_of_script']."','".$customer_data1['no_of_shares']."','".$value."','".$_POST['cust_id']."','".$_SESSION['user_sno']."','".mysqli_real_escape_string($conn, $_POST['subject'])."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Not Assigned','".mysqli_real_escape_string($conn, $_POST['category'])."','".mysqli_real_escape_string($conn, $customer_data1['shares'])."','".mysqli_real_escape_string($conn, $_POST['p_level'])."','Open','".mysqli_real_escape_string($conn, $_POST['description'])."','".$today."','".$_SESSION['company_id']."','".$_POST[$script_id]."')";
              $exe_tkt=$conn->query($qry_tkt);
              // print_r($qry_tkt);

              // die;
              if (empty($last_id)) {
                $last_id += mysqli_insert_id($conn);

              }

              $la = mysqli_insert_id($conn);

              $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".mysqli_real_escape_string($conn, $customer_data1['shares'])."','".$value."','".$la."','".$_SESSION['company_id']."','".$_POST['cust_id']."','".$customer_data1['broker']."')";
              $exe_tkt=$conn->query($qry_tkt);


           
                      

            }else{
              $qry_tkt="insert into support_tktdetails (script_id,broker_name,drive_link,name_of_script,no_of_shares,sub_ticket,cust_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date, company_id) values ('".$customer_data1['sno']."','".$customer_data1['broker']."','".$customer_data1['Drive_Link']."','".$customer_data1['name_of_script']."','".$customer_data1['no_of_shares']."','".$value."','".$_POST['cust_id']."','".$_SESSION['user_sno']."','".mysqli_real_escape_string($conn, $_POST['subject'])."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Not Assigned','".mysqli_real_escape_string($conn, $_POST['category'])."','".mysqli_real_escape_string($conn, $customer_data1['shares'])."','".mysqli_real_escape_string($conn, $_POST['p_level'])."','Open','".mysqli_real_escape_string($conn, $_POST['description'])."','".$today."','".$_SESSION['company_id']."')";
              $exe_tkt=$conn->query($qry_tkt);
              // print_r($qry_tkt);

              // die;
               $la = mysqli_insert_id($conn);

              $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".mysqli_real_escape_string($conn, $customer_data1['shares'])."','".$value."','".$la."','".$_SESSION['company_id']."','".$_POST['cust_id']."','".$customer_data1['broker']."')";
              $exe_tkt=$conn->query($qry_tkt);



            }

            if(strlen($value) > 3){
              $value = $value;
            }else{
              $value = $la.$value;
            }


			$share_type = $customer_data1['shares'];
			if($share_type == 'Recovery Of Shares'){
				
               $qrytransv = "select * from stage_email_template where template_name = 'INTERO MAIL'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    $get_template = mysql_fetch_assoc($rstransv1);
              // $date = date('Y-m-d');
               $vars = array(
                '{$ticket_id}'       => $value,
                '{$company_name}'        => $customer_data1['name_of_script'],
                '{$stage_status}'        => $_POST['stage'],
                '{$name}'        => $_POST['subject'],
                '{$stage_status_1}'        => $rowre['stage1'],
                '{$stage_status_2}'        => $rowre['stage2'],
                '{$stage_status_3}'        => $rowre['stage3'],
                '{$stage_status_4}'        => $rowre['stage4'],
                '{$stage_status_5}'        => $rowre['stage5'],
                '{$stage_status_6}'        => $rowre['stage6'],
                '{$stage_status_7}'        => $rowre['stage7'],
                '{$srn_number}'        => $rowre['srn_number'],
                '{$POD}'        => $rowre['POD'],
                '{$Date}'        => $rowre['delivered'],
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);

                  $to_email = $_POST['cust_id'];
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];
				  
				  //commented on 5 october 2026
                   // leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);

			}










            

                $qry_tkt_id="select max(tkt_id) as id from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['id'];
                
                $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id) values('".$tkt_id."','".$_POST['cust_id']."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Open','".mysqli_real_escape_string($conn, $_POST['p_level'])."','".mysqli_real_escape_string($conn, $_POST['description'])."','".$row_name['userid']."','".$_SESSION['company_id']."')";
        $exe_qry_tkt=mysqli_query($conn, $qry_tkt_trans);
      }

      }

}

          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
      print'<script>alert ("Ticket added successfully");window.location="ticket_invoice.php?id='.$_GET['id'].'";</script>'; 

}

?>