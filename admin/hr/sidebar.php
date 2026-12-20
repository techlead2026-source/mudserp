 <?php 
 
 // ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
//$comp_logo = $row_currency['logo'];   
$comp_logo = "../".$row_currency['company_logo']; 
//$comp_logo = str_replace('../', '', $comp_logo1);


function has_permissions($permissionss){
	
	$qry_user = "select level from user where company_id='".$_SESSION['company_id']."' and sno='" . $_SESSION['user_sno'] . "'";
$rs_user = mysql_query($qry_user) or die (mysql_error($db));
$row_user = mysql_fetch_assoc($rs_user);
           
		$querys = "SELECT permissions FROM user_permissions WHERE user_id = '" . $_SESSION['user_sno'] . "'";
		$rs_selects = mysql_query($querys) or die(mysql_error());;

		$rows = mysql_fetch_assoc($rs_selects);
		
		if(!empty($rows)){
			$permissions_arrayss = explode(',',$rows['permissions']);
		}else{
			$query = "SELECT permissions FROM user_permissions WHERE user_id = '0'";
			$rs_select = mysql_query($query) or die(mysql_error());;
			$row = mysql_fetch_assoc($rs_select);
			$permissions_arrayss = explode(',',$row['permissions']);
		}
		if (in_array($permissionss,$permissions_arrayss) || ($row_user['level'] == 'admin')) {
			return true; 
		} else {
			return false;  
		}
	}
	
	

?>
      <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $comp_logo; ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
          <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,19); ?></p>
        
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
    <!-- search form -->
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header"><b style=" font-size:16px;">Human Resource</b></li>
	  
	  
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>People Dashboard</span> 
        </a>
      </li>
	
	  
	  <?php if(has_permissions('hr_1')){?>
      <li class="treeview">
        <a href="emp_list.php?p=1">
          <i class="fa fa-user"></i> <span>Employee on Roll</span> 
        </a>
    </li>
	
	  <?php } ?>
	   <?php if(has_permissions('employee_biometric_detail')){?>
	   <li class="treeview">
			<a href="emp_list_update.php?p=1">
			  <i class="fa fa-user"></i> <span>Employee Biometric Detail</span> 
			</a>
		</li>
		<?php } ?>
      <!----
        <ul style="display: none;" class="treeview-menu menu-open">
          <li><a href="emp_list.php?p=1"><i class="fa fa-shopping-cart"></i>View Employee List</a></li>
          <li><a href="contract_detail.php?p=1"><i class="fa fa-thumbs-up"></i>Contract Detail</a></li>
          <!--<li><a href="letter.php"><i class="fa fa-thumbs-up"></i>Letter</a></li>
          <li><a href="employee_profile.php"><i class="fa fa-thumbs-up"></i>Employee Profiles</a></li>
        </ul>
  --->
    
	<?php if(has_permissions('hr_2')){?>
    <li class="treeview">
        <a href="contract_detail.php?p=1">
          <i class="fa fa-thumbs-up"></i> <span>Manage Contracts</span> 
        </a>
    </li>
	<?php } ?>
	
	<?php if(has_permissions('hr_3')){?>
    
    <li class="treeview">
        <a href="trainee_details.php?p=1">
          <i class="fa fa-thumbs-up"></i> <span>Manage Trainees</span> 
        </a>
    </li>
	<?php } ?>
	
	<?php if(has_permissions('hr_4')){?>
    <li class="treeview">
        <a href="daily_wages_details.php?p=1">
          <i class="fa fa-thumbs-up"></i> <span>Manage Daily Wages</span> 
        </a>
    </li>
	<?php } ?>
	
	<?php if(has_permissions('hr_5')){?>
    <li class="treeview">
        <a href="alumni_details.php?p=1">
          <i class="fa fa-thumbs-up"></i> <span>Manage Alumni</span> 
        </a>
    </li>
	<?php } ?>
	
	<?php if(has_permissions('hr_6')){?>
      
      <li class="treeview">
        <a href="calender.php?p=1">
          <i class="fa fa-shopping-cart"></i>
          <span>Holidays Calendar </span>
        <!---  <i class="fa fa-angle-left pull-right"></i>  --->
        </a>
    </li>
	<?php } ?>
		<!--
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="calender.php?p=1"><i class="fa fa-shopping-cart"></i>Leave Calendar</a></li>
		<li><a href="request.php?p=1"><i class="fa fa-shopping-cart"></i>Request Leave</a></li>
         <!-- <li><a href="leave_status.php"><i class="fa fa-shopping-cart"></i>Leave Status</a></li>
        </ul>
  
  --->
  
  <?php if(has_permissions('hr_7')){?>
    <li class="treeview">
        <a href="">
          <i class="fa fa-envelope-o">
		  </i> <span>Leave Management</span>
          <i class="fa fa-angle-left pull-right"></i>
        </a>
		
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="request.php?p=1"><i class="fa fa-shopping-cart"></i>Manage Leave</a></li>
		<li><a href="leave_details.php?p=1"><i class="fa fa-shopping-cart"></i>Leave Summary</a></li>
         <!-- <li><a href="leave_status.php"><i class="fa fa-shopping-cart"></i>Leave Status</a></li>--->
     </ul>
      </li>
  <?php } ?>
  
  
    <li class="treeview">
        <a href="">
          <i class="fa fa-bar-chart">
		  </i> <span>Manage Performance</span>
          <i class="fa fa-angle-left pull-right"></i>
        </a>
		
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="emp_target.php?p=1"><i class="fa fa-circle-o"></i>Manage Target</a></li>
		<li><a href="ind_prf.php?p=1"><i class="fa fa-circle-o"></i>Team Performance</a></li>
     </ul>
      </li>
  
