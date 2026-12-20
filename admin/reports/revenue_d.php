<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

function holdForChequeStage4($ticket_id, $final_payment_dues, $company_id)
{
   // global $conn;

    // Abhi sirf testing
    //echo "<br>FUNCTION CALLED => Ticket: ".$ticket_id.
		// abhi test ke liye blank
 }

  if ($val==1)
    {
	
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);	
				
function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id) {
    global $conn;
    $amc_value = '';
	$amc_id='';
	 $milestones = []; 
     $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    if ($tkt_text_val) { 
		$query = "SELECT sno,receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($result);
        $amc_value = $row ? $row['receivable_amt'] : '';
        $amc_id = $row ? $row['sno'] : '';
    }
    if ($script_id) {
        $qry_milestone = "SELECT milestone_date, milestone_stage, milestone_amount 
                          FROM stage_milestone 
                          WHERE agreement_id = '$script_id'";
						  
						  // return $qry_milestone;
                          
        $rowre_milestone = mysqli_query($conn, $qry_milestone);
        
        while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
            $milestones[] = [
                'milestone_date' => $milestone_data['milestone_date'],
                'milestone_stage' => $milestone_data['milestone_stage'],
                'milestone_amount' => $milestone_data['milestone_amount'],
            ];
        }
    }
    

    return [
        'amc_value' => $amc_value,
        'milestones' => $milestones, 
    ];
}

function creator_name($sno){
	global $conn;
	$query = "SELECT userid,display_username FROM user WHERE sno = '$sno' AND company_id = '" . $_SESSION['company_id'] . "' ORDER BY sno DESC LIMIT 1";
	$result = mysqli_query($conn,$query);
	$row = mysqli_fetch_assoc($result);
	if($row){
		// return $row['display_username'].'('.$row['userid'].')';
		return display_usernamebyuserid($row['userid']);
	}else{
		return '';
	}
}
 
function getSettlement($conn, $tkt_id, $stage) {
    $query = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount 
              FROM milestone_adjustment 
              WHERE admin_approval = '1' 
              AND sub_ticket = '$tkt_id' 
              AND milestone_stage = '$stage'";
    
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    return $row['settlement_amount'];
}

function getReceivedAmount($tkt_id, $stage) {
    $tables = ['bank_trans_with_ticket', 'bank_trans_with_ticket_split'];
    $total = 0;

    foreach ($tables as $table) {
        $query = "SELECT credit, gst_percent,invoice_id 
                  FROM $table 
                  WHERE ticket_id = '$tkt_id' 
                  AND milestone_stage = '$stage'";

        $rs = mysql_query($query);

        while ($row = mysql_fetch_assoc($rs)) {
			if (strpos($row['invoice_id'], 'MMPL') !== false) {
				$taxable = $row['credit'] / 1.18;
			}else{
				$taxable = $row['credit'] ;
			}
				
            $total += $taxable;
        }
    }

    return $total;
}

function isDue($stage, $row_stage_log, $dates)
{
    switch ($stage) {

        case 'ISR Forms':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    in_array($log['cruent_status'], [
                        'CUSTOMER PENDING',
                        'CP (7 Days)',
                        'CP (15 Days)',
                        'CP (30 Days)',
                        'CP (60 Days)'
                    ])
                ) {
                    return true;
                }
            }
            return false;

        case 'RTA Confirmation':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Filing':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'VR PENDING'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Approved':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 3 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'Within 30 Days':
            return date('Y-m-d') > $dates['30'];

        case 'Within 60 Days':
            return date('Y-m-d') > $dates['60'];

        case 'Within 90 Days':
            return date('Y-m-d') > $dates['90'];

        case 'Within 120 Days':
            return date('Y-m-d') > $dates['120'];

        case 'Within 150 Days':
            return date('Y-m-d') > $dates['150'];

        case 'Within 180 Days':
            return date('Y-m-d') > $dates['180'];

        default:
            return false;
    }
}



      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
      }
         
      $qrycat = "select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysqli_query($conn, $qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = mysqli_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
    
      $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysqli_query($conn, $qryacc_n) or die (mysqli_error($conn));

      $acc_n='';
      while($rowacc_n = mysqli_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }
    
      $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysqli_query($conn, $qryacc_t) or die (mysqli_error($conn));

      $acc_t='';
      while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
      }
    
   
      $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysqli_query($conn, $qrypro) or die (mysqli_error($conn));
      $pro='';
      while($rst = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
   
   
      $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
      }
    
      $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cus='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

      $assign_to_cust="";
	  $added_by = "";
	  $selected_assign = isset($_GET['assign_to']) ? $_GET['assign_to'] : '';
      $assgn="select sno,name,userid,display_username from user where company='".$_SESSION['company']."' order by name";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
         $selected = ($selected_assign == $assgn2['userid']) ? 'selected' : '';

    $assign_to_cust .= '<option value="'.$assgn2['userid'].'" '.$selected.'>
        '.display_usernamebyuserid($assgn2['name']).'('.$assgn2['userid'].')
    </option>';
		  
		  $added_by.='<option value="'.$assgn2['sno'].'">'.$assgn2['display_username'].'('.$assgn2['userid'].')</option>';
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn21 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn21['status'].'">'.$assgn21['status'].'</option>';
      } 
    
      $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $bank='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
   
		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		$qrycat = "SELECT DISTINCT cruent_status FROM stage_status_log WHERE stage_number = '7' AND status_type = '0' AND cruent_status IS NOT NULL AND cruent_status != ''";
$rscat = mysqli_query($conn, $qrycat) or die(mysqli_error($conn));
$stage7 = '';
$selected_stage7 = isset($_GET['stage7']) ? $_GET['stage7'] : '';
while ($data = mysqli_fetch_array($rscat)) {
    $selected = ($data['cruent_status'] == $selected_stage7) ? 'selected' : '';
    $stage7 .= '<option value="' . $data['cruent_status'] . '" ' . $selected . '>' . $data['cruent_status'] . '</option>';
}   

		$qrycat_stage1 = "SELECT DISTINCT cruent_status FROM stage_status_log WHERE stage_number = '1' AND status_type = '0' AND cruent_status IS NOT NULL AND cruent_status != ''";
$rscat_stage1 = mysqli_query($conn, $qrycat_stage1) or die(mysqli_error($conn));
$stage1 = '';
$selected_stage1 = isset($_GET['stage1']) ? $_GET['stage1'] : '';
while ($data_stage1 = mysqli_fetch_array($rscat_stage1)) {
    $selected = ($data_stage1['cruent_status'] == $selected_stage1) ? 'selected' : '';
    $stage1 .= '<option value="' . $data_stage1['cruent_status'] . '" ' . $selected . '>' . $data_stage1['cruent_status'] . '</option>';
} 

//=================Milestone wise filter==================//

      $qry_milestone_stage = "
          SELECT DISTINCT milestone_stage
          FROM stage_milestone
          WHERE company_id = '".$_SESSION['company_id']."'
          AND milestone_stage IS NOT NULL
          AND TRIM(milestone_stage) <> ''
          ORDER BY milestone_stage
      ";
      $rs_milestone_stage = mysqli_query($conn, $qry_milestone_stage) or die(mysqli_error($conn));
      $milestone_stage_options = '';
      $selected_milestone_stage = isset($_GET['milestone_stage']) ? $_GET['milestone_stage'] : '';
      while($row_milestone_stage = mysqli_fetch_assoc($rs_milestone_stage))
      {
          $selected = ($row_milestone_stage['milestone_stage'] == $selected_milestone_stage) ? 'selected' : '';
          $milestone_stage_options .= '<option value="'.$row_milestone_stage['milestone_stage'].'" '.$selected.'>'.$row_milestone_stage['milestone_stage'].'</option>';
      }
//=================Milestone wise filter==================//
/* =========================
   STAGE 2
========================= */

$qrycat_stage2 = "
SELECT DISTINCT cruent_status 
FROM stage_status_log 
WHERE stage_number = '2' AND status_type = '0'
AND cruent_status IS NOT NULL 
AND cruent_status != ''
";

$rscat_stage2 = mysqli_query($conn, $qrycat_stage2) or die(mysqli_error($conn));

$stage2 = '';

$selected_stage2 = isset($_GET['stage2']) 
    ? $_GET['stage2'] 
    : '';

while ($data_stage2 = mysqli_fetch_array($rscat_stage2)) {

    $selected = ($data_stage2['cruent_status'] == $selected_stage2) 
        ? 'selected' 
        : '';

    $stage2 .= '
    <option value="'.$data_stage2['cruent_status'].'" '.$selected.'>
        '.$data_stage2['cruent_status'].'
    </option>';
}


/* =========================
   STAGE 3
========================= */

$qrycat_stage3 = "
SELECT DISTINCT cruent_status 
FROM stage_status_log 
WHERE stage_number = '3' AND status_type = '0'
AND cruent_status IS NOT NULL 
AND cruent_status != ''
";

$rscat_stage3 = mysqli_query($conn, $qrycat_stage3) or die(mysqli_error($conn));

$stage3 = '';

$selected_stage3 = isset($_GET['stage3']) 
    ? $_GET['stage3'] 
    : '';

while ($data_stage3 = mysqli_fetch_array($rscat_stage3)) {

    $selected = ($data_stage3['cruent_status'] == $selected_stage3) 
        ? 'selected' 
        : '';

    $stage3 .= '
    <option value="'.$data_stage3['cruent_status'].'" '.$selected.'>
        '.$data_stage3['cruent_status'].'
    </option>';
}


/* =========================
   STAGE 4
========================= */

$qrycat_stage4 = "
SELECT DISTINCT cruent_status 
FROM stage_status_log 
WHERE stage_number = '4' AND status_type = '0'
AND cruent_status IS NOT NULL 
AND cruent_status != ''
";

$rscat_stage4 = mysqli_query($conn, $qrycat_stage4) or die(mysqli_error($conn));

$stage4 = '';

$selected_stage4 = isset($_GET['stage4']) 
    ? $_GET['stage4'] 
    : '';

while ($data_stage4 = mysqli_fetch_array($rscat_stage4)) {

    $selected = ($data_stage4['cruent_status'] == $selected_stage4) 
        ? 'selected' 
        : '';

    $stage4 .= '
    <option value="'.$data_stage4['cruent_status'].'" '.$selected.'>
        '.$data_stage4['cruent_status'].'
    </option>';
}


/* =========================
   STAGE 5
========================= */

$qrycat_stage5 = "
SELECT DISTINCT cruent_status 
FROM stage_status_log 
WHERE stage_number = '5' AND status_type = '0'
AND cruent_status IS NOT NULL 
AND cruent_status != ''
";

$rscat_stage5 = mysqli_query($conn, $qrycat_stage5) or die(mysqli_error($conn));

$stage5 = '';

$selected_stage5 = isset($_GET['stage5']) 
    ? $_GET['stage5'] 
    : '';

while ($data_stage5 = mysqli_fetch_array($rscat_stage5)) {

    $selected = ($data_stage5['cruent_status'] == $selected_stage5) 
        ? 'selected' 
        : '';

    $stage5 .= '
    <option value="'.$data_stage5['cruent_status'].'" '.$selected.'>
        '.$data_stage5['cruent_status'].'
    </option>';
}


/* =========================
   STAGE 6
========================= */

$qrycat_stage6 = "
SELECT DISTINCT cruent_status 
FROM stage_status_log 
WHERE stage_number = '6' AND status_type = '0'
AND cruent_status IS NOT NULL 
AND cruent_status != ''
";

