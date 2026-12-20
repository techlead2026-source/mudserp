<!DOCTYPE html>
<?php
include_once('chklogin.php');

  if ($val==1)
    {
		
				
function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id) {
    global $conn;
    $amc_value = '';
	$amc_id='';
	 $milestones = []; 
     // $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    // if ($tkt_text_val) { 
		// $query = "SELECT sno,receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        // $result = mysqli_query($conn,$query);
        // $row = mysqli_fetch_assoc($result);
        // $amc_value = $row ? $row['receivable_amt'] : '';
        // $amc_id = $row ? $row['sno'] : '';
    // } 
	
	// Remove numbers and spaces: 123AA becomes AA
	$tkt_text_val = strtoupper(
		preg_replace('/[0-9\s]+/', '', trim($tkt_id))
	);

	if ($tkt_text_val != '' && preg_match('/^[A-Z]+$/', $tkt_text_val)) {

		$customer_name_sql = mysqli_real_escape_string($conn, $customer_name);
		$company_sql = mysqli_real_escape_string($conn, $_SESSION['company']);

		// Allow numbers/spaces before and after the exact alphabet.
		$pattern = '^[0-9[:space:]]*'
				 . $tkt_text_val
				 . '[0-9[:space:]]*$';

		$pattern_sql = mysqli_real_escape_string($conn, $pattern);

		$query = "
			SELECT sno, receivable_amt
			FROM contract
			WHERE distributor = '$customer_name_sql'
			  AND UPPER(TRIM(sub_contract)) REGEXP '$pattern_sql'
			  AND company = '$company_sql'
			ORDER BY sno DESC
			LIMIT 1
		";

		$result = mysqli_query($conn, $query);

		if ($result && mysqli_num_rows($result) > 0) {

			$row = mysqli_fetch_assoc($result);

			$amc_value = $row['receivable_amt'];
			$amc_id = $row['sno'];
		}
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
        'amc_id' => $amc_id,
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
		// echo "<pre>";
		// print_r($row_stage_log);
		// echo "</pre>";
	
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
      $assgn="select sno,name,userid,display_username from user where company='".$_SESSION['company']."' order by name";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.display_usernamebyuserid($assgn2['name']).'('.$assgn2['userid'].')</option>';
		  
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
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
		
		$qrycat = "SELECT DISTINCT cruent_status FROM stage_status_log WHERE status_type = '0' AND stage_number = '7' AND cruent_status IS NOT NULL AND cruent_status != ''";
$rscat = mysqli_query($conn, $qrycat) or die(mysqli_error($conn));
$stage7 = '';
$selected_stage7 = isset($_GET['stage7']) ? $_GET['stage7'] : '';
while ($data = mysqli_fetch_array($rscat)) {
    $selected = ($data['cruent_status'] == $selected_stage7) ? 'selected' : '';
    $stage7 .= '<option value="' . $data['cruent_status'] . '" ' . $selected . '>' . $data['cruent_status'] . '</option>';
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
$('#l_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#le_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
	$('#l_date').datepick();
	$('#le_date').datepick();
});
</script>

<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header col-md-12">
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
	
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
	
	if($l_date!='1970-01-01'){
		
		$qry_logs = "select ticket_id from stage_status_log where status_type = '0' AND date(cruent_updated) between '$l_date' and '$le_date'";
		$rs_qry_logs = mysqli_query($conn,$qry_logs);
		$ticket_ids = [];
		while($row_qry_logs = mysqli_fetch_assoc($rs_qry_logs)){
			$ticket_ids[] = $row_qry_logs['ticket_id'];
		}
	}
	// $ids_str = implode("','", $ticket_ids);
	
	$logDateCondition = '';

	if ($l_date !== '' && $l_date !== '1970-01-01') {
		$logFrom = mysqli_real_escape_string($conn, $l_date);
		$logTo = mysqli_real_escape_string($conn, $le_date);

		$logDateCondition = "
			AND EXISTS (
				SELECT 1
				FROM stage_status_log AS sl
				WHERE sl.ticket_id = support_tktdetails.tkt_id
				  AND sl.status_type = '0'
				  AND DATE(sl.cruent_updated) BETWEEN '$logFrom' AND '$logTo'
			)
		";
	}
	 
    $ad='';
    if($_GET['level']){
      $ad="level='".$_GET['level']."' and ";  
    }
   if ($_GET['stage7']) {
    $status = mysqli_real_escape_string($conn, $_GET['stage7']);
    $ad = "tkt_id IN (
                SELECT DISTINCT s.ticket_id 
                FROM stage_status_log AS s
                JOIN (
                    SELECT ticket_id, MAX(id) AS max_id
                    FROM stage_status_log
                    WHERE stage_number = '7' AND status_type = '0' 
                    AND cruent_status = '$status' 
                    AND cruent_status != ''
                    GROUP BY ticket_id
                ) AS latest ON s.ticket_id = latest.ticket_id AND s.id = latest.max_id
            ) AND ";
}
    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   
   // if(!empty($ids_str)){
       
    // $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['add_by']."%' and tkt_id IN ('$ids_str')  ";
   // }
   // else{
	   // $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%' and add_by like '%".$_GET['add_by']."%'"; 
   // }
   
   $companyId = (int) $_SESSION['company_id'];

	$serviceSql = mysqli_real_escape_string($conn, $service);
	$customerSql = mysqli_real_escape_string($conn, $userid);
	$assigneeSql = mysqli_real_escape_string(
		$conn,
		isset($_GET['assign_to']) ? (string) $_GET['assign_to'] : ''
	);
	$creatorSql = mysqli_real_escape_string(
		$conn,
		isset($_GET['add_by']) ? (string) $_GET['add_by'] : ''
	);

	$aaa = "
		WHERE $b_b $ad
			  service LIKE '%$serviceSql%'
		  AND $aaa_key company_id = $companyId
		  AND assign_to LIKE '%$assigneeSql%'
		  AND add_by LIKE '%$creatorSql%'
	";

	if ($userid !== '') {
		$aaa .= " AND cust_id = '$customerSql'";
	}

	$aaa .= $logDateCondition;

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
		
		 $qrytrans="select tkt_id from support_tktdetails $aaa";	
		
		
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

        <div class="col-md-12 pagination_new">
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
          <div class="col-md-6 text-right">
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
          </div>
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
                window.location.assign('revenue_due.php?p=1'); 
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
          
            <form method="get" action="revenue_due.php?p=1" name="seach-box" id="search-box">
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
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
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

      
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Revenue Dues</h4>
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
                                <div class="table-scrollable" >
                                    <table class="table table-bordered table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID   </th>
                                          <th>Customer Name</th>
                                          <th>Script Name</th>
                                          <th>No of Shares as per Agreement</th>
                                          <th>No of Shares as per RTA</th>
                                          <th>Share Price</th>
                                          <th>Valuation as per Agreement</th>
                                          <th>Valuation as per RTA</th>
                                          <th>AMC %</th>
										  <th>Contract Id</th>
										  <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>	
                                          <th>Department</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Stage 7</th>
                                          <th>Date Opened</th>
                                          <th>Last Log Updated</th>
                                          <th>Creator</th>
                                          <th>Assignee</th>
                                          <th>Case Type</th>
                                          <th style="min-width: 140px;">Milestone Date</th>
                                          <th style="min-width: 180px;">Milestone Stage</th>
                                          <th style="min-width: 130px;">Milestone Amt.</th> 
                                          <th style="min-width: 130px;">Milestone Settlement</th> 
                                          <th style="min-width: 230px;">Regulatory Exp</th> 
										  
                                          <th>Total Expenses</th> 
                                          <th>Stamp Paper</th> 
                                          <th>Legal</th> 
                                          <th>Courier Charges</th> 
                                          <th>Broker Payment</th> 
                                          <th>Others</th> 
										  
										  
										  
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
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php 


  $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,$r_page";	

// echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
	$qry_last_log = "select cruent_updated from stage_status_log where status_type = '0' AND ticket_id = '".$row['tkt_id']."' order by id desc limit 1";
	$rs_log = mysqli_query($conn,$qry_last_log);
	$row_log = mysqli_fetch_assoc($rs_log);
	$log_datetime = $row_log['cruent_updated'];
	
	//case type 
	$qry_casetype= "select case_type_n from agreement_variable where sno='".$row['script_id']."'";
	$rowre_casetype= mysqli_query($conn, $qry_casetype);
	$row_casetype= mysqli_fetch_assoc($rowre_casetype);
	$case_type= $row_casetype['case_type_n'];
	
	
	
	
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


  $qry_name = "select name, userid from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  //echo $qry_name;die();
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);
 $tkt_id1 = $row['tkt_id'];

  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

  $department = $row['department'];
  $subject = $row['subject'];
  $status = $row['status'];
  $next_follow_up_date = $row['next_follow_up_date'];
  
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

