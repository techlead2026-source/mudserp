<!DOCTYPE html>
<?php



include_once('chklogin.php');

  if ($val==1){
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

		// Function to get options for a dropdown
		function getDropdownOptions($conn, $table, $column, $condition = "1=1", $order = null) {
			$order_by = $order ? $order : $column; // Use column for ordering if no order column is specified
			$qry = "SELECT DISTINCT $column FROM $table WHERE $condition ORDER BY $order_by ASC"; 
			$result = mysqli_query($conn, $qry) or die(mysqli_error($conn));
			$options = '';

			while ($row = mysqli_fetch_assoc($result)) {
				$options .= '<option value="' . htmlspecialchars($row[$column]) . '">' . htmlspecialchars($row[$column]) . '</option>';
			}

			return $options;
		}

		// Escape session variables to prevent SQL injection
		$company_id = mysqli_real_escape_string($conn, $_SESSION['company_id']);
		$company = mysqli_real_escape_string($conn, $_SESSION['company']);

		
		$pro = getDropdownOptions($conn, 'products', 'product', "company='$company'", 'product');
		$pro .= getDropdownOptions($conn, 'services', 'service', "company='$company'", 'service');
		$cus = getDropdownOptions($conn, 'customer', 'email', "company='$company' AND email!=''", 'name');
		$assign_to_cust = getDropdownOptions($conn, 'user', 'userid', "company='$company'", 'name');
		$status_ticket = getDropdownOptions($conn, 'support_tktdetails', 'status', "company_id='$company_id'", 'status'); 

   
        $menu_active="list_ticket";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");   /*----------*/
        //==============================================================// 
         
    ?>




<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header col-md-12">
		<?php
			// Initialize default values
			$tkt_id = isset($_GET['tkt_id']) ? mysqli_real_escape_string($conn, $_GET['tkt_id']) : '';
			$userid = isset($_GET['userid']) ? mysqli_real_escape_string($conn, $_GET['userid']) : '';
			$service = isset($_GET['service']) ? mysqli_real_escape_string($conn, $_GET['service']) : '';
			$s_date = isset($_GET['s_date']) ? date('Y-m-d', strtotime($_GET['s_date'])) : '2000-01-01';
			$e_date = isset($_GET['e_date']) ? date('Y-m-d', strtotime($_GET['e_date'])) : date('Y-m-d');
			$company_id = mysqli_real_escape_string($conn, $_SESSION['company_id']);
			$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
			$user_esc_lvl = mysqli_real_escape_string($conn, $user_esc_lvl);
			$user_department = mysqli_real_escape_string($conn, $user_department);

			// Start building the query conditions
			$conditions = ["company_id = '$company_id'"];
			$conditions[] = "(next_follow_up_date BETWEEN '$s_date' AND '$e_date' OR next_follow_up_date = '' OR next_follow_up_date IS NULL)";

			if (isset($_GET['search'])) {
				if (!empty($_GET['level'])) {
					$level = mysqli_real_escape_string($conn, $_GET['level']);
					$conditions[] = "level = '$level'";
				}
				if (!empty($_GET['status'])) {
					$status = mysqli_real_escape_string($conn, $_GET['status']);
					$conditions[] = "status = '$status'";
				}
				if (!empty($_GET['service'])) {
					$conditions[] = "service LIKE '%$service%'";
				}
				if (!empty($_GET['userid'])) {
					$conditions[] = "cust_id LIKE '%$userid%'";
				}
				if (!empty($_GET['assign_to'])) {
					$assign_to = mysqli_real_escape_string($conn, $_GET['assign_to']);
					$conditions[] = "assign_to LIKE '%$assign_to%'";
				}
				if (!empty($_GET['keyword'])) {
					$keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
					$conditions[] = "(tkt_id LIKE '%$keyword%' OR sub_ticket LIKE '%$keyword%' OR service LIKE '%$keyword%' OR subject LIKE '%$keyword%')";
				}
			} else {
				$conditions[] = "department LIKE '$user_department'";
				$conditions[] = "esc_lvl LIKE '$user_esc_lvl'";
			}

			if ($user_esc_lvl == '2' || $user_esc_lvl == '3') {
				$conditions[] = "assign_to = '$user_id'";
			}

			// Combine conditions into a single WHERE clause
			$aaa = implode(' AND ', $conditions);

			// Debugging: Uncomment to see the final query conditions
			// echo $aaa; die();
		?>

          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails WHERE $aaa";

        // print_r($qrytrans);
        // die;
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
          <div class="col-md-5 ">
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
          <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>

            <li>
            <form action="support_ticket_followexport.php" method="get" enctype="multipart/form-data">
                
                <input name="tkt_id" value="<?php echo $_GET['tkt_id']; ?>" type="hidden">
                <input name="userid" value="<?php echo $_GET['userid']; ?>" type="hidden">
                <input name="service" value="<?php echo $_GET['service']; ?>" type="hidden">
                <input name="assign_to" value="<?php echo $_GET['assign_to']; ?>" type="hidden">
                <input name="status" value="<?php echo $_GET['status']; ?>" type="hidden">
                <input name="s_date" value="<?php echo $_GET['s_date']; ?>" type="hidden">
                <input name="e_date" value="<?php echo $_GET['e_date']; ?>" type="hidden">
                <input name="search" value="<?php echo $_GET['search']; ?>" type="hidden">
                
                  <ul style="list-style: none;padding: 0px;"> 
				  <button class="btn btn-primary">Download Tickets</button>
                </ul>
                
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
          
            <form method="get" action="followup_list2.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>

              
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
               
                  <select name="assign_to" class="form-control js-example-diacritics select2">
                    <option value="">Select Assign Name</option>
                    <option value="Not Assigned">Not Assigned</option>
                    <?php echo $assign_to_cust ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics select2" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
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
                    <option <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?> value="15"> 15 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?> value="30"> 30 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?> value="50"> 50 Records Per Page</option>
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
                      <h4 class="box-title">Next Follow Up</h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails WHERE $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                  </div>
  
                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID</th>
                                          <th>CustomerName</th>
                                          <th>Department</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Date Opened</th>
                                          <th>Previous Follow Date</th>
                                          <th>Next Follow Date</th>
                                          <th>Show Logs</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                               <tbody>
							<?php

							// Check for a valid database connection
							if (!$conn) {
								die("Database connection failed: " . mysqli_connect_error());
							}

							// Function to get ticket details
							function getTicketDetails($conn, $condition, $offset, $limit) {
								$qry = "SELECT * FROM support_tktdetails 
										 WHERE $condition 
										 ORDER BY tkt_id DESC 
										 LIMIT $offset, $limit";
										 
								$result = mysqli_query($conn, $qry);
								if (!$result) {
									die("Query failed: " . mysqli_error($conn));
								}
								return $result;
							}

							// Function to get customer details
							function getCustomerDetails($conn, $email, $company_id) {
								$qry = "SELECT name, contact, userid FROM customer 
										 WHERE email = '$email' AND company_id = '$company_id'";
										 
								$result = mysqli_query($conn, $qry);
								if (!$result) {
									die("Query failed: " . mysqli_error($conn));
								}
								return $result;
							}

							// Function to get latest IVR data
							function getLatestIvrData($conn, $contactss) {
								$qry = "SELECT test_date FROM tbl_tata_ivr 
										 WHERE exective_no = '$contactss' OR test = '$contactss' 
										 ORDER BY id DESC 
										 LIMIT 1";
										 
								$result = mysqli_query($conn, $qry);
								if (!$result) {
									die("Query failed: " . mysqli_error($conn));
								}
								$data = mysqli_fetch_assoc($result);
								return isset($data['test_date']) ? $data['test_date'] : null;
							}

							// Set fallback values
							$aaa = isset($aaa) ? $aaa : "1=1";
							$s = isset($s) ? $s : 0;
							$r_page = isset($r_page) ? $r_page : 10;

							$rstrans = getTicketDetails($conn, $aaa, $s, $r_page);

							while ($row = mysqli_fetch_array($rstrans)) {
								$rs_name = getCustomerDetails($conn, $row['cust_id'], $_SESSION['company_id']);
								$row_name = mysqli_fetch_array($rs_name);

								$customer_name = isset($row_name['name']) ? $row_name['name'] : 'N/A';
								$contact_person = isset($row_name['userid']) ? $row_name['userid'] : 'N/A';
								$department = isset($row['department']) ? $row['department'] : 'N/A';
								$subject = isset($row['subject']) ? $row['subject'] : 'N/A';
								$status = isset($row['status']) ? $row['status'] : 'N/A';
								$level = isset($row['level']) ? $row['level'] : 'N/A';
								$date = isset($row['date']) ? date('d-m-Y h:i:sa', strtotime($row['date'])) : 'N/A';
								$contactss = isset($row_name['contact']) ? str_replace(' ', '', $row_name['contact']) : '';

								$tkt_id = !empty($row['sub_ticket']) ? $row['sub_ticket'] : $row['tkt_id'];
								$tkt_id1 = $row['tkt_id'];

								// Get IVR data
								$sel_date_time = getLatestIvrData($conn, $contactss);
								$sel_date = $sel_date_time ? date('Y-m-d', strtotime($sel_date_time)) : '';

								// Previous follow-up date logic
								$current_date = date('Y-m-d');
								if ($sel_date >= $current_date) {
									$prev_follow_up_dates = $sel_date;
								} elseif (isset($row['prev_follow_up_date']) && $row['prev_follow_up_date'] >= $current_date) {
									$prev_follow_up_dates = $row['prev_follow_up_date'];
								} else {
									$prev_follow_up_dates = !empty($row['prev_follow_up_date']) ? $row['prev_follow_up_date'] : $sel_date;
								}

								// Next follow-up date logic
								if (!empty($row['next_follow_up_date'])) {
									$next_follow_up_date = $row['next_follow_up_date'];
								} elseif ($sel_date) {
									$next_follow_up_date = date('Y-m-d', strtotime("+15 days", strtotime($sel_date)));
								} else {
									$next_follow_up_date = '';
								}
							?>

							<tr>
								<td class="text-center"><?php echo $tkt_id; ?></td>
								<td><?php echo mb_substr($customer_name, 0, 17); ?></td>
								<td><?php echo $department; ?></td>
								<td><a href="edit_ticket.php?id=<?php echo $tkt_id1; ?>"><b><?php echo mb_substr($subject, 0, 25); ?></b></a></td>
								<td><span class='active'><?php echo $status; ?></span></td>
								<td><span class='active'><?php echo $level; ?></span></td>
								<td><?php echo $date; ?></td>
								<td><input type="date" name="prev_follow_up_date" value="<?php echo $prev_follow_up_dates; ?>" onchange="pre_follow_up_date(this.value, <?php echo $tkt_id1; ?>)" readonly></td>
								<td><input type="date" name="next_follow_up_date" value="<?php echo $next_follow_up_date; ?>" onchange="next_follow_up_date(this.value, <?php echo $tkt_id1; ?>)"></td>
								<td><a href="stage_status_log.php?id=<?php echo $tkt_id1; ?>"><i class="fa fa-file"></i></a></td>
								<td class="text-center">
									<span onclick="displaySubMenu1('<?php echo $tkt_id1; ?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
									<ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?php echo $tkt_id1; ?>">
										<li><a href='edit_ticket.php?id=<?php echo $tkt_id1; ?>'><i class='fa fa-pencil'></i> View Ticket History</a></li>
									</ul>
								</td>
							</tr>

							<?php
							}
							?>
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
 
<?php

}
     ?>

<script>
  function pre_follow_up_date(pre_follow_up_date,id){

    console.log(id)
     $.ajax({
        type: "GET",
        url: "pre_follow_up_date_update.php",
        data: {id:id,pre_follow_up_date:pre_follow_up_date},
        success: function(){   
          alert("Successfully Update ");
          // location.reload();

    }

  })
  }
  
  
  function next_follow_up_date(next_follow_up_date,id){

    console.log(id)  
     $.ajax({
        type: "GET",
        url: "next_follow_up_date_update_user.php",
        data: {id:id,next_follow_up_date:next_follow_up_date},
        success: function(){   
          alert("Successfully Update");
          // location.reload();

    }

  })
  }
  
  
</script>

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