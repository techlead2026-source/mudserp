<?php
     include_once('chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Manager/Downloaded Task Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Task Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Task Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php
 $c_demp =$demp='';
    if($emp_id){
        $demp="and a.emp_id='" . $emp_id . "'";
    }
    $customer_id=$_REQUEST['cus_id'];
    if($customer_id){
         $c_demp=" and a.customer_id='" . $customer_id . "' ";
    }
if(isset($_GET['export']))
{
$aaa="and a.assign_date between '".$_GET['s_date']."' and '".$_GET['e_date']."'  $c_demp $demp    and a.company_id='".$_SESSION['company_id']."' order by a.assign_date desc";
			
}		  
else{
    $aaa = " $c_demp $demp   and a.company_id='".$_SESSION['company_id']."' order by a.assign_date desc";
				
}

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qrytrans = "select a.*, b.name, b.userid,b.contact,b.email,b.source,b.address from task_details a join customer b on b.sno = a.customer_id $aaa ";
    

//$qrytrans="select * from lead_info where $aaa order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Task ID" ."\t". "Emp ID" ."\t". "Company Name" ."\t". "Contact Person" ."\t". "Contact No" ."\t". "Email" ."\t". "Lead Source" ."\t". "Address" ."\t". "Task Review" ."\t". "Sales Input" ."\t". "Task Details" ."\t". "Schedule Date" ."\t". "Assign Date" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
$add_date=date('Y-m-d',strtotime($rowtrans['add_date']));

    echo $i."\t".$rowtrans['sno']."\t".display_usernamebyuserid($rowtrans['emp_id'])."\t".$rowtrans['name']."\t".$rowtrans['userid']."\t".$rowtrans['contact']."\t".$rowtrans['email']."\t".$rowtrans['source']."\t".$rowtrans['address']."\t".$rowtrans['review']."\t".$rowtrans['sales_input']."\t".$rowtrans['task_cnt']."\t".$rowtrans['assign_date']."\t".$add_date."\n";

$i++; 
     
}

?>



<?php
}
?>