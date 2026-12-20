<?php
     include_once('chklogin.php');
     if ($val==1){

        $qualified_data="";
        $qrycat="select qualified_data from custom_lead_status where company_id='".$_SESSION['company_id']."'";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        while($row_cat = mysql_fetch_assoc($rscat)){
            $qualified_data = $row_cat['qualified_data'];
        }
        $qualified_data = str_replace("[", "(",$qualified_data);
        $qualified_data = str_replace("]", ")",$qualified_data);
        if(!empty($qualified_data)){
            $sqlQlfed = " AND status IN ".$qualified_data."";
        } else {
            $sqlQlfed = "";
        }

         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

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
HEADER("Content-Disposition: attachment; filename=followUp_Reports.$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

		if(isset($_GET['export']))
              {
                $aaa="next_call between '".$_GET['s_date']."' and '".$_GET['e_date']."' and company='".$_SESSION['company']."'";
             }
			 else{
				$aaa="next_call ='".$today."' and company='".$_SESSION['company']."'";
				
				}
	 	$qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
        $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
        $rst2 = mysql_fetch_array($rstr2);


/*********************************
 * BEGIN Company wise leadId
 *********************************/
//$qry_clead_id="SELECT * FROM lead_info where sno NOT IN (SELECT lead_id FROM lead_logs_trans) and status<>'Junk Lead' and status<>'Converted' and status<>'Lost Lead' and status<>'Not interested' and   company='".$_SESSION['company']."' order by sno";
$qry_clead_id="SELECT * FROM lead_info WHERE unattended = '0' and status<>'Junk Lead' and status<>'Converted' and status<>'Lost Lead' and status<>'Not interested' and $aaa $sqlQlfed  order by sno desc";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
          
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/

//$qrytrans="select * from lead_info where sno NOT IN (SELECT lead_id FROM lead_logs_trans) and status<>'Junk Lead' and status<>'Converted' and status<>'Lost Lead' and status<>'Not interested' and   $aaa order by sno DESC";
$qrytrans="SELECT * FROM lead_info WHERE unattended = '0' and status<>'Junk Lead' and status<>'Converted' and status<>'Lost Lead' and status<>'Not interested' and $aaa $sqlQlfed  order by sno desc";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Lead ID" ."\t". "Tracking ID" ."\t". "Contact No" ."\t". "Reporting Date" ."\t". "Lead Status" ."\t". "Follow Up Date" ."\t". "Contact Person" ."\t". "Product/Service" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
$cno=$rowtrans['sno'];

    echo $i."\t".$clead_id[$cno]."\t".$rowtrans['sno']."\t".$rowtrans['contact']."\t".$rowtrans['date']."\t".$rowtrans['status']."\t".$rowtrans['next_call']."\t".$rowtrans['person_name']."\t".$rowtrans['product']."\n";

$i++; 
     
}

?>



<?php
}
?>