<!--    <li class="treeview">
        <a href="request.php?p=1">
          <i class="fa fa-shopping-cart"></i>
          <span>Manage Leave </span>
       -   <i class="fa fa-angle-left pull-right"></i>  
        </a>
      </li>-->
	  
	  <?php if(has_permissions('hr_8')){?>
	  <li class="treeview">
        <a href="attendance.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Manage Attendance</span>
        </a>
      </li>
	  <li class="treeview">
        <a href="attendance_ivr.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Attendance & Talktime</span>
        </a>
      </li>
	  <li class="treeview">
        <a href="bulk_salary_add.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Attendance Detail</span>
        </a>
      </li>
	  <?php } ?>
	  
	  
	  <?php if(logged_userdata('level') == 'admin'){?>
	  <li class="treeview">
        <a href="shift_attendance.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Shift Attendance</span>
        </a>
      </li>
	  <?php } ?>
	  
	  <li class="treeview">
        <a href="apply_on.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>On Duty Approval</span>
        </a>
      </li>
	  
<!--      <li class="treeview">
        <a href="">
          <i class="fa fa-user"></i>
          <span>Attendance Management</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
            
       <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="attendance.php?=1"><i class="fa fa-shopping-cart"></i>Manage Attendance</a></li>
		<li><a href="attendance_setting.php?p=1"><i class="fa fa-shopping-cart"></i>Attendance Setting</a></li> 
     </ul>
      
      </li>-->
	  
	  <?php if(has_permissions('hr_9')){?>
      <li class="treeview">
        <a href="">
          <i class="fa fa-user"></i>
          <span>Payroll Management</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
            
       <ul style="display: none;" class="treeview-menu menu-open">
		      <li><a href="salary_add.php?=1"><i class="fa fa-shopping-cart"></i>Prepare Salary</a></li>
		      <li><a href="bulk_salary_add_new.php?p=1"><i class="fa fa-shopping-cart"></i>Prepare Bulk Salary</a></li>
		      <li><a href="salary.php?p=1"><i class="fa fa-shopping-cart"></i>View Salary Slip</a></li>
          <li><a href="applicable_exemptions.php?p=1"><i class="fa fa-shopping-cart"></i>TDS Exemptions </a></li>
          <li><a href="daily_wages_salary.php?p=1"><i class="fa fa-shopping-cart"></i> Daily Wages Salary </a></li>
          <li><a href="extra_w_hour.php?p=1"><i class="fa fa-shopping-cart"></i>Over Time Sheet </a></li>
     </ul>
      
      </li>
	  
	  <?php } ?>
	  
	  <?php if(has_permissions('hr_10')){?>
    
     <li class="treeview">
        <a href="">
          <i class="fa fa-envelope-o">
		  </i> <span>Asset Management</span>
          <i class="fa fa-angle-left pull-right"></i>
        </a>
		
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="assets.php?p=1"><i class="fa fa-shopping-cart"></i>Issue Assets</a></li>
		<li><a href="return_assets.php?p=1"><i class="fa fa-shopping-cart"></i>Return  Assets</a></li>
         <!-- <li><a href="leave_status.php"><i class="fa fa-shopping-cart"></i>Leave Status</a></li>--->
     </ul>
      </li>
	  <?php } ?>
	  
	  
	  <?php if(has_permissions('hr_11')){?>
        
      <li class="treeview">
        <a href="">  
          <i class="fa fa-quote-right"></i>
          <span>Reimbursement</span>
         <i class="fa fa-angle-left pull-right"></i>
        </a>
      
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="apply_claim.php?p=1"><i class="fa fa-shopping-cart"></i>Apply Claim</a></li>
		<li><a href="view_claim.php?p=1"><i class="fa fa-shopping-cart"></i>View Claim</a></li>
      </ul>
      
      </li>
	  <?php } ?>
	       
             
      <!--<li class="treeview">
        <a href="assets.php?p=1">
          <i class="fa fa-envelope-o"></i> <span>Assets</span>
        </a>
      </li>
      <li class="treeview">
        <a href="">
          <i class="fa fa-cubes"></i><span>Apprasal</span>
        </a>
      </li>
-->

<?php if(has_permissions('hr_12')){?>

      <li class="treeview">
          <a href="report_atten.php">
          <i class="fa fa-bar-chart"></i><span>Analytical Reports</span>
        </a>
      </li>
<?php } ?>
      
           
     
      
  <!---  <li class="treeview">
        <a href="settings.php">
          <i class="fa fa-gears"></i><span>Alert Settings</span>
    -->
  </ul>
</section>
  <!-- /.sidebar -->
</aside>