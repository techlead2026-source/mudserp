<?php
     include_once('chklogin.php');
     if ($val==1)
     {
//require_once('../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "AMC Account Reports";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

 $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=AMC Account Reports .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

$aaa="";
 if(!empty($_REQUEST['search'])){
    $s_date =$_GET['s_year']."-04-01";
    $e_date =$_GET['e_year']."-03-31";
    $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
    $aaa.=" c_date >=  '".$s_date."' AND e_date <= '".$e_date."' AND ";
    //$aaa.="p_date between '".$s_date."' and '".$e_date ."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
    $start_date=$s_date; 
    $end_date=$e_date;
          
  } else {
    $yr1 = date("Y");
    $month = date("m");
    if (date('m') <= 3) {
        $start_date = (date('Y')-1)."-04-01";
        $end_date = date('Y')."-03-31"; 
    } else {
        $start_date = date('Y')."-04-01";
        $end_date = (date('Y')+1)."-03-31"; 
    }   
    $aaa.=" c_date >=  '".$start_date."' AND e_date <= '".$end_date."' AND ";
                           
  }

  $to_date=date('Y-m', strtotime("-12 months $start_date"))."-01";
  $from_date=date('Y-m', strtotime("-01 months $start_date"))."-31";

  $aaa_1=" company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
  $bbb_1=" company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
  $ccc_1=" company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
  $ddd_1=" company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";

  $date1 = (date('Y-m-d')-1);
  $start_date15 = (date('Y')+1)."-04-01";
  $end_date15 = (date('Y')+1)."-03-31"; 
  $to_date15=date('Y-m', strtotime("-12 months $start_date15"))."-01";
  $from_date15=date('Y-m', strtotime("-01 months $start_date15"))."-31";
  $ddd_12=" company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";


                                
$qrytrans="select *, SUM(receivable_amt) as receivable_amt from contract where  $aaa company='".$_SESSION['company']."' GROUP BY distributor"; 

$result1=  mysqli_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". 
"Customer" ."\t". 
"Contract Values" ."\t".
"Opening Balance" ."\t".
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
"Sales/Account Manager" ."\n";
$i=1; 
while ($rowdist = mysqli_fetch_array($result1)){


  $sql="select converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
  $sqlRun = mysqli_query($sql) or die (mysqli_error($db));
  while($rowS = mysqli_fetch_assoc($sqlRun)){
    $converterR = $rowS['converter'];
  }

  //===================Opening====================
//sales overdraft
$qry_sale_1="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowdist['distributor']."' and $aaa_1";
$rs_sale_1 = mysqli_query($qry_sale_1, $db) or die (mysqli_error($db));
$row_sale_1 = mysqli_fetch_array($rs_sale_1);
$od_sale_1 = $row_sale_1['od'];
//echo ":old Bal";
//purchase overdraft

$qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowdist['distributor']."' and $bbb_1";
$rs_purchase_1 = mysqli_query($qry_purchase_1, $db) or die (mysqli_error($db));
$row_purchase_1 = mysqli_fetch_array($rs_purchase_1);
$od_purchase_1 = 0-$row_purchase_1['od'];

//expense overdraft
$qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowdist['distributor']."' and $ccc_1";
$rs_expense_1 = mysqli_query($qry_expense_1, $db) or die (mysqli_error($db));
$row_expense_1 = mysqli_fetch_array($rs_expense_1);
$od_expense_1 = 0-$row_expense_1['od'];

//salary overdraft
$qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowdist['distributor']."' and $ddd_1";
$rs_salary_1 = mysqli_query($qry_salary_1, $db) or die (mysqli_error($db));
$row_salary_1 = mysqli_fetch_array($rs_salary_1);
$od_salary_1 = $row_salary_1['payment'] - $row_salary_1['nsc'];

//investment and loan overdraft
$qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_12";
$rs_inv_1 = mysqli_query($qry_inv_1, $db) or die (mysqli_error($db));
$row_inv_1 = mysqli_fetch_array($rs_inv_1);
$od_inv_1 = $row_inv_1['payment']-$row_inv_1['paid'];

$qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_12";
$rs_loan_1 = mysqli_query($qry_loan_1, $db) or die (mysqli_error($db));
$row_loan_1 = mysqli_fetch_array($rs_loan_1);
$od_loan_1 = $row_loan_1['paid']-$row_loan_1['payment'];

// Giver / Reciver overdraft
$qry_giv_rec="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_12";
$rs_giver_revr_run = mysqli_query($qry_giv_rec, $db) or die (mysqli_error($db));
$rs_giver_revr_run1 = mysqli_fetch_array($rs_giver_revr_run);
$od_giver_reciver = $rs_giver_revr_run1['paid']-$rs_giver_revr_run1['payment'];

$qry_giv_rec5="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_12";
$rs_giver_revr_run5 = mysqli_query($qry_giv_rec5, $db) or die (mysqli_error($db));
$rs_giver_revr_run15 = mysqli_fetch_array($rs_giver_revr_run5);
$od_giver_reciver5 = $rs_giver_revr_run15['payment']-$rs_giver_revr_run15['paid'];

// paid - payment condition with creditor  (type-1)
// payment - paid condition with debtor  (type-2)

$opening_balance = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1 + $od_giver_reciver + $od_giver_reciver5; //echo '<br>';

//===================Opening====================

  //===== Sales Month ===============
  $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='4' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
  $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
  while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
    $apr = $rowSApr['total'];
    if(!empty($apr)){
      $apr = $apr;
    } else {
      $apr = '0';
    }
  }

  $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='5' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $may = $rowSApr['total'];
      if(!empty($may)){
        $may = $may;
      } else {
        $may = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='6' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $jun = $rowSApr['total'];
      if(!empty($jun)){
        $jun = $jun;
      } else {
        $jun = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='7' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $jul = $rowSApr['total'];
      if(!empty($jul)){
        $jul = $jul;
      } else {
        $jul = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='8' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $aug = $rowSApr['total'];
      if(!empty($aug)){
        $aug = $aug;
      } else {
        $aug = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='9' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $sep = $rowSApr['total'];
      if(!empty($sep)){
        $sep = $sep;
      } else {
        $sep = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='10' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $oct = $rowSApr['total'];
      if(!empty($oct)){
        $oct = $oct;
      } else {
        $oct = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='11' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $nov = $rowSApr['total'];
      if(!empty($nov)){
        $nov = $nov;
      } else {
        $nov = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='12' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $dec = $rowSApr['total'];
      if(!empty($dec)){
        $dec = $dec;
      } else {
        $dec = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='1' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $jan = $rowSApr['total'];
      if(!empty($jan)){
        $jan = $jan;
      } else {
        $jan = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='2' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $feb = $rowSApr['total'];
      if(!empty($feb)){
        $feb = $feb;
      } else {
        $feb = '0';
      }
    }

    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='3' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
      $mar = $rowSApr['total'];
      if(!empty($mar)){
        $mar = $mar;
      } else {
        $mar = '0';
      }
    }
  //===== Sales Month #END ===========

  // ====== Recovery Status ========
  $recovery_status="0";
  $r_status = "select SUM(credit) as credit from bank_trans where (credit <> 0 or debit <> 0) AND name = '".$rowdist['distributor']."' AND date between '".$start_date."' and '".$end_date."' GROUP BY name";
  $r_statusRun = mysqli_query($r_status, $db) or die(mysqli_error($db));
  while ($rowRS = mysqli_fetch_array($r_statusRun)) {
    $recovery_status = $rowRS['credit'];
  }
  // ===== Recovery Status #END ======

  // ============== NextMilestone =========
  $NextMilestone="0";
  $NextMilestone = (($opening_balance+$jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec)-$recovery_status);
  // =============== NextMilestone #END ===


  // ==== Sales Person =========
  $sales_person="";
  $access="select name from user where userid = '".$converterR."' AND lead = 'yes' AND company='".$_SESSION['company']."'";
  $result2=  mysqli_query($access);
  while ($rowCnvt = mysqli_fetch_array($result2)){ 
    $sales_person = $rowCnvt['name'];
  } 
  // ==== Sales Person #END ====

  echo $i."\t".
  $rowdist['distributor']."\t".
  $rowdist['receivable_amt']."\t".
  $opening_balance."\t".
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
  $sales_person."\n";

$i++; 
     
}
 
}
?>