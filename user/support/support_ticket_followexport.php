<?php
     include_once('chklogin.php');
     if ($val==1)
     {
         //visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Lead Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

 $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Ticket Details .$file_ending");
HEADER("Pragma: no-cache");


?>
<?php


if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='1970-01-01';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}
 

if($_GET['search'] == 'Filter')
    {
        $ad='';
    if($_GET['level']){
        $ad="level='".$_GET['level']."' and ";  
    }
    if($_GET['status']){
            $ad="status='".$_GET['status']."' and ";
//          $ad="status !='Closed' and ";  
    }
    $aaa="";
    if($_GET['keyword']){  
        $aaa .=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
    }
    
        $aaa .=" department like '".$user_department."' and $ad esc_lvl like '".$user_esc_lvl."' and date(date) between '".$s_date."' and '".$e_date."' and tkt_id like '%".$_GET['tkt_id']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and ( next_follow_up_date between '$s_date' and '$e_date' OR next_follow_up_date = '' OR next_follow_up_date is NULL)";
                
    }
    else 
    {
        $aaa=" department like '".$user_department."' and esc_lvl like '".$user_esc_lvl."' and company_id='".$_SESSION['company_id']."' and ( next_follow_up_date between '$s_date' and '$e_date' OR next_follow_up_date = '' OR next_follow_up_date is NULL)";
            
    }

    if($user_esc_lvl == '2'){
        $aaa = $aaa. " and assign_to = '".$_SESSION['user_id']."'";
    }

    if($user_esc_lvl == '3'){
        $aaa = $aaa. " and assign_to = '".$_SESSION['user_id']."'";
    }


/*********************************
 * BEGIN Company wise leadId
 *********************************/

//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/

 $qrytrans="select * from support_tktdetails WHERE $aaa order by tkt_id DESC"; 
//echo $qrytrans;
$result1=  mysqli_query($conn, $qrytrans);
//echo $_SESSION['company']."\n";
//echo "\t\t\t".$title."\n";
     

echo "S.No" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Department" ."\t". "Category" ."\t" . "Service" ."\t". "Subject" ."\t". "Status" ."\t". "Priority" ."\t". "Country Name" ."\t". "State Name" ."\t". "Date Opened" ."\t". "Previous Follow Date" ."\t". "Next Follow Date" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
$cno=$rowtrans['tkt_id'];




$qry_name = "select name,contact, userid from customer where email='".$rowtrans['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);


  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

 
  
  $contactss = $row_name['contact'];
   $contactss = str_replace(' ', '', $contactss);
  
 

  $next_follow_up_date = $rowtrans['next_follow_up_date'];
  $prev_follow_up_date = $rowtrans['prev_follow_up_date'];




  
  
$qrytrans111 = "select * from tbl_tata_ivr where 1 and (exective_no  = '$contactss' or test = '$contactss') order by id DESC limit 1";
    $rstrans111 = mysql_query($qrytrans111, $db) or die(mysql_error($db));
	$sel_data= mysql_fetch_assoc($rstrans111);
	$sel_date_time = isset($sel_data['test_date']) ? $sel_data['test_date'] : null;

if ($sel_date_time) {
    $timestamp = strtotime($sel_date_time);
    $sel_date = $timestamp ? date('Y-m-d', $timestamp) : '';
} else {
    $sel_date = '';
}
	 
 $current_date= date('Y-m-d');	
 if($sel_date>=$current_date){
	 $prev_follow_up_dates=$sel_date;
 }elseif($prev_follow_up_date>=$current_date){
	 $prev_follow_up_dates=$prev_follow_up_date;
 }
 elseif(!empty($prev_follow_up_date)){
	 $prev_follow_up_dates=$prev_follow_up_date;
 }
 else{
	 $prev_follow_up_dates = !empty($prev_follow_up_date) ? $prev_follow_up_date : $sel_date;
 }

	
	
	
	
	 if (!empty($rowtrans['next_follow_up_date'])) {
   
		$next_follow_up_date = $rowtrans['next_follow_up_date'];
	}else{
		if($sel_date){
			$timestamp = strtotime($sel_date);
			$next_follow_up_date = date('Y-m-d', strtotime("+15 days", $timestamp));
		}else{
			$next_follow_up_date = '';
		}
	} 

	 
	

    echo $i."\t".$rowtrans['tkt_id']."\t".$rowtrans['cust_id']."\t".$rowtrans['department']."\t".$rowtrans['category']."\t".$rowtrans['service']."\t".$rowtrans['subject']."\t".$rowtrans['status']."\t".$rowtrans['level']."\t".$rowtrans['country_name']."\t".$rowtrans['state_name']."\t".$rowtrans['date']."\t".$prev_follow_up_dates."\t".$next_follow_up_date."\n";

$i++; 
     
}

?>



<?php
}
?>