$rscat_stage6 = mysqli_query($conn, $qrycat_stage6) or die(mysqli_error($conn));

$stage6 = '';

$selected_stage6 = isset($_GET['stage6']) 
    ? $_GET['stage6'] 
    : '';

while ($data_stage6 = mysqli_fetch_array($rscat_stage6)) {

    $selected = ($data_stage6['cruent_status'] == $selected_stage6) 
        ? 'selected' 
        : '';

    $stage6 .= '
    <option value="'.$data_stage6['cruent_status'].'" '.$selected.'>
        '.$data_stage6['cruent_status'].'
    </option>';
}

  
	?>

<script>
    /*
window.onload = function() {

        //Get a reference to the link on the page
        // with an id of "mylink"
        var a = document.getElementById("mylink");
        a.onclick = myFunction();

        function myFunction() {

            var x;
            if (confirm("Are you sure to Delete") == true) {
                window.location = 'dltc_cus.php';
            } else {
                window.location = 'index.php?p=1';

            }

        }
}
*/
</script>

<script>
function showUser(str) {
  str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#payment_date_from').datepick({dateFormat: 'dd-mm-yyyy'});
$('#payment_date_to').datepick({dateFormat: 'dd-mm-yyyy'});
$('#l_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#le_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
	$('#payment_date_from').datepick();
	$('#payment_date_to').datepick();
	$('#l_date').datepick();
	$('#le_date').datepick();
});
</script>

<style>

.report-table-wrapper{
    width:100%;
    overflow-x:auto;
    max-height:1000px;
    overflow-y:auto;
}

.report-table{
    border-collapse: separate;
    border-spacing:0;
    min-width:max-content;
}

.report-table th,
.report-table td{
    white-space: nowrap;
    padding:10px;
    border:1px solid #ddd;
    background:#fff;
}

/* HEADER FIX */

.report-table thead th{
    position: sticky;
    top: 0;
    z-index: 5;
    background:#f5f5f5;
}

/* S.NO FIX */

.report-table th:nth-child(1),
.report-table td:nth-child(1){
    position: sticky;
    left: 0;
    z-index: 6;
    background:#f5f5f5;
    min-width:70px;
}

/* SERVICE FIX */

.report-table th:nth-child(2),
.report-table td:nth-child(2){
    position: sticky;
    left: 70px;
    z-index: 6;
    background:#fff;
    min-width:180px;
}


.report-table th:nth-child(3),
.report-table td:nth-child(3){
    position: sticky;
    left: 200px;
    z-index: 6;
    background:#fff;
    min-width:200px;
}


/* TOP LEFT CORNER */

.report-table thead th:nth-child(1),
.report-table thead th:nth-child(2),
.report-table thead th:nth-child(3){
    z-index: 10;
}

.datatable-filter-box{
    background:#f8f9fb;
    border:1px solid #d9dde5;
    padding:10px;
    margin-bottom:10px;
}
.datatable-filter-box label{
    font-size:12px;
    margin-bottom:3px;
    display:block;
}
.datatable-filter-box .form-control{
    height:30px;
    padding:4px 8px;
    font-size:12px;
}
.dt-column-filter{
    width:100%;
    min-width:90px;
    height:26px;
    font-size:11px;
    padding:2px 4px;
}
.dt-buttons{
    margin-bottom:8px;
}
.dt-buttons .dt-button{
    background:#3c8dbc !important;
    color:#fff !important;
    border:1px solid #367fa9 !important;
    padding:4px 8px !important;
    margin-right:4px;
    font-size:12px;
}

</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
      <div class="content-wrapper">
		<section class="content-header md_dvice">
<?php

if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}


if(isset($_GET['l_date'])){
    $l_date = date('Y-m-d',strtotime($_GET['l_date']));
} else {
    $l_date='';
}

if(isset($_GET['le_date'])){
    $le_date = date('Y-m-d',strtotime($_GET['le_date']));
} else {
    $le_date = date('Y-m-d');
}
    
if(isset($_GET['search'])){
	






$ad = '';

	
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
	
	if($l_date!='1970-01-01'){
		
		$qry_logs = "select ticket_id from stage_status_log where date(cruent_updated) between '$l_date' and '$le_date' AND status_type = '0'";
		$rs_qry_logs = mysqli_query($conn,$qry_logs);
		$ticket_ids = [];
		while($row_qry_logs = mysqli_fetch_assoc($rs_qry_logs)){
			$ticket_ids[] = $row_qry_logs['ticket_id'];
		}
	}
	$ids_str = implode("','", $ticket_ids);
	
	
 
    if($_GET['level']){
      $ad .="level='".$_GET['level']."' and ";  
    }
	
	
	    if(!empty($_GET['remarks'])){
		if($_GET['remarks'] != 'Blank'){
       $remarks = mysqli_real_escape_string($conn, $_GET['remarks']); 
	   $qry_master = "select tkt_id from revenue_due_master where remarks ='$remarks' and company_id='".$_SESSION['company_id']."'";
	   $rs_master = mysqli_query($conn,$qry_master);
	   $remarks_tkt_array = array();
	   while($row_master = mysqli_fetch_assoc($rs_master)){
		   $remarks_tkt_array[] = $row_master['tkt_id'];
	   }
	   
	   if(!empty($remarks_tkt_array))
		{
			 $remarks_tkt_array_str = "'" . implode("','", $remarks_tkt_array) . "'";
	   $ad .= "tkt_id IN ($remarks_tkt_array_str) AND ";
		}
		else
		{
			$ad .= "1=0 AND ";
		}
		}
		else{
			 $qry_master = "SELECT tkt_id
                       FROM revenue_due_master
                       WHERE remarks IS NOT NULL
                       AND remarks <> ''
                       AND company_id='".$_SESSION['company_id']."'";

        $rs_master = mysqli_query($conn,$qry_master);

        $remarks_tkt_array = array();
        while($row_master = mysqli_fetch_assoc($rs_master))
        {
            $remarks_tkt_array[] = $row_master['tkt_id'];
        }
		 if(!empty($remarks_tkt_array))
        {
            $remarks_tkt_array_str = "'" . implode("','", $remarks_tkt_array) . "'";
            $ad .= "tkt_id NOT IN ($remarks_tkt_array_str) AND ";
        }
		}
    }
	
	
		    if(!empty($_GET['payment'])){
		if($_GET['payment'] != 'Blank'){
       $payment = mysqli_real_escape_string($conn, $_GET['payment']); 
	   $qry_master = "select tkt_id from revenue_due_master where payment_type ='$payment' and company_id='".$_SESSION['company_id']."'";
	   $rs_master = mysqli_query($conn,$qry_master);
	   $payment_tkt_array = array();
	   while($row_master = mysqli_fetch_assoc($rs_master)){
		   $payment_tkt_array[] = $row_master['tkt_id'];
	   }
	   $payment_tkt_array_str = "'" . implode("','", $payment_tkt_array) . "'";
	  if(!empty($payment_tkt_array))
		{
			$payment_tkt_array_str = "'" . implode("','", $payment_tkt_array) . "'";
			$ad .= "tkt_id IN ($payment_tkt_array_str) AND ";
		}
		else
		{
			$ad .= "1=0 AND ";
		}
		}
		else{
			 $qry_master = "SELECT tkt_id
                       FROM revenue_due_master
                       WHERE payment_type IS NOT NULL
                       AND payment_type <> ''
                       AND company_id='".$_SESSION['company_id']."'";

        $rs_master = mysqli_query($conn,$qry_master);

        $payment_tkt_array = array();
        while($row_master = mysqli_fetch_assoc($rs_master))
        {
            $payment_tkt_array[] = $row_master['tkt_id'];
        }
		 if(!empty($payment_tkt_array))
        {
            $payment_tkt_array_str = "'" . implode("','", $payment_tkt_array) . "'";
            $ad .= "tkt_id NOT IN ($payment_tkt_array_str) AND ";
        }
		}
    }
	
	
	if(!empty($_GET['payment_date_from']) && $_GET['payment_date_from']!='1970-01-01')
{
    $payment_date_from = date('Y-m-d',strtotime($_GET['payment_date_from']));

    if(!empty($_GET['payment_date_to']))
    {
        $payment_date_to = date('Y-m-d',strtotime($_GET['payment_date_to']));
    }
    else
    {
        $payment_date_to = date('Y-m-d');
    }

     $qry_master = "SELECT tkt_id
                   FROM revenue_due_master
                   WHERE DATE(date) BETWEEN '$payment_date_from' AND '$payment_date_to'
                   AND company_id='".$_SESSION['company_id']."'";

    $rs_master = mysqli_query($conn, $qry_master);

    $payment_date_tkt_array = array();

    while($row_master = mysqli_fetch_assoc($rs_master))
    {
        $payment_date_tkt_array[] = $row_master['tkt_id'];
    }

    if(!empty($payment_date_tkt_array))
    {
        $payment_date_tkt_array_str = "'" . implode("','", $payment_date_tkt_array) . "'";
        $ad .= "tkt_id IN ($payment_date_tkt_array_str) AND ";
    }
    else
    {
        $ad .= "1=0 AND ";
    }
}


if(!empty($_GET['payment_date_blank']) && $_GET['payment_date_blank'] == 'Blank')
{
    $qry_master = "SELECT tkt_id
               FROM revenue_due_master
               WHERE date IS NOT NULL
               AND date <> ''
               AND date <> '0000-00-00'
               AND company_id='".$_SESSION['company_id']."'";

    $rs_master = mysqli_query($conn, $qry_master);

    $payment_date_tkt_array = array();

    while($row_master = mysqli_fetch_assoc($rs_master))
    {
        $payment_date_tkt_array[] = $row_master['tkt_id'];
    }

    if(!empty($payment_date_tkt_array))
    {
        $payment_date_tkt_array_str = "'" . implode("','", $payment_date_tkt_array) . "'";
        $ad .= "tkt_id NOT IN ($payment_date_tkt_array_str) AND ";
    }
}

	
	  if ($_GET['stage1']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage1']);
    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage1 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}

  if ($_GET['stage2']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage2']);
    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage2 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}

  if ($_GET['stage3']) {
	  
    $status = mysqli_real_escape_string($conn, $_GET['stage3']);
    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage3 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}

  if ($_GET['stage4']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage4']);
    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage4 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}

  if ($_GET['stage5']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage5']);
    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage5 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}


if(!empty($_GET['follow_date']))
{
    $follow_date = $_GET['follow_date'];
	
	$followDateSQL = "
(
CASE
    WHEN DATE(ilc.last_call_date) >= CURDATE()
        THEN DATE(ilc.last_call_date)

    WHEN s.prev_follow_up_date >= CURDATE()
        THEN s.prev_follow_up_date

    WHEN s.prev_follow_up_date IS NOT NULL
         AND s.prev_follow_up_date != ''
         AND s.prev_follow_up_date != '0000-00-00'
        THEN s.prev_follow_up_date

    ELSE DATE(ilc.last_call_date)
END
)";

    // $condition = "";

    // if($follow_date == 'Within 15 Days')
    // {
        // $condition = "DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) <= 15";
    // }
    // else if($follow_date == 'Within 30 Days')
    // {
        // $condition = "DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) > 15
                      // AND DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) <= 30";
    // }
    // else if($follow_date == 'Within 45 Days')
    // {
        // $condition = "DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) > 30
                      // AND DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) <= 45";
    // }
    // else if($follow_date == 'Within 60 Days')
    // {
        // $condition = "DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) > 45
                      // AND DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) <= 60";
    // }
    // else if($follow_date == 'Older Than 60 Days')
    // {
        // $condition = "DATEDIFF(CURDATE(), DATE(ilc.last_call_date)) > 60";
    // }
	
	
	$condition = "";

if($follow_date == 'Within 15 Days')
{
    $condition = "DATEDIFF(CURDATE(), $followDateSQL) <= 15";
}
else if($follow_date == 'Within 30 Days')
{
    $condition = "DATEDIFF(CURDATE(), $followDateSQL) > 15
                  AND DATEDIFF(CURDATE(), $followDateSQL) <= 30";
}
else if($follow_date == 'Within 45 Days')
{
    $condition = "DATEDIFF(CURDATE(), $followDateSQL) > 30
                  AND DATEDIFF(CURDATE(), $followDateSQL) <= 45";
}
else if($follow_date == 'Within 60 Days')
{
    $condition = "DATEDIFF(CURDATE(), $followDateSQL) > 45
                  AND DATEDIFF(CURDATE(), $followDateSQL) <= 60";
}
else if($follow_date == 'Older Than 60 Days')
{
    $condition = "(
        ilc.last_call_date IS NULL
        OR DATEDIFF(CURDATE(), $followDateSQL) > 60
    )";
}
    $ticket_ids_1 = array();

    // $qry = "
    // SELECT DISTINCT s.tkt_id
    // FROM support_tktdetails s

    // INNER JOIN customer c
        // ON c.email = s.cust_id
       // AND c.company_id = s.company_id

    // LEFT JOIN ivr_last_call ilc
        // ON c.contact_clean = ilc.contact_no
       // AND ilc.company_id = c.company_id

    // WHERE s.company_id='".$_SESSION['company_id']."'
    // AND $condition
    // ";
	
	$qry = "
		SELECT DISTINCT s.tkt_id
		FROM support_tktdetails s

		INNER JOIN customer c
			ON c.email = s.cust_id
		   AND c.company_id = s.company_id

		LEFT JOIN ivr_last_call ilc
			ON c.contact_clean = ilc.contact_no
		   AND ilc.company_id = c.company_id

		LEFT JOIN ivr_last_call ilc_spoc
			ON c.spoc_contact = ilc_spoc.contact_no
		   AND ilc_spoc.company_id = c.company_id

		WHERE s.company_id='".$_SESSION['company_id']."'
		AND $condition
	";

    $rs = mysqli_query($conn,$qry) or die(mysqli_error($conn));

    while($row = mysqli_fetch_assoc($rs))
    {
        $ticket_ids_1[] = $row['tkt_id'];
    }

    if(php8_count($ticket_ids_1) > 0)
    {
        $ad .= " tkt_id IN('".implode("','",$ticket_ids_1)."') AND ";
    }
    else
    {
        $ad .= " 1=0 AND ";
    }
}

