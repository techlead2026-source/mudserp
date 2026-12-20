<?php
     include_once('chklogin.php');
     if ($val==1)
     {
		   	visited($_SERVER['REMOTE_ADDR'], 'Downloaded:Help Desk Management/Downloaded AMC Contract Pdf ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

//require_once('../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "AMC Contract";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=AMC Contract .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

//if(isset($_GET['e_date']))
//{
//$aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and lead_company like '%".$_GET['lead_company']."%' and product like '%".mysqli_real_escape_string($_GET['product'])."%' and sno like '%".$_GET['L_id']."%' and company='".$_SESSION['company']."'";
//			
//}		  
//else{
//$aaa="company='".$_SESSION['company']."'";
//				
//}
if(isset($_REQUEST['export'])){

    $s_date = date('Y-m');
       $s_date =$s_date."-01";
       if($_REQUEST['s_date'] !='')
       {
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
         $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
       }
   if(isset($_REQUEST['search']))
    {
     $aaa.=" distributor like '%".$_REQUEST['Distributor']."%' and ";
        $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysqli_real_escape_string($db, $_REQUEST['status'])."%' and ";                                    

    }
}


                                
 $qrytrans="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno"; 
 
//$qrytrans="select * from lead_info where $aaa order by sno DESC";
//echo $qrytrans;
$result1=  mysqli_query($db, $qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Contract Id" ."\t". "Customer" ."\t". "Service Name" ."\t". "Start Date" ."\t". "End Date"."\t". "Contract Values" ."\t"."Status" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{


    echo $i."\t".$rowtrans['sno']."\t".$rowtrans['distributor']."\t".$rowtrans['service']."\t".formatDateByCompany($rowtrans['c_date'])."\t".formatDateByCompany($rowtrans['e_date'])."\t".$rowtrans['receivable_amt']."\t".$rowtrans['status']."\n";

$i++; 
     
}
 
}
?>