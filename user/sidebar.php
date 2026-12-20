 
   <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo1 = $row_currency['company_logo'];   
$comp_logo = str_replace('../', '/', $comp_logo1);

?>
<?php $page_url = "http://".$_SERVER['HTTP_HOST']."/admin/";
$comp_logo=$page_url."".$comp_logo;

//$qry_currency = "select * from user where level='admin' and company_id='".$_SESSION['company_id']."'";
//$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
//$row_currency = mysql_fetch_assoc($rs_currency);
////$comp_logo1 = $row_currency['logo'];   
////$comp_logo = str_replace('../', '', $comp_logo1);
//$comp_logo = $row_currency['company_logo']; 
include_once('menu/check_free_ac.php');
if($_SESSION['product_type']=='ERP'){
    include_once('menu/erp_sidebar.php');
}else if($_SESSION['product_type']=='DESK'){
  include_once('menu/desk_sidebar.php');
}else if($_SESSION['product_type']=='TASK'){
  include_once('menu/task_sidebar.php');
}else{
   include_once('menu/crm_sidebar.php');  
}
?>

      <!-- Left side column. contains the logo and sidebar -->
<!--<aside class="main-sidebar">
   sidebar: style can be found in sidebar.less 
  <section style="height: auto;" class="sidebar">
     Sidebar user panel 
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $comp_logo; ?>" style="min-height:30px; min-height:45px; max-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo $_SESSION['company']; ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
           search form 
          
           /.search form 
           sidebar menu: : style can be found in sidebar.less 
          <ul class="sidebar-menu">
            <li class="header"><b style="color:white; font-size:16px;">Main Navigation</b></li>
            <li class="treeview">
              <a href="index.php">
                <i class="fa fa-dashboard"></i> <span>User Dashboard</span> 
              </a>
            </li>
            <li class="treeview">
              <a href="my_profile.php">
                <i class="fa fa-pencil-square-o"></i> <span>Manage Profile</span> 
              </a>
            </li>
	--		
            <li class="treeview">
              <a href="customers.php?p=1">
                <i class="fa fa-user"></i> <span>View Customers</span> 
              </a>
            </li>  
 
       -     <li class="treeview">
              <a href="vendors.php?p=1">
                <i class="fa fa-male"></i> <span>Vendors</span> 
              </a>
            </li>  -
            <li class="treeview">
              <a href="services.php?p=1">
                <i class="fa fa-wrench"></i> <span>View Services</span> 
              </a>
            </li>
          
          <li class="treeview">
              <a href="change_password.php">
                <i class="fa fa-key"></i> <span>Change Password</span> 
              </a>
            </li>
      -    
		   <li class="treeview">
              <a href="http://support.borgsoftware.com" target="_blank">
                <i class="fa fa-download"></i> <span>Tips & Help</span> 
              </a>
            </li>

        </ul></section>
         /.sidebar 
      </aside>-->