if ($_GET['stage6']) {

    $status = mysqli_real_escape_string($conn, $_GET['stage6']);

    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage6 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}
	
	//stage7
   // if ($_GET['stage7']) {
    // $status = mysqli_real_escape_string($conn, $_GET['stage7']);
    // $ad .= "tkt_id IN (
                // SELECT DISTINCT s.ticket_id 
                // FROM stage_status_log AS s
                // JOIN (
                    // SELECT ticket_id, MAX(id) AS max_id
                    // FROM stage_status_log
                    // WHERE stage_number = '7' 
                    // AND cruent_status = '$status' 
                    // AND cruent_status != ''
                    // GROUP BY ticket_id
                // ) AS latest ON s.ticket_id = latest.ticket_id AND s.id = latest.max_id
            // ) AND ";
// }

if ($_GET['stage7']) {

    $status = mysqli_real_escape_string($conn, $_GET['stage7']);

    $ad .= "tkt_id IN (
                SELECT cust_id
                FROM stage_master_status
                WHERE stage7 = '$status'
                AND company_id = '".$_SESSION['company_id']."'
            ) AND ";
}


   if(!empty($_GET['master_status'])){

    $master_status = mysqli_real_escape_string($conn,$_GET['master_status']);

    $statusArr = [];

    $qry_master_Status = "
        SELECT DISTINCT(stage_name)
        FROM master_stage_mapping 
        WHERE master_stage_status_name = '$master_status'
    ";

    $rs_status = mysqli_query($conn, $qry_master_Status);

    while($row_status = mysqli_fetch_assoc($rs_status)){

        $statusArr[] = trim($row_status['stage_name']);
    }

    // make IN condition
    $statusList = "'" . implode("','", array_map('mysqli_real_escape_string', array_fill(0,php8_count($statusArr),$conn), $statusArr)) . "'";

    $ad .= "tkt_id IN (

            SELECT cust_id
            FROM stage_master_status

            WHERE company_id = '".$_SESSION['company_id']."'

            AND (

                (
                    stage7 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND stage6 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND

                    (stage6 IS NULL 
                    OR stage6='' 
                    OR stage6='NA' 
                    OR stage6='STAGE NOT REACHED')

                    AND stage5 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND

                    (stage6 IS NULL 
                    OR stage6='' 
                    OR stage6='NA' 
                    OR stage6='STAGE NOT REACHED')

                    AND

                    (stage5 IS NULL 
                    OR stage5='' 
                    OR stage5='NA' 
                    OR stage5='STAGE NOT REACHED')

                    AND stage4 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND

                    (stage6 IS NULL 
                    OR stage6='' 
                    OR stage6='NA' 
                    OR stage6='STAGE NOT REACHED')

                    AND

                    (stage5 IS NULL 
                    OR stage5='' 
                    OR stage5='NA' 
                    OR stage5='STAGE NOT REACHED')

                    AND

                    (stage4 IS NULL 
                    OR stage4='' 
                    OR stage4='NA' 
                    OR stage4='STAGE NOT REACHED')

                    AND stage3 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND

                    (stage6 IS NULL 
                    OR stage6='' 
                    OR stage6='NA' 
                    OR stage6='STAGE NOT REACHED')

                    AND

                    (stage5 IS NULL 
                    OR stage5='' 
                    OR stage5='NA' 
                    OR stage5='STAGE NOT REACHED')

                    AND

                    (stage4 IS NULL 
                    OR stage4='' 
                    OR stage4='NA' 
                    OR stage4='STAGE NOT REACHED')

                    AND

                    (stage3 IS NULL 
                    OR stage3='' 
                    OR stage3='NA' 
                    OR stage3='STAGE NOT REACHED')

                    AND stage2 IN ($statusList)
                )

                OR

                (
                    (stage7 IS NULL 
                    OR stage7='' 
                    OR stage7='NA' 
                    OR stage7='STAGE NOT REACHED')

                    AND

                    (stage6 IS NULL 
                    OR stage6='' 
                    OR stage6='NA' 
                    OR stage6='STAGE NOT REACHED')

                    AND

                    (stage5 IS NULL 
                    OR stage5='' 
                    OR stage5='NA' 
                    OR stage5='STAGE NOT REACHED')

                    AND

                    (stage4 IS NULL 
                    OR stage4='' 
                    OR stage4='NA' 
                    OR stage4='STAGE NOT REACHED')

                    AND

                    (stage3 IS NULL 
                    OR stage3='' 
                    OR stage3='NA' 
                    OR stage3='STAGE NOT REACHED')

                    AND

                    (stage2 IS NULL 
                    OR stage2='' 
                    OR stage2='NA' 
                    OR stage2='STAGE NOT REACHED')

                    AND stage1 IN ($statusList)
                )

            )

        ) AND ";
}


if(!empty($_GET['milestone_stage'])){

    $milestone_stage = mysqli_real_escape_string($conn, $_GET['milestone_stage']);

    $ad .= "tkt_id IN (
                SELECT s.tkt_id
                FROM support_tktdetails AS s
                INNER JOIN stage_milestone AS av
                    ON av.agreement_id = s.script_id
                WHERE av.milestone_stage = '$milestone_stage'
                AND av.company_id = '".$_SESSION['company_id']."'
                AND s.company_id = '".$_SESSION['company_id']."'
            ) AND ";
}

    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   
   if(!empty($ids_str)){
       
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['add_by']."%' and tkt_id IN ('$ids_str')  ";
   }
   else{
	   $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['add_by']."%'"; 
   }
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}
 //print_r($ids_str);


