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
    
   
		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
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



<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
  <link rel="stylesheet" type="text/css" href="../support/css/service_style.css">
    <div class="content-wrapper" style="min-height: 677px;">    
        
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
   
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%'   ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}
$aaa .= " AND add_by = '".$_SESSION['user_sno']."'"; 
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
<!--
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
        </div>--> 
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
                window.location.assign('list_ticket.php?p=1'); 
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
          
            <form method="get" action="revenue_dues.php?p=1" name="seach-box" id="search-box">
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
                      <h4 class="box-title">Milestone Dues</h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            



<!--end code for delete records ajax-->

                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID   </th>
                                          <th>Customer Name</th>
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
                                          <th>Milestone Date</th>
                                          <th>Milestone Stage</th>
                                          <th>Milestone Amt.</th> 
                                          <th>Total Milestone Amt.</th> 
                                          <th>Milestone Due</th> 
                                          <th>Milestone not due</th> 
                                          <th>Milestone Received</th>
                                          <th>Total Balance Receivable</th>
                                          <th>Final Payment Dues</th>
                                          <th>Payment Received Till Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php    
 $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC ";
//echo $qrytrans;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_array($rstrans))
{
	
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
	
	//endcasetype
	
	$ticket_id = $row['tkt_id'];
  echo "<tr";
      if ($o==0)
    {
        
    
        $o=1;
    }
    else
    {
    //echo' style="background-color:#cfeafc; "';
        $o=0;
    }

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
	
	$queryck1="select credit from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	while($rowpro1 = mysql_fetch_assoc($rstrans1)){
		$bank_trans_blance += $rowpro1['credit'];
	} 
	
	$queryck1="select credit from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	while($rowpro1 = mysql_fetch_assoc($rstrans1)){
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
    // $milestones = $datass['milestones'];



  ?>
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
				foreach ($milestones123 as $milestone): 
					$total_milestone += $milestone['milestone_amount1'];
				if($milestone['milestone_stage1'] == 'ISR Forms'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' OR cruent_status = 'CP (15 Days)' OR cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
				
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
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
					
					
					
				}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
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
					
					
				}else if($milestone['milestone_stage1'] == 'SRN Filing'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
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
					 
					if(date('Y-m-d') > $after_30days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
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
					
				}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
					if(date('Y-m-d') > $after_60days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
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
					
					
				}else if($milestone['milestone_stage1'] == 'Within 90 Days'){ 
					 if(date('Y-m-d') > $after_90days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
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
					
					
				}else if($milestone['milestone_stage1'] == 'Within 120 Days'){ 
					 if(date('Y-m-d') > $after_120days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 120 Days' order by sno DESC";  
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
					
					
				}else if($milestone['milestone_stage1'] == 'Within 150 Days'){ 
					 if(date('Y-m-d') > $after_150days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 150 Days' order by sno DESC";  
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
					
					
				}else if($milestone['milestone_stage1'] == 'Within 180 Days'){ 
					 if(date('Y-m-d') > $after_180days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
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
					$query_ml_rc="select * from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 180 Days' order by sno DESC";  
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
					
					
				} 
				?>
            <?php endforeach; ?> 
     <?php  if($milestone_amt_due > 0){ ?>
  <tr>



    <td class="text-center"><?=$tkt_id;?>  </td>
    <td><?=mb_substr($customer_name,0,17);?></td>
<td><?= $amc_value?></td>




    <td><?=$invoice_blance;?></td>
    <td><?=$bank_trans_blance;?></td>
	
    <!-- <td><?=$contact_person;?></td>-->
    <td><?=$department;?></td>
    <!-- <td><a href="edit_ticket.php?id=<?=$tkt_id1;?>"><b><?=mb_substr($subject,0,25);?></b></a></td>-->
    <td><span class='active'><?=$status;?></span></td>
    <td><span class='active'><?=$level;?></span></td>
    <td><?= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';?></td>
    <td><?=$date;?></td> 
    <td><?= creator_name($row['add_by']);?></td>
    <td><?= display_usernamebyuserid($row['assign_to']);?></td>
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
				
				foreach ($milestones123 as $milestone): 
				?>
                <li><?= htmlspecialchars($milestone['milestone_amount1']) ?></li>
            <?php endforeach; ?>
        </ul>
    </td>
    <td>  
		<?= $total_milestone ?>
    </td>
    <td>
		<?= $milestone_amt_due ?>
    </td>
    <td>
		<?= $milestone_not_due ?>
    </td>
	<td><?= $milestone_received?></td>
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
$(function() {
	$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>