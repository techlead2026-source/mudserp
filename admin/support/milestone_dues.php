
<?php
include_once('chklogin.php');

  if ($val==1)
    {
		
				
/*function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id) {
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
*/

/* ================= MILESTONE PRELOAD ================= */

$milestoneData = array();

$qry_milestone = "
    SELECT agreement_id,
           milestone_date,
           milestone_stage,
           milestone_amount
    FROM stage_milestone
";

$rs_milestone = mysqli_query($conn,$qry_milestone);

while($r = mysqli_fetch_assoc($rs_milestone)){

    $milestoneData[$r['agreement_id']][] = array(

        'milestone_date'   => $r['milestone_date'],
        'milestone_stage'  => $r['milestone_stage'],
        'milestone_amount' => $r['milestone_amount']
    );
}



/* ================= CONTRACT PRELOAD ================= */

$contractData = array();

$qry_contract = "
    SELECT distributor,
           sub_contract,
           receivable_amt,
           sno
    FROM contract
    WHERE company='".$_SESSION['company']."'
    ORDER BY sno DESC
";

$rs_contract = mysqli_query($conn,$qry_contract);

while($row_contract = mysqli_fetch_assoc($rs_contract)){

    $contractData[] = array(

        'distributor'    => $row_contract['distributor'],
        'sub_contract'   => $row_contract['sub_contract'],
        'receivable_amt' => $row_contract['receivable_amt'],
        'sno'            => $row_contract['sno']
    );
}



/* ================= FUNCTION ================= */

/* ================= FUNCTION ================= */

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket, $script_id)
{
    global $contractData, $milestoneData;

    $amc_value = '';
    $amc_id = '';
    $milestones = array();

    $tkt_text_val = strtoupper(
        preg_replace('/[0-9\s]+/', '', trim($tkt_id))
    );

    /* ================= AMC VALUE ================= */

    if ($tkt_text_val != '' && preg_match('/^[A-Z]+$/', $tkt_text_val)) {

        $pattern = '/^[0-9\s]*'
                 . $tkt_text_val
                 . '[0-9\s]*$/iD';

        foreach ($contractData as $row) {

            if (
                $row['distributor'] == $customer_name
                && preg_match($pattern, trim($row['sub_contract']))
            ) {

                $amc_value = $row['receivable_amt'];
                $amc_id = $row['sno'];

                // Preload is ordered by sno DESC: first match is latest.
                break;
            }
        }
    }

    /* ================= MILESTONES ================= */

    if ($script_id) {

        $milestones = isset($milestoneData[$script_id])
            ? $milestoneData[$script_id]
            : array();
    }

    /* ================= RETURN ================= */

    return array(
        'amc_value'  => $amc_value,
        'milestones' => $milestones
    );
}

function fetchAMCValue1($customer_name, $tkt_id, $sub_ticket, $script_id) {

    global $contractData, $milestoneData;

    $amc_value = '';
    $amc_id = '';
    $milestones = array();

    $tkt_text_val = trim(
        preg_replace("/[0-9]/", "", $tkt_id)
    );

    /* ================= AMC VALUE ================= */

    if ($tkt_text_val) {

        foreach($contractData as $row){

            if(
                $row['distributor'] == $customer_name
                &&
                preg_match(
                    "/".$tkt_text_val."/i",
                    $row['sub_contract']
                )
            ){

                $amc_value = $row['receivable_amt'];
                $amc_id = $row['sno'];

                break;
            }
        }
    }


    /* ================= MILESTONES ================= */

    if ($script_id) {

        $milestones = isset($milestoneData[$script_id])
            ? $milestoneData[$script_id]
            : array();
    }


    /* ================= RETURN ================= */

    return array(

        'amc_value' => $amc_value,
        'milestones' => $milestones

    );
}



$creatorArr = array();

$qryUser = "
    SELECT sno, userid
    FROM user
    WHERE company_id = '".$_SESSION['company_id']."'
";

$rsUser = mysqli_query($conn, $qryUser);

while($rowUser = mysqli_fetch_assoc($rsUser)){

    $creatorArr[$rowUser['sno']] = display_usernamebyuserid($rowUser['userid']);
}



$settlementAmountData = array();

$qry_settlement_amt = "
    SELECT sub_ticket,
           milestone_stage,
           SUM(settlement_amount) as settlement_amount
    FROM milestone_adjustment
    WHERE admin_approval='1'
    AND company_id='".$_SESSION['company_id']."'
    GROUP BY sub_ticket,milestone_stage
";

$rs_settlement_amt = mysqli_query($conn,$qry_settlement_amt);

while($row_settlement_amt = mysqli_fetch_assoc($rs_settlement_amt)){

    $settlementAmountData[$row_settlement_amt['sub_ticket']][$row_settlement_amt['milestone_stage']] = $row_settlement_amt['settlement_amount'];
}