?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
      if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
		
		$qrytrans="select * from support_tktdetails $aaa";	
		
		
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
        if (isset($_GET['p']))
        { 
            if ($_GET['p']<1)
                { $p=1; }
                else{
            $p= $_REQUEST['p']; }}
        else
        { $p=1; }

        if ($p>=$max)
        { if ($p==1)
                { $q=$r=1; }
                
            else
                { $q= $p-1;
                $r= $p;
            }
        }
        elseif ($p=="1") 
            { $q= $p;
                $r= $p;
            } 
        else 
        { $q= $p-1;
            $r= $p;
        }

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

        <div class="col-md-12 pagination_new" style="display:none;">
          <div class="col-md-6">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
         <!-- <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>
            <li> 
            <form action="list_ticket_export_new.php" method="post" enctype="multipart/form-data">
                <input name="aaa" value="<?php echo $aaa; ?>" type="hidden">
                <button type="submit" class="btn_download" value="Export Customer Details" name="export">
					<i class="fa fa-download"></i> Download Tickets
				</button>
            </form> 
            
            
            </li>
          </ul>
          </div>-->
        </div>
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('revenue_due_master.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels); 
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="revenue_due_master.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
             <!--  <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?> -->
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="select2 form-control js-example-diacritics">
                    <option value="">Select Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?> 
                  </select>
                </div> 
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="add_by" class="form-control js-example-diacritics select2">
                    <option value="">Select Creator Name</option>
                    <option value="blank">None</option>
                    <?php echo $added_by ?>
                  </select>
                </div> 
              </div>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage1" id="stage1" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 1</option><?php echo $stage1; ?>
                  </select>
                </div>
              </div>
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage2" id="stage2" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 2</option><?php echo $stage2; ?>
                  </select>
                </div>
              </div>
			  
			   <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage3" id="stage3" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 3</option><?php echo $stage3; ?>
                  </select>
                </div>
              </div>
			  
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage4" id="stage4" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 4</option><?php echo $stage4; ?>
                  </select>
                </div>
              </div>
			  
			  
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage5" id="stage5" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 5</option><?php echo $stage5; ?>
                  </select>
                </div>
              </div>
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage6" id="stage6" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 6</option><?php echo $stage6; ?>
                  </select>
                </div>
              </div>
			  
			  
			  
			  
			    <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
			  
			  
			         <div class="col-md-2 no-padding-left">
                            <div class="form-group">
								 <select class="form-control select2" name="master_status"
                                       id="master_status" required="" style="height:32px; padding:2px 8px;">
										<option selected disabled>Select Master Dropdown</option>
                                        <?php 
										$qry_master = "select * from master_stage_status where company_id = '".$_SESSION['company_id']."' order by master_status";
										$rs_master = mysqli_query($conn,$qry_master);
										while($row_master = mysqli_fetch_assoc($rs_master)){
											
											?>
											<option><?php echo $row_master['master_status']?></option>
											<?php
										}
										?>
															 
                                                            </select>
                            </div>
                        </div>
						
						
						
						 <div class="col-md-2 no-padding-left">
                            <div class="form-group">
								 <select class="form-control select2" 
										name="follow_date"
										id="follow_date"
										
										style="height:32px; padding:2px 8px;">

									<option value='' <?= empty($_GET['follow_date']) ? 'selected' : '' ?>>
										Previous Follow Date
									</option>

									<option 
										value="Within 15 Days"
										<?= (isset($_GET['follow_date']) && $_GET['follow_date'] == 'Within 15 Days') ? 'selected' : '' ?>>
										Within 15 Days
									</option>

									<option 
										value="Within 30 Days"
										<?= (isset($_GET['follow_date']) && $_GET['follow_date'] == 'Within 30 Days') ? 'selected' : '' ?>>
										Within 30 Days
									</option>

									<option 
										value="Within 45 Days"
										<?= (isset($_GET['follow_date']) && $_GET['follow_date'] == 'Within 45 Days') ? 'selected' : '' ?>>
										Within 45 Days
									</option>

									<option 
										value="Within 60 Days"
										<?= (isset($_GET['follow_date']) && $_GET['follow_date'] == 'Within 60 Days') ? 'selected' : '' ?>>
										Within 60 Days
									</option>

									<option 
										value="Older Than 60 Days"
										<?= (isset($_GET['follow_date']) && $_GET['follow_date'] == 'Older Than 60 Days') ? 'selected' : '' ?>>
										Older Than 60 Days
									</option>

								</select>
											</div>
										</div>
										
										
										
					<div class="col-md-2 no-padding-left">
                            <div class="form-group">
		<select class="form-control select2" name="remarks">
        <option value="">--Select Remark--</option>
        <option value="Blank" <?php if($_GET['remarks'] == 'Blank'){echo 'selected';}?>>Blank</option>
        <option value="RNR" <?php if($_GET['remarks'] == 'RNR'){echo 'selected';}?>>RNR</option>
        <option value="CP 7 Days" <?php if($_GET['remarks'] == 'CP 7 Days'){echo 'selected';}?>>CP 7 Days</option>
        <option value="CP 15 Days" <?php if($_GET['remarks'] == 'CP 15 Days'){echo 'selected';}?>>CP 15 Days</option>
        <option value="CP 30 Days" <?php if($_GET['remarks'] == 'CP 30 Days'){echo 'selected';}?>>CP 30 Days</option>
        <option value="MUDS PENDING" <?php if($_GET['remarks'] == 'MUDS PENDING'){echo 'selected';}?>>MUDS PENDING</option>
        <option value="RTA PENDING" <?php if($_GET['remarks'] == 'RTA PENDING'){echo 'selected';}?>>RTA PENDING</option>
        <option value="VR SUBMITTED" <?php if($_GET['remarks'] == 'VR SUBMITTED'){echo 'selected';}?>>VR SUBMITTED</option>
        <option value="CREDITED" <?php if($_GET['remarks'] == 'CREDITED'){echo 'selected';}?>>CREDITED</option>
        <option value="SRN REJECTED" <?php if($_GET['remarks'] == 'SRN REJECTED'){echo 'selected';}?>>SRN REJECTED</option>
        <option value="OUT OF INDIA" <?php if($_GET['remarks'] == 'OUT OF INDIA'){echo 'selected';}?>>OUT OF INDIA</option>
        <option value="REFUND" <?php if($_GET['remarks'] == 'REFUND'){echo 'selected';}?>>REFUND</option>
        <option value="HOLD" <?php if($_GET['remarks'] == 'HOLD'){echo 'selected';}?>>HOLD</option>
		<option value="DOC RECEIVED" <?php if($_GET['remarks'] == 'DOC RECEIVED'){echo 'selected';}?>>DOC RECEIVED</option>
		<option value="DISPUTE" <?php if($_GET['remarks'] == 'DISPUTE'){echo 'selected';}?>>DISPUTE</option>
		<option value="NILL HOLDING" <?php if($_GET['remarks'] == 'NILL HOLDING'){echo 'selected';}?>>NILL HOLDING</option>
		<option value="MILESTONE DUE- RESPONSE AWAITED" <?php if($_GET['remarks'] == 'MILESTONE DUE- RESPONSE AWAITED'){echo 'selected';}?>>MILESTONE DUE- RESPONSE AWAITED</option>
		<option value="MILESTONE NOT DUE- RESPONSE AWAITED" <?php if($_GET['remarks'] == 'MILESTONE NOT DUE- RESPONSE AWAITED'){echo 'selected';}?>>MILESTONE NOT DUE- RESPONSE AWAITED</option>
		<option value="APPROVED" <?php if($_GET['remarks'] == 'APPROVED'){echo 'selected';}?>>APPROVED</option>
		<option value="HOLD BY CLIENT" <?php if($_GET['remarks'] == 'HOLD BY CLIENT'){echo 'selected';}?>>HOLD BY CLIENT</option>
		<option value="HOLD BY MUDS" <?php if($_GET['remarks'] == 'HOLD BY MUDS'){echo 'selected';}?>>HOLD BY MUDS</option>
		<option value="PAYMENT WITHIN 7 DAYS" <?php if($_GET['remarks'] == 'PAYMENT WITHIN 7 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 7 DAYS</option>

<option value="PAYMENT WITHIN 15 DAYS" <?php if($_GET['remarks'] == 'PAYMENT WITHIN 15 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 15 DAYS</option>

<option value="PAYMENT WITHIN 30 DAYS" <?php if($_GET['remarks'] == 'PAYMENT WITHIN 30 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 30 DAYS</option>

<option value="PAYMENT PENDING DUE TO MULTIPLE SCRIPTS" <?php if($_GET['remarks'] == 'PAYMENT PENDING DUE TO MULTIPLE SCRIPTS'){echo 'selected';}?>>PAYMENT PENDING DUE TO MULTIPLE SCRIPTS</option>

<option value="CLIENT DENIAL FOR THE PAYMENT" <?php if($_GET['remarks'] == 'CLIENT DENIAL FOR THE PAYMENT'){echo 'selected';}?>>CLIENT DENIAL FOR THE PAYMENT</option>

<option value="PAYMENT PENDING DUE TO DIVIDEND" <?php if($_GET['remarks'] == 'PAYMENT PENDING DUE TO DIVIDEND'){echo 'selected';}?>>PAYMENT PENDING DUE TO DIVIDEND</option>

<option value="PENDING FOR CREDITING SHARES" <?php if($_GET['remarks'] == 'PENDING FOR CREDITING SHARES'){echo 'selected';}?>>PENDING FOR CREDITING SHARES</option>
<option value="FULL PAYMENT RECEIVED"
    <?php if($_GET['remarks'] == 'FULL PAYMENT RECEIVED'){echo 'selected';}?>>
    FULL PAYMENT RECEIVED
</option>

<option value="FULL PAYMENT RECEIVED AFTER SETTLEMENT"
    <?php if($_GET['remarks'] == 'FULL PAYMENT RECEIVED AFTER SETTLEMENT'){echo 'selected';}?>>
    FULL PAYMENT RECEIVED AFTER SETTLEMENT
</option>
    </select>
	</div>
	</div>
	
	<div class="col-md-2 no-padding-left">
                            <div class="form-group">
		<select class="form-control select2" name="payment">
        <option value="">--Select Payment--</option>
        <option value="Blank" <?php if($_GET['payment'] == 'Blank'){echo 'selected';}?>>Blank</option>
		<option value="Milestone" <?php if($_GET['payment'] == 'Milestone'){echo 'selected';}?>>Milestone</option>
		
        <option value="Final" <?php if($_GET['payment'] == 'Final'){echo 'selected';}?>>Final</option>
        <option value="Full Payment Received" <?php if($_GET['payment'] == 'Full Payment Received'){echo 'selected';}?>>Full Payment Received</option>
    </select>
	</div>
	</div>
	
		<div class="col-md-2 no-padding-left">
                            <div class="form-group">
		<select class="form-control select2" name="payment_date_blank">
        <option value="">--Select Blank Payment Date--</option>
        <option value="Blank" <?php if($_GET['payment_date_blank'] == 'Blank'){echo 'selected';}?>>Blank</option>
    </select>
	</div>
	</div>
	  <div class="col-md-2 no-padding-left">  
		<div class="form-group">
		  <select name="milestone_stage" id="milestone_stage" class="form-control select2">
			<option value="">Select Milestone Stage</option><?php echo $milestone_stage_options; ?>
		  </select>
		</div>
	  </div>
	
	<?php 
$payment_date_from = isset($_GET['payment_date_from']) ? $_GET['payment_date_from'] : '';
$payment_date_to = isset($_GET['payment_date_to']) ? $_GET['payment_date_to'] : date('d-m-Y');
?>

	<div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="payment_date_from" id="payment_date_from" class="form-control" placeholder="Payment Start Date" value="<?php echo $payment_date_from;?>" autocomplete="off">
                </div>
              </div>
			  
			  <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="payment_date_to" id="payment_date_to" class="form-control" placeholder="Payment Start Date" value="<?php echo $payment_date_to;?>" autocomplete="off">
                </div>
              </div>
			  
			
              <?php 
$s_date = isset($_GET['s_date']) ? $_GET['s_date'] : '';
$e_date = isset($_GET['e_date']) ? $_GET['e_date'] : date('d-m-Y');
?>
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off" value="<?php echo $s_date; ?>">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo $e_date; ?>"  placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
			  
			   <?php if( in_array('8', $searchFiels)){ ?>
			  <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="l_date" id="l_date" class="form-control" placeholder="Select Log Start Date" autocomplete="off">
                </div>
              </div>
			   <?php } ?>
			  
			   <?php if( in_array('9', $searchFiels)){ ?>
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="le_date" id="le_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
			   <?php } ?>
			  
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
				
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
					  
					   <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> Log Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="9" <?php if( in_array('9', $searchFiels)){ echo "checked"; }?>> Log End Date</label></li>
					  
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

              
          </section>
        </div>
		
		<?php if(has_permissions('revenue_due_master_export')){?>
		<div class="row">
            <div class="col-md-1" style="float:right">
             <form action="download_master.php" method="POST"> 
			  <input type="hidden" name="aaa" value="<?php echo htmlspecialchars($aaa, ENT_QUOTES); ?>">
			  <button type="submit" class="dow-btn" title="All Data" value="Export Customer Details"><i class="fa fa-download"></i></button>
			</form>
          </div> 
         </div>
		<?php } ?>

      
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Revenue Dues Master</h4>
                    </div>
					<div class="caption pull-right">
                      <h4 class="box-title">Total Tickets:- <?php echo $a;?></h4>
                    </div>
                    
                    <?php
					
					
		 $qry_total="select * from support_tktdetails $aaa";	
	
		
                   // $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            

<script>
  function next_follow_up_date(next_follow_up_date,id){

    console.log(id)
     $.ajax({
        type: "GET",
        url: "next_follow_up_date_update.php",
        data: {id:id,next_follow_up_date:next_follow_up_date},
        success: function(){   
          alert("Successfully Update ");
          // location.reload();

    }

  })
  }
</script>

<script type="text/javascript">



$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
console.log(del_id);
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
          // alert("Successfully Delete ");
          location.reload();

    }

});
    $(this).parents(".record").animate({ backgroundColor: "#fbc7c7" }, "fast")
    .animate({ opacity: "hide" }, "slow");

    $(element).closest('tr').remove();
}

return false;
});
});

