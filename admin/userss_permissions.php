<?php
include_once('chklogin.php');
if ($val==1)
    {
		
		// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


		visited($_SERVER['REMOTE_ADDR'], 'Visited Admin Dashboard /user security page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
		$qryuser="select * from user where sno='".$_GET['id']."'";
		$rs_user=mysql_query($qryuser,$db) or die (mysql_query());
		$user = mysql_fetch_assoc($rs_user);
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		
		//============================Close===============================// 
		if (isset($_POST['update_permission'])) {

    $user_id = $_POST['user_id'];
    $company_id = $_SESSION['company_id'];
    $permissions = '';

    
    if (isset($_POST['permission']) && is_array($_POST['permission'])) {
        $permissions = implode(',', $_POST['permission']);
    }

    
    $qry_select = "SELECT * FROM user_permissions WHERE user_id = $user_id AND company_id = $company_id";
    $rs_select = mysql_query($qry_select, $db) or die(mysql_error());

    if (mysql_num_rows($rs_select) > 0) {
      
        $qry_update = "UPDATE user_permissions 
                       SET permissions='" . mysql_real_escape_string($permissions, $db) . "' 
                       WHERE user_id = $user_id AND company_id = $company_id";
        $result = mysql_query($qry_update, $db) or die(mysql_error());
    } else {
       
        $qry_insert = "INSERT INTO user_permissions (user_id, permissions, company_id) 
                       VALUES ($user_id, '" . mysql_real_escape_string($permissions, $db) . "', $company_id)";
        $result = mysql_query($qry_insert, $db) or die(mysql_error());
    }
$return = isset($_POST['return']) ? $_POST['return'] : '';
   if ($result) {

    echo '<script>alert("Permissions Updated Successfully");</script>';

    if (!empty($return)) {
        echo '<script>window.location.href = "users.php?' . $return . '";</script>';
    } else {
        echo '<script>window.location.href = "userss_permissions.php?id=' . $user_id . '&p=1";</script>';
    }

    exit();
}
}

?>

`		<?php
$query = "SELECT permissions FROM user_permissions WHERE user_id = '" . $_GET['id'] . "'";
$rs_select = mysql_query($query,$db) or die(mysqli_query());


$row = mysql_fetch_assoc($rs_select);
$userPermissions = array(); 


if ($row && !empty($row['permissions'])) {
    $userPermissions = explode(',', $row['permissions']);
}else{
	$querys = "SELECT permissions FROM user_permissions WHERE user_id = '0'";
	$rs_selects = mysql_query($querys,$db) or die(mysqli_query());
	$row = mysql_fetch_assoc($rs_selects);
	$userPermissions = explode(',', $row['permissions']);
}
?>
 
 <style>
	.content-header {
		margin-top: 10px;
	}
	@media screen and (max-width: 768px) {
		.content-header {
			margin-top: 65px;
		}
		.content-header h1 {
			margin: 12px 0px 0px !important;
		}
		.group-permission label {
			left: 25px !important;
		}
		.group-permission input{
			margin-left:-90px !important;
		}
		.groups-permission input{
			margin-left:-85px !important;
		}
		.groups-permissions label {
			left: 25px !important;
		}
		.groups-permissions input{
			margin-left:-78px !important;
		}
		.pro-mis-group label {
			left: 25px !important;
		}
		.pro-mis-group input{
			margin-left:-58px !important;
		}
	}
	@media screen and (max-width: 425px){
		.group-permission input {
			margin-left: -75px !important;
		}
	    .groups-permission input {
        margin-left: -75px !important;
		}
	}
	@media screen and (max-width: 375px){
		.group-permission input {
			margin-left: -58px !important;
		}
	    .groups-permission input {
        margin-left: -58px !important;
		}
		.groups-permissions input {
        margin-left: -58px !important;
    }
	}
	
	
   .view-icon{
	   float:right;
   }

 </style>


<!----------------------- Start : Your page Content ----------------------->

 <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">User Privilege</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>User's Permissions</h1>
		
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <!--<li>
                <form class="form-inline" method='post' action='hr_permissions.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
            </form>
           </li>-->            
            <!---/ bulk Modal box-->
          </ul>
            
        </section>
		
		<style>
/* For desktop devices */
.permission-group {
  display: inline-block;
  width: auto;
  margin-right: 10px;
}

.permission-groups {
  display: inline-block;
  width: auto;
  margin-right: 10px;
}

/* For mobile devices */
@media screen and (max-width: 767px) {
  .permission-group input {
    display: block;
    width: 100%;
    margin-bottom: 10px;
	margin-left:-60px;
	
  }
  .permission-group label{
	  position:relative;
	  top:-27px;
	  left:25px;
  }
  
   .permission-groups input {
    display: block;
    width: 100%;
    margin-bottom: 10px;
	margin-left:-65px;
	
  }
  .permission-groups label{
	  position:relative;
	  top:-27px;
	  left:40px;
  }
}

 .permission-group {
        display: block; /* Hide all permissions by default */
    }
    .view-icon {
        cursor: pointer;
        font-size: 20px;
        margin-left: 10px;
    }
</style>

		
	
		
		
        <!-- new section starts here-->
		
		
          
          <section class="tab-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
				

				<!----- Tab 4 End Here ------>
                  <div id="module" class="tab-pane fade in active ">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <!--BEGIN SAMPLE TABLE PORTLET-->
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                           User Permission
                          </div>
                        </div>
                        <div class="portlet-body">
                          <div class="table-scrollable">
                            <table class="table table-bordered table-hover" id="securtytable">
                              <thead>
                                <tr>
                                  <th style="width: 15%;">Username : <?= $user['name']?><br>User ID : <?= $user['userid']?> </th>
                                  <th><label> <input type="checkbox" id ="checkAll" > &nbsp Select All </label></th>
                                </tr>
                              </thead>
                              <tbody>
								<form role="form" method="post" action="userss_permissions.php?p=1">
								
								 <input type="hidden" name="user_id" id="" value="<?= $user['sno'] ?>"> 
								 <input type="hidden" name="return" value="<?php echo htmlspecialchars($_GET['return']); ?>">


									<tr>
									<td>Lead Management<br><label> <input type="checkbox" id ="leadall"> &nbsp <span style="top:-10px;position:relative">Check All</span> </label></td>
									<td>
									  <div class="permission-group groups-permissions lead_permission" id="lead-permissions">
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="manage_all_raw_leads" <?php if (in_array('manage_all_raw_leads', $userPermissions)) echo 'checked'; ?>> <label>All Lead Data</label>&nbsp &nbsp
										</p>
									</td>
								</tr>

								<tr>
									<td>HRMS Module<br><label> <input type="checkbox" id ="hrmsall"> &nbsp <span style="top:-10px;position:relative">Check All</span> </label></td>
									<td>
									  <div class="permission-group groups-permissions hrms_permission" id="hrms-permissions">
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_1" <?php if (in_array('hr_1', $userPermissions)) echo 'checked'; ?>> <label>Employee on roll</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="employee_biometric_detail" <?php if (in_array('employee_biometric_detail', $userPermissions)) echo 'checked'; ?>> <label>Employee Biometric Detail</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_2" <?php if (in_array('hr_2', $userPermissions)) echo 'checked'; ?>> <label> Manage Contracts</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_3" <?php if (in_array('hr_3', $userPermissions)) echo 'checked'; ?>> <label> Manage Trainee</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_4" <?php if (in_array('hr_4', $userPermissions)) echo 'checked'; ?>> <label> Manage Daily Wages</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_5" <?php if (in_array('hr_5', $userPermissions)) echo 'checked'; ?>> <label> Manage Alumini</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_6" <?php if (in_array('hr_6', $userPermissions)) echo 'checked'; ?>> <label> Holidays calender</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_7" <?php if (in_array('hr_7', $userPermissions)) echo 'checked'; ?>> <label> Leave management</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_8" <?php if (in_array('hr_8', $userPermissions)) echo 'checked'; ?>> <label> Manage Attendance</label>&nbsp &nbsp 
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_9" <?php if (in_array('hr_9', $userPermissions)) echo 'checked'; ?>> <label>Payroll Managment</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_10" <?php if (in_array('hr_10', $userPermissions)) echo 'checked'; ?>> <label>Assest Management</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_11" <?php if (in_array('hr_11', $userPermissions)) echo 'checked'; ?>> <label>Reimbursement</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hr_12" <?php if (in_array('hr_12', $userPermissions)) echo 'checked'; ?>> <label>Analytical reports</label>&nbsp &nbsp
										</p>
										
									</td>
								</tr>
								<tr>
									<td>Service Desk Module<br><label> <input type="checkbox" id ="supportall"> &nbsp <span style="top:-10px;position:relative">Check All</span> </label></td>
									<td>
									  <div class="permission-group groups-permissions support_permission" id="support-permissions">
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="edit_settlement_status" <?php if (in_array('edit_settlement_status', $userPermissions)) echo 'checked'; ?>> <label>Update Settlement Status</label>&nbsp &nbsp
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="update_stage_logs_status" <?php if (in_array('update_stage_logs_status', $userPermissions)) echo 'checked'; ?>> <label>Update Stage Logs Status</label>&nbsp &nbsp
										</p>
										
									</td>
								</tr>
								
								<tr>
									<td>MIS Reports Module<br><label> <input type="checkbox" id ="reportsall"> &nbsp <span style="top:-10px;position:relative">Check All</span> </label></td>
									<td>
									  <div class="permission-group groups-permissions reports_permission" id="reports-permissions">
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="manage_target" <?php if (in_array('manage_target', $userPermissions)) echo 'checked'; ?>> <label>Manage Target</label>&nbsp &nbsp

											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="traffic_light" <?php if (in_array('traffic_light', $userPermissions)) echo 'checked'; ?>> <label>Monthly Traffic Light</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="kpi_values" <?php if (in_array('kpi_values', $userPermissions)) echo 'checked'; ?>> <label>KPI Values</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="traffic_light_setting" <?php if (in_array('traffic_light_setting', $userPermissions)) echo 'checked'; ?>> <label>Set Minimum Monthly Cut-off for TL</label>&nbsp &
											
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="sales_report" <?php if (in_array('sales_report', $userPermissions)) echo 'checked'; ?>> <label>Sales Report</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="exp_and_pur_report" <?php if (in_array('exp_and_pur_report', $userPermissions)) echo 'checked'; ?>> <label>Expense & Purchase Report</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="net_profit_report" <?php if (in_array('net_profit_report', $userPermissions)) echo 'checked'; ?>> <label>Net Profit Report</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="bank_reco" <?php if (in_array('bank_reco', $userPermissions)) echo 'checked'; ?>> <label>Bank Reco</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="sales_milestone" <?php if (in_array('sales_milestone', $userPermissions)) echo 'checked'; ?>> <label>Sales Milestone</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="product_wise_sales" <?php if (in_array('product_wise_sales', $userPermissions)) echo 'checked'; ?>> <label>Product Wise Sales</label>&nbsp &nbsp <br>
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="order_by_wise_sales" <?php if (in_array('order_by_wise_sales', $userPermissions)) echo 'checked'; ?>> <label>Order By Wise Sales</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="incentive_mis" <?php if (in_array('incentive_mis', $userPermissions)) echo 'checked'; ?>> <label>Incentive MIS</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="incentive_enhance" <?php if (in_array('incentive_enhance', $userPermissions)) echo 'checked'; ?>> <label>Incentive Enhance MIS</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="incentive_enhance_export" <?php if (in_array('incentive_enhance_export', $userPermissions)) echo 'checked'; ?>> <label>Incentive Enhance MIS Export</label>&nbsp &nbsp
											
											
									<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="incentive_records" <?php if (in_array('incentive_records', $userPermissions)) echo 'checked'; ?>> <label>Incentive Records</label>&nbsp &nbsp
											
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="stage_mapping_list" <?php if (in_array('stage_mapping_list', $userPermissions)) echo 'checked'; ?>> <label>Manage Stage Mapping List</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="team_group" <?php if (in_array('team_group', $userPermissions)) echo 'checked'; ?>> <label>Team Group</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="team_incentive" <?php if (in_array('team_incentive', $userPermissions)) echo 'checked'; ?>> <label>Team Incentive</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="incentive_conversion" <?php if (in_array('incentive_conversion', $userPermissions)) echo 'checked'; ?>> <label>Incentive Conversion</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="wave_off_setting" <?php if (in_array('wave_off_setting', $userPermissions)) echo 'checked'; ?>> <label>Conversion wave off setting</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="sales_by_source" <?php if (in_array('sales_by_source', $userPermissions)) echo 'checked'; ?>> <label>Sales By Source</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="sales_by_campaign" <?php if (in_array('sales_by_campaign', $userPermissions)) echo 'checked'; ?>> <label>Sales By Campaign</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="camp_wise_mis" <?php if (in_array('camp_wise_mis', $userPermissions)) echo 'checked'; ?>> <label>Marketing Camp Wise MIS</label>&nbsp &nbsp
											
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="ros_execution_room_rm" <?php if (in_array('ros_execution_room_rm', $userPermissions)) echo 'checked'; ?>> <label>ROS Execution Rooms RM</label>&nbsp &nbsp <br>
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="ros_execution_room" <?php if (in_array('ros_execution_room', $userPermissions)) echo 'checked'; ?>> <label>ROS Execution Rooms</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="ros_execution_room_today" <?php if (in_array('ros_execution_room_today', $userPermissions)) echo 'checked'; ?>> <label>ROS Execution Room Today</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="monthly_sales_driver" <?php if (in_array('monthly_sales_driver', $userPermissions)) echo 'checked'; ?>> <label>Monthly Sales Driver</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="assignment_pause_mis" <?php if (in_array('assignment_pause_mis', $userPermissions)) echo 'checked'; ?>> <label>Assignment Pause MIS</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="milestone_revenue_recovery" <?php if (in_array('milestone_revenue_recovery', $userPermissions)) echo 'checked'; ?>> <label>Milestone Revenue Recovery</label>&nbsp &nbsp
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="download_milestone_revenue" <?php if (in_array('download_milestone_revenue', $userPermissions)) echo 'checked'; ?>> <label>Milestone Revenue Recovery Download</label>&nbsp &nbsp
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="tat_mis_month_wise" <?php if (in_array('tat_mis_month_wise', $userPermissions)) echo 'checked'; ?>> <label>TAT MIS Month wise</label>&nbsp &nbsp <br>
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="tat_mis_year_wise" <?php if (in_array('tat_mis_year_wise', $userPermissions)) echo 'checked'; ?>> <label>TAT MIS Year wise</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="script_count_monthly" <?php if (in_array('script_count_monthly', $userPermissions)) echo 'checked'; ?>> <label>Script Count Monthly</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="hold_for_payment" <?php if (in_array('hold_for_payment', $userPermissions)) echo 'checked'; ?>> <label>Hold For Payment</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="milestone_wise_receivable" <?php if (in_array('milestone_wise_receivable', $userPermissions)) echo 'checked'; ?>> <label>Milestone Wise Receivable</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="monthly_revenue_stats" <?php if (in_array('monthly_revenue_stats', $userPermissions)) echo 'checked'; ?>> <label>Monthly Revenue Stats</label>&nbsp &nbsp
											
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="pending_followups" <?php if (in_array('pending_followups', $userPermissions)) echo 'checked'; ?>> <label>Pending Followups</label>&nbsp &nbsp
										<!--	<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="ros_exe_today" <?php if (in_array('ros_exe_today', $userPermissions)) echo 'checked'; ?>> <label>ROS Execution Today</label>&nbsp &nbsp-->
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="revenue_due_master" <?php if (in_array('revenue_due_master', $userPermissions)) echo 'checked'; ?>> <label>Revenue Dues Master</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="revenue_due_master_export" <?php if (in_array('revenue_due_master_export', $userPermissions)) echo 'checked'; ?>> <label>Revenue Dues Master Export</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="revenue_due_master_rm" <?php if (in_array('revenue_due_master_rm', $userPermissions)) echo 'checked'; ?>> <label>Revenue Dues Master RM Wise</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="remarks_mis" <?php if (in_array('remarks_mis', $userPermissions)) echo 'checked'; ?>> <label>Remarks Wise Count MIS</label>&nbsp &nbsp
											<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="payment_projection_mis" <?php if (in_array('payment_projection_mis', $userPermissions)) echo 'checked'; ?>> <label>Payment Projection MIS</label>&nbsp &nbsp
										</p>
										
									</td>
								</tr>
								
								
									<tr>
        <td>Task Management<label> <input type="checkbox" id ="taskall"> &nbsp <span style="top:-10px;position:relative">Check All</span> </label></td>
        <td>
           <div class="permission-group task_permission" id="task-permissions">
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_1" <?php if (in_array('TM_1', $userPermissions)) echo 'checked'; ?>> <label>Add New task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_2" <?php if (in_array('TM_2', $userPermissions)) echo 'checked'; ?>> <label> Manage all task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_3" <?php if (in_array('TM_3', $userPermissions)) echo 'checked'; ?>> <label> My to do task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_4" <?php if (in_array('TM_4', $userPermissions)) echo 'checked'; ?>> <label> Group task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_5" <?php if (in_array('TM_5', $userPermissions)) echo 'checked'; ?>> <label> Pending task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_6" <?php if (in_array('TM_6', $userPermissions)) echo 'checked'; ?>> <label> In progress task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_7" <?php if (in_array('TM_7', $userPermissions)) echo 'checked'; ?>> <label> Due soon task</label>&nbsp &nbsp
                <input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_8" <?php if (in_array('TM_8', $userPermissions)) echo 'checked'; ?>> <label> complete task</label>&nbsp &nbsp
				
				<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_9" <?php if (in_array('TM_9', $userPermissions)) echo 'checked'; ?>> <label> Add events</label>&nbsp &nbsp
				
				<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_10" <?php if (in_array('TM_10', $userPermissions)) echo 'checked'; ?>> <label>evente list</label>&nbsp &nbsp
				
				<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_11" <?php if (in_array('TM_11', $userPermissions)) echo 'checked'; ?>> <label>task calender</label>&nbsp &nbsp
				
				<input style="height:13px!important;" type="checkbox" id="" class="check" name="permission[]" value="TM_12" <?php if (in_array('TM_12', $userPermissions)) echo 'checked'; ?>> <label>Analytical reports</label>&nbsp &nbsp
				
            </p>
            
        </td>
    </tr>

								
								<tr>
								
									<td colspan="2">
										<div class="form-actions" style="text-align:right">
											<button class="btn blue" type="submit" name="update_permission" style="margin:0px 10px">Update</button>
										</div>
									</td>
								</tr>
							</form>


                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
					  
                    </div>
                  </div>

                </div>
              </div>
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      
	<!-- Modal Ends -->
						      
<!----------------------- End : Your page Content ----------------------->
<script src="js/user_securityScript.js"></script>  <!------------Customers Page Script ------------>
<script>
$("#checkAll").change(function(){

  if(this.checked){
      $('.check').each(function(){
                this.checked = true;
            });
  } else {
      $('.check').each(function(){
                this.checked = false;
            });
  }       
});
</script>
		<?php include_once("footer.php");
		if($_GET['tab'] == "2"){
		echo "<script>$('a#leadmanagerTab').click();</script>";
		}
		else if($_GET['tab'] == "3"){
		echo "<script>$('a#supportmanagerTab').click();</script>";
		}else if($_GET['tab'] == "4"){
			echo "<script>$('a#module1').click();</script>";
		}
		
	}
 ?>
 
 


	
<script>
	$(document).ready(function() {
        $('#hrmsall').click(function() {
            $('.hrms_permission  .check').prop('checked', this.checked);
        });
    });
	
		$(document).ready(function() {
        $('#leadall').click(function() {
            $('.lead_permission  .check').prop('checked', this.checked);
        });
    });
	
	$(document).ready(function() {
        $('#supportall').click(function() {
            $('.support_permission  .check').prop('checked', this.checked);
        });
    });
	$(document).ready(function() {
        $('#reportsall').click(function() {
            $('.reports_permission  .check').prop('checked', this.checked);
        });
    });
	$(document).ready(function() {
        $('#taskall').click(function() {
            $('.task_permission  .check').prop('checked', this.checked);
        });
    });
</script>