function getSettlement($tkt_id, $stage) {

    global $settlementAmountData;
    global $conn;

    $tkt_id = trim($tkt_id);
    $stage = trim($stage);

    return isset($settlementAmountData[$tkt_id][$stage])
        ? (float)$settlementAmountData[$tkt_id][$stage]
        : 0;
}


$receivedAmountData = array();

/* MAIN TABLE */

$qry_received1 = "
    SELECT ticket_id,
           milestone_stage,
           credit,
           invoice_id
    FROM bank_trans_with_ticket
    WHERE company = '".$_SESSION['company']."'
";

$rs_received1 = mysqli_query($conn,$qry_received1);

while($row_received1 = mysqli_fetch_assoc($rs_received1)){

    $ticket_id = trim($row_received1['ticket_id']);
    $stage     = trim($row_received1['milestone_stage']);

    if(strpos($row_received1['invoice_id'],'MMPL') !== false){

        $amount = $row_received1['credit'] / 1.18;

    }else{

        $amount = $row_received1['credit'];
    }

    if(!isset($receivedAmountData[$ticket_id][$stage])){

        $receivedAmountData[$ticket_id][$stage] = 0;
    }

    $receivedAmountData[$ticket_id][$stage] += $amount;
}


/* SPLIT TABLE */

$qry_received2 = "
    SELECT ticket_id,
           milestone_stage,
           credit,
           invoice_id
    FROM bank_trans_with_ticket_split
    WHERE company = '".$_SESSION['company']."'
";

$rs_received2 = mysqli_query($conn,$qry_received2);

while($row_received2 = mysqli_fetch_assoc($rs_received2)){

    $ticket_id = trim($row_received2['ticket_id']);
    $stage     = trim($row_received2['milestone_stage']);

    if(strpos($row_received2['invoice_id'],'MMPL') !== false){

        $amount = $row_received2['credit'] / 1.18;

    }else{

        $amount = $row_received2['credit'];
    }

    if(!isset($receivedAmountData[$ticket_id][$stage])){

        $receivedAmountData[$ticket_id][$stage] = 0;
    }

    $receivedAmountData[$ticket_id][$stage] += $amount;
}

function getReceivedAmount($tkt_id, $stage) {

    global $receivedAmountData;

    $tkt_id = trim($tkt_id);
    $stage  = trim($stage);

    return isset($receivedAmountData[$tkt_id][$stage])
        ? $receivedAmountData[$tkt_id][$stage]
        : 0;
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
      $assgn="select name, userid from user where company='".$_SESSION['company']."' order by name";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $assign_to_cust.='<option value="'.$assgn2['userid'].'">'.$assgn2['name'].'</option>';
      }

      $status_ticket="";
      $assgn="select status from support_tktdetails where company_id='".$_SESSION['company_id']."' group by status";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $status_ticket.='<option value="'.$assgn2['status'].'">'.$assgn2['status'].'</option>';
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
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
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
    