</script> 
<!--end code for delete records ajax-->

                          
                          <div class="box-body">
                                <div class="datatable-filter-box">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label>Min/Max Filter Column</label>
                                            <select id="range_column" class="form-control">
                                                <option value="">Select Numeric Column</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label>Min Value</label>
                                            <input type="text" id="range_min" class="form-control" placeholder="Min">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Max Value</label>
                                            <input type="text" id="range_max" class="form-control" placeholder="Max">
                                        </div>
                                        <div class="col-md-2">
                                            <label>&nbsp;</label>
                                            <button type="button" id="range_clear" class="btn btn-default btn-sm">Clear Range</button>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Use Column Visibility</label>
                                            <div style="font-size:12px;">Show / hide columns from the button above table.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-scrollable" >
								<div class="table-responsive custom-freeze-table">
                                       <div class="report-table-wrapper">
							<table class="report-table" id="revenueDueTable">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID   </th>
                                        
                                          <th>Customer Name</th>
                                          <th>Script Name</th>
                                          <th>Muds Fee</th>
                                          <th>No of Shares as per Agreement</th>
                                          <th>No of Shares as per RTA</th>
                                          <th>Share Price</th>
                                          <th>Valuation as per Agreement</th>
                                          <th>Valuation as per RTA</th>
                                          <th>AMC %</th>
										  <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>	
										  
                                           <th>Invoice Details</th>
										
                                          <th>Payment Invoice</th>
                                         
										  
                                          <th>Department</th>
                                          <th>Category</th>
                                          <th>Service</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Stage 7</th>
                                          <th>Country</th>
                                          <th>State</th>
                                          <th>Date Opened</th>
                                          <th>Last Log Updated</th>
                                          <th>Creator</th>
                                          <th>Assignee</th>
                                          <th>Previous Followup Date</th>
                                          <th>Next Followup Date</th>
                                          <th>Case Type</th>
                                          <th style="min-width: 140px;">Milestone Date</th>
                                          <th style="min-width: 180px;">Milestone Stage</th>
                                          <th style="min-width: 130px;">Milestone Amt.</th> 
                                          <th style="min-width: 130px;">Milestone Settlement</th> 
                                          <th style="min-width: 230px;">Regulatory Exp</th> 
										   
                                          <th>Expenses</th> 
                                          <th>Legal Heir by Muds-Amount Due</th> 
                                          <th>Legal Heir by Muds-Amount Received</th> 
                                          <th>Stamp Paper By Muds-Due</th> 
                                          <th>Stamp Paper By Muds-Received</th> 
                                          <th>Gazette by Muds-Due</th> 
                                          <th>Gazette by Muds -Received</th> 
                                          <th>Sucession by Muds -Due</th> 
                                          <th>Sucession By Muds -Received</th> 
                                          <th>Regulatory Total Receivable</th>
										  
                                          <th>Total Milestone Amt.</th> 
                                          <th>Total Milestone Settlement</th> 
                                          <th>Milestone Due</th> 
                                          <th>Milestone not due</th> 
                                          <th>Milestone Received</th>
                                          <th>Milestone Balance Amount</th>
                                          <th>Credit Note Amt.</th>
                                          <th>Refund Amt.</th>
                                          <th>Settlement From Another Script</th>
                                          <th>Total Balance Receivable</th>
                                          <th>Final Payment Dues</th>
                                          <th>Payment Received Till Date</th>
										  <th>Stage1</th>
										  <th>Stage2</th>
										  <th>Stage3</th>
										  <th>Stage4</th>
										  <th>Stage5</th>
										  <th>Stage6</th>
										  <th>Stage7</th>
										  <th>Master Dropdown</th>
										  <th>Master Dropdown S</th>
										  <th>Timeline from the date of opened</th>
										  <th>Ticket Created Date</th>
										  <th>Previous Follow Up Date</th>
										  <th>Previous Follow Date</th>
										  <th>Payment</th>
										  <th>Dated</th>
										  <!-- <th>New Dated</th> -->
										  <th>Remarks</th>
                                         
                                       </tr>
                                    </thead>
                                <tbody>
<?php 


// $ivrData = array();

// $qry_ivr = "
// SELECT
    // exective_no,
    // test,
    // test_date,
    // id
// FROM tbl_tata_ivr
// ORDER BY id DESC
// ";

// $rs_ivr = mysql_query($qry_ivr,$db);

// while($r = mysql_fetch_assoc($rs_ivr))
// {
    // if(
        // !empty($r['exective_no']) &&
        // !isset($ivrData[$r['exective_no']])
    // )
    // {
        // $ivrData[$r['exective_no']] = $r['test_date'];
    // }

    // if(
        // !empty($r['test']) &&
        // !isset($ivrData[$r['test']])
    // )
    // {
        // $ivrData[$r['test']] = $r['test_date'];
    // }
// }

$ivrData = array();

$qry_ivr = "
SELECT
    contact_no,
    last_call_date
FROM ivr_last_call
WHERE company_id='".$_SESSION['company_id']."'
";

$rs_ivr = mysqli_query($conn,$qry_ivr);

while($r = mysqli_fetch_assoc($rs_ivr))
{
    $contact = str_replace(' ','',trim($r['contact_no']));
    $ivrData[$contact] = $r['last_call_date'];
}


      $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC";	

// echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
	$timeline = date('M Y', strtotime($row['date']));
	
	$ttt_id = $row['tkt_id'];
	
	



		
	

	
	$created_date = new DateTime($row['date']);
$current_date = new DateTime();

$diff = $created_date->diff($current_date);

$ticket_created_date =  $diff->y . " Years";
	
	$qry_last_log = "select cruent_updated from stage_status_log where ticket_id = '".$row['tkt_id']."' AND status_type = '0' order by id desc limit 1";
	$rs_log = mysqli_query($conn,$qry_last_log);
	$row_log = mysqli_fetch_assoc($rs_log);
	$log_datetime = $row_log['cruent_updated'];
	
	//case type 
	$qry_casetype= "select case_type_n,muds_fee_option from agreement_variable where sno='".$row['script_id']."'";
	$rowre_casetype= mysqli_query($conn, $qry_casetype);
	$row_casetype= mysqli_fetch_assoc($rowre_casetype);
	$case_type= $row_casetype['case_type_n'];
	$muds_fee_option= $row_casetype['muds_fee_option'];
	if($muds_fee_option == '1'){
		$fee_option = 'Fixed';
	}
	else{
		$fee_option = 'Percentage';
	}
	
	//get data from stage_master_status table 
	
	$qry_master_status = "select stage1,stage2,stage3,stage4,stage5,stage6,stage7 from stage_master_status where company_id ='".$_SESSION['company_id']."' and cust_id = '".$row['tkt_id']."'";
	$rs_master_status = mysqli_query($conn,$qry_master_status);
	$row_master_status = mysqli_fetch_assoc($rs_master_status);
	
	//me stages ki value yhi ek variable me store kara le rha hu jisse ki baad me compare krne me easy rhe
	
	$stage1 = $row_master_status['stage1'];
	$stage2 = $row_master_status['stage2'];
	$stage3 = $row_master_status['stage3'];
	$stage4 = $row_master_status['stage4'];
	$stage5 = $row_master_status['stage5'];
	$stage6 = $row_master_status['stage6'];
	$stage7 = $row_master_status['stage7'];

	

$master_dropdown = '';

for($i = 7; $i >= 1; $i--){

    $stage_value = $row_master_status['stage'.$i];

    // skip if NA or empty
    if($stage_value != '' && $stage_value != 'NA'){

        $qry_mapping = "
            SELECT master_stage_status_name 
            FROM master_stage_mapping 
            WHERE stage_number = '$i'
            AND stage_name = '$stage_value'
            AND company_id = '".$_SESSION['company_id']."'
            LIMIT 1
        ";

        $rs_mapping = mysqli_query($conn, $qry_mapping);
        $row_mapping = mysqli_fetch_assoc($rs_mapping);

        // if mapping found
        if(!empty($row_mapping['master_stage_status_name'])){

            $master_dropdown = $row_mapping['master_stage_status_name'];

            break; 
        }
    }
}


	
	
	
	
	
	$qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount 
                   FROM stage_milestone 
                   WHERE agreement_id = '" . $row['script_id'] . "'";
$rowre_milestone = mysqli_query($conn, $qry_milestone1);   

// Reset the milestones array for each agreement_id
$milestones123 = [];
while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
    $milestones123[] = [
        'milestone_date1' => $milestone_data['milestone_date'],
        'milestone_stage1' => $milestone_data['milestone_stage'],
        'milestone_amount1' => $milestone_data['milestone_amount'],
    ];
}


$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id = '" . $row['script_id'] . "' and company_id = '".$_SESSION['company_id']."'";
$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

// Reset the milestones array for each agreement_id
$reg_exp = [];
$total_regexp = 0;
while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
	$total_regexp += $reg_expenses['expense_amount'];
    $reg_exp[] = [
        'document_type1' => $reg_expenses['document_type'],
        'prepared_by1' => $reg_expenses['prepared_by'],
        'expense_amount' => $reg_expenses['expense_amount']
    ];
}
	
	//endcasetype
	
	$ticket_id = $row['tkt_id'];


	$qry_name = "select name, userid,contact,contact_clean,spoc_contact from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
	//echo $qry_name;die();
	$rs_name = mysqli_query($conn, $qry_name);
	$row_name = mysqli_fetch_array($rs_name);
	$tkt_id1 = $row['tkt_id'];

	$customer_name = $row_name['name'];
	$contact_person = $row_name['userid'];
	$contactss = $row_name['contact_clean'];
	$spoc_contact = $row_name['spoc_contact'];

	// Remove all non-numeric characters
	$spoc_contact = preg_replace('/\D/', '', $spoc_contact);

	// Get last 10 digits
	$spoc_contact = substr($spoc_contact, -10);
   
	// $contactss = str_replace(' ', '', $contactss);

	// echo "<br>";
	// echo $contactss;
 

  $department = $row['department'];
  $category = $row['category'];
  $service = $row['service'];
  $subject = $row['subject'];
  $status = $row['status'];
  $country_name = $row['country_name'];
  $state_name = $row['state_name'];

  
  $pre = $row['prev_follow_up_date'];
$next = $row['next_follow_up_date'];
		
		
		
			
	
					// $qrytrans111 = "select * from tbl_tata_ivr where 1 and (exective_no  = '$contactss' or test = '$contactss') order by id DESC limit 1";
    // $rstrans111 = mysql_query($qrytrans111, $db) or die(mysql_error($db));
	// $sel_data= mysql_fetch_assoc($rstrans111);
	// $sel_date_time = isset($sel_data['test_date']) ? $sel_data['test_date'] : null;
	


$sel_date_time = isset($ivrData[$contactss])
    ? $ivrData[$contactss]
    : '';
	
$sel_date_time_spoc = isset($ivrData[$spoc_contact])
    ? $ivrData[$spoc_contact]
    : '';

	
	//echo $ivrData[$contactss];
	
	
// Keep the latest datetime
if (!empty($sel_date_time_spoc) && (
        empty($sel_date_time) ||
        strtotime($sel_date_time_spoc) > strtotime($sel_date_time)
    )) {
    $sel_date_time = $sel_date_time_spoc;
}


