<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
//         echo $_SESSION['company'];
        $qrytrans = "select * from borrowing where sno='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
//       echo  $qrytrans = "select * from bank_trans where (credit <> 0 or debit <> 0) and c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)) {
//            $rowtrans['acc_n'] ;
//            echo "<br>";
            if($rowtrans['acc_n'] == 'Sale/Service')
            { 
//                echo "1";
               $banktrans1="delete from sales where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db));   
                $av="invest_id";
            } 
            elseif ($rowtrans['acc_n'] == 'TDS') {
//                echo "12";
             $banktrans1="delete from sales where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db));   
            $av="invest_id";             
            }
            elseif ($rowtrans['acc_n'] == 'Purchase') { 
//                echo "13";
             $banktrans1="delete from purchase where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db)); 
             $av="invest_id";  
            }
            elseif ($rowtrans['acc_n'] == 'Purchase-TDS') {
//                echo "14";
              $banktrans1="delete from purchase where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db));   
             $av="invest_id";  
            }
            elseif ($rowtrans['acc_n'] == 'Expense') {     
//                echo "15";
              $banktrans1="delete from emp_expenses where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db)); 
            $av="invest_id";  
            }
            elseif ($rowtrans['acc_n'] == 'Expense-TDS') {   
//                echo "16";
             $banktrans1="delete from emp_expenses where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db));  
            $av="invest_id";  
            }
//            ---------------------done---------------
            elseif ($rowtrans['acc_n'] == 'Salary') {    
//                echo "17";
//                $banktrans1="delete from salary where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $banktrans1="delete from salary where b_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
                $bnktrans1 = mysql_query($banktrans1, $db) or die (mysql_error($db));  
                $av="invest_id";  
            }
            elseif($rowtrans['acc_t'] == 'Withdraw')
            {
                $av="withdraw_id";
            }
            elseif($rowtrans['acc_t'] == 'Deposit')
            {
                $av="deposit_id";
            }
            if($rowtrans['trans_type'] == '17') {  $av="loan_id";}
            if($rowtrans['trans_type'] == '20') {  $av="invest_id";}
            if($rowtrans['trans_type'] == '23') {  $av="adv_rcv_id";}
            if($rowtrans['trans_type'] == '24') {  $av="adv_paid_id";}
            if($rowtrans['trans_type'] == '27') {  $av="invest_id";}
            if($rowtrans['trans_type'] == '25') {  
                $av="cptl_acc_id"; 
            }
             if($rowtrans['trans_type'] == '28') { 
                 $av="loan_id";
             }
             if($rowtrans['trans_type'] == '29') { 
                 $av="invest_id";
             }
//            if($rowtrans['trans_type'] == '') {  $av="receiver_ob_id";}
//            if($rowtrans['trans_type'] == '') {  $av="investment_ob_id";}
//            if($rowtrans['trans_type'] == '') {  $av="loan_ob_id";}
//            if($rowtrans['trans_type'] == '') {  $av="cptl_acc_id";} 
            
            
            
//            --------------------

        // Delete From Ledger Too..
        $qrytrans = "select sno from bank_trans where c_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)) {
            $bank_id = $rowtrans['sno'];
        }
        $ledgertrans="delete from tbl_ledger where ref_ids='".$bank_id."' AND ref_type = 'Banking' and company_id='".$_SESSION['company_id']."'";
        $ledgertrans = mysql_query($ledgertrans, $db) or die (mysql_error($db));
        // Delete From Ledger Too #END..
        

       $banktrans="delete from bank_trans where c_id='".$_GET['id']."'  and company_id='".$_SESSION['company_id']."'";
        $bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
//       echo "<br>";
        $profit="delete from profit_loss where $av='".$_GET['id']."'  and company_id='".$_SESSION['company_id']."'";
        $profit_trans = mysql_query($profit, $db) or die (mysql_error($db));
        $pborrowing ="delete from borrowing where sno='".$_GET['id']."'  and company_id='".$_SESSION['company_id']."'";
        $pborrowing_trans = mysql_query($pborrowing, $db) or die (mysql_error($db));
//         echo "<br>";
        }


        

          
        
	  
    print'<script>alert ("Deleted Successfully");</script>'; 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Banking Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
 echo "<script language=javascript>window.location = 'banking.php?p=1'</script>"; 


	 
	 ?>
<html lang="en">
  <head>
  
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
    
  </body>
</html>
<?php
}
	 ?>