if(isset($_GET['search'])){
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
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
   
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'  ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}

// print_r($aaa);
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
       

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="milestone_dues.php?p=1" name="seach-box" id="search-box"> 
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php echo $cus ?>
                  </select>
                </div> 
              </div>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="select2 form-control js-example-diacritics">
                    <option value="">Select Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?> 
                  </select>
                </div> 
              </div>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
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
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                </div>
              </div>
              
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date('d-m-Y'); ?>" placeholder="Select End Date">
                </div>
              </div>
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
                      <h4 class="box-title">Milestone Dues</h4>
                    </div>
                    
                   
                    
                  </div>
 
<!--end code for delete records ajax-->

                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                     <table id="ticketTable" class="table table-hover table-bordered">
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
										  <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>	
                                          <th>Department</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Stage 7</th>
                                          <th>Date Opened</th>
                                          <th>Creator</th>
                                          <th>Assignee</th>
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
                                          <th>Total Balance Receivable</th>
                                          <th>Final Payment Dues</th>
                                          <th>Payment Received Till Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php    

		//get customers 
			$customerData = array();

			$qry = "SELECT email,name,userid
					FROM customer
					WHERE company_id='".$_SESSION['company_id']."'";

			$rs = mysqli_query($conn,$qry);

			while($r = mysqli_fetch_assoc($rs)){

				$customerData[$r['email']] = $r;
			}
			
			//end customers 


				/* 
|--------------------------------------------------------------------------
| PRELOAD : STAGE MILESTONE DATA
|--------------------------------------------------------------------------
|
| Ye code stage_milestone table se saare milestone records preload karta hai.
|
| agreement_id ke basis par:
| - milestone date
| - milestone stage
| - milestone amount
|
| devanshu agrawal in likhha ye codee array me store kiya ja raha hai taaki loop ke andar
| baar-baar database query na chale aur page fast load ho.
|
|--------------------------------------------------------------------------
*/

				$milestoneData = array();

				$qry = "SELECT agreement_id,
							   milestone_date,
							   milestone_stage,
							   milestone_amount
						FROM stage_milestone";

				$rs = mysqli_query($conn,$qry);

				while($r = mysqli_fetch_assoc($rs)){

					$milestoneData[$r['agreement_id']][] = array(

						'milestone_date1'   => $r['milestone_date'],
						'milestone_stage1'  => $r['milestone_stage'],
						'milestone_amount1' => $r['milestone_amount']
					);
				}
				
				//miletone data code array end 



						/* 
				|--------------------------------------------------------------------------
				| PRELOAD : BANK RECEIVED BALANCE DATA
				|--------------------------------------------------------------------------
				|
				| Ye code bank_trans_with_ticket aur
				| bank_trans_with_ticket_split tables se
				| ticket-wise total received amount preload karta hai.
				|
				| ticket_id ke basis par:
				| - total credit amount calculate kiya ja raha hai
				|
				| Is data ko array me store kiya ja raha hai taaki
				| table loop ke andar baar-baar SUM query na chale
				| aur report fast load ho.
				|
				|--------------------------------------------------------------------------
				*/

					$bankBalanceData = array();

					/* MAIN TABLE */

					$qry_bank1 = "
						SELECT ticket_id, credit
						FROM bank_trans_with_ticket
						WHERE company = '".$_SESSION['company']."'
					";

					$rs_bank1 = mysqli_query($conn, $qry_bank1);

					while($row_bank1 = mysqli_fetch_assoc($rs_bank1)){

						$ticket_id = $row_bank1['ticket_id'];

						if(!isset($bankBalanceData[$ticket_id])){

							$bankBalanceData[$ticket_id] = 0;
						}

						$bankBalanceData[$ticket_id] += $row_bank1['credit'];
					}


					/* SPLIT TABLE */

					$qry_bank2 = "
						SELECT ticket_id, credit
						FROM bank_trans_with_ticket_split
						WHERE company = '".$_SESSION['company']."'
					";

					$rs_bank2 = mysqli_query($conn, $qry_bank2);

					while($row_bank2 = mysqli_fetch_assoc($rs_bank2)){

						$ticket_id = $row_bank2['ticket_id'];

						if(!isset($bankBalanceData[$ticket_id])){

							$bankBalanceData[$ticket_id] = 0;
						}

						$bankBalanceData[$ticket_id] += $row_bank2['credit'];
					}
					
					//end bank details 


/* 
|--------------------------------------------------------------------------
| PRELOAD : STAGE STATUS LOG DATA
|--------------------------------------------------------------------------
|
| Ye code stage_status_log table se ticket-wise
| stage related latest aur required status data preload karta hai.
|
| 1. $stageLogData
|    - Har ticket ki first found stage log entry store karta hai
|    - Due / milestone calculations me use hota hai
|
| 2. $latestStageLog
|    - Har ticket ka latest stage status store karta hai
|    - Stage 7 current status show karne ke liye use hota hai
|    - Agar stage7 filter laga ho to filtered data store hota hai
|
| Is preload ka purpose:
| - Loop ke andar repeated query avoid karna
| - Stage status report fast banana
|
|--------------------------------------------------------------------------
*/

				/* =========================
					   FIRST STAGE LOG DATA
					========================= */
					$stageLogData = array();

					$qry_stage_log = "
						SELECT ticket_id,
							   stage_number,
							   cruent_status,
							   cruent_updated
						FROM stage_status_log where status_type = '0'
					";

					$rs_stage_log = mysqli_query($conn, $qry_stage_log);

					while($row_stage_log = mysqli_fetch_assoc($rs_stage_log)){

						$ticket_id = $row_stage_log['ticket_id'];

						// store first found row only
						// if(!isset($stageLogData[$ticket_id])){

							$stageLogData[$ticket_id][] = $row_stage_log;
						// }
					}


					/* =========================
   LATEST STAGE LOG DATA
========================= */
						$latestStageLog = array();

						$qry_stage = "
							SELECT *
							FROM stage_status_log where status_type = '0'
							ORDER BY id DESC
						";

						$rs_stage = mysqli_query($conn, $qry_stage);

						while($row_stage = mysqli_fetch_assoc($rs_stage)){

							$ticket_id = $row_stage['ticket_id'];

							// if stage7 filter applied
							if(!empty($_GET['stage7'])){

								if(
									$row_stage['stage_number'] == '7'
									&&
									$row_stage['cruent_status'] == $_GET['stage7']
								){

									if(!isset($latestStageLog[$ticket_id])){

										$latestStageLog[$ticket_id] = $row_stage;
									}
								}

							}else{

								// normal latest row
								if(!isset($latestStageLog[$ticket_id])){

									$latestStageLog[$ticket_id] = $row_stage;
								}
							}
						}
						
						//end 



				/* 
				|--------------------------------------------------------------------------
				| PRELOAD : FINAL DUE ELIGIBLE TICKETS
				|--------------------------------------------------------------------------
				|
				| Ye code stage_status_log table se un tickets ko preload karta hai
				| jinka Stage 7 status:
				|
				| - LOC RECEIVED
				| - CREDITED
				|
				| hai.
				|
				| In tickets ko final payment due calculation/show karne ke liye
				| use kiya ja raha hai.
				|
				| ticket_id ko array me store kiya ja raha hai taaki
				| loop ke andar baar-baar query na chale.
				|
				|--------------------------------------------------------------------------
				*/

				$finalDueData = array();

				$qry_final_due = "
					SELECT ticket_id
					FROM stage_status_log
					WHERE stage_number = '7' AND status_type = '0'
					AND (
						cruent_status = 'LOC RECEIVED'
						OR cruent_status = 'CREDITED'
					)
				";

				$rs_final_due = mysqli_query($conn, $qry_final_due);

				while($row_final_due = mysqli_fetch_assoc($rs_final_due)){

					$finalDueData[$row_final_due['ticket_id']] = 1;
				}
				
				//end 
				
				
				
				

		

			/* 
			|--------------------------------------------------------------------------
			| PRELOAD : SCRIPT LAST PRICE DATA
			|--------------------------------------------------------------------------
			|
			| Ye code script_master_bouns_year table se
			| script-wise latest share price preload karta hai.
			|
			| script_name ke basis par:
			| - last traded/share price
			|
			| array me store kiya ja raha hai taaki
			| valuation calculation ke time loop ke andar
			| baar-baar database query na chale.
			|
			| Is data ka use:
			| - Share Price
			| - Valuation as per Agreement
			| - Valuation as per RTA
			| calculation me hota hai.
			|
			|--------------------------------------------------------------------------
			*/

			$scriptPriceData = array();

			$qry_script = "SELECT script_namee,last_pricee 
						   FROM script_master_bouns_year";

			$rs_script = mysql_query($qry_script,$db);

			while($row_script = mysql_fetch_assoc($rs_script)){

				$scriptPriceData[trim($row_script['script_namee'])] = $row_script['last_pricee'];
			}
			
			//end script data 


				/* 
|--------------------------------------------------------------------------
| PRELOAD : RTA SHARE DATA
|--------------------------------------------------------------------------
|
| Ye code stage_master_status table se
| customer-wise RTA shares data preload karta hai.
|
| cust_id ke basis par:
| - no_of_shares_as_per_rta
|
| array me store kiya ja raha hai taaki
| report loop ke andar baar-baar query na chale.
|
| Is data ka use:
| - No of Shares as per RTA
| - Valuation as per RTA
| calculation/show karne me hota hai.
|
|--------------------------------------------------------------------------
*/


				$rtaShareData = array();

				$qry_rta = "SELECT cust_id,no_of_shares_as_per_rta
							FROM stage_master_status
							WHERE company_id='".$_SESSION['company_id']."'";

				$rs_rta = mysqli_query($conn,$qry_rta);

				while($row_rta = mysqli_fetch_assoc($rs_rta)){

					$rtaShareData[$row_rta['cust_id']] = $row_rta['no_of_shares_as_per_rta'];
				}
				
				//end rta share data 
				
				
				/* 
			|--------------------------------------------------------------------------
			| PRELOAD : MILESTONE SETTLEMENT DATA
			|--------------------------------------------------------------------------
			|
			| Ye code milestone_adjustment table se
			| approved milestone settlement data preload karta hai.
			|
			| sub_ticket ke basis par:
			| - milestone stage
			| - settlement amount
			|
			| array me store kiya ja raha hai taaki
			| report loop ke andar baar-baar query na chale.
			|
			| Sirf admin approved settlements hi fetch kiye ja rahe hain.
			|
			| Is data ka use:
			| - Milestone Settlement column
			| - Settlement display/reporting
			| me hota hai.
			|
			|--------------------------------------------------------------------------
			*/


				$settlementDataAll = array();

				$qry_settlement = "
					SELECT sub_ticket,milestone_stage,settlement_amount
					FROM milestone_adjustment
					WHERE admin_approval='1'
					AND company_id='".$_SESSION['company_id']."'
				";

				$rs_settlement = mysqli_query($conn,$qry_settlement);

				while($row_settlement = mysqli_fetch_assoc($rs_settlement)){

					$sub_ticket = $row_settlement['sub_ticket'];

					$settlementDataAll[$sub_ticket][] =
						$row_settlement['milestone_stage']." | ".
						$row_settlement['settlement_amount'];
				}
				
				//end settlement amount



				// ================= PRELOAD =================

				$regExpData = array();
				$totalRegExpData = array();

				$qry_reg_exp = "
					SELECT agreement_id,document_type,prepared_by,expense_amount
					FROM regulatory_expenses
					WHERE company_id='".$_SESSION['company_id']."'
				";

				$rs_reg_exp = mysqli_query($conn,$qry_reg_exp);

				while($row_reg_exp = mysqli_fetch_assoc($rs_reg_exp)){

					$agreement_id = $row_reg_exp['agreement_id'];

					// list data
					$regExpData[$agreement_id][] = array(
						'document_type1' => $row_reg_exp['document_type'],
						'prepared_by1'   => $row_reg_exp['prepared_by']
					);

					// total expense
					if(!isset($totalRegExpData[$agreement_id])){
						$totalRegExpData[$agreement_id] = 0;
					}

					$totalRegExpData[$agreement_id] += $row_reg_exp['expense_amount'];
				}



$invoiceBalanceData = array();
$totalGSTData = array();

$qry_sales = "
    SELECT ticket_id,
           amt,
           dis_amt,
           cgst_amt,
           sgst_amt,
           igst_amt
    FROM sales_pre
    WHERE company_id='".$_SESSION['company_id']."'
";

$rs_sales = mysqli_query($conn,$qry_sales);

while($row_sales = mysqli_fetch_assoc($rs_sales)){

    $ticket_id = trim($row_sales['ticket_id']);

    if(!isset($invoiceBalanceData[$ticket_id])){

        $invoiceBalanceData[$ticket_id] = 0;
    }

    if(!isset($totalGSTData[$ticket_id])){

        $totalGSTData[$ticket_id] = 0;
    }

    // invoice balance
    $invoiceBalanceData[$ticket_id] +=
        ($row_sales['amt'] - $row_sales['dis_amt']);

    // total gst
    $totalGSTData[$ticket_id] +=
        (
            $row_sales['cgst_amt']
            +
            $row_sales['sgst_amt']
            +
            $row_sales['igst_amt']
        );
}


$caseTypeData = array();

$qry_case_type = "
    SELECT sno,case_type_n
    FROM agreement_variable
";

$rs_case_type = mysqli_query($conn,$qry_case_type);

while($row_case_type = mysqli_fetch_assoc($rs_case_type)){

    $caseTypeData[$row_case_type['sno']] =
        $row_case_type['case_type_n'];
}





$expenseArr = array();

/* emp_expenses total */
$qryExpense = "
    SELECT 
        ticket_id,
        SUM(total) AS total_expense
    FROM emp_expenses
    WHERE company = '".$_SESSION['company']."'
    AND expenses_type != 'Fixed Assets'
    AND b_id = 0
    GROUP BY ticket_id
";

$rsExpense = mysql_query($qryExpense,$db);

while($rowExpense = mysql_fetch_assoc($rsExpense)){

    $ticket_id = $rowExpense['ticket_id'];

    $expenseArr[$ticket_id] = $rowExpense['total_expense'];
}


/* purchase_pre total add */
$qryPurchase = "
    SELECT 
        ticket_id,
        SUM(amt) AS total_purchase
    FROM purchase_pre
    WHERE company_id = '".$_SESSION['company_id']."'
    GROUP BY ticket_id
";

$rsPurchase = mysql_query($qryPurchase,$db);

while($rowPurchase = mysql_fetch_assoc($rsPurchase)){

    $ticket_id = $rowPurchase['ticket_id'];

    if(!isset($expenseArr[$ticket_id])){
        $expenseArr[$ticket_id] = 0;
    }

    $expenseArr[$ticket_id] += $rowPurchase['total_purchase'];
}





/* ===========================
   PRELOAD : REGULATORY DUE
=========================== */

$regDueData = array();

$qry_reg_due = "
    SELECT 
        ticket_id,
        description,
        amt
    FROM sales_pre
    WHERE service = 'Regulatory expenses'
    AND company_id = '".$_SESSION['company_id']."'
";

$rs_reg_due = mysqli_query($conn, $qry_reg_due);

while($row_reg_due = mysqli_fetch_assoc($rs_reg_due)){

    $ticket_id  = trim($row_reg_due['ticket_id']);
    $description = trim($row_reg_due['description']);
    $amt = (float)$row_reg_due['amt'];

    if(!isset($regDueData[$ticket_id])){

        $regDueData[$ticket_id] = array(

            'legal_heir_amt_due'  => 0,
            'stamp_paper_amt_due' => 0,
            'gazette_amt_due'     => 0,
            'sucession_amt_due'   => 0,
            'total_regexp_due'    => 0
        );
    }

    if(
        !empty($description)
        &&
        stripos($description,'Legal Heir') !== false
    ){

        $regDueData[$ticket_id]['legal_heir_amt_due'] += $amt;
    }

    elseif(
        !empty($description)
        &&
        stripos($description,'Stamp Paper') !== false
    ){

        $regDueData[$ticket_id]['stamp_paper_amt_due'] += $amt;
    }

    elseif(
        !empty($description)
        &&
        stripos($description,'Sucession') !== false
    ){

        $regDueData[$ticket_id]['sucession_amt_due'] += $amt;
    }

    elseif(
        !empty($description)
        &&
        stripos($description,'Gazette') !== false
    ){

        $regDueData[$ticket_id]['gazette_amt_due'] += $amt;
    }

    $regDueData[$ticket_id]['total_regexp_due'] += $amt;
}



/* ===========================
   PRELOAD : REGULATORY RECEIVED
=========================== */

$regReceivedData = array();

$qry_reg_received = "
    SELECT 
        ticket_id,
        credit,
        milestone_stage
    FROM bank_trans_with_ticket
    WHERE company = '".$_SESSION['company']."'
    AND milestone_stage IN (
        'Legal Heir',
        'Stamp Paper',
        'Sucession',
        'Gazette'
    )
";

$rs_reg_received = mysqli_query($conn, $qry_reg_received);

while($row_reg_received = mysqli_fetch_assoc($rs_reg_received)){

    $ticket_id = trim($row_reg_received['ticket_id']);
    $credit = (float)$row_reg_received['credit'];
    $stage = trim($row_reg_received['milestone_stage']);

    if(!isset($regReceivedData[$ticket_id])){

        $regReceivedData[$ticket_id] = array(

            'legal_heir_amt_rec'  => 0,
            'stamp_paper_amt_rec' => 0,
            'gazette_amt_rec'     => 0,
            'sucession_amt_rec'   => 0
        );
    }

    if($stage == 'Legal Heir'){

        $regReceivedData[$ticket_id]['legal_heir_amt_rec']
            += $credit;
    }

    elseif($stage == 'Stamp Paper'){

        $regReceivedData[$ticket_id]['stamp_paper_amt_rec']
            += $credit;
    }

    elseif($stage == 'Sucession'){

        $regReceivedData[$ticket_id]['sucession_amt_rec']
            += $credit;
    }

    elseif($stage == 'Gazette'){

        $regReceivedData[$ticket_id]['gazette_amt_rec']
            += $credit;
    }
}




	$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC";
	//echo $qrytrans;
	$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


	//$rstrans = $conn->query($qrytrans);
	$i=1;
	$o=0;
	while ($row = mysqli_fetch_array($rstrans)){
	

		$milestones123 = isset($milestoneData[$row['script_id']])
		? $milestoneData[$row['script_id']]
		: array();
		//endcasetype
	
	
	
		$ticket_id = $row['tkt_id'];
		$tkt_id1 = $row['tkt_id'];

  
		$customer_name = $customerData[$row['cust_id']]['name'];
		$contact_person = $customerData[$row['cust_id']]['userid'];

		$department = $row['department'];
		$subject = $row['subject'];
		$status = $row['status'];
		$next_follow_up_date = $row['next_follow_up_date'];

		$level = $row['level'];
		$date = date('d-m-Y h:i:sa',strtotime($row['date']));
 
		if ($row['sub_ticket']) {
			if ($row['sub_ticket'] == ' A') {
				$tkt_id = $row['tkt_id'].$row['sub_ticket'];
			}else{
				$tkt_id = $row['sub_ticket'];
			}
		}else{
			$tkt_id = $row['tkt_id'];
		}
  
  
				$milestone_amt_due = 0;
				$milestone_not_due = 0;
				$total_milestone = 0;
				$milestone_received = 0;
				$milestone_not_received = 0;
				$total_settlement = 0;
				
				$original_date = $row['date']; // e.g. "2025-08-13"
				$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
				$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
				$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
				$after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
				$after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
				$after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));
				
				
				$dates = [
					'30' => $after_30days,
					'60' => $after_60days,
					'90' => $after_90days,
					'120' => $after_120days,
					'150' => $after_150days,
					'180' => $after_180days
				];
				
				foreach ($milestones123 as $milestone) {

					// echo "<li>" . htmlspecialchars($milestone['milestone_amount1']) . "</li>";

					$stage = $milestone['milestone_stage1'];
					$amount = $milestone['milestone_amount1'];
					if($stage){
						$total_milestone += $amount;

						// Settlement
						$settlement = 0;
						$settlement = getSettlement($tkt_id, $stage);
						$total_settlement += $settlement;
						$amount -= $settlement;
							
						if($amount < 0){
							$amount = 0;
						}
						
						// Received
						$received = getReceivedAmount($tkt_id, $stage);

						if($amount < 0){
							$amount = 0;
						}
						if($stage){
							$milestone_received += $received;
							$amount -= $received;
						}
						
						$row_stage_log 	= 	isset($stageLogData[$ticket_id])
											? $stageLogData[$ticket_id]
											: array();

						// Due / Not Due
						if ($received < $amount) {
							if (isDue($stage, $row_stage_log, $dates)) {
								$milestone_amt_due += $amount;
							} else {
								$milestone_not_due += $amount;
							}
						}
					}
				}
				
				
