   <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo1 = $row_currency['company_logo'];   
$comp_logo = str_replace('../', '/', $comp_logo1);

?>
<?php $page_url = "http://".$_SERVER['HTTP_HOST']."/admin/";
$comp_logo=$page_url."".$comp_logo;
?>

      <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $comp_logo; ?>" style="min-height:30px; min-height:45px; max-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,17); ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
    <!-- search form -->
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header"><b style="color:white; font-size:16px;">Human Resource</b></li>
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>Dashboard</span> 
        </a>
      </li>
      <li class="treeview">
        <a href="emp_view.php?eid=<?php echo $_SESSION['user_id']; ?>">
          <i class="fa fa-user"></i> <span>Personal Details</span> 
          
        </a>
        <!--<ul style="display: none;" class="treeview-menu menu-open">
          <li><a href="emp_list.php?p=1"><i class="fa fa-shopping-cart"></i>View Employee List</a></li>
          <li><a href="contract_detail.php?p=1"><i class="fa fa-thumbs-up"></i>Contract Detail</a></li>
          <li><a href="letter.php"><i class="fa fa-thumbs-up"></i>Letter</a></li>
          <li><a href="employee_profile.php"><i class="fa fa-thumbs-up"></i>Employee Profiles</a></li>
        </ul>-->
      </li>
      <li class="treeview">
        <a href="calender.php?p=1">
          <i class="fa fa-calendar"></i>
          <span> Leave Calendar</span>
        <!----  <i class="fa fa-angle-left pull-right"></i> --->
        </a>
       </li>
    
     <li class="treeview">
        <a href="request.php?p=1">
          <i class="fa fa-shopping-cart"></i>
          <span>Request Leave</span>
        <!----  <i class="fa fa-angle-left pull-right"></i> --->
        </a>
       </li>
    <!---
        <ul style="display: none;" class="treeview-menu menu-open">
		<li><a href="calender.php?p=1"><i class="fa fa-calendar"></i>Leave Calendar</a></li>
		<li><a href="request.php?p=1"><i class="fa fa-shopping-cart"></i>Request Leave</a></li>
          <!--<li><a href="leave_status.php"><i class="fa fa-shopping-cart"></i>Leave Status</a></li>-
        </ul>
      </li>  -->
	  <li class="treeview">
        <a href="attendance.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>My Attendance</span>
        </a>
      </li>
	   <li class="treeview">
        <a href="apply_on.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>On Duty Request</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="asset_view.php?eid=<?php echo $_SESSION['user_id']; ?>&p=1">
          <i class="fa fa-calendar"></i>
          <span>Issued Assets</span>
        </a>
      </li>
	  
      <li class="treeview">
        <a href="apply_claim.php?p=1">
          <i class="fa fa-user"></i>
          <span>Apply Claim</span>
        </a>
      </li>
	  
      <li class="treeview">
        <a href="view_claim.php?p=1">
          <i class="fa fa-bus"></i>
          <span>View Claim</span>
        </a>
      </li>
	  
	  
	    <li class="treeview">
        <a href="incen_new.php?p=1">
		<i class="fa fa-line-chart"></i>
          <span>Incentive MIS</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="monthly_sales_driver.php?p=1">
		<i class="fa fa-line-chart"></i>
          <span>Monthly Sales Driver </span>
        </a>
      </li>
	  
	  
      <li class="treeview">
        <a href="#">
          <i class="fa fa-envelope-o"></i> <span>Policy Documents</span>
        </a>
      </li>
      <!--<li class="treeview">
        <a href="">
          <i class="fa fa-cubes"></i><span>Apprasal</span>
        </a>
      </li>
      <li class="treeview">
        <a href="">
          <i class="fa fa-bar-chart"></i><span>Reports</span>
        </a>
      </li>-->
  </ul>
</section>
  <!-- /.sidebar -->
</aside>