$invoice_blance = 0;
 $total_gst = 0;
  $queryck11="select * from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   while($rowpro11 = mysql_fetch_assoc($rstrans11))
{
       // $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
       $invoice_blance += ($rowpro11['amt']-$rowpro11['dis_amt']);
	   $total_gst += ($rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt']);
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
	$qry_stage="select * from stage_status_log where status_type = '0' AND ticket_id = '".$ticket_id."' and cruent_status='".$_GET['stage7']."' and stage_number='7' order by id desc limit 1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}
else{
 $qry_stage="select * from stage_status_log where status_type = '0' AND  ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}


 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);
    $amc_id = htmlspecialchars($datass['amc_id']);
    // $milestones = $datass['milestones'];



  ?>
  <tr>



    <td class="text-center"><?=$tkt_id;?>  </td>
    <td><?=mb_substr($customer_name,0,17);?></td>
	<?php 
		
		
		$qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year where script_namee='".$row['name_of_script']."'  ";
		$rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
		$row11 = mysql_fetch_assoc($rstransv21);
		$valuation_result = $row['no_of_shares'] * $row11['last_pricee'];
		
		
		
		$qrytransv211 = "SELECT no_of_shares_as_per_rta FROM stage_master_status where cust_id='".$row['tkt_id']."'  ";
		$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
		$row111 = mysql_fetch_assoc($rstransv211);
		$valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];

		echo '<td><input class="wd100" type="text" value ="'.$row['name_of_script'].'"></td>';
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
	
	<td><?= $amc_id?></td> 
<td><?= $amc_value+$total_regexp?> </td>




    <td><?=round($invoice_blance,2);?></td>
    <td><?=round($bank_trans_blance,2);?></td>
	
    <!-- <td><?=$contact_person;?></td>-->
    <td><?=$department;?></td>
    <!-- <td><a href="edit_ticket.php?id=<?=$tkt_id1;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>-->
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';?></td>
    <td><?=$date;?></td> 
    <td><?=$log_datetime;?></td> 
    <td><?= creator_name($row['add_by']);?></td>
    <td><?= display_usernamebyuserid($row['assign_to']);?>(<?= $row['assign_to'];?>)</td>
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
			$expense_stamp_paper = 0;
			$expense_legal = 0;
			$expense_courier_charges = 0;
			$expense_others = 0;
			$expense_commision = 0;

			$qrytrans2 = "
				SELECT
					COALESCE(SUM(total), 0) AS total_expense,
				
					COALESCE(SUM(CASE
						WHEN emp_name = 'stamp paper' THEN total
						ELSE 0
					END), 0) AS expense_stamp_paper
					
				FROM emp_expenses
				WHERE company = '" . $_SESSION['company'] . "'
				  AND expenses_type != 'Fixed Assets'
				  AND b_id = 0
				  AND ticket_id = '$tkt_id'
			";

			$rstrans2 = mysql_query($qrytrans2, $db) or die(mysql_error($db));
			$rowtrans2 = mysql_fetch_assoc($rstrans2);

			$totalExpense = $rowtrans2['total_expense'];
			$expense_stamp_paper = $rowtrans2['expense_stamp_paper'];
			// $expense_notary = $rowtrans2['expense_notary'];
			// $expense_legal_heir = $rowtrans2['expense_legal_heir'];
			// $expense_gazette = $rowtrans2['expense_gazette'];
			// $expense_sucession = $rowtrans2['expense_sucession'];
			
			
			
			
			$query3 ="select COALESCE(SUM(amt), 0) AS tot_amt,
						COALESCE(SUM(CASE
						WHEN acc_n = 'Legal and professional fees' THEN amt
						ELSE 0
						END), 0) AS expense_legal,
						COALESCE(SUM(CASE
						WHEN acc_n = 'Postage and Delivery' THEN amt
						ELSE 0
						END), 0) AS expense_courier_charges,
				
					COALESCE(SUM(CASE
						WHEN acc_n = 'Commissions and fees' THEN amt
						ELSE 0
					END), 0) AS expense_commision
					
						from purchase_pre WHERE company_id = '".$_SESSION['company_id']."'  and ticket_id = '$tkt_id' ";
			$result3 = mysql_query($query3, $db) or die (mysql_error($db));
			while ($row3 = mysql_fetch_array($result3)){
				$totalExpense += $row3['tot_amt']; 
				$expense_legal = $row3['expense_legal'];
				$expense_courier_charges = $row3['expense_courier_charges'];
				$expense_commision = $row3['expense_commision'];
			}
			 
			// echo round($totalExpense,2); 
			echo '<a href="javascript:void(0);"
				  class="showExpenseSummary"
				  data-ticket="' . htmlspecialchars($tkt_id, ENT_QUOTES) . '">'
				. round($totalExpense, 2) .
			 '</a>';
		?>
	</td>

			
	<td><?= round($expense_stamp_paper,2) ?></td>
	<td><?= round($expense_legal,2) ?></td> 
	<td><?= round($expense_courier_charges,2) ?></td>
	<td><?= round($expense_commision,2) ?></td>
	<td><?= round($totalExpense - ($expense_stamp_paper + $expense_legal + $expense_courier_charges + $expense_commision),2) ?></td>
	
	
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
	<td><?php  $balance = round($milestone_amt_due - $milestone_received, 2); echo ($balance > 0) ? $balance : 0;   ?></td> 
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
		<?= round($amc_value-$bank_trans_blance-$row_refund['refund_amt'] ,2) ?>
    </td>
	<td>
		<?php 
			$qry_final_due = "SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 7 AND ticket_id = '$ticket_id' AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')";
			$rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));
			$row_final_due = mysqli_fetch_assoc($rs_final_due);
			if($row_final_due){
				echo round($amc_value-$bank_trans_blance-$settlement_amount_tkt,2); 
				//echo "5664"; 
			}
		?>
	</td>
	
	<td><?= round($bank_trans_blance + $set_amt_script - $to_set_amt_script ,2) ?></td>

    <!--<td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>-->
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
        <li><a  href='#' id='<?=$tkt_id1;?>' title='Click To Delete' class='delbutton' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
      </ul>
    </td>
  </tr>

<?php
}

?>

                       
                           <tbody>
                        </table>
                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
	  <div class="modal fade" id="expenseSummaryModal" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">

				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">
						<span>&times;</span>
					</button>
					<h4 class="modal-title">Expense Summary</h4>
				</div>

				<div class="modal-body" id="expenseSummaryContent">
					Loading...
				</div>

			</div>
		</div>
	</div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>


<script type="text/javascript">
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

  
</script>

<script>
$(document).on('click', '.showExpenseSummary', function () {
    var ticketId = $(this).attr('data-ticket');

    $('#expenseSummaryModal').modal('show');
    $('#expenseSummaryContent').html('Loading...');

    $.ajax({
        url: 'expense_summary_ajax.php',
        type: 'POST',
        data: { ticket_id: ticketId },
        success: function (response) {
            $('#expenseSummaryContent').html(response);
        },
        error: function () {
            $('#expenseSummaryContent').html('Unable to load expense summary.');
        }
    });
});
</script>