if($milestone_amt_due > 0 ){
// if( 1 == 1 ){

	
	$case_type = isset($caseTypeData[$row['script_id']])
    ? $caseTypeData[$row['script_id']]
    : '';
	


$settlement_data = isset($settlementDataAll[$tkt_id])
    ? $settlementDataAll[$tkt_id]
    : array();




$reg_exp = isset($regExpData[$row['script_id']])
    ? $regExpData[$row['script_id']]
    : array();

$total_regexp = isset($totalRegExpData[$row['script_id']])
    ? $totalRegExpData[$row['script_id']]
    : 0;



$invoice_blance = isset($invoiceBalanceData[$tkt_id])
    ? $invoiceBalanceData[$tkt_id]
    : 0;

$total_gst = isset($totalGSTData[$tkt_id])
    ? $totalGSTData[$tkt_id]
    : 0;

  
 



$bank_trans_blance = isset($bankBalanceData[$tkt_id])
    ? $bankBalanceData[$tkt_id]
    : 0;



if($bank_trans_blance > $total_gst){
	$bank_trans_blance = $bank_trans_blance - $total_gst;
}
	$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);



$row_stage = isset($latestStageLog[$ticket_id])
    ? $latestStageLog[$ticket_id]
    : array();


			
 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);

		$last_pricee = isset($scriptPriceData[trim($row['name_of_script'])])
    ? $scriptPriceData[trim($row['name_of_script'])]
    : 0;

		$valuation_result = $row['no_of_shares'] * $last_pricee;
		
		
		$no_of_shares_as_per_rta = isset($rtaShareData[$row['tkt_id']])
    ? $rtaShareData[$row['tkt_id']]
    : 0;
	
		$valuation_result_rta = (int)$last_pricee * (int)$no_of_shares_as_per_rta;


  ?>
  <tr>



		<td class="text-center"><?=$tkt_id;?>  				</td>
		<td>	<?=mb_substr($customer_name,0,17);?>		</td>
		<td>	<?= $row['name_of_script']?>				</td> 
		<td>	<?= $row['no_of_shares']?>					</td> 
		<td>	<?= $no_of_shares_as_per_rta ?>	</td> 
		<td>	<?= $last_pricee;?>					</td> 
		<td>	<?=  number_format($valuation_result, 2, '.', '');?></td> 
		<td>	<?= $valuation_result_rta?>					</td> 
		<td>	
				<?php
					$amc_per = $amc_value*100/$valuation_result;
					echo number_format($amc_per, 2, '.', ''); 
				?> 
		</td>
		<td>	<?= $amc_value+$total_regexp?>				</td>
		<td>	<?=$invoice_blance;?>						</td>
		<td>	<?=$bank_trans_blance;?>					</td>
		<td>	<?=$department;?>							</td>
		<td>	<?=$status;?></span>						</td>
		<td>	<?=$level;?></span>							</td>
		<td>	<?= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';?></td>
		<td>	<?=$date;?>									</td> 
		<td>
    <?= isset($creatorArr[$row['add_by']]) 
        ? $creatorArr[$row['add_by']] 
        : ''; ?>
