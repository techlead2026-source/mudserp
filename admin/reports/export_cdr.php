<?php
     include_once('chklogin.php');
     if ($val==1){

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
       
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
HEADER("Content-Disposition: attachment; filename=Marketing Camp Wise MIS .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0"); 

?>
<?php


function cleanData($str) {
    // Escape double quotes by doubling them
    $str = str_replace('"', '""', $str);
    return '"' . $str . '"';
}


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
    if($_REQUEST['state']){
        $aaa.="state='".$_REQUEST['state']."' and "; 
    }
	 if($_REQUEST['campaign_id']){
        $aaa.="campaign_id='".$_REQUEST['campaign_id']."' and "; 
    }
    
  $aaa.= "lead_company like '%" . $_REQUEST['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_REQUEST['product']) . "%' and status like '" . mysql_real_escape_string($_REQUEST['status']) . "%' and sno like '%" . $_REQUEST['L_id'] . "%' and sno like '" . $_REQUEST['clead'] . "' and company='" . $_SESSION['company'] . "'";
  
   if ($_REQUEST["price_min"] != "") {
				$aaa .=
					"and CAST(dealsize AS UNSIGNED) between '" .
					$_REQUEST["price_min"] .
					"' AND '" .
					$_REQUEST["price_max"] .
					"'";
			}  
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
  if ($_REQUEST["price_min"] != "") {
				$aaa .=
					"and CAST(dealsize AS UNSIGNED) between '" .
					$_REQUEST["price_min"] .
					"' AND '" .
					$_REQUEST["price_max"] .
					"'";
			}
}
else {
  $aaa .= "company='".$_SESSION['company']."' ";
}


// $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
// if(isset($_REQUEST['e_date'])){
    // $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
// }else{
    // $e_date = date('Y-m-d');
// }

// $aaa='';

// if ($_REQUEST['submit'] == 'Search') {

    // if($s_date){
        // $aaa.="li.date between '".$s_date."' and '".$e_date."' and "; 
    // }

    // if($_REQUEST['source']){
        // $aaa.="li.source='".$_REQUEST['source']."' and "; 
    // }

    // if($_REQUEST['state']){
        // $aaa.="li.state='".$_REQUEST['state']."' and "; 
    // }

    // $aaa.= "li.lead_company like '%".$_REQUEST['lead_company']."%' 
            // and li.product like '%".mysql_real_escape_string($_REQUEST['product'])."%'
            // and li.status like '".mysql_real_escape_string($_REQUEST['status'])."%'
            // and li.sno like '%".$_REQUEST['L_id']."%'
            // and li.sno like '".$_REQUEST['clead']."'
            // and li.company='".$_SESSION['company']."'";

    // if ($_REQUEST["price_min"] != "") {
        // $aaa .= " and CAST(li.dealsize AS UNSIGNED) between '".$_REQUEST["price_min"]."' AND '".$_REQUEST["price_max"]."'";
    // }

// }
// elseif (!empty($_REQUEST['keyword'])) {

    // $erer=''; 
    // $key_data=$_REQUEST['keyword'];

    // if($key_data){
      // $erer .=" or li.extra_col1 like '%".$key_data."%'";
      // $erer .=" or li.extra_col2 like '%".$key_data."%'";
      // $erer .=" or li.extra_col3 like '%".$key_data."%'";
      // $erer .=" or li.extra_col4 like '%".$key_data."%'";
      // $erer .=" or li.extra_col5 like '%".$key_data."%'";
      // $erer .=" or li.extra_col6 like '%".$key_data."%'";
      // $erer .=" or li.extra_col7 like '%".$key_data."%'";
      // $erer .=" or li.extra_col8 like '%".$key_data."%'";
      // $erer .=" or li.extra_col9 like '%".$key_data."%'";
      // $erer .=" or li.extra_col10 like '%".$key_data."%'";
      // $erer .=" or li.extra_col11 like '%".$key_data."%'";
      // $erer .=" or li.extra_col12 like '%".$key_data."%'";
      // $erer .=" or li.extra_col13 like '%".$key_data."%'";
      // $erer .=" or li.extra_col14 like '%".$key_data."%'";
      // $erer .=" or li.extra_col15 like '%".$key_data."%'"; 
    // }

    // $aaa .= "(li.lead_company like '%".$_REQUEST['keyword']."%' 
            // or li.source like '%".$_REQUEST['keyword']."%' 
            // or li.designation like '%".$_REQUEST['keyword']."%' 
            // or li.person_name like '%".$_REQUEST['keyword']."%' 
            // or li.product like '%".mysql_real_escape_string($_REQUEST['keyword'])."%' 
            // or li.status like '".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // or li.sno like '%".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // or li.lead_adder like '%".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // or li.assign_to like '%".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // or li.contact like '%".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // or li.email like '%".mysql_real_escape_string($_REQUEST['keyword'])."%'
            // $erer)
            // and li.company='".$_SESSION['company']."'";

    // if ($_REQUEST["price_min"] != "") {
        // $aaa .= " and CAST(li.dealsize AS UNSIGNED) between '".$_REQUEST["price_min"]."' AND '".$_REQUEST["price_max"]."'";
    // }

// }
// else {

    // $aaa .= "li.company='".$_SESSION['company']."' ";

// }




// === SEARCH #END

// == Deal Size --
$dealsize=0;
//$qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' AND $aaa ";
$qrydeal="SELECT SUM(li.dealsize) as total_deal
FROM lead_info li
WHERE $aaa";

$rdeal = mysql_query($qrydeal);
$row = mysql_fetch_assoc($rdeal);
$dealsize = $row['total_deal'];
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
  $qry_clead_id="select * from lead_info li where $aaa order by li.last_update DESC";   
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
 
 
 $customer_map = array();

$q = mysqli_query($conn,"
    SELECT contact,email,name
    FROM customer
");

while($r = mysqli_fetch_assoc($q))
{
    $key = trim($r['contact']).'|'.strtolower(trim($r['email']));
    $customer_map[$key] = $r['name'];
}


$payment_map = array();

$q = mysqli_query($conn,"
    SELECT
        name,
        SUM(
            CASE
                WHEN invoice_id LIKE 'MMPL%'
                THEN credit - (credit * 18 / 100)
                ELSE credit
            END
        ) AS total_rcvd
    FROM bank_trans_with_ticket
    GROUP BY name
");

while($r = mysqli_fetch_assoc($q))
{
    $payment_map[$r['name']] = $r['total_rcvd'];
}



   $qrytrans="select * from lead_info where $aaa order by last_update DESC"; 
// $qrytrans="SELECT li.*, l1.comment AS last_comment
// FROM lead_info li
// LEFT JOIN (
    // SELECT lead_id, MAX(sno) AS sno
    // FROM lead_logs_trans
    // GROUP BY lead_id
// ) t ON t.lead_id = li.sno
// LEFT JOIN lead_logs_trans l1 
// ON l1.lead_id = t.lead_id AND l1.sno = t.sno
// WHERE $aaa
// ORDER BY li.last_update DESC";   
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "Total Deal Size: INR ".$dealsize."\n";
echo "\t\t\t".$title."\n";

echo "SNo\tLead ID\tTracking ID\tCamp ID\tTotal Payment Rcvd.\tAdded By\tAssign To\tContact No\tReporting Date\tLead Status\tFollow Up Date\tContact Person\tCompany Name\tEmail ID\tProduct/Service\tCategory\tLead Source\tAddress\tState\tCity\tDeal Size\tCampaign Name\tCampaign Id\tAd id\tAd group id\tPage id\tform name\tAd set Name\tRemark\n";

while ($rowtrans = mysql_fetch_array($result1))
{
	 
	$key = trim($rowtrans['contact']).'|'.strtolower(trim($rowtrans['email']));

    $cust_name = '';

    if(isset($customer_map[$key]))
    {
        $cust_name = $customer_map[$key];
    }

    // Default amount
    $tot_rcvd = 0;

    // Amount tabhi nikalo jab customer mila ho
    if(!empty($cust_name) && isset($payment_map[$cust_name]))
    {
        $tot_rcvd = $payment_map[$cust_name];
    }

    $tot_rcvd = number_format((float)$tot_rcvd, 2);
						
$cno=$rowtrans['sno'];

//$comment1 = str_replace(array("<br>", "\r", "\n", "\t"), " ", $rowtrans['last_comment']);
//$comment2 = str_replace(array("<br>", "\r", "\n", "\t"), " ", $rowtrans['second_last_comment']);



  if($rowtrans['lead_adder'] == 'Telephony'){
    $remarks = "";
  } else { 
   $remarks = str_replace('"', '""', $rowtrans['remark']);
   $remarks = '"' . $remarks . '"'; 
  }
   // --- Fix address ---
    $address = str_replace(array("\r", "\n"), ' ', $rowtrans['address']);
    $address = str_replace('"', '""', $address); 
    $address = '"' . $address . '"';
	
	$rowtrans['person_name'] = str_replace(array("\r", "\n"), ' ', $rowtrans['person_name']);
	$rowtrans['lead_company'] = str_replace(array("\r", "\n"), ' ', $rowtrans['lead_company']);
	$rowtrans['email'] = str_replace(array("\r", "\n"), ' ', $rowtrans['email']);
	$rowtrans['product'] = str_replace(array("\r", "\n"), ' ', $rowtrans['product']);
	$remarks = str_replace(array("\r", "\n"), ' ', $remarks);
	
	
    // echo $i."\t".$clead_id[$cno]."\t".$rowtrans['sno']."\t".$rowtrans['lead_adder']."\t".$rowtrans['assign_to']."\t".$rowtrans['contact']."\t".$rowtrans['date']."\t".$rowtrans['status']."\t".$rowtrans['next_call']."\t".$rowtrans['person_name']."\t".$rowtrans['lead_company']."\t".$rowtrans['email']."\t".$rowtrans[ 'product']."\t".$rowtrans['product_s']."\t".$rowtrans['source']."\t".$address."\t".$rowtrans['state']."\t".$rowtrans['city']."\t".$rowtrans['dealsize']."\t".$remarks."\n"; 
	$i = 1;
	echo cleanData($i) ."\t"
		. cleanData($clead_id[$cno]) ."\t"
		. cleanData($rowtrans['sno']) ."\t"
		. cleanData($rowtrans['campaign_id']) ."\t"
		. $tot_rcvd ."\t"
		. cleanData(display_usernamebyuserid($rowtrans['lead_adder'])) ."\t"
		. cleanData(display_usernamebyuserid($rowtrans['assign_to'])) ."\t"
		. cleanData($rowtrans['contact']) ."\t"
		. cleanData($rowtrans['date']) ."\t"
		. cleanData($rowtrans['status']) ."\t"
		. cleanData($rowtrans['next_call']) ."\t"
		. cleanData($rowtrans['person_name']) ."\t"
		. cleanData($rowtrans['lead_company']) ."\t"
		. cleanData($rowtrans['email']) ."\t"
		. cleanData($rowtrans['product']) ."\t"
		. cleanData($rowtrans['product_s']) ."\t"
		. cleanData($rowtrans['source']) ."\t"
		. $address ."\t"
		. cleanData($rowtrans['state']) ."\t"
		. cleanData($rowtrans['city']) ."\t"
		. cleanData($rowtrans['dealsize']) ."\t"
		. cleanData($rowtrans['campaign_name']) ."\t"
		. cleanData($rowtrans['campaign_id']) ."\t"
		. cleanData($rowtrans['ad_id']) ."\t"
		. cleanData($rowtrans['adgroup_id']) ."\t"
		. cleanData($rowtrans['page_id']) ."\t"
		. cleanData($rowtrans['form_name']) ."\t"
		. cleanData($rowtrans['adset_name']) ."\t"
		. $remarks
		. "\n";

$i++; 
     
}

?>



<?php
}
?>