if ($sel_date_time) {
    $timestamp = strtotime($sel_date_time);
    $sel_date = $timestamp ? date('Y-m-d', $timestamp) : '';
} else {
    $sel_date = '';
}
	// echo "<br>";
	 // echo $pre;
 $current_date= date('Y-m-d');	
 if($sel_date>=$current_date){
	 $prev_follow_up_dates=$sel_date;
 }elseif($pre>=$current_date){
	 $prev_follow_up_dates=$pre;
 }
 elseif(!empty($pre)){
	 $prev_follow_up_dates=$pre;
 }
 else{
	 $prev_follow_up_dates = !empty($pre) ? $pre : $sel_date;
 }
 
  // echo "<br>";
 // echo $prev_follow_up_dates;
 
 $prev_follow_up_date_timeline = date('M Y', strtotime($prev_follow_up_dates));
 
 $follow_date = strtotime($prev_follow_up_dates);
$today = strtotime(date('Y-m-d'));

$diff_days = floor(($today - $follow_date) / (60 * 60 * 24));

if($diff_days <= 15){
    $days_count =  "Within 15 Days";
}
elseif($diff_days <= 30){
   $days_count = "Within 30 Days";
}
elseif($diff_days <= 45){
   $days_count = "Within 45 Days";
}
elseif($diff_days <= 60){
   $days_count = "Within 60 Days";
}
else{
    $days_count = "Older Than 60 Days";
}

 
  if (!empty($row['next_follow_up_date'])) {
   
		$next_follow_up_date = $row['next_follow_up_date'];
	}else{
		if($sel_date){
			$timestamp = strtotime($sel_date);
			$next_follow_up_date = date('Y-m-d', strtotime("+15 days", $timestamp));
		}else{
			$next_follow_up_date = '';
		}
	} 
 
		
		
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
 
  if ($row['sub_ticket']) {
    # code...
    if ($row['sub_ticket'] == ' A') {
          $tkt_id = $row['tkt_id'].$row['sub_ticket'];
          // $tkt_id = $row['tkt_id'];
    }else{

     $tkt_id = $row['sub_ticket'];
     // $tkt_id = $row['tkt_id'];
    }
  }else{
     $tkt_id = $row['tkt_id'];
  }
  
  //get milestone settlement amount -->new  qry add  by deanshu agrawal on 21 april 2026 
  
  $qry_ms = "SELECT SUM(settlement_amount) AS settlement_amount 
FROM milestone_adjustment 
WHERE milestone_stage = 'Final Payment' 
AND sub_ticket ='$tkt_id' 
AND admin_approval = '1' 
AND company_id = '".$_SESSION['company_id']."'";

$rs_ms = mysqli_query($conn, $qry_ms);
$row_ms = mysqli_fetch_assoc($rs_ms);
$settlement_amount_tkt = $row_ms['settlement_amount'];
  
  
    //end -->new  qry add  by deanshu agrawal on 21 april 2026 



$settlement_data = [];
$query2 = "SELECT * FROM milestone_adjustment WHERE admin_approval = '1' and sub_ticket = '$tkt_id' and company_id = '".$_SESSION['company_id']."'";
$result2 = mysqli_query($conn, $query2) or die (mysqli_error($conn));
while($row2 = mysqli_fetch_assoc($result2)){
	$settlement_data[] = $row2['milestone_stage']." | ".$row2['settlement_amount'] ;
};


 $proforma_pre_maxid = array();
   $queryck_pi="select maxid from proforma_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."'";
    $rstrans_pi = mysql_query($queryck_pi, $db) or die (mysql_error($db));
   while($rowpro_pre1 = mysql_fetch_assoc($rstrans_pi))
{
	$proforma_pre_maxid[] = $rowpro_pre1['maxid'];
	
} 


if(php8_count($proforma_pre_maxid) > 0)
{
    $proforma_pre_maxid_str = "'" . implode("','", $proforma_pre_maxid) . "'";

    $qry_ps_no = "SELECT DISTINCT invoice
                   FROM proforma_sales
                   WHERE maxid IN ($proforma_pre_maxid_str)
                   AND invoice != ''";

    $rs_ps_no = mysqli_query($conn,$qry_ps_no);

    $ps_no_array = array();

    while($row_ps_no = mysqli_fetch_assoc($rs_ps_no))
    {
        $ps_no_array[] = $row_ps_no['invoice'];
    }

 if(php8_count($ps_no_array) > 0)
{
    $ps_no_array_str = '<ul style="margin:0; padding-left:20px;">';

    foreach($ps_no_array as $invoice)
    {
        $ps_no_array_str .= '<li>'.$invoice.'</li>';
    }

    $ps_no_array_str .= '</ul>';
}
else
{
    $ps_no_array_str = 'No Proforma Invoice';
}
}
else
{
    $ps_no_array_str = 'No Proforma Invoice';
}

$invoice_blance = 0;
 $total_gst = 0;
 $sales_pre_maxid = array();
 $sales_pre_milestone = array();
  $queryck11="select * from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   while($rowpro11 = mysql_fetch_assoc($rstrans11))
{
	$sales_pre_maxid[] = $rowpro11['maxid'];
	$sales_pre_milestone[] = $rowpro11['milestone_stage'];
	
       // $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
       $invoice_blance += ($rowpro11['amt']-$rowpro11['dis_amt']);
	   $total_gst += ($rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt']);
} 

if(php8_count($sales_pre_milestone) > 0)
{
    $sales_pre_milestone_str = '<ul>';

    foreach($sales_pre_milestone as $milestone)
    {
        $sales_pre_milestone_str .= '<li>'.$milestone.'</li>';
    }

    $sales_pre_milestone_str .= '</ul>';
}
else
{
    $sales_pre_milestone_str = 'No Milestone Found';
}

if(php8_count($sales_pre_maxid) > 0)
{
    $sales_pre_maxid_str = "'" . implode("','", $sales_pre_maxid) . "'";

    $qry_inv_no = "SELECT DISTINCT invoice
                   FROM sales
                   WHERE maxid IN ($sales_pre_maxid_str)
                   AND invoice != ''";

    $rs_inv_no = mysqli_query($conn,$qry_inv_no);

    $invoice_no_array = array();

    while($row_inv_no = mysqli_fetch_assoc($rs_inv_no))
    {
        $invoice_no_array[] = $row_inv_no['invoice'];
    }

if(php8_count($invoice_no_array) > 0)
{
    $invoice_no_array_str = '<ul style="margin:0; padding-left:20px;">';

    foreach($invoice_no_array as $invoice)
    {
        $invoice_no_array_str .= '<li>'.$invoice.'</li>';
    }

    $invoice_no_array_str .= '</ul>';
}
else
{
    $invoice_no_array_str = 'No Tax Invoice';
}
}
else
{
    $invoice_no_array_str = 'No Tax Invoice';
}




  



	$bank_trans_blance = 0;
	
	$queryck1="select credit,invoice_id from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	while($rowpro1 = mysql_fetch_assoc($rstrans1)){
		if (strpos($rowpro1['invoice_id'], 'MMPL') !== false) {
			$bank_trans_blance +=  $rowpro1['credit'] / 1.18;
		}else{
		   $bank_trans_blance += $rowpro1['credit'];
		}
	}
	
	// ------------splited transaction -------------------//
	$queryck1="select credit,invoice_id from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";  
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	while($rowpro1 = mysql_fetch_assoc($rstrans1)){
		if (strpos($rowpro1['invoice_id'], 'MMPL') !== false) {
			$bank_trans_blance += $rowpro1['credit'] / 1.18;
		}else{
		   $bank_trans_blance += $rowpro1['credit'];
		}
	}

	
// if($bank_trans_blance > $total_gst){
	// $bank_trans_blance = $bank_trans_blance - $total_gst;
// }


	$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);


if($_GET['stage7']){
	$qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' and cruent_status='".$_GET['stage7']."' and stage_number='7' AND status_type = '0' order by id desc limit 1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}
else{
 $qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' AND status_type = '0' order by id DESC limit 0,1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}


 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);
    // $milestones = $datass['milestones'];



//select payment date and remark details 

 $qry_master = "select * from revenue_due_master where tkt_id  = '$ttt_id' and company_id ='".$_SESSION['company_id']."'";
$rs_master = mysqli_query($conn,$qry_master);
$row_master = mysqli_fetch_assoc($rs_master);

  ?>
  <tr>



    <td class="text-center"><?=$tkt_id;?>  </td>
    <td title = "<?=($customer_name);?>"><?=mb_substr($customer_name,0,17);?></td>
	<?php 
		
		
		$qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year where script_namee='".$row['name_of_script']."'  ";
		$rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
		$row11 = mysql_fetch_assoc($rstransv21);
		$valuation_result = $row['no_of_shares'] * $row11['last_pricee'];
		
		
		
		$qrytransv211 = "SELECT no_of_shares_as_per_rta FROM stage_master_status where cust_id='".$row['tkt_id']."'  ";
		$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
		$row111 = mysql_fetch_assoc($rstransv211);
		$valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];
		
		?>
		
		<td class=""><?=$row['name_of_script'];?>  </td>
		<td class=""><?=$fee_option;?>  </td>
		<?php
	// $amc_value = '2000';
	?>
	<td><?= $row['no_of_shares']?></td>
	<td><?= $row111['no_of_shares_as_per_rta']?></td>
	<td><?= $row11['last_pricee']?></td>
	<td><?=  number_format($valuation_result, 2, '.', '');?></td>
	<td><?= $valuation_result_rta?></td>
	<td><?php
		$amc_per = $amc_value*100/$valuation_result;
	echo number_format($amc_per, 2, '.', '');
	?></td>
<td><?= $amc_value+$total_regexp?></td>




    <td><?=round($invoice_blance,2);?></td>
    <td><?=round($bank_trans_blance,2);?></td>
	
	 <td>
<button
type="button"
class="btn btn-info btn-sm invoice_details_btn"
data-ticket="<?php echo $tkt_id;?>">
View Details
</button>
</td>
	 
	<?php 