</td>
		<td>	<?= display_usernamebyuserid($row['assign_to']);?>					</td>
		<td>	<?=$case_type;?>							</td>
	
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
				foreach ($milestones123 as $milestone): 
				
				?>
                <li><?= htmlspecialchars($milestone['milestone_amount1']) ?></li>
            <?php endforeach; ?>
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
                <li><?= htmlspecialchars($reg_exps['document_type1']) ?> | <?= htmlspecialchars($reg_exps['prepared_by1']) ?></li>
            <?php endforeach; ?> 
        </ul>
    </td>
	
	<td>
    <?php 
        echo isset($expenseArr[$tkt_id]) 
            ? $expenseArr[$tkt_id] 
            : 0;
    ?>
</td>  
	
	
	<?php 
		// $legal_heir_amt_due = $stamp_paper_amt_due = $gazette_amt_due = $sucession_amt_due = $total_regexp_due = 0;
		// $legal_heir_amt_rec = $stamp_paper_amt_rec = $gazette_amt_rec = $sucession_amt_rec = 0;
		
		// $qry_reg_exp = "select * from sales_pre where ticket_id = '$tkt_id' and service = 'Regulatory expenses' and company_id= '".$_SESSION['company_id']."'";
		// $rs_reg_exp = mysqli_query($conn, $qry_reg_exp) or die(mysqli_error($conn));
		// while($row_reg_exp = mysqli_fetch_assoc($rs_reg_exp)){
			// if (!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false) {
				// $legal_heir_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false){
				// $stamp_paper_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false){
				// $sucession_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false){
				// $gazette_amt_due += $row_reg_exp['amt'];
			// }
		// }
		// $total_regexp_due = $legal_heir_amt_due + $stamp_paper_amt_due + $gazette_amt_due + $sucession_amt_due;
		
		// $tkt_id = mysqli_real_escape_string($db, $tkt_id);
		// $company = mysqli_real_escape_string($db, $_SESSION['company']);
 
		// $query_expense_credit = "
			// SELECT credit, gst_percent, milestone_stage 
			// FROM bank_trans_with_ticket 
			// WHERE ticket_id = '$tkt_id' 
			  // AND company = '$company'
			  // AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
			// ORDER BY sno DESC
		// ";


		// $rs_expense_credit = mysqli_query($conn,$query_expense_credit) or die (mysqli_error($conn));
		// while($row_expense_credit = mysqli_fetch_assoc($rs_expense_credit)){
			// if($row_expense_credit['milestone_stage'] == 'Legal Heir'){
				// $legal_heir_amt_rec += $row_expense_credit['credit'];
			// }elseif($row_expense_credit['milestone_stage'] == 'Stamp Paper'){
				// $stamp_paper_amt_rec += $row_expense_credit['credit'];
			// }elseif($row_expense_credit['milestone_stage'] == 'Sucession'){
				// $sucession_amt_rec += $row_expense_credit['credit'];
			// }elseif($row_expense_credit['milestone_stage'] == 'Gazette'){
				// $gazette_amt_rec += $row_expense_credit['credit'];
			// }
				
		// }
		
		



