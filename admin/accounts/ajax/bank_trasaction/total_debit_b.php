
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

    if($_GET['submit'] == "Search"){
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



    $qrytrans1="select sum(credit) as credit, sum(debit) as debit from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) $aaa ";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    $credit=0.00+$rowtrans1['credit'];
    echo $debit =0.00+$rowtrans1['debit'];
       
    

 } else{
    echo "Nothig Found";
 }

?>