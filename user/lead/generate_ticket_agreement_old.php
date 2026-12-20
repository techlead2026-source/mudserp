<?php 
include_once('chklogin.php');

if($val == 1){

  $customer_id = $_GET['id'];

$query = 'Select * from customer where sno = "'.$customer_id.'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data =  mysql_fetch_array($rstrans);

     $customer_id  = $customer_data['name'];
     $email  = $customer_data['email'];
     $lead_service  = $customer_data['shares1'];

    $variable = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ');
       $i = 0;
       $last_id = "";

       // print_r($_POST):
       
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
         $no_of_shares = "no_of_shares" . "$i";
         $milestone_date1 = "milestone_date" . "$i";
          $shares1 = "name_of_script" . "$i";
          $broker_name = "broker_name" . "$i";
          $inv_particulars = "inv_particulars" . "$i";
          $name_of_script = "name_of_script" . "$i";
          $no_of_shares = "no_of_shares" . "$i";

         $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'
and user_id='ticket'";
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



               $qry_tkt_id="select * from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']." order by ASC tkt_id'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['tkt_id'];
				
				
				if($tkt_id==''){
						$sql = "SHOW TABLE STATUS LIKE 'support_tktdetails'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
 $next_id = $row['Auto_increment'];
 $tkt_id=$next_id;

}

                 $qry_tkt_id1="select * from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."' order by tkt_id DESC";
                $rs_tkt_id1=$conn->query($qry_tkt_id1);
                $row_tkt_id1=$rs_tkt_id1->fetch_assoc();
                $sub_ticket=$row_tkt_id1['sub_ticket'];
                  // print_r($sub_ticket);
                  // die;

                if ($sub_ticket == " A") {
                  // echo "string";
                  // die;
                  $value = $tkt_id.' '."B";
                }
                else if($sub_ticket == $tkt_id." B") {
                  // echo "string";
                  // die;
                  $value = $tkt_id.' '."C";
                }else if ($sub_ticket == $tkt_id." C") {
                  $value = $tkt_id.' '."D";
                } else if ($sub_ticket == $tkt_id." D") {
                  $value = $tkt_id.' '."E";
                }else if ($sub_ticket == $tkt_id." E") {
                  $value = $tkt_id.' '."F";
                }else if ($sub_ticket == $tkt_id." F") {
                  $value = $tkt_id.' '."G";
                }else if ($sub_ticket == $tkt_id." G") {
                  $value = $tkt_id.' '."H";
                }else if ($sub_ticket == $tkt_id." H") {
                  $value = $tkt_id.' '."I";
                }else if ($sub_ticket == $tkt_id." I") {
                  $value = $tkt_id.' '."J";
                }else  {
                  $value = $tkt_id.' '.$value;
                }


                if ($tkt_id) {
            $qry_tkt="insert into support_tktdetails (script_id,broker_name,drive_link,name_of_script,no_of_shares,sub_ticket,cust_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date, company_id) values ('".$_POST[$script_id]."','".$customer_data1['broker_name']."','".$customer_data1['drive_link']."','".$_POST[$name_of_script]."','".$customer_data1['no_of_shares']."','".$value."','".$_POST['cust_id']."','".$_SESSION['user_sno']."','".mysqli_real_escape_string($conn, $_POST['subject'])."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Not Assigned','".mysqli_real_escape_string($conn, $_POST['category'])."','".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."','".mysqli_real_escape_string($conn, $_POST['p_level'])."','Open','".mysqli_real_escape_string($conn, $_POST['description'])."','".$today."','".$_SESSION['company_id']."')";
              $exe_tkt=$conn->query($qry_tkt);
              $last_id = mysqli_insert_id($conn);
			  
              $qry_tkt_ids="SELECT MIN(tkt_id) AS earliest_tkt_id FROM support_tktdetails WHERE cust_id='" . $_POST['cust_id'] . "' AND company_id='" . $_SESSION['company_id'] . "'";  
                $rstrs = mysql_query($qry_tkt_id) or die (mysql_error($db));
					$getalldetail= mysql_fetch_array($rstrs);
					$ticket= $getalldetail['tkt_id'];
					
					
					
					
    $qry_tkt_ids1 = "SELECT * FROM support_tktdetails WHERE cust_id='" . $_POST['cust_id'] . "' AND company_id='" . $_SESSION['company_id'] . "' ORDER BY tkt_id";
    $rstrs1 = $conn->query($qry_tkt_ids1);


    while ($rows = $rstrs1->fetch_assoc()) {
        $sub_ticket = $rows['sub_ticket'];
        $alpha_suffix = preg_replace('/[0-9]/', '', $sub_ticket);
        $new_sub_ticket = $ticket . $alpha_suffix;
        $update_query = "UPDATE support_tktdetails SET sub_ticket='" . $new_sub_ticket . "' WHERE cust_id='" . $_POST['cust_id'] . "' AND company_id='" . $_SESSION['company_id'] . "' AND tkt_id='" . $rows['tkt_id'] . "'";
        $conn->query($update_query);
    }

              if (empty($last_id)) {
                $last_id += mysqli_insert_id($conn);

              }

              
              $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."','".$value."','".$last_id."','".$_SESSION['company_id']."','".$_POST['cust_id']."','".$_POST[$broker_name]."')";
              $exe_tkt=$conn->query($qry_tkt);



            }else{
              $qry_tkt="insert into support_tktdetails (script_id,broker_name,drive_link,name_of_script,no_of_shares,sub_ticket,cust_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date, company_id) values ('".$_POST[$script_id]."','".$customer_data1['broker_name']."','".$customer_data1['Drive_Link1']."','".$_POST[$name_of_script]."','".$customer_data1['no_of_shares']."','".$value."','".$_POST['cust_id']."','".$_SESSION['user_sno']."','".mysqli_real_escape_string($conn, $_POST['subject'])."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Not Assigned','".mysqli_real_escape_string($conn, $_POST['category'])."','".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."','".mysqli_real_escape_string($conn, $_POST['p_level'])."','Open','".mysqli_real_escape_string($conn, $_POST['description'])."','".$today."','".$_SESSION['company_id']."')";
              $exe_tkt=$conn->query($qry_tkt);


              // print_r($qry_tkt);


              // die;

               $last_id = mysqli_insert_id($conn);

              $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."','".$value."','".$last_id."','".$_SESSION['company_id']."','".$_POST['cust_id']."','".$_POST[$broker_name]."')";
              $exe_tkt=$conn->query($qry_tkt);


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
                  // $to_email = 'saurabdahiya870@gmail.com';
                  // $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];
                    leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);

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