$legal_heir_amt_due =
    isset($regDueData[$tkt_id]['legal_heir_amt_due'])
    ? $regDueData[$tkt_id]['legal_heir_amt_due']
    : 0;

$stamp_paper_amt_due =
    isset($regDueData[$tkt_id]['stamp_paper_amt_due'])
    ? $regDueData[$tkt_id]['stamp_paper_amt_due']
    : 0;

$gazette_amt_due =
    isset($regDueData[$tkt_id]['gazette_amt_due'])
    ? $regDueData[$tkt_id]['gazette_amt_due']
    : 0;

$sucession_amt_due =
    isset($regDueData[$tkt_id]['sucession_amt_due'])
    ? $regDueData[$tkt_id]['sucession_amt_due']
    : 0;

$total_regexp_due =
    isset($regDueData[$tkt_id]['total_regexp_due'])
    ? $regDueData[$tkt_id]['total_regexp_due']
    : 0;



$legal_heir_amt_rec =
    isset($regReceivedData[$tkt_id]['legal_heir_amt_rec'])
    ? $regReceivedData[$tkt_id]['legal_heir_amt_rec']
    : 0;

$stamp_paper_amt_rec =
    isset($regReceivedData[$tkt_id]['stamp_paper_amt_rec'])
    ? $regReceivedData[$tkt_id]['stamp_paper_amt_rec']
    : 0;

