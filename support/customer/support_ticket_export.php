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

if(isset($_GET['export']))
{
    if(isset($_GET['tkt_id'])){ $tkt_id = $_GET['tkt_id'];}else{$tkt_id='';}
    if(isset($_GET['userid'])){ $userid = $_GET['userid'];}else{$userid='';}
    if(isset($_GET['service'])){ $service = $_GET['service'];}else{$service='';}
    if(isset($_GET['s_date'])){ $s_date = $_GET['s_date'];}else{$datefrom='';}
    if(isset($_GET['e_date'])){ $e_date = $_GET['e_date'];}else{$dateto=date('Y-m-d');}

    
    //$dateto = $_GET['dateto'];
    //$drreferred = $_GET['drreferred'];
    //$name = $_GET['name'];
    //$mobile = $_GET['mobile'];
/*$aaa=" where (date between '".$datefrom."' and '".$dateto."') and pay_name like '%".$pay_name."%' ";*/

/*$aaa="where date(date) between '".$_GET['s_date']."' and '".$_GET['e_date']."' and tkt_id like '%".$_GET['tkt_id']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%'";*/

$aaa="where date(date) between '".$s_date."' and '".$e_date."' and tkt_id like '%".$tkt_id."%' and service like '%".$service."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$userid."%'";
			
}		  
else{
//$aaa="";
$aaa="where company_id='".$_SESSION['company_id']."'";
				
}

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM support_tktdetails  order by tkt_id";
$rs_clead_id=  mysqli_query($conn, $qry_clead_id);
$ci=1;
while ($row_clead_id = mysqli_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['tkt_id'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['tkt_id']=>$ci); 
       //echo $clead_id[$sn];
          
    }
    else{
    $clead_id += array($row_clead_id['tkt_id']=>$ci);
    //echo $clead_id[$sn];
    
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/

$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC";
//echo $qrytrans;
$result1=  mysqli_query($conn, $qrytrans);
//echo $_SESSION['company']."\n";
//echo "\t\t\t".$title."\n";


echo "S.No" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Department" ."\t". "Category" ."\t" . "Service" ."\t". "Subject" ."\t". "Status" ."\t". "Priority" ."\t". "Date Opened" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
$cno=$rowtrans['tkt_id'];

    echo $i."\t".$rowtrans['tkt_id']."\t".$rowtrans['cust_id']."\t".$rowtrans['department']."\t".$rowtrans['category']."\t".$rowtrans['service']."\t".$rowtrans['subject']."\t".$rowtrans['status']."\t".$rowtrans['level']."\t".$rowtrans['date']."\n";

$i++; 
     
}

?>



<?php
}
?>