
<?php
include_once('chklogin.php');
if (isset($_GET['customer'])) {
    

      
// BEGIN select reports type
  // $qry_report="select id,type from acc_report_type";
  // $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  // $report_type='<option value="">Select Report Type</option>';
  //  while($row_report = mysql_fetch_assoc($rs_report))
  //  {
  //  $report_type.='<option value="'.$row_report['id'].'">'.$row_report['type'].'</option>';
  //  }
// END select reports type
  $qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
    while($rst = mysql_fetch_assoc($rstr))
      {
        
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
    }
    
    $qrytra="(select name as name from customer where company='".$_SESSION['company']."') UNION ALL (select name as name from vendor where company='".$_SESSION['company']."') UNION ALL (select name as name from employee where company='".$_SESSION['company']."') ORDER BY name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));

      $cus='';
    while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
    }
    
        
    $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
    
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
  


   
if(isset($_GET['submit']))
              {
              $s_date =$_GET['s_year']."-04-01";
              $e_date =$_GET['e_year']."-03-31";
                  $aaa="p_date between '".$s_date."' and '".$e_date ."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
          $bbb="p_date between '".$s_date."' and '".$e_date ."' and vendor like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
          $ccc="date between '".$s_date."' and '".$e_date ."' and emp_name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $ddd="date between '".$s_date."' and '".$e_date ."' and name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $eee="name like '%".$_GET['customer']."%'";
              
               $start_date=$s_date; //$_GET['s_date'];  
               $end_date=$e_date; //$_GET['e_date'];
               $customer=$_GET['customer'];
               
              }
        else
        {
                              $yr1 = date("Y");
   $month = date("m");
     if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $start_date = (date('Y')-1)."-04-01";
                    $end_date = date('Y')."-03-31"; 
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $start_date = date('Y')."-04-01";
                    $end_date = (date('Y')+1)."-03-31"; 
                } 

                $customer='%%';
                                 $aaa="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $eee="name like '%%'";
                                
        }

                    $to_date=date('Y-m', strtotime("-12 months $start_date"))."-01";
                    $from_date=date('Y-m', strtotime("-01 months $start_date"))."-31";
                    
                     $aaa_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $bbb_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $ccc_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $ddd_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $eee_1="name like '%%'";
          
          /*==== My Code Herer ====*/
          
          $date1 = (date('Y-m-d')-1);

          
                    

                    $start_date15 = (date('Y')+1)."-04-01";
                    $end_date15 = (date('Y')+1)."-03-31"; 

                    $to_date15=date('Y-m', strtotime("-12 months $start_date15"))."-01";
                    $from_date15=date('Y-m', strtotime("-01 months $start_date15"))."-31";
          
          $ddd_12="company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";


          //======== Current Year Result ======
          $aaa_12="company='".$_SESSION['company']."' and p_date between '".$to_date15."' and '".$from_date15."'";
          $bbb_12="company='".$_SESSION['company']."' and p_date between '".$to_date15."' and '".$from_date15."'";
          $ccc_12="company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";
          //==========



   ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

    
    $qrytrans = "(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name";

    //$qrytrans = "select name as name from customer where company='".$_SESSION['company']."' and $eee";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);

    $max = ceil($a / 15);
    if (isset($_GET['p'])) {
        if ($_GET['p'] < 1) {
            $p = 1;
        } else {
            $p = $_REQUEST['p'];
        }
    } else {
        $p = 1;
    }

    if ($p >= $max) {
        if ($p == 1) {
            $q = $r = 1;
        } else {
            $q = $p - 1;
            $r = $p;
        }
    } elseif ($p == "1") {
        $q = $p;
        $r = $p;
    } else {
        $q = $p - 1;
        $r = $p;
    }

    $s = ($p - 1) * 15;
    $t = ($r * 15);
    $qrytrans = "(select name as name,sno from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name,sno from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name,sno from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name LIMIT $s, 15";
    //$qrytrans = "select name as name,sno from customer where company='".$_SESSION['company']."' and $eee ORDER BY name LIMIT $s, 15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
           echo "<pre>"; print_r($rowtrans); exit; 
    //sales overdraft
    $qry_sale="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa";
    $rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
    $row_sale = mysql_fetch_array($rs_sale);
     $od_sale = 0-$row_sale['od'];
