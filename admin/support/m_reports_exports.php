<?php
     include_once('chklogin.php');
     if ($val==1)
     {

      
//require_once('../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "AMC Contract Reports";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

 $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=AMC Contract Reports .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

//if(isset($_GET['e_date']))
//{
//$aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and lead_company like '%".$_GET['lead_company']."%' and product like '%".mysql_real_escape_string($_GET['product'])."%' and sno like '%".$_GET['L_id']."%' and company='".$_SESSION['company']."'";
//			
//}		  
//else{
//$aaa="company='".$_SESSION['company']."'";
//				
//}

function get_user_name_7($id,$conn){
    $name='';
    $qry_name="select * from user where userid='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    return $name;
}

//==========
$aaaM="";$aaaM1="";
    
    if($_REQUEST['search'] == 'Filter'){
      $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
      $s_date = date('Y-m');
      $s_date =$s_date."-01";
      if($_REQUEST['s_date'] !=''){
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
        $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
        $aaaM .= "p_date between '".$s_date."' and '".$e_date."' AND ";
        $aaaM1 .= "AND date between '".$s_date."' and '".$e_date."'";
        //$aaaM .= "p_date between '".$start_date."' and '".$end_date."' AND ";
      }
      $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";
    }
  //=======
    //===========
    $aaaM="";$aaaM1="";$aaa="";
    if($_REQUEST['search'] == 'Filter'){
      $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
      $s_date = date('Y-m');
      $s_date =$s_date."-01";
      if($_REQUEST['s_date'] !=''){
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
        ##$aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
        $aaa.=" (c_date between '".$s_date."' and '".$e_date."') AND";
        $aaaM .= "p_date between '".$s_date."' and '".$e_date."' AND ";
        $aaaM1 .= "AND date between '".$s_date."' and '".$e_date."'";
        //$aaaM .= "p_date between '".$start_date."' and '".$end_date."' AND ";
      }
      $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";
    } else {
      $s_date = date("Y-m-01");
      $e_date = date("Y-m-d"); 
      $aaa.=" (c_date between '".$s_date."' and '".$e_date."') AND ";
      $aaaM .= "p_date between '".$s_date."' and '".$e_date."' AND ";
      $aaaM1 .= "AND date between '".$s_date."' and '".$e_date."'";
    }
    //===========



                                
$qrytrans="select * from contract where $aaa company='".$_SESSION['company']."' order by sno desc"; 
 
//$qrytrans="select * from lead_info where $aaa order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t".  
"Contract Id" ."\t". 
"Ticket Id" ."\t".
"Customer" ."\t". 
"Service Name" ."\t". 
"Start Date" ."\t". 
"End Date"."\t". 
"Assignment Closure Month"."\t". 
"Contract Values" ."\t".
"Expense" ."\t".
"Status" ."\t".
"Apr" ."\t".
"May" ."\t".
"Jun" ."\t".
"Jul" ."\t".
"Aug" ."\t".
"Sep" ."\t".
"Oct" ."\t".
"Nov" ."\t".
"Dec" ."\t".
"Jan" ."\t".
"Feb" ."\t".
"March" ."\t".
"Recovery Status" ."\t".
"Next Milestone" ."\t".
"Assigned" ."\t".
"Sales/Account Manager" ."\n";
ignore_user_abort(0);
set_time_limit(0);
$i=1; 
while ($rowdist = mysql_fetch_array($result1)){

  if($i % 5==0){
    //usleep(100);
    //echo $i; echo "<br>";
    //die();
  }

  // ===== Find Ticket ID =====
  $ticket_id = "";
  $sql="select email, converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
  $sqlRun = mysql_query($sql) or die (mysql_error($db));
  while($rowS = mysql_fetch_assoc($sqlRun)){
    $customer_email = $rowS['email'];
    $converterR = $rowS['converter'];
  }
  
  $sql1="select tkt_id, assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
  $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
  while($rowS1 = mysql_fetch_assoc($sql1Run)){
    $ticket_id = $rowS1['tkt_id'];
  }
  // ===== Find Ticket ID #END =====

  // ====== Clouser Month ===========
  $time=strtotime($rowdist['e_date']);
  $c_month=date("F",$time);
  // ====== Clouser Month #END ======

  //=== Expense Value =======
  $expenseVal = 0;
  //$exps = "select SUM(total) as total from emp_expenses WHERE date >= '".$rowdist['c_date']."' AND date <= '".$rowdist['e_date']."' AND sel_acc_t = '".$rowdist['distributor']."' ";
  $exps = "select SUM(total) as total from emp_expenses WHERE sel_acc_t = '".$rowdist['distributor']."' AND pro_service = '".$rowdist['service']."' ";
  $expsRun = mysql_query($exps, $db) or die(mysql_error($db));
  while ($rowExp = mysql_fetch_array($expsRun)) {
    $expenseVal = $rowExp['total'];
  }

  //=== Expense Value #END ==

  //===== Sales Month ===============
  $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='4' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
  $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
  while ($rowSApr = mysql_fetch_array($salesAprRun)) {
    $apr = $rowSApr['total'];
    if(!empty($apr)){
      $apr = $apr;
    } else {
      $apr = '0';
    }
  }

  $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='5' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $may = $rowSApr['total'];
      if(!empty($may)){
        $may = $may;
      } else {
        $may = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='6' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jun = $rowSApr['total'];
      if(!empty($jun)){
        $jun = $jun;
      } else {
        $jun = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='7' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jul = $rowSApr['total'];
      if(!empty($jul)){
        $jul = $jul;
      } else {
        $jul = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='8' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $aug = $rowSApr['total'];
      if(!empty($aug)){
        $aug = $aug;
      } else {
        $aug = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='9' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $sep = $rowSApr['total'];
      if(!empty($sep)){
        $sep = $sep;
      } else {
        $sep = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='10' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $oct = $rowSApr['total'];
      if(!empty($oct)){
        $oct = $oct;
      } else {
        $oct = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='11' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $nov = $rowSApr['total'];
      if(!empty($nov)){
        $nov = $nov;
      } else {
        $nov = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='12' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $dec = $rowSApr['total'];
      if(!empty($dec)){
        $dec = $dec;
      } else {
        $dec = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='1' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jan = $rowSApr['total'];
      if(!empty($jan)){
        $jan = $jan;
      } else {
        $jan = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='2' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $feb = $rowSApr['total'];
      if(!empty($feb)){
        $feb = $feb;
      } else {
        $feb = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='3' AND $aaaM  service = '".$rowdist['service']."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $mar = $rowSApr['total'];
      if(!empty($mar)){
        $mar = $mar;
      } else {
        $mar = '0';
      }
    }
  //===== Sales Month #END ===========

    // ====== Recovery Status ========

    $recovery_status=0;
    $r_status = "select SUM(credit) as credit from bank_trans where (credit <> 0 or debit <> 0) AND name = '".$rowdist['distributor']."' $aaaM1 GROUP BY name";
    $r_statusRun = mysql_query($r_status, $db) or die(mysql_error($db));
    while ($rowRS = mysql_fetch_array($r_statusRun)) {
      $recovery_status = $rowRS['credit'];
    }
    // ===== Recovery Status #END ======

  // ============== NextMilestone =========
  $NextMilestone="0";
  $NextMilestone = (($jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec)-$recovery_status);
  // =============== NextMilestone #END ===



  // ==== Assigned ========
  $assinedUser="";
  $sql1="select assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
  $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
  while($rowS1 = mysql_fetch_assoc($sql1Run)){
    $userNames = get_user_name_7($rowS1['assign_to'],$conn);
    if(!empty($userNames)){
      $assinedUser = $userNames;
    } else {
      $assinedUser = "Not Assigned";
    }
  }
  // ==== Assigned #END ======

  // ==== Sales Person =========
  $sales_person="";
  $access="select name from user where userid = '".$converterR."' AND lead = 'yes' AND company='".$_SESSION['company']."'";
  $result2=  mysql_query($access);
  while ($rowCnvt = mysql_fetch_array($result2)){ 
    $sales_person = $rowCnvt['name'];
  }
  // ==== Sales Person #END ====

  echo $i."\t".
  $rowdist['sno']."\t".
  $ticket_id."\t".
  $rowdist['distributor']."\t".
  $rowdist['service']."\t".
  $rowdist['c_date']."\t".
  $rowdist['e_date']."\t".
  $c_month."\t".
  $rowdist['receivable_amt']."\t".
  $expenseVal ."\t".
  $rowdist['status']."\t".
  $apr."\t".
  $may."\t".
  $jun."\t".
  $jul."\t".
  $aug."\t".
  $sep."\t".
  $oct."\t".
  $nov."\t".
  $dec."\t".
  $jan."\t".
  $feb."\t".
  $mar."\t".
  $recovery_status."\t".
  $NextMilestone  ."\t".
  $assinedUser."\t".
  $sales_person."\n";

$i++; 
     
}
 
}
?>