$gazette_amt_rec =
    isset($regReceivedData[$tkt_id]['gazette_amt_rec'])
    ? $regReceivedData[$tkt_id]['gazette_amt_rec']
    : 0;

$sucession_amt_rec =
    isset($regReceivedData[$tkt_id]['sucession_amt_rec'])
    ? $regReceivedData[$tkt_id]['sucession_amt_rec']
    : 0;

?>


		

	<td><?= $legal_heir_amt_due ?></td>
	<td><?= $legal_heir_amt_rec?></td>
	<td><?= $stamp_paper_amt_due ?></td>
	<td><?= $stamp_paper_amt_rec?></td>
	<td><?= $gazette_amt_due ?></td>
	<td><?= $gazette_amt_rec ?></td>
	<td><?= $sucession_amt_due ?></td>
	<td><?= $sucession_amt_rec?></td>
	<td><?= $total_regexp_due?></td>
	
    <td>
		<?= $total_milestone ?>
    </td>
    <td>
		<?= $total_settlement ?>
    </td>
    <td>
		<?= $milestone_amt_due ?>
		
    </td>
    <td>
		<?= $milestone_not_due ?>
    </td>
	<td><?= round($milestone_received,2)?></td>
	<td><?php  $balance = round($milestone_amt_due - $milestone_received, 2); echo ($balance > 0) ? $balance : 0;   ?></td> 
    <td>
		<?= $amc_value-$bank_trans_blance ?>
    </td>
	<td>
