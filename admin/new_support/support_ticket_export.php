<?php
     include_once('chklogin.php');
     if ($val==1)
     {
	visited($_SERVER['REMOTE_ADDR'], 'Downloaded:Help Desk Management/Downloaded Tickets Details Pdf ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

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

if(isset($_GET['export'])) {
    $conditions = ["company_id='" . $_SESSION['company_id'] . "'"];

    if (!empty($_GET['tkt_id'])) {
        $tkt_id = mysqli_real_escape_string($conn, $_GET['tkt_id']);
        $conditions[] = "tkt_id LIKE '%$tkt_id%' or subject LIKE '%$tkt_id%'";    
    }
	
	 if (!empty($_GET['level'])) {
        $level = mysqli_real_escape_string($conn, $_GET['level']);
        $conditions[] = "level = '$level'";
    }

    if (!empty($_GET['userid'])) {
        $userid = mysqli_real_escape_string($conn, $_GET['userid']);
        $conditions[] = "cust_id LIKE '%$userid%'";
    }
	
	if (!empty($_GET['assign_to'])) {
        $assingto = mysqli_real_escape_string($conn, $_GET['assign_to']);
        $conditions[] = "assign_to LIKE '%$assingto%'";
    }
	
	 if (!empty($_GET['added_by'])) {
		 echo $_GET['added_by'];
        $add_by = mysqli_real_escape_string($conn, $_GET['added_by']);
        $conditions[] = "add_by LIKE '%$add_by%'";
    }

    if (!empty($_GET['service'])) {
        $service = mysqli_real_escape_string($conn, $_GET['service']);
        $conditions[] = "service LIKE '%$service%'";
    }

    $s_date = !empty($_GET['s_date']) ? $_GET['s_date'] : '1970-01-01';
    $e_date = !empty($_GET['e_date']) ? $_GET['e_date'] : date('Y-m-d');
	
	$formated_sdate=  date("Y-m-d", strtotime($s_date)); 
	$formated_edate=  date("Y-m-d", strtotime($e_date));

    if (!empty($s_date) && !empty($e_date)) {
        $conditions[] = "DATE(date) BETWEEN '" . mysqli_real_escape_string($conn, $formated_sdate) . "' AND '" . mysqli_real_escape_string($conn, $formated_edate) . "'";
    }

    if (!empty($_GET['status'])) {
        if ($_GET['status'] == 'Pending') {
            $conditions[] = "status IN ('Open','Customer','Pending','Hold','Assigned','Resolved','In Progress','Customer Pending','Rejected','Reopen','Customer Reply','New Open')";
        } else {
            $status = mysqli_real_escape_string($conn, $_GET['status']);
            $conditions[] = "status = '$status'";
        }
    }

    $aaa = "WHERE " . implode(" AND ", $conditions);
} else {
    $aaa = "WHERE company_id='" . $_SESSION['company_id'] . "'";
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


echo "S.No" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Customer Email" ."\t". "Customer Phone" ."\t". "Department" ."\t". "Category" ."\t" . "Service" ."\t". "Subject" ."\t". "Assign To" ."\t". "Status" ."\t". "Priority" ."\t". "Date Opened" ."\t". "Company" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
$cno=$rowtrans['tkt_id'];
      $qrytra="select name, contact from customer where company='".$_SESSION['company']."' and email ='".$rowtrans['cust_id']."'";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      while($rst = mysqli_fetch_assoc($rstr)){
        $customer_name=$rst['name'];
        $customer_phone=$rst['contact'];
      }


      $assgn="select name,display_username from user where company='".$_SESSION['company']."' and userid = '".$rowtrans['assign_to']."'";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust=$assgn2['display_username'];
      }
      if($assign_to_cust == ''){
        $assign_to_cust="Not Assigned";
      }

    echo $i."\t".$rowtrans['tkt_id']."\t".$customer_name."\t".$rowtrans['cust_id']."\t".$customer_phone."\t".display_department_name($rowtrans['department'])."\t".$rowtrans['category']."\t".$rowtrans['service']."\t".$rowtrans['subject']."\t".$assign_to_cust."\t".$rowtrans['status']."\t".display_priority_name($rowtrans['level'])."\t".$rowtrans['date']."\t".$_SESSION['company']."\n";

$i++; 
     
}

?>



<?php
}
?>