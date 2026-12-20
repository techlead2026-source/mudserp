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
HEADER("Content-Disposition: attachment; filename=Customer Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

// === SEARCH
$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
if(isset($_REQUEST['e_date'])){
    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
}else{
    $e_date = date('Y-m-d');
}
$aaa='';
if ($_REQUEST['submit'] == 'Search') {
    if($s_date){
        $aaa.="date between '" . $s_date . "' and '" . $e_date . "' and "; 
    }
    if($_REQUEST['source']){
        $aaa.="source='".$_REQUEST['source']."' and "; 
    }
    
  $aaa.= "lead_company like '%" . $_REQUEST['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_REQUEST['product']) . "%' and status like '" . mysql_real_escape_string($_REQUEST['status']) . "%' and sno like '%" . $_REQUEST['L_id'] . "%' and sno like '" . $_REQUEST['clead'] . "' and company='" . $_SESSION['company'] . "'";
} elseif (!empty($_REQUEST['keyword'])) {
  $erer='';
    $key_data=$_REQUEST['keyword'];
    if($key_data){
      $erer .=" or extra_col1 like '%".$key_data."%'";
      $erer .=" or extra_col2 like '%".$key_data."%'";
      $erer .=" or extra_col3 like '%".$key_data."%'";
      $erer .=" or extra_col4 like '%".$key_data."%'";
      $erer .=" or extra_col5 like '%".$key_data."%'";
      $erer .=" or extra_col6 like '%".$key_data."%'";
      $erer .=" or extra_col7 like '%".$key_data."%'";
      $erer .=" or extra_col8 like '%".$key_data."%'";
      $erer .=" or extra_col9 like '%".$key_data."%'";
      $erer .=" or extra_col10 like '%".$key_data."%'";
      $erer .=" or extra_col11 like '%".$key_data."%'";
      $erer .=" or extra_col12 like '%".$key_data."%'";
      $erer .=" or extra_col13 like '%".$key_data."%'";
      $erer .=" or extra_col14 like '%".$key_data."%'";
      $erer .=" or extra_col15 like '%".$key_data."%'"; 
    }
  $aaa .= "(lead_company like '%" . $_REQUEST['keyword'] . "%' or source like '%".$_REQUEST['keyword']."%' or designation like '%" . $_REQUEST['keyword'] . "%' or person_name like '%" . $_REQUEST['keyword'] . "%' or product like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or status like '" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_REQUEST['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' or contact like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' or email like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' $erer) and company='" . $_SESSION['company'] . "'";
}
else {
  $aaa .= "company='".$_SESSION['company']."' ";
}





// === SEARCH #END

// == Deal Size --
$dealsize=0;
$qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' AND $aaa $sqlQlfed";
$rdeal = mysql_query($qrydeal) or die (mysql_error($db));
while($row = mysql_fetch_assoc($rdeal)){
    $dealsize=$row['dealsize']+$dealsize;
}
// == Deal Size #END

/* ###
if(isset($_GET['export']))
{
$aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and lead_company like '%".$_GET['lead_company']."%' and product like '%".mysql_real_escape_string($_GET['product'])."%' and sno like '%".$_GET['L_id']."%' and company='".$_SESSION['company']."'";
			
}		  
else{
$aaa="company='".$_SESSION['company']."'";
				
}
### */

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' $sqlQlfed order by sno";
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

$qrytrans="select * from lead_info where $aaa $sqlQlfed order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "Total Deal Size: INR ".$dealsize."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Lead ID" ."\t". "Tracking ID" ."\t". "Added By" ."\t". "Assign To" ."\t". "Contact No" ."\t". "Reporting Date" ."\t". "Lead Status" ."\t". "Follow Up Date" ."\t". "Contact Person" ."\t". "Company Name" ."\t". "Email ID" ."\t". "Product/Service" ."\t". "Category" ."\t". "Lead Source" ."\t". "State" ."\t". "City" ."\t". "Deal Size" ."\t". "Remark" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
$cno=$rowtrans['sno'];

    echo $i."\t".$clead_id[$cno]."\t".$rowtrans['sno']."\t".display_usernamebyuserid($rowtrans['lead_adder'])."\t".display_usernamebyuserid($rowtrans['assign_to'])."\t".$rowtrans['contact']."\t".$rowtrans['date']."\t".$rowtrans['status']."\t".$rowtrans['next_call']."\t".$rowtrans['person_name']."\t".$rowtrans['lead_company']."\t".$rowtrans['email']."\t".$rowtrans['product']."\t".$rowtrans['product_s']."\t".$rowtrans['source']."\t".$rowtrans['state']."\t".$rowtrans['city']."\t".$rowtrans['dealsize']."\t".$rowtrans['remark']."\n";

$i++; 
     
}

?>



<?php
}
?>


