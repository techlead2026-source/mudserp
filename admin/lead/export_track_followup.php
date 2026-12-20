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
$title = "Pending Follow ups";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Pending Follow ups.$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php


/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' $sqlQlfed order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
        $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';  
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/

$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
        
if(isset($_REQUEST['e_date']))
{
$e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
}
else
{
$e_date = date('Y-m-d');
}

if ($_REQUEST['submit'] == 'Search') {
      $aaa='';
      if($s_date){
          $aaa .= "next_call between '" . $s_date . "' and '" . $e_date . "' and "; 
      }
      if($_REQUEST['source']){
          $aaa.="source='".$_REQUEST['source']."' and "; 
      }

    $aaa.= "lead_company like '%" . $_REQUEST['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_REQUEST['product']) . "%' and status like '" . mysql_real_escape_string($_REQUEST['status']) . "%' and sno like '%" . $_REQUEST['L_id'] . "%' and sno like '" . $_REQUEST['clead'] . "' and company='" . $_SESSION['company'] . "'";
} elseif (!empty($_REQUEST['keyword'])) {

    $aaa = "(lead_company like '%" . $_REQUEST['keyword'] . "%' or source like '%".$_REQUEST['keyword']."%' or person_name like '%" . $_REQUEST['keyword'] . "%' or product like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or status like '" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' or contact like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' or email like '%".mysql_real_escape_string($_REQUEST['keyword'])."%') and company='" . $_SESSION['company'] . "'";
} else {
    $aaa = "company='" . $_SESSION['company'] . "'";
}

//$qrytrans = "select * from lead_info where  status<>'Junk Lead' AND status<>'Converted' and $aaa order by next_call DESC";
if ($_GET['submit'] == 'Search') {
    $qrytrans = "select * from lead_info where company='" . $_SESSION['company'] . "' and next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Junk Lead'  AND status<>'Converted' and $aaa $sqlQlfed order by next_call DESC";
} else {
    $qrytrans = "select * from lead_info where company='" . $_SESSION['company'] . "' and next_call<='" . date('Y-m-d') . "' and next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Junk Lead' AND status<>'Converted' and $aaa $sqlQlfed order by next_call DESC";
}
/*
if ($_REQUEST['submit'] == 'Search') {
    $qrytrans = "select * from lead_info where next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Junk Lead' AND status<>'Converted' and $aaa order by next_call DESC";
} else {
    $qrytrans = "select * from lead_info where next_call<='" . date('Y-m-d') . "' and next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Junk Lead' AND status<>'Converted' and $aaa order by next_call DESC";
}
*/

$dealsize=0;
$qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' AND $aaa $sqlQlfed";
$rdeal = mysql_query($qrydeal) or die (mysql_error($db));
while($row = mysql_fetch_assoc($rdeal)){
    $dealsize=$row['dealsize']+$dealsize;
}


//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "Total Deal Size: INR ".$dealsize."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Lead ID" ."\t". "Tracking ID" ."\t". "Added By" ."\t". "Assign To" ."\t". "Contact No" ."\t". "Contact Person" ."\t". "Deal Size" ."\t". "Follow Date" ."\t". "Lead Status" ."\t". "Deal Size" ."\t". "Ageing" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
$cno=$rowtrans['sno'];
//-------------Ageing calculation start -------         
$age_day=0;
$out_time = date('Y-m-d');
$in_time =date('Y-m-d',strtotime($rowtrans['date']));
$to_time = strtotime($out_time);
$from_time = strtotime($in_time);
$age_day = round(abs($to_time - $from_time) / 86400,2);
  //--------------------------Aging Calculation End ------ 

    echo $i."\t".$clead_id[$cno]."\t".$rowtrans['sno']."\t".display_usernamebyuserid($rowtrans['lead_adder'])."\t".display_usernamebyuserid($rowtrans['assign_to'])."\t".$rowtrans['contact']."\t".$rowtrans['person_name']."\t".$rowtrans['dealsize']."\t".date('d-m-Y',strtotime($rowtrans['next_call']))."\t".$rowtrans['status']."\t".$rowtrans['dealsize']."\t".$age_day."\n";

$i++; 
     
}

?>



<?php
}
?>