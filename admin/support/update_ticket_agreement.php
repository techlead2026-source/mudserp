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
          $tkt_id = "select_tkt_id" . "$i";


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

$tkt_id = $_POST[$tkt_id];

// print_r($tkt_id);


// die;

                if ($tkt_id) {

            $qry_tkt="update support_tktdetails SET  script_id = '".$_POST[$script_id]."',  broker_name ='".$_POST[$broker_name]."'  ,drive_link = '".$customer_data[$Drive_Link1]."',name_of_script = '".$_POST[$name_of_script]."', no_of_shares = '".$_POST[$no_of_shares]."',cust_id = '".$_POST['cust_id']."',subject ='".mysqli_real_escape_string($conn, $_POST['subject'])."',esc_lvl = 1,category = '".mysqli_real_escape_string($conn, $_POST['category'])."', service = '".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."',description = '".mysqli_real_escape_string($conn, $_POST['description'])."' where  company_id = '".$_SESSION['company_id']."' and tkt_id = '".$tkt_id."'";
              $exe_tkt=$conn->query($qry_tkt);

              $la = mysqli_insert_id($conn);


              $query = 'Select * from support_tktdetails where tkt_id = "'.$tkt_id.'" ';
              $rstrans = mysql_query($query, $db) or die(mysql_error($db));
              $tkt_data =  mysql_fetch_array($rstrans);

               $query111 = 'Select * from stage_master_status where cust_id = "'.$tkt_id.'" ';
              $query111 = mysql_query($query111, $db) or die(mysql_error($db));
              $master_data =  mysql_fetch_array($query111);

              // print_r($master_data);
              // die;

              if($master_data){

                  $qry_tkt_trans="update  stage_master_status SET ros = '".$tkt_data['service']."' ,  sub_ticket= '".$tkt_data['sub_ticket']."',cust_email = '".mysqli_real_escape_string($conn, $tkt_data['cust_id'])."' where company_id = '".$_SESSION['company_id']."' and cust_id = '".$tkt_id."' ";
                  $exe_tkt=$conn->query($qry_tkt_trans);

                  // print_r($qry_tkt_trans);
                  // die;

              }else{

              $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".mysqli_real_escape_string($conn, $_POST[$inv_particulars])."','".$tkt_data['sub_ticket']."','".$tkt_data['tkt_id']."','".$_SESSION['company_id']."','".$tkt_data['cust_id']."','".$_POST[$broker_name]."')";
               $exe_tkt=$conn->query($qry_tkt);
            }

              // print_r($qry_tkt);


              // die;

             

            }
                
                $qry_tkt_trans="update  support_tkt_trans  SET cust_id= '".$_POST['cust_id']."',remark = '".mysqli_real_escape_string($conn, $_POST['description'])."',remark_adder = '".$row_name['userid']."' where company_id = '".$_SESSION['company_id']."' and tkt_id = '".$tkt_id."' ";
        $exe_qry_tkt=mysqli_query($conn, $qry_tkt_trans);

// print_r($qry_tkt_trans);
// die;  


      }

      }

}

          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
      print'<script>alert ("Ticket added successfully");window.location="ticket_invoice_update.php?id='.$_GET['id'].'";</script>'; 

}

?>