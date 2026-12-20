<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Whatsapp Campaigns Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

       
        if(!empty($_GET['del'])){
            $sql = "DELETE FROM `tbl_wttsup_campaigns` WHERE id=".$_GET['del'];
            $rstransv = mysqli_query($conn, $sql) or die (mysqli_error($conn));
			    visited($_SERVER['REMOTE_ADDR'], 'Deleted:Push Alerts Management/Deleted Whatsapp Campaign ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

            print'<script>alert ("Campaign Delete successfully"); window.location.href="manage_campaign.php";</script>';
        }
        $menu_active="template";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 
         
    ?>

<?php


$whereClause = "";
$conditions = ["company_id='" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "'"];

if (isset($_GET['search'])) {

    if (!empty($_GET['campaign_type'])) {
        $conditions[] = "campaign_type = '" . mysqli_real_escape_string($conn, $_GET['campaign_type']) . "'";
    }

    if (!empty($_GET['temp_id'])) {
        $conditions[] = "temp_id = '" . mysqli_real_escape_string($conn, $_GET['temp_id']) . "'";
    }

    if (!empty($_GET['status'])) {
        $status = mysqli_real_escape_string($conn, $_GET['status']);
    $conditions[] = "(lead_status = '$status' OR FIND_IN_SET('$status', lead_status_for_repeat))";
    } 
	
	if (!empty($_GET['product'])) {
    $product = mysqli_real_escape_string($conn, $_GET['product']);
    $conditions[] = "FIND_IN_SET('$product', product)";
}

    if (!empty($_GET['keyword'])) {
        $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
        $conditions[] = "(campaign_type LIKE '%$keyword%' OR lead_status LIKE '%$keyword%')";
    }
}

$whereClause = "WHERE " . implode(" AND ", $conditions);


//ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
?>
<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

 <style>
	  @media screen and (max-width:700px){
		 .res_dev{
		  margin-top:10px;
	  } 
	  .add_btn .form-group a{
		  
		margin-top:150px;
		
		 
	  }
	  .content-header{
		  margin-top:50px;
	  }
	  }
	  
	  
	 
	  </style>

<div style="min-height: 903px;" class="content-wrapper">
<section class="content-header">
<div class="row" style="margin-bottom: 12px;">
<?php 
    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "15";
    }
     $qrytrans="select * from tbl_wttsup_campaigns $whereClause";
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
	
	        <section class="content-header" style="margin-top:30px">
		<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
            <h1></h1>
			
		</div>	 
			<div class="col-md-6 col-sm-6 col-xs-12 all-btn">
            <ul class="nav navbar-nav navbar-right">
          
                     <li class="cus-btn"> <a href="#" onclick="openInNewTab('add_new_campaign.php')" style=""><i class="fa fa-plus"></i></a> </li>  
                

             
            </ul>
			</div>
			</div>
        </section>

    <!--- Pagination #END --->
	   <div class="container-fluid" style="margin-top:20px;">
   <div class="row">

    <div class="col-md-12">
    <section class="search" id="hideshow">
    
        <form method="get" action="manage_campaign.php?p=1" name="seach-box" id="search-box">
		
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
                <input type="hidden" name="p" value="1">
            <input type="text" name="keyword" class="form-control" placeholder="Keywords">
            </div>
        </div>
		
		        <div class="col-md-2 no-padding-left">
            <div class="form-group">
            <select class="form-control select2" name="campaign_type">
                <option selected disabled>Select Campaign Type</option>
                <option value="One Time">One Time</option>
                <option value="Repeat">Repeat</option>   
                <option value="Retarget">Retarget</option>   
            </select>
            </div>
        </div>
		
								<div class="col-md-2 no-padding-left">
							<div class="form-group">

							<select class="form-control" name="temp_id">
							<option value="">--Select Template--</option>
							<?php
                                    $qrytem="select * from tbl_wttsup_automation_template where company_id='".$_SESSION['company_id']."'";
                                    $rs_temp = mysqli_query($conn,$qrytem) or die (mysqli_error($conn));
                                    
                                    while($row_temp = mysqli_fetch_assoc($rs_temp))
                                    {  
                                    ?>
									<option value="<?php echo $row_temp['id']?>"><?php echo $row_temp['name']?></option>
									<?php
                                    }
                                    ?>
							</select>
							</div>
							</div>
        
        <div class="col-md-2 no-padding-left">
            <div class="form-group">
            <select class="form-control select2" name="status">
			<option selected disabled>--Select Lead Status--</option>
                <option value="None">Status is None</option>
            <?php
			
			 $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
			$rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
			$rowre = mysqli_fetch_assoc($rstransv); 
    
      if($rowre['sales_setup_custom'] =='Activate' && $rowre['lead_status'] =='Yes'){
		  
            $qrycat1_1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
            $rscat1_1 = mysqli_query($conn,$qrycat1_1) or die (mysqli_error($conn));
            while($row_1 = mysqli_fetch_assoc($rscat1_1)) {
                $df =  json_decode($row_1['status_data']);
                foreach($df as $re) {
                    echo "<option value='$re'>$re</option>";
                }
            }
	  }
	  else{
								?>
								<option>New Lead</option>
												<option>Not contacted</option>
												<option>Not interested</option>
												<option>Contacted</option>
												<option>Confirm</option>
												<option>Possible</option>
												<option>Attempted to contact</option>
												<option>To be Contacted later</option>
												<option>Quotation Sent</option>
												<option>Junk Lead</option>
												<option>Lost Lead</option>
												<option>Converted</option>
								<?php
							}
                                    ?>
            </select>
            </div>
        </div>
        
	     <div class="col-md-2 no-padding-left">
            <div class="form-group">
             <select class="form-control select2" name="product">
                <option selected disabled>Select Product</option>
                <?php 
              $qry_product = "select DISTINCT(product) from lead_info where product IS NOT NULL and product!='' order by product ASC";
			  $rs_pro = mysql_query($qry_product,$db);
			  while($rowre_pro = mysql_fetch_assoc($rs_pro)){
				  ?>
				  <option><?php echo $rowre_pro['product']?></option>
				  <?php
			  }
				?>				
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
    </div>
    </div>
	
	
		  
    
    
    </div>
    </section>
	
	
	

    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Lead Nurturing Whatsapp Campaigns </h4>
                                </div>
								
								<div class="caption pull-right">
                                <h4 class="box-title">Total Records:- <?= $a?> </h4>
                                </div>
                                
                            </div>
                            <div class="box-body">
                            <div class="table-scrollable">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <table class="table table-hover table-bordered" id="list_Ticket">
                                            <thead>
                                                <tr>
                                                    <th>SN.</th>
                                                    <th>C.ID</th>
                                                    <th>Campaign Type</th>
                                                    <th>Template Name</th>
                                                    <th>Lead Status</th>
													<th>Lead Product/Service</th>
                                                    <th>Repeat in Days</th>
													<th>Trigger Time</th>
                                                    <th>End Date</th>
													<th>Scheduled Count</th>
													<th>Processed Count</th>
                                                    <th>Created/Upated At</th>  
                                                    <th width="8%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    
                                  $qrytrans="select * from tbl_wttsup_campaigns $whereClause order by id DESC limit $s,$r_page";
                                                    //echo $qrytrans;
                                                    $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));
                                                    $i=1;
                                                    
                                                    while ($row = mysqli_fetch_array($rstrans))
                                                    {
														if(!empty($row['lead_status_for_repeat']) && $row['campaign_type']=='Repeat'){
														$statuses_raw = $row['lead_status_for_repeat'];
$statuses_arr = array_map('trim', explode(',', $statuses_raw));

$status_in_parts = [];   
$extra_blank_check = false;

foreach ($statuses_arr as $status) {
    if ($status === 'None') {
        $extra_blank_check = true;
    } else {
        $status_in_parts[] = "'" . mysqli_real_escape_string($conn, $status) . "'";
    }
}

$where_clause = "";

if (!empty($status_in_parts)) {
    $where_clause .= "status IN (" . implode(',', $status_in_parts) . ")";
}

if ($extra_blank_check) {
    if ($where_clause != "") {
        $where_clause .= " OR ";
    }
    $where_clause .= "(status IS NULL OR status = '')";
}
														

				
				 
				  $k_lead_qry = "SELECT * FROM lead_info 
         WHERE ($where_clause)
        AND company='".$_SESSION['company']."' and contact!=''";
    
    $k_lead_rs = mysqli_query($conn, $k_lead_qry) or die(mysqli_error($conn));
	$row_count= mysqli_num_rows($k_lead_rs);
													}
													
													
													
								
				else if(!empty($row['lead_status_for_repeat']) && $row['campaign_type']=='Retarget'){		
			$statuses_raw_rtg = $row['lead_status_for_repeat'];
        $statuses_array_rtg = array_map('trim', explode(',', $statuses_raw_rtg));
        $statuses_filtered_rtg = [];
        $include_blank_status_rtg = false;

        foreach ($statuses_array_rtg as $status_rtg) {
            if ($status_rtg === 'None') {
                $include_blank_status_rtg = true;
            } else {
                $statuses_filtered_rtg[] = "'" . mysqli_real_escape_string($conn, $status_rtg) . "'";
            }
        }

        $status_where_rtg = "";
        if (!empty($statuses_filtered_rtg)) {
            $status_where_rtg .= "n_status IN (" . implode(',', $statuses_filtered_rtg) . ")";
        }
        if ($include_blank_status_rtg) {
            if ($status_where_rtg != "") {
                $status_where_rtg .= " OR ";
            }
            $status_where_rtg .= "(n_status IS NULL OR n_status = '')";
        }

        $qry_latest_status_rtg = "SELECT sll.* 
        FROM status_lead_logs sll
        INNER JOIN (
            SELECT lead_id, MAX(id) AS max_id
            FROM status_lead_logs
            WHERE company_id = '".$_SESSION['company_id']."'
            GROUP BY lead_id
        ) latest ON sll.lead_id = latest.lead_id AND sll.id = latest.max_id
        WHERE sll.company_id = '".$_SESSION['company_id']."' AND ($status_where_rtg)";
		  $result_latest_status_rtg = mysqli_query($conn, $qry_latest_status_rtg);
        $row_count = mysqli_num_rows($result_latest_status_rtg);
				}
				else{
					$row_count=0;
				}
													
													
													
													
								//delivered Count
								
							$qry_count= "select count(*) as total_count from mudsborg_ps_alert.chat_bot where chat_type='".$row['id']."'";
							$result_count= mysqli_query($conn,$qry_count);
							 $row_count_del = mysqli_fetch_assoc($result_count);
					$total_count = $row_count_del['total_count'];
					if(empty($total_count)){
						$total_count=0;
					}
	
	
	
	
														
							$formatted = $row['created_at'];
														



			$qrytem="select * from tbl_wttsup_automation_template where company_id='".$_SESSION['company_id']."' and id='".$row['temp_id']."'"; 
														$rs_temp = mysqli_query($conn,$qrytem) or die (mysqli_error($conn));
														$temp_name= mysqli_fetch_assoc($rs_temp);
                                                        ?>
                                                        
                                                    <tr>
                                                        <td><?=$i++;?></td>
                                                        <td><?=$row['id'];?></td>
                                                        <td><?=$row['campaign_type'];?></td>
                                                        <td><?=$temp_name['name'];?></td>  
														
                                                       <td>
    <?php 
        $displayText = '';
        $fullText = '';
        if (!empty($row['lead_status'])) {
            $displayText = $row['lead_status'];
            $fullText = $row['lead_status'];
        } else {
            $displayText = mb_substr($row['lead_status_for_repeat'], 0, 20) . '...';
            $fullText = $row['lead_status_for_repeat'];
        }
    ?>
    <span title="<?= htmlspecialchars($fullText, ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($displayText, ENT_QUOTES, 'UTF-8') ?>
    </span>
</td>
<td><?= $row['product']?></td>
													   
                                                       <td>
													   <?php 
													   if(!empty($row['run_today'])){
														   echo $row['run_today'].',';
													   }
													   ?>
													   <?=$row['days'];?>
													   
													   </td>
													   <td><?=$row['trigger_time'];?></td>
                                                       <td><?=$row['end_date'];?></td>
                                                       <td><?=$row_count;?></td>
                                                       <td><?=$total_count;?></td>
													    <td><?=$formatted;?></td>

                                                        </td>
<td class="text-center">
      <span onclick="displaySubMenu1('<?=$row['id'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$row['id'];?>">
       <li>
    <a href="javascript:void(0);" title="Edit"
       onclick='openInNewTab("edit_campaign.php?id=<?= $row["id"]; ?>"); return false;'>
       <i class="fa fa-pencil"></i> Edit Campaign
    </a>
</li>

        <li><a onclick="return confirm('Are you sure you want to delete this campaign?');" href="manage_campaign.php?del=<?=$row['id'];?>" class="" title="Delete"><i class="fa fa-trash"></i> Delete Campaign</a> </li>
      </ul>
</td>
                                                        
                                                    </tr>
                                                    <?php } ?>
                                                
                                            </tbody>
                                        </table>
                            </div>
							
							
													<div class="row">
    <div class="col-md-5 col-sm-12">
        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
            <?php
            $records_per_page = isset($r_page) ? $r_page : 15;
            
          
            $current_page = isset($_REQUEST['p']) ? (int)$_REQUEST['p'] : 1;
            $start = ($current_page - 1) * $records_per_page + 1;
            
            // Calculate end record and adjust for total records
            $end = min($start + $records_per_page - 1, $a);
            
            if ($a == 0) {
                $start = 0;
            }

            // Display the current records information
            echo "Showing $start to $end of $a entries";
            ?>
        </div>
    </div>
    <div class="col-md-7 col-sm-12">
        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
            <ul style="visibility: visible;" class="pagination">
                <?php
                // Calculate total number of pages
                $total_pages = ceil($a / $records_per_page);

                // Get the current URL for pagination
                $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
                $pag = 'p=' . $current_page;

                // Calculate previous and next pages
                $prev_page = max(1, $current_page - 1);
                $next_page = min($total_pages, $current_page + 1);
                $first_page = 'p=1';
                $last_page = 'p=' . $total_pages;

                // First page link
                echo "<li class='prev'><a href='" . str_replace($pag, $first_page, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";

                // Previous page link
                if ($current_page > 1) {
                    echo "<li class='prev'><a href='" . str_replace($pag, 'p=' . $prev_page, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                }

                // Page number links
                for ($i = 1; $i <= $total_pages; $i++) {
                    if ($i >= ($current_page - 2) && $i <= ($current_page + 2)) {
                        $active = ($i == $current_page) ? 'active' : '';
                        echo "<li class='$active'><a href='" . str_replace($pag, 'p=' . $i, $change) . "'>$i</a></li>";
                    }
                }

                // Next page link
                if ($current_page < $total_pages) {
                    echo "<li class='next'><a href='" . str_replace($pag, 'p=' . $next_page, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                }

                // Last page link
                echo "<li class='next'><a href='" . str_replace($pag, $last_page, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                ?>
            </ul>
        </div>
    </div>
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

<section class="addTemplatePage" id="addTemplatePage">
    <?php include_once('add_template.php'); ?>
</section>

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

  function openchatTemplate(){
    var x = document.getElementById("addTemplatePage");
    if (x.style.display === "block") {
      $("#addTemplatePage").slideUp("slow");
    } else {
      $("#addTemplatePage").slideDown("slow");
    }
  }
		function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {  
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

    window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
}
  
</script>