<?php

$sum_milestone_received += $milestone_received ? $milestone_received : 0 ;
$sum_total_milestone += $total_milestone ? $total_milestone : 0 ;
$sum_total_settlement += $total_settlement ? $total_settlement : 0 ;
$sum_milestone_amt_due += $milestone_amt_due ? $milestone_amt_due : 0 ;
$sum_milestone_not_due += $milestone_not_due ? $milestone_not_due : 0 ;

if(isset($finalDueData[$ticket_id])){

    echo $amc_value - $bank_trans_blance;
}
?>
</td>
	<td><?= $bank_trans_blance?></td>
	 
	
	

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
}


?>
										<tr>
											<th width="1">Total</th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th>Bill Amt</th>
											<th>Rcvd Amt</th>	
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th></th>
											<th style="min-width: 140px;"></th>
											<th style="min-width: 180px;"></th>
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

											<th><?= round($sum_total_milestone,2) ?></th> 
											<th><?= round($sum_total_settlement,2) ?></th> 
											<th><?= round($sum_milestone_amt_due,2) ?></th> 
											<th><?= round($sum_milestone_not_due,2) ?></th> 
											<th><?= round($sum_milestone_received,2) ?></th>
											<th>Milestone Balance Amount</th>
											<th>Total Balance Receivable</th>
											<th>Final Payment Dues</th>
											<th>Payment Received Till Date</th>
											<th width="1">Action</th>
										</tr>
                           </tbody>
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
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {

    $('#ticketTable').DataTable({
        "pageLength": 30,
        "scrollX": true,
        "ordering": true,
        "searching": true,
        "paging": true,
        "lengthMenu": [[15, 25, 50, -1], [15, 25, 50, -1]]
    });

});
</script>
 
<?php

}
	 ?>

