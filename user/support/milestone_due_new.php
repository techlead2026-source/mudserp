
<?php
include_once('chklogin.php');

  if ($val==1)
    {
		
				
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
	$query = "SELECT userid FROM user WHERE sno = '$sno' AND company_id = '" . $_SESSION['company_id'] . "' ORDER BY sno DESC LIMIT 1";
	$result = mysqli_query($conn,$query);
	$row = mysqli_fetch_assoc($result);
	if($row){
		return $row['userid'];
	}else{
		return '';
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
		
		$qrycat = "SELECT DISTINCT cruent_status FROM stage_status_log WHERE stage_number = '7' AND cruent_status IS NOT NULL AND cruent_status != ''";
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
                    WHERE stage_number = '7' 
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
   
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}
$aaa .= " AND assign_to = '".$_SESSION['user_id']."'";
// $aaa .= " AND assign_to like '%MUDSEX025%'";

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
        $qrytrans="select sno from support_tktdetails $aaa";
        $qrytrans="";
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
                                    <table class="table table-hover">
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
  $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit 300";
//echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
	
	
	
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
				foreach ($milestones123 as $milestone): 
					$total_milestone += $milestone['milestone_amount1'];
				if($milestone['milestone_stage1'] == 'ISR Forms'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' OR cruent_status = 'CP (15 Days)' OR cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					
					$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'ISR Forms'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
				
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						if($row_ml_rc){
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
							$isr_received += $taxable;					
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
						if($row_ml_rc){ 
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
							$isr_received += $taxable;					
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone split received or not end==============//
					
					if($isr_received < $milestone['milestone_amount1']){
						if(!empty($row_stage_log) ){
							$milestone_amt_due += $milestone['milestone_amount1'];
						}else{
							$milestone_not_due += $milestone['milestone_amount1'];
						}
					}   
					
				}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
					
					$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'RTA Confirmation'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone split received or not end==============//
					
				}else if($milestone['milestone_stage1'] == 'SRN Filing'){
					
					$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'SRN Filing'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					} 
					//=======milestone split received or not end==============// 
					
				}else if($milestone['milestone_stage1'] == 'SRN Approved'){
					
					$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'SRN Approved'"; 
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 6 AND ticket_id = '$ticket_id' AND (cruent_status = 'APPROVED')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Approved' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					
					//=======milestone received or not ==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Approved' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone received or not ==============//
					 
				}else if($milestone['milestone_stage1'] == 'Within 30 Days'){
					
					$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 30 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					 
					if(date('Y-m-d') > $after_30days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone split received or not end==============//
					
				}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
						$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 60 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					if(date('Y-m-d') > $after_60days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					  while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	  
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					  while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	  
					}
					}
					//=======milestone split received or not end==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 90 Days'){
					
						$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 90 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					 if(date('Y-m-d') > $after_90days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;
							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone split received or not end==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 120 Days'){ 
				
						$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 120 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					 if(date('Y-m-d') > $after_120days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;
							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone split received or not end==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 150 Days'){ 
				
					
						$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 150 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;
					
					 if(date('Y-m-d') > $after_150days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;
							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone split received or not end==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 180 Days'){


						$query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE admin_approval = '1' and sub_ticket = '$tkt_id' AND milestone_stage = 'Within 180 Days'";
					$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
					$row1 = mysqli_fetch_assoc($result1);
					$settlement_amount = $row1['settlement_amount'];
					$total_settlement += $row1['settlement_amount'];
					
					$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amount;

					
					 if(date('Y-m-d') > $after_180days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					}
					//=======milestone received or not end==============//
					
					//=======milestone split received or not start==============//
					$query_ml_rc="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   while($row_ml_rc = mysql_fetch_assoc($rs_ml_rc)){
					   if($row_ml_rc){
						   
							$taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;
							$milestone_received += $taxable;		 	
						}else{
							$milestone_not_received += $milestone['milestone_amount1'];	
						}
					}
					//=======milestone split received or not end==============//
					
					
				}
				endforeach; 
if($milestone_amt_due > 0 ){
//case type 
	$qry_casetype= "select case_type_n from agreement_variable where sno='".$row['script_id']."'";
	$rowre_casetype= mysqli_query($conn, $qry_casetype);
	$row_casetype= mysqli_fetch_assoc($rowre_casetype);
	$case_type= $row_casetype['case_type_n'];
	

$settlement_data = [];
$query2 = "SELECT * FROM milestone_adjustment WHERE admin_approval = '1' and sub_ticket = '$tkt_id' and company_id = '".$_SESSION['company_id']."'";
$result2 = mysqli_query($conn, $query2) or die (mysqli_error($conn));
while($row2 = mysqli_fetch_assoc($result2)){
	$settlement_data[] = $row2['milestone_stage']." | ".$row2['settlement_amount'] ;
};


$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id = '" . $row['script_id'] . "' and company_id = '".$_SESSION['company_id']."'";
$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

// Reset the milestones array for each agreement_id
$reg_exp = [];
$total_regexp = 0;
while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
	$total_regexp += $reg_expenses['expense_amount'];
    $reg_exp[] = [
        'document_type1' => $reg_expenses['document_type'],
        'prepared_by1' => $reg_expenses['prepared_by']
    ];
}


$invoice_blance = 0;
 $total_gst = 0;
  $queryck11="select * from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   while($rowpro11 = mysql_fetch_assoc($rstrans11))
{
       // $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
       $invoice_blance += ($rowpro11['amt'])-$rowpro11['dis_amt'];
	   $total_gst += ($rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt']);
} 


  
 


$bank_trans_blance = 0;
  $queryck1="select credit,gst_percent from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
    $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
   while($rowpro1 = mysql_fetch_assoc($rstrans1))
{
       $bank_trans_blance += $rowpro1['credit'];
} 

  $queryck1="select credit,gst_percent from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
    $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
   while($rowpro1 = mysql_fetch_assoc($rstrans1))
{
       $bank_trans_blance += $rowpro1['credit'];
} 




if($bank_trans_blance > $total_gst){
	$bank_trans_blance = $bank_trans_blance - $total_gst;
}
	$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);


if($_GET['stage7']){
	$qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' and cruent_status='".$_GET['stage7']."' and stage_number='7' order by id desc limit 1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}
else{
 $qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
}


			
 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);

		$qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year where script_namee='".$row['name_of_script']."'  ";
		$rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
		$row11 = mysql_fetch_assoc($rstransv21);
		$valuation_result = $row['no_of_shares'] * $row11['last_pricee'];
		
		 
		
		$qrytransv211 = "SELECT no_of_shares_as_per_rta FROM stage_master_status where cust_id='".$row['tkt_id']."'  ";
		$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
		$row111 = mysql_fetch_assoc($rstransv211);
		$valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];


  ?>
  <tr>



		<td class="text-center"><?=$tkt_id;?>  				</td>
		<td>	<?=mb_substr($customer_name,0,17);?>		</td>
		<td>	<?= $row['name_of_script']?>				</td> 
		<td>	<?= $row['no_of_shares']?>					</td> 
		<td>	<?= $row111['no_of_shares_as_per_rta']?>	</td> 
		<td>	<?= $row11['last_pricee']?>					</td> 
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
		<td>	<?= creator_name($row['add_by']);?>			</td>
		<td>	<?= $row['assign_to'];?>					</td>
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
			
			echo $totalExpense; 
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
		
		$tkt_id = mysqli_real_escape_string($db, $tkt_id);
		$company = mysqli_real_escape_string($db, $_SESSION['company']);
 
		$query_expense_credit = "
			SELECT credit, gst_percent, milestone_stage 
			FROM bank_trans_with_ticket 
			WHERE ticket_id = '$tkt_id' 
			  AND company = '$company'
			  AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
			ORDER BY sno DESC
		";


		$rs_expense_credit = mysqli_query($conn,$query_expense_credit) or die (mysqli_error($conn));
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
			$qry_final_due = "SELECT * FROM stage_status_log WHERE stage_number = 7 AND ticket_id = '$ticket_id' AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')";
			$rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));
			$row_final_due = mysqli_fetch_assoc($rs_final_due);
			if($row_final_due){
				echo $amc_value-$bank_trans_blance; 
			}
		?>
	</td>
	<td><?= $bank_trans_blance?></td>

    <!--<td> <input type="date" name="next_follow_up_date" id="next_follow_up_date" value="<?=$next_follow_up_date;?>" onchange="next_follow_up_date(this.value,<?=$row['tkt_id'];?>)">  </td>-->
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
      </ul>
    </td>
  </tr>

<?php
}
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
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>