//    echo ":New Bal";
    //purchase overdraft
    $qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
    $rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
    $row_purchase = mysql_fetch_array($rs_purchase);
    $od_purchase = $row_purchase['od'];
    
    //expense overdraft
    $qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
    $rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
    $row_expense = mysql_fetch_array($rs_expense);
    $od_expense = $row_expense['od'];
    
    
    //salary overdraft
    $qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
    $rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
    $row_salary = mysql_fetch_array($rs_salary);
    $od_salary = $row_salary['nsc'] - $row_salary['payment'];
    
    //investment and loan overdraft
    $qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
    $rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
    $row_inv = mysql_fetch_array($rs_inv);
    $od_inv = $row_inv['paid']-$row_inv['payment'];
    
    $qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
    $rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
    $row_loan = mysql_fetch_array($rs_loan);
    $od_loan = $row_loan['payment']-$row_loan['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd";
    $rs_giver_revr_run2 = mysql_query($qry_giv_rec1, $db) or die (mysql_error($db));
    $rs_giver_revr_run11 = mysql_fetch_array($rs_giver_revr_run2);
    $od_giver_reciver1 = $rs_giver_revr_run11['payment']-$rs_giver_revr_run11['paid'];

    $qry_giv_rec12="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd";
    $rs_giver_revr_run22 = mysql_query($qry_giv_rec12, $db) or die (mysql_error($db));
    $rs_giver_revr_run112 = mysql_fetch_array($rs_giver_revr_run22);
    $od_giver_reciver2 = $rs_giver_revr_run112['paid']-$rs_giver_revr_run112['payment'];

    // paid - payment condition with creditor  (type-1)
    // payment - paid condition with debtor  (type-2)

    
    
    $debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan + $od_giver_reciver1 + $od_giver_reciver2;

  
//                ===================Closing====================
                  //sales overdraft
    $qry_sale_1="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa_1";
    $rs_sale_1 = mysql_query($qry_sale_1, $db) or die (mysql_error($db));
    $row_sale_1 = mysql_fetch_array($rs_sale_1);
    $od_sale_1 = 0-$row_sale_1['od'];
//    echo ":old Bal";
    //purchase overdraft
    $qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
    $rs_purchase_1 = mysql_query($qry_purchase_1, $db) or die (mysql_error($db));
    $row_purchase_1 = mysql_fetch_array($rs_purchase_1);
    $od_purchase_1 = $row_purchase_1['od'];
    
    //expense overdraft
    $qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
    $rs_expense_1 = mysql_query($qry_expense_1, $db) or die (mysql_error($db));
    $row_expense_1 = mysql_fetch_array($rs_expense_1);
    $od_expense_1 = $row_expense_1['od'];
    
    
    //salary overdraft
    $qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
    $rs_salary_1 = mysql_query($qry_salary_1, $db) or die (mysql_error($db));
    $row_salary_1 = mysql_fetch_array($rs_salary_1);
    $od_salary_1 = $row_salary_1['nsc'] - $row_salary_1['payment'];
    
    //investment and loan overdraft
    $qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_12";
    $rs_inv_1 = mysql_query($qry_inv_1, $db) or die (mysql_error($db));
    $row_inv_1 = mysql_fetch_array($rs_inv_1);
    $od_inv_1 = $row_inv_1['paid']-$row_inv_1['payment'];
    
     $qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_12";
    $rs_loan_1 = mysql_query($qry_loan_1, $db) or die (mysql_error($db));
    $row_loan_1 = mysql_fetch_array($rs_loan_1);
    $od_loan_1 = $row_loan_1['payment']-$row_loan_1['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_12";
    $rs_giver_revr_run = mysql_query($qry_giv_rec, $db) or die (mysql_error($db));
    $rs_giver_revr_run1 = mysql_fetch_array($rs_giver_revr_run);
    $od_giver_reciver = $rs_giver_revr_run1['payment']-$rs_giver_revr_run1['paid'];

    $qry_giv_rec5="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_12";
    $rs_giver_revr_run5 = mysql_query($qry_giv_rec5, $db) or die (mysql_error($db));
    $rs_giver_revr_run15 = mysql_fetch_array($rs_giver_revr_run5);
    $od_giver_reciver5 = $rs_giver_revr_run15['paid']-$rs_giver_revr_run15['payment'];

    // paid - payment condition with creditor  (type-1)
    // payment - paid condition with debtor  (type-2)

     $debtor_1 = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1 + $od_giver_reciver + $od_giver_reciver5; //echo '<br>';
  
//===================Closing====================


/* ======== Find debtor_1 of prevevious finacial year for display dabtor Amount =====*/

          //sales overdraft
    $qry_sale_2="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa_1";
    $rs_sale_2 = mysql_query($qry_sale_2, $db) or die (mysql_error($db));
    $row_sale_2 = mysql_fetch_array($rs_sale_2);
    $od_sale_2 = 0-$row_sale_2['od'];
//    echo ":old Bal";
    //purchase overdraft
    $qry_purchase_2="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
    $rs_purchase_2 = mysql_query($qry_purchase_2, $db) or die (mysql_error($db));
    $row_purchase_2 = mysql_fetch_array($rs_purchase_2);
    $od_purchase_2 = $row_purchase_2['od'];
    
    //expense overdraft
    $qry_expense_2="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
    $rs_expense_2 = mysql_query($qry_expense_2, $db) or die (mysql_error($db));
    $row_expense_2 = mysql_fetch_array($rs_expense_2);
    $od_expense_2 = $row_expense_2['od'];
    
    
    //salary overdraft
    $qry_salary_2="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
    $rs_salary_2 = mysql_query($qry_salary_2, $db) or die (mysql_error($db));
    $row_salary_2 = mysql_fetch_array($rs_salary_2);
    $od_salary_2 = $row_salary_2['nsc'] - $row_salary_2['payment'];
    
    //investment and loan overdraft
    $qry_inv_2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_1";
    $rs_inv_2 = mysql_query($qry_inv_2, $db) or die (mysql_error($db));
    $row_inv_2 = mysql_fetch_array($rs_inv_2);
    $od_inv_2 = $row_inv_2['paid']-$row_inv_2['payment'];
    
     $qry_loan_2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_1";
    $rs_loan_2 = mysql_query($qry_loan_2, $db) or die (mysql_error($db));
    $row_loan_2 = mysql_fetch_array($rs_loan_2);
    $od_loan_2 = $row_loan_2['payment']-$row_loan_2['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_1";
    $rs_giver_revr_run2 = mysql_query($qry_giv_rec2, $db) or die (mysql_error($db));
    $rs_giver_revr_run12 = mysql_fetch_array($rs_giver_revr_run2);
    $od_giver_reciver2 = $rs_giver_revr_run12['payment']-$rs_giver_revr_run12['paid'];

    $qry_giv_rec3="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_1";
    $rs_giver_revr_run3 = mysql_query($qry_giv_rec3, $db) or die (mysql_error($db));
    $rs_giver_revr_run13 = mysql_fetch_array($rs_giver_revr_run3);
    $od_giver_reciver3 = $rs_giver_revr_run13['paid']-$rs_giver_revr_run13['payment'];

     $debtor_2 = $od_sale_2 + $od_purchase_2 + $od_expense_2 + $od_salary_2 + $od_inv_2 + $od_loan_2 + $od_giver_reciver2 + $od_giver_reciver3;


 
// if ( ($debtor>0) || ($debtor_1>0)) {
    echo"<tr><td>".$rowtrans['name']."</td>"
//            . "<td>".$currency." ".number_format($ob,2)."</td>"
            . "<td>".$currency." ".number_format($debtor_1,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_2,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_2,2)."</td>"
            . "<td><a href='debtor_log.php?id=".$rowtrans['sno']."&name=".$rowtrans['name']."&p=1'  class='btn btn-default btn-xs'  title='Add Log'><i class='fa fa-file-text'></i></a></td>"
//            
            . "</tr>";
    $i++;
// }
}
  }

?>