if($bank_trans_blance == '0'){
    echo "<td>No</td>";
}
else{
    echo "<td>Yes</td>"; 
}
?>


    
	
	
    <!-- <td><?=$contact_person;?></td>-->
    <td><?=$department;?></td>
    <td><?=$category;?></td>
    <td><?=$service;?></td>
    <td title="<?php echo $subject;?>"><?=mb_substr($subject,0,25);?></td>
 
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';?></td>
    <td><?=$country_name;?></td> 
    <td><?=$state_name;?></td> 
    <td><?=$date;?></td> 
    <td><?=$log_datetime;?></td> 
    <td><?= creator_name($row['add_by']);?></td>
    <td><?= display_usernamebyuserid($row['assign_to']);?>(<?= $row['assign_to'];?>)</td>
	<td><?php echo $prev_follow_up_dates;?></td>
	<td><?php echo $next_follow_up_date;?></td>
    <td><?=$case_type;?></td>
	
    <td>
        <ul>
            <?php foreach ($milestones123 as $milestone): ?>
                <li><?= htmlspecialchars($milestone['milestone_date1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>
        <ul>
            <?php foreach ($milestones123 as $milestone): ?>
                <li><?= htmlspecialchars($milestone['milestone_stage1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>
        <ul>
            <?php 
				$milestone_amt_due = 0;
				$milestone_not_due = 0;
				$total_milestone = 0;
				$milestone_received = 0;
				$milestone_not_received = 0;
				$original_date = $row['date']; // e.g. "2025-08-13"
				$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
				$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
				$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
				$after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
				$after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
				$after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));
				
				$isr_due = $rta_due = $srn_filing_due = $srn_approved_due = $after_30days_due = $after_60days_due = $after_90days_due = $after_120days_due = $after_150days_due = $after_180days_due = 0;
				
				$isr_received = $rta_received = $srn_filing_received = $srn_approved_received = $after_30days_received = $after_60days_received = $after_90days_received = $after_120days_received = $after_150days_received = $after_180days_received = $total_settlement = 0;
				
				$dates = [
					'30' => $after_30days,
					'60' => $after_60days,
					'90' => $after_90days,
					'120' => $after_120days,
					'150' => $after_150days,
					'180' => $after_180days
				];

				foreach ($milestones123 as $milestone) {

					echo "<li>" . htmlspecialchars($milestone['milestone_amount1']) . "</li>";

					$stage = $milestone['milestone_stage1'];
					$amount = $milestone['milestone_amount1'];

					$total_milestone += $amount;

					// Settlement
					$settlement = getSettlement($conn, $tkt_id, $stage);
					$total_settlement += $settlement;
					$amount -= $settlement;

					// Received
					$received = getReceivedAmount($tkt_id, $stage);
					$milestone_received += $received;

					// Stage log (only if needed)
					$qry_stage_log = "SELECT id,ticket_id,stage_number,cruent_status FROM stage_status_log 
									  WHERE ticket_id = '$ticket_id' AND status_type = '0'";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log);
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					
					$row_stage_log = array();

					while ($row = mysqli_fetch_assoc($rs_stage_log)) {
						$row_stage_log[] = $row;
					}
					
					// Due / Not Due
					if ($received < $amount) {
						$amount -= $received;
						if (isDue($stage, $row_stage_log, $dates)) {
							$milestone_amt_due += $amount;
						} else {
							$milestone_not_due += $amount;
						}
					}
				}?>
        </ul>
    </td>
	
    <td>
        <ul>
            <?php foreach ($settlement_data as $settlement_d): ?> 
                <li><?= $settlement_d ?></li>
            <?php endforeach; ?> 
        </ul>
    </td>
	
    <td>
        <ul>
            <?php foreach ($reg_exp as $reg_exps): ?> 
                <li><?= htmlspecialchars($reg_exps['document_type1']) ?> | <?= htmlspecialchars($reg_exps['prepared_by1']) ?> | <?= htmlspecialchars($reg_exps['expense_amount']) ?></li>
            <?php endforeach; ?> 
        </ul>
    </td>
	
	<td>
		<?php
			$totalExpense = 0;

			$qrytrans2="select COALESCE(SUM(total), 0) AS tot_expnse from emp_expenses WHERE company = '".$_SESSION['company']."' and expenses_type!='Fixed Assets' and b_id=0 and ticket_id = '$tkt_id' ";
			$rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
			while ($rowtrans2 = mysql_fetch_array($rstrans2)){
				$totalExpense += $rowtrans2['tot_expnse']; 
			}
			$query3 ="select COALESCE(SUM(amt), 0) AS tot_amt from purchase_pre WHERE company_id = '".$_SESSION['company_id']."'  and ticket_id = '$tkt_id' ";
			$result3 = mysql_query($query3, $db) or die (mysql_error($db));
			while ($row3 = mysql_fetch_array($result3)){
				$totalExpense += $row3['tot_amt']; 
			}
			 
			echo round($totalExpense,2); 
		?>
	</td>
	
	
	<?php 
		$legal_heir_amt_due = $stamp_paper_amt_due = $gazette_amt_due = $sucession_amt_due = $total_regexp_due = 0;
		$legal_heir_amt_rec = $stamp_paper_amt_rec = $gazette_amt_rec = $sucession_amt_rec = 0;
		
		$qry_reg_exp = "select * from sales_pre where ticket_id = '$tkt_id' and service = 'Regulatory expenses' and company_id= '".$_SESSION['company_id']."'";
		$rs_reg_exp = mysqli_query($conn, $qry_reg_exp) or die(mysqli_error($conn));
		while($row_reg_exp = mysqli_fetch_assoc($rs_reg_exp)){
			if (!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false) {
				$legal_heir_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false){
				$stamp_paper_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false){
				$sucession_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false){
				$gazette_amt_due += $row_reg_exp['amt'];
			}
		}
		$total_regexp_due = $legal_heir_amt_due + $stamp_paper_amt_due + $gazette_amt_due + $sucession_amt_due;
		
		// $tkt_id = $tkt_id;
		$company = $_SESSION['company'];
 
		$query_expense_credit = "
			SELECT credit, gst_percent, milestone_stage 
			FROM bank_trans_with_ticket 
			WHERE ticket_id = '$tkt_id' 
			  AND company = '$company'
			  AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
			ORDER BY sno DESC
		";


		$rs_expense_credit = mysqli_query($conn,$query_expense_credit) or die (mysqli_error($conn));
		if($tkt_id != ''){
			while($row_expense_credit = mysqli_fetch_assoc($rs_expense_credit)){
				if($row_expense_credit['milestone_stage'] == 'Legal Heir'){
					$legal_heir_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Stamp Paper'){
					$stamp_paper_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Sucession'){
					$sucession_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Gazette'){
					$gazette_amt_rec += $row_expense_credit['credit'];
				}
					
			}
		}
		
		
	?>
	<td><?= $legal_heir_amt_due ?></td>
	<td><?= $legal_heir_amt_rec?></td>
	<td><?= $stamp_paper_amt_due ?></td>
	<td><?= $stamp_paper_amt_rec?></td>
	<td><?= $gazette_amt_due ?></td>
	<td><?= $gazette_amt_rec ?></td>
	<td><?= $sucession_amt_due ?></td>
	<td><?= $sucession_amt_rec?></td>
	<?php 
	$total_regexp_due = $total_regexp_due - ($legal_heir_amt_rec - $stamp_paper_amt_rec - $gazette_amt_rec - $sucession_amt_rec); 
	
	
	?>
	<td><?= $total_regexp_due?></td>
	
    <td>
		<?= $total_milestone ?>
    </td>
    <td>
		<?= $total_settlement ?>
    </td>
    <td>
		<?= round($milestone_amt_due,2) ?>
    </td>
    <td>
		<?= round($milestone_not_due,2) ?>
    </td>
	<td><?= round($milestone_received,2)?></td>
	<td><?php  $balance = round($milestone_amt_due - $milestone_received, 2); echo (
	$balance > 0) ? $balance : 0;   ?></td> 
	<?php 
		$refund = 0;
   		$stmt = $conn->prepare("SELECT SUM(amt) as total_refund 
								FROM credit_not_pre1 
								WHERE company_id = ? AND ticket_id = ?");
		$stmt->bind_param("is", $_SESSION['company_id'], $tkt_id);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();

		$refund = $row['total_refund'] ? $row['total_refund'] : 0;
		?>

	<td><?= round($refund,2) ?></td>
	
	<?php 
	 $qry_refund = "SELECT SUM(debit) AS refund_amt
               FROM bank_trans_with_ticket
               WHERE ticket_id='$tkt_id'
               AND company_id='{$_SESSION['company_id']}'
               AND credit_not_id IS NOT NULL";

$res_refund = mysqli_query($conn, $qry_refund);
$row_refund = mysqli_fetch_assoc($res_refund);
?>
	<td>
	
<?php
echo round($row_refund['refund_amt']);
	?>
	</td> 
	
	<td>
		<?php 
		
			$qry_ms1 = "SELECT *
			FROM milestone_adjustment 
			WHERE to_settlement_sub_tkt_id ='$tkt_id' 
			AND admin_approval = '1' 
			AND execution = '1' 
			
			AND company_id = '".$_SESSION['company_id']."'";

			$rs_ms1 = mysqli_query($conn, $qry_ms1);
			$set_amt_script = 0 ;
			while($row_ms1 = mysqli_fetch_assoc($rs_ms1)){
				$set_amt_script += $row_ms1['settlement_amount'];
				echo "Settled From Ticket: ".$row_ms1['sub_ticket']." | ";
			}
			
			$qry_ms2 = "SELECT *
			FROM milestone_adjustment 
			WHERE sub_ticket ='$tkt_id' 
			AND admin_approval = '1' 
			AND execution = '1' 
			AND to_settlement_sub_tkt_id != ''
			AND to_settlement_sub_tkt_id IS NOT NULL
			AND company_id = '".$_SESSION['company_id']."'";

			$rs_ms2 = mysqli_query($conn, $qry_ms2);
			$to_set_amt_script = 0 ;
			while($row_ms2 = mysqli_fetch_assoc($rs_ms2)){
				$to_set_amt_script += $row_ms2['settlement_amount'];
				echo "Settled To Ticket : ".$row_ms2['to_settlement_sub_tkt_id']." | ";
			}
			
			
			// $settlement_amount_tkt = $row_ms['settlement_amount'];
		
		?>
		 
		<?= ($set_amt_script > 0 ) ? round($set_amt_script,2) : '' ?>
		<?= ($to_set_amt_script > 0 ) ? round($to_set_amt_script,2) : '' ?>
	</td>
	
    <td>
		<?php $total_receivable = round($amc_value-$bank_trans_blance-$row_refund['refund_amt'] ,2) ?>
	<?php	if ($total_receivable < 0) {
    $total_receivable = 0;
}?>
		<?= $total_receivable ?>
	</td>
	
	<!-- <td>
		<?php // $total_receivable =  round($amc_value-$bank_trans_blance-$refund-$settlement_amount_tkt ,2) ?>
		<?php // echo $total_receivable+$set_amt_script ?>
    </td>-->
	
	
	<td>
		<?php 
			$qry_final_due = "SELECT * FROM stage_status_log WHERE stage_number = 7 AND status_type = '0' AND ticket_id = '$ticket_id' AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')";
			$rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));
			$row_final_due = mysqli_fetch_assoc($rs_final_due);
			//if($row_final_due){
			//	echo round($amc_value-$bank_trans_blance-$settlement_amount_tkt,2); 
				//echo "5664"; 
			//}
			$final_payment_dues = 0;

if ($row_final_due) {

    $final_payment_dues = round(
        $amc_value - $bank_trans_blance - $settlement_amount_tkt,
        2
    );

    echo $final_payment_dues;

    if (
        $final_payment_dues >= 100000 &&
        strtoupper(trim($row_master_status['stage4'])) == 'IEPF' || 'DIRECT SRN'
    ) {
        

        holdForChequeStage4(
            $ticket_id,
            $final_payment_dues,
            $_SESSION['company_id']
        );
    }
}
		?>
	</td>
	<td><?= round($bank_trans_blance + $set_amt_script - $to_set_amt_script ,2) ?></td> 
	<td><?php echo $row_master_status['stage1']?></td>
	<td><?php echo $row_master_status['stage2']?></td>
	<td><?php echo $row_master_status['stage3']?></td>
	<td><?php echo $row_master_status['stage4']?></td>
	<td><?php echo $row_master_status['stage5']?></td>
	<td><?php echo $row_master_status['stage6']?></td>
	<td><?php echo $row_master_status['stage7']?></td>
	<td><?php echo $master_dropdown;?></td>
	<td><?php echo $row_master['master_status'];?></td>
	<td><?php echo $timeline;?></td>
	<td>
<?php

echo $ticket_created_date;
?>
</td>
<td><?php echo $prev_follow_up_date_timeline;?></td>
<td><?php echo $days_count;?></td>
<td>
    <select 
        class="form-control payment_type"
        data-id="<?php echo $ttt_id?>" style="width:200px;"
    >
        <option value="">--Select--</option>
        <option value="Milestone" <?php if($row_master['payment_type'] == 'Milestone'){echo 'selected';}?>>Milestone</option>
		
        <option value="Final" <?php if($row_master['payment_type'] == 'Final'){echo 'selected';}?>>Final</option>
        <option value="Full Payment Received" <?php if($row_master['payment_type'] == 'Full Payment Received'){echo 'selected';}?>>Full Payment Received</option>
    </select>
</td>

<td>
    <input 
        type="date"
        class="form-control payment_date" value = "<?php echo $row_master['date'];?>"
        data-id="<?php echo $ttt_id?>"
		readonly
    >
</td>

<!--
<td>
    <input 
        type="date"
        class="form-control payment_date" value = "<?php echo $row_master['new_date'];?>"
        data-id="<?php echo $ttt_id?>"
		readonly
    >
</td>-->

<td>
    <select 
        class="form-control remark"
        data-id="<?php echo $ttt_id?>" style="width:250px;"
    >
        <option value="">--Select--</option>
        <option value="RNR" <?php if($row_master['remarks'] == 'RNR'){echo 'selected';}?>>RNR</option>
        <option value="CP 7 Days" <?php if($row_master['remarks'] == 'CP 7 Days'){echo 'selected';}?>>CP 7 Days</option>
        <option value="CP 15 Days" <?php if($row_master['remarks'] == 'CP 15 Days'){echo 'selected';}?>>CP 15 Days</option>
        <option value="CP 30 Days" <?php if($row_master['remarks'] == 'CP 30 Days'){echo 'selected';}?>>CP 30 Days</option>
        <option value="MUDS PENDING" <?php if($row_master['remarks'] == 'MUDS PENDING'){echo 'selected';}?>>MUDS PENDING</option>
        <option value="RTA PENDING" <?php if($row_master['remarks'] == 'RTA PENDING'){echo 'selected';}?>>RTA PENDING</option>
        <option value="VR SUBMITTED" <?php if($row_master['remarks'] == 'VR SUBMITTED'){echo 'selected';}?>>VR SUBMITTED</option>
        <option value="CREDITED" <?php if($row_master['remarks'] == 'CREDITED'){echo 'selected';}?>>CREDITED</option>
        <option value="SRN REJECTED" <?php if($row_master['remarks'] == 'SRN REJECTED'){echo 'selected';}?>>SRN REJECTED</option>
        <option value="OUT OF INDIA" <?php if($row_master['remarks'] == 'OUT OF INDIA'){echo 'selected';}?>>OUT OF INDIA</option>
        <option value="REFUND" <?php if($row_master['remarks'] == 'REFUND'){echo 'selected';}?>>REFUND</option>
        <option value="HOLD" <?php if($row_master['remarks'] == 'HOLD'){echo 'selected';}?>>HOLD</option>
		<option value="DOC RECEIVED" <?php if($row_master['remarks'] == 'DOC RECEIVED'){echo 'selected';}?>>DOC RECEIVED</option>
		<option value="DISPUTE" <?php if($row_master['remarks'] == 'DISPUTE'){echo 'selected';}?>>DISPUTE</option>
		<option value="NILL HOLDING" <?php if($row_master['remarks'] == 'NILL HOLDING'){echo 'selected';}?>>NILL HOLDING</option>
		<option value="MILESTONE DUE- RESPONSE AWAITED" <?php if($row_master['remarks'] == 'MILESTONE DUE- RESPONSE AWAITED'){echo 'selected';}?>>MILESTONE DUE- RESPONSE AWAITED</option>
		<option value="MILESTONE NOT DUE- RESPONSE AWAITED" <?php if($row_master['remarks'] == 'MILESTONE NOT DUE- RESPONSE AWAITED'){echo 'selected';}?>>MILESTONE NOT DUE- RESPONSE AWAITED</option>
		<option value="APPROVED" <?php if($row_master['remarks'] == 'APPROVED'){echo 'selected';}?>>APPROVED</option>
		<option value="HOLD BY CLIENT" <?php if($row_master['remarks'] == 'HOLD BY CLIENT'){echo 'selected';}?>>HOLD BY CLIENT</option>
		<option value="HOLD BY MUDS" <?php if($row_master['remarks'] == 'HOLD BY MUDS'){echo 'selected';}?>>HOLD BY MUDS</option>
		<option value="PAYMENT WITHIN 7 DAYS" <?php if($row_master['remarks'] == 'PAYMENT WITHIN 7 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 7 DAYS</option>

<option value="PAYMENT WITHIN 15 DAYS" <?php if($row_master['remarks'] == 'PAYMENT WITHIN 15 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 15 DAYS</option>

<option value="PAYMENT WITHIN 30 DAYS" <?php if($row_master['remarks'] == 'PAYMENT WITHIN 30 DAYS'){echo 'selected';}?>>PAYMENT WITHIN 30 DAYS</option>

<option value="PAYMENT PENDING DUE TO MULTIPLE SCRIPTS" <?php if($row_master['remarks'] == 'PAYMENT PENDING DUE TO MULTIPLE SCRIPTS'){echo 'selected';}?>>PAYMENT PENDING DUE TO MULTIPLE SCRIPTS</option>

<option value="CLIENT DENIAL FOR THE PAYMENT" <?php if($row_master['remarks'] == 'CLIENT DENIAL FOR THE PAYMENT'){echo 'selected';}?>>CLIENT DENIAL FOR THE PAYMENT</option>

<option value="PAYMENT PENDING DUE TO DIVIDEND" <?php if($row_master['remarks'] == 'PAYMENT PENDING DUE TO DIVIDEND'){echo 'selected';}?>>PAYMENT PENDING DUE TO DIVIDEND</option>

<option value="PENDING FOR CREDITING SHARES" <?php if($row_master['remarks'] == 'PENDING FOR CREDITING SHARES'){echo 'selected';}?>>PENDING FOR CREDITING SHARES</option>
<option value="FULL PAYMENT RECEIVED"
    <?php if($row_master['remarks'] == 'FULL PAYMENT RECEIVED'){echo 'selected';}?>>
    FULL PAYMENT RECEIVED
</option>

<option value="FULL PAYMENT RECEIVED AFTER SETTLEMENT"
    <?php if($row_master['remarks'] == 'FULL PAYMENT RECEIVED AFTER SETTLEMENT'){echo 'selected';}?>>
    FULL PAYMENT RECEIVED AFTER SETTLEMENT
</option>
    </select>
</td>

	

    <!--<td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>-->
   <!-- <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
        <li><a  href='#' id='<?=$tkt_id1;?>' title='Click To Delete' class='delbutton' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
      </ul>
    </td>-->
  </tr>

<?php
}

?>

                       
                           </tbody>
                        </table>
                    </div>
                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
	  
	  <div class="modal fade" id="invoiceDetailsModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Invoice Details
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    &times;
                </button>
            </div>

            <div class="modal-body" id="invoiceDetailsData">

            </div>

        </div>
    </div>
</div>

<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script type="text/javascript">
function cleanDataTableText(value)
{
    var html = $('<div>').html(value == null ? '' : value);

    if(html.find('select').length){
        return html.find('select option:selected').text().replace(/\s+/g, ' ').trim();
    }

    if(html.find('input').length){
        return html.find('input').val();
    }

    return html.text().replace(/\s+/g, ' ').trim();
}

function cleanDataTableNumber(value)
{
    value = cleanDataTableText(value);
    value = value.replace(/,/g, '');
    value = value.replace(/[^0-9.\-]/g, '');

    if(value === '' || value === '-' || value === '.'){
        return NaN;
    }

    return parseFloat(value);
}

$.fn.dataTable.ext.search.push(function(settings, data){

    if(settings.nTable.id !== 'revenueDueTable'){
        return true;
    }

    var columnIndex = $('#range_column').val();
    var minValue = $('#range_min').val();
    var maxValue = $('#range_max').val();

    if(columnIndex === '' || (minValue === '' && maxValue === '')){
        return true;
    }

    var rowValue = cleanDataTableNumber(data[columnIndex]);
    var min = minValue === '' ? NaN : parseFloat(minValue);
    var max = maxValue === '' ? NaN : parseFloat(maxValue);

    if(isNaN(rowValue)){
        return false;
    }

    if(!isNaN(min) && rowValue < min){
        return false;
    }

    if(!isNaN(max) && rowValue > max){
        return false;
    }

    return true;
});

$(document).ready(function(){

    if($('#revenueDueTable').length){

        $('#revenueDueTable thead tr').clone(false).appendTo('#revenueDueTable thead');

        $('#revenueDueTable thead tr:eq(1) th').each(function(i){
            var title = cleanDataTableText($(this).text());
            $(this).html('<select class="dt-column-filter"><option value="">All</option></select>');
            $('#range_column').append('<option value="'+i+'">'+title+'</option>');
        });

        var table = $('#revenueDueTable').DataTable({
            orderCellsTop: true,
            fixedHeader: false,
            paging: true,
            pageLength: 25,
            lengthMenu: [[25, 50, 100, 250, -1], [25, 50, 100, 250, 'All']],
            ordering: true,
            searching: true,
            info: true,
            autoWidth: false,
            deferRender: true,
            dom: 'Blfrtip',
            buttons: [
                {
                    extend: 'colvis',
                    text: 'Show / Hide Columns'
                }
            ],
            language: {
                search: 'Search All:',
                lengthMenu: 'Show _MENU_ records',
                info: 'Showing _START_ to _END_ of _TOTAL_ records'
            }
        });

        table.columns().every(function(index){
            var column = this;
            var select = $('#revenueDueTable thead tr:eq(1) th').eq(index).find('select');
            var values = [];

            column.data().each(function(value){
                value = cleanDataTableText(value);
                if(value !== '' && $.inArray(value, values) === -1){
                    values.push(value);
                }
            });

            values.sort();

            $.each(values, function(key, value){
                select.append(
                    $('<option></option>').attr('value', value).text(value)
                );
            });

            select.on('change', function(){
                var value = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(value ? '^' + value + '$' : '', true, false).draw();
            });
        });

        $('#range_column, #range_min, #range_max').on('change keyup', function(){
            table.draw();
        });

        $('#range_clear').on('click', function(){
            $('#range_column').val('');
            $('#range_min').val('');
            $('#range_max').val('');
            table.draw();
        });
    }
});
</script>


<script type="text/javascript">

$(document).on("click",".invoice_details_btn",function(){

    var ticket_id = $(this).data("ticket");

    $.ajax({
        url : "get_invoice_details.php",
        type : "POST",
        data : {
            ticket_id : ticket_id
        },
        success:function(data){

            $("#invoiceDetailsData").html(data);

            $("#invoiceDetailsModal").modal("show");

        }
    });

});

  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }



$(document).ready(function(){

    // payment type update
    $('.payment_type').change(function(){

        var payment_type = $(this).val();
        var id = $(this).data('id');
		//alert(id);

        $.ajax({
            url:'update_payment.php',
            type:'POST',
            data:{
                id:id,
                payment_type:payment_type
            },
            success:function(response){
               alert('Selected Data Saved');
            }
        });

    });
	
	
	    $('.remark').change(function(){

        var remark = $(this).val();
        var id = $(this).data('id');

        $.ajax({
            url:'update_payment.php',
            type:'POST',
            data:{
                id:id,
                remark:remark
            },
            success:function(response){
                alert('Selected Data Saved');
            }
        });

    });


    // payment date update
    $('.payment_date').change(function(){

        var payment_date = $(this).val();
        var id = $(this).data('id');

        $.ajax({
            url:'update_payment.php',
            type:'POST',
            data:{
                id:id,
                payment_date:payment_date
            },
            success:function(response){
                alert('Selected Data Saved');
            }
        });

    });

});
  
</script>
