<?php
$qry_lead_user_type="select lead_user_type from user where userid='".$_SESSION['user_id']."'";
$rs_lead_user_type=  mysql_query($qry_lead_user_type);
$row_lead_user_type=  mysql_fetch_array($rs_lead_user_type);
$lead_user_type=$row_lead_user_type['lead_user_type'];
?>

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
      <li class="header"><b style="color:white; font-size:16px;">Marketing & Sales</b></li>
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>Sales Dashboard</span> 
        </a>
      </li>
	  
	<!--  <li class="treeview">
		<a href="#">
		  <i class="fa fa-tag"></i> <span>Basic Setup</span> 
		  <i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul style="display: none;" class="treeview-menu menu-open">
		  <li><a href="category_list.php?p=1"><i class="fa fa-tag"></i>Category/Project</a></li>
		  
      
<?php
if($lead_user_type==1)
{
?>     
	 <li>
        <a href="product_list.php?p=1">
          <i class="fa fa-square"></i>
          Products
        </a>
      </li>
<?php
}
 elseif ($lead_user_type==2) {
?>
	  <li>
        <a href="service.php?p=1">
          <i class="fa fa-square"></i>
          Services
        </a>
      </li>
<?php
}
 else {
 ?>
<li>
<a href="product_list.php?p=1">
  <i class="fa fa-square"></i>
  Products
</a>
</li>
<li>
<a href="service.php?p=1">
  <i class="fa fa-square"></i>
  Services
</a>
</li>
<?php
}
?>
</ul>
	  </li>   --->

    <!--  <li class="treeview">
        <a href="lead_whatsaap_chat.php">
          <i class="fa fa-bell"></i>
          <span>Notification</span>
        </a>
      </li>
     -->
    <li class="treeview">
        <a href="lead_add.php">
          <i class="fa fa-plus"></i>
          <span>Add New Lead</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="lead.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage All Leads</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="qualified-lead.php?p=1">
          <i class="fa fa-user"></i>
          <span>Qualified Lead</span>
        </a>
      </li>

      <li class="treeview">
        <a href="lead_assign.php?p=1">
          <i class="fa fa-user"></i>
          <span>Lead Distribution</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="track_followup.php?p=1">
          <i class="fa fa-user"></i>
          <span>Pending Followup</span>
        </a>
      </li>
    
     <li class="treeview">
        <a href="quotation_list.php?p=1">
          <i class="fa fa-shopping-cart"></i>
          <span>Manage Quotation</span>
        </a>
      </li>
    
       <li class="treeview">
        <a href="ind_prf.php?p=1">
          <i class="fa fa-bar-chart"></i><span>My Performance</span>
        </a>
      </li>
    
     <li class="treeview">
              <a href="customers.php?p=1">
                <i class="fa fa-user"></i> <span>My Customers</span> 
              </a>
            </li> 
			
			
     <li class="treeview">
              <a href="revenue_dues.php?p=1">
                <i class="fa fa-user"></i> <span>Revenue Dues</span> 
              </a>
            </li> 
			
     <li class="treeview">
              <a href="milestone_dues.php?p=1">
                <i class="fa fa-user"></i> <span>Milestone Dues</span> 
              </a>
            </li> 
			
     <li class="treeview">
              <a href="final_payment_dues.php?p=1">
                <i class="fa fa-user"></i> <span>Final Dues</span> 
              </a>
            </li> 

              <li class="treeview">
              <a href="agreement_list.php?p=1">
                <i class="fa fa-user"></i> <span>Agreement List</span> 
              </a>
            </li> 
     <li class="treeview">
        <a href="ana_rpts.php">
          <i class="fa fa-bar-chart"></i><span>Analytical Reports</span>
        </a>
      </li> 
    
  <li class="treeview"> 
        <a href="#">
          <i class="fa fa-shopping-cart"></i>
          <span>Manage my Order</span>
          <i class="fa fa-angle-left pull-right"></i>
        </a>
      <ul class="treeview-menu">
     <li> <a href="neworder.php"><i class="fa fa-plus"></i>Request New Order</a> </li>
     <li> <a href="trackorder.php?p=1"> <i class="fa fa-shopping-cart"></i>Track My Order</a></li>     
        </ul>
    
  </li>
      <li class="treeview">
        <a href="lead_log.php">
          <i class="fa fa-cubes"></i><span>Followup Logs</span>
        </a>
          
      </li>
      
    <!---
	  <li class="treeview">
        <a href="new_lead_email.php">
          <i class="fa fa-envelope-o"></i> <span>Email Alerts</span>
        </a>
      </li>  ---->
     
      
  </ul>
</section>
  <!-- /.sidebar -->
</aside>