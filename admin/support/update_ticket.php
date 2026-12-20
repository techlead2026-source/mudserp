<?php 
include_once('chklogin.php');

if($val == 1){

  $customer_id = $_GET['id'];


 $qry_tkt_id="select * from support_tktdetails where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']." order by ASC tkt_id'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['tkt_id'];

$query = 'Select * from agreement_variable where sno = "'.$row_tkt_id['script_id'].'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data1 =  mysql_fetch_array($rstrans);
  $vars = array(
  '{$folliono}'       => $customer_data1['folio'],
  '{$name_of_script}'        => $customer_data1['name_of_script'],
  '{$name_of_shares}'        => $customer_data1['shares'],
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

 $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'
and user_id='ticket'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);
    $description =  strtr($rowtransv1['sla'],$vars);


           


                 // $qry_update="update support_tktdetails set description='".$description."'  where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
                 //    $exe_update=$conn->query($qry_update);
                 // $qry_update="update support_tkt_trans set remark='".$description."'  where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
                 //    $exe_update=$conn->query($qry_update);


$query = 'Select * from stage_master_status where cust_id = "'.$_GET['id'].'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $stage_data_check =  mysql_fetch_array($rstrans);

    if(empty($stage_data_check)){


    // echo "string";

      $sub_ticket = $row_tkt_id['sub_ticket'];

      // print_r($row_tkt_id);

                     $qry_tkt="insert into stage_master_status (ros,sub_ticket,cust_id,company_id,cust_email,broker_name) values ('".$customer_data1['folio']."','".$sub_ticket."','".$_GET['id']."','".$_SESSION['company_id']."','".$_POST['cust_id']."','".$row_tkt_id['broker_name']."')";
                     // print_r($qry_tkt);
              $exe_tkt=$conn->query($qry_tkt);

    }
    // print_r($stage_data_check);
              


              // die;





         


     // print_r($qry_update);
     //            die;




          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
      print'<script>alert ("Ticket Updated successfully");window.location="ticket_invoice.php?id='.$_GET['cus'].'";</script>'; 

}

?>