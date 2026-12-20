
<?php

include_once('../../chklogin.php');
if ($val==1){

    if(date("m")>3){
        $year = date("Y");
        $date = $year."-04-01";
        $cdate = date("Y-m-d");
    } else {
        $year = date("Y")-1;
        $date = $year."-04-01";
        $cdate = date("Y-m-d");
    }

    if($_GET['submit'] == 'Search'){
		$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
        $edate=date('Y-m-d',strtotime($_GET['e_date']));				 
        $aaa="and date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";
        
        $userid=$_GET['userid'];
        $bank=$_GET['bank'];
        $type=$_GET['type'];
        $tid=$_GET['t_id'];
        
        $aaa_1="p_date between '".$sdate."' and '".$edate."' and customer like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $bbb="p_date between '".$sdate."' and '".$edate."' and vendor like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $ccc="date between '".$sdate."' and '".$edate."' and emp_name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $ddd="date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $eee="name like '%".$_GET['customer']."%'";      
    } else {
        $aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
        $sdate=$date;  
        $edate=$cdate;
        $userid='%%';
        $bank='%%';
        $type='%%';
        $tid='%%';
        $yr1 = date("Y");
        $month = date("m");
	 
        if (date('m') <= 3) {
            $start_date = (date('Y')-1)."-04-01";
            $end_date = date('Y')."-03-31";
        } else {
            $start_date = date('Y')."-04-01";
            $end_date = (date('Y')+1)."-03-31";
        } 
        
        $customer='%%';         
        $aaa_1="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $eee="name like '%%'";
    }


    $qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) 
            UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) 
            UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $names = "";
    while ($rowtrans = mysql_fetch_array($rstrans)){
        $names .= "'".$rowtrans['name']."',";
    }
    $names = rtrim($names, ",");

    $total_creditor=0;


    //sales overdraft
    echo $qry_sale="select sum(od) as od from sales where customer IN (".$names.") and $aaa_1";
    echo "<br>";
    $rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
    $row_sale = mysql_fetch_array($rs_sale);
    echo $od_sale = 0-$row_sale['od'];
    echo "<br>";
    
    //purchase overdraft
    echo $qry_purchase="select sum(od) as od from purchase where vendor IN (".$names.") and $bbb";
    echo "<br>";
    $rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
    $row_purchase = mysql_fetch_array($rs_purchase);
    echo $od_purchase = $row_purchase['od'];
    echo "<br>";
    
    //expense overdraft
    echo $qry_expense="select sum(od) as od from emp_expenses where emp_name IN (".$names.") and $ccc";
    echo "<br>";
    $rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
    $row_expense = mysql_fetch_array($rs_expense);
    echo $od_expense = $row_expense['od'];
    echo "<br>";
    
    
    //salary overdraft
    echo $qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name IN (".$names.") and $ddd";
    echo "<br>";
    $rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
    $row_salary = mysql_fetch_array($rs_salary);
    echo $od_salary = $row_salary['nsc'] - $row_salary['payment'];
    echo "<br>";
    
    //investment and loan overdraft
    echo $qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name IN (".$names.")  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
    echo "<br>";
    $rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
    $row_inv = mysql_fetch_array($rs_inv);
    echo $od_inv = $row_inv['paid'] - $row_inv['payment'];
    echo "<br>";
    
    echo $qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name IN (".$names.") and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
    echo "<br>";
    $rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
    $row_loan = mysql_fetch_array($rs_loan);
    echo $od_loan = $row_loan['payment'] - $row_loan['paid'];
    echo "<br>";
    
    $creditor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
    if($creditor>0){
        $total_creditor+=$creditor;
    }
    echo number_format($total_creditor,2);

    echo "<br><br><br>";

    

    
    
    $qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) 
            UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) 
            UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $total_creditor=0;
    $i=1;
    while ($rowtrans = mysql_fetch_array($rstrans)){
        $names .= "'".$rowtrans['name']."',";
        //echo " - " . $i;
        echo "<br>";
        
        //sales overdraft
        $qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa_1";
        $rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
        $row_sale = mysql_fetch_array($rs_sale);
        $od_sale = 0-$row_sale['od'];
        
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
        $od_inv = $row_inv['paid'] - $row_inv['payment'];
        
        $qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
        $rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
        $row_loan = mysql_fetch_array($rs_loan);
        $od_loan = $row_loan['payment'] - $row_loan['paid'];
        
        $creditor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
        if($creditor>0){
            $total_creditor+=$creditor;
        }
         
    ++$i; }
    
   
    echo number_format($total_creditor,2);
    
    
 } else{
    echo "Nothig Found";
 }

?>