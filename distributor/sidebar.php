 <?php 
  $qry_currency1 = "select * from user where level='admin' and company_id='".$_SESSION['company_id']."'";
$rs_currency1 = mysql_query($qry_currency1) or die (mysql_error($db)); 
$row_currency1 = mysql_fetch_assoc($rs_currency1);
   $comp_logo = $row_currency1['company_logo'];   
// $comp_logo ='';    
//echo "sdfsf".$comp_logo ;
   ?> 
<!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="../admin/<?php echo $comp_logo; ?>" style="height:45px; width:45px;" class="img-circle" alt="User Image">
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
            <li class="header"><b style="color:white; font-size:16px;">Main Navigation</b></li>
            
            <li class="treeview">
              <a href="index.php?p=1">
                <i class="fa fa-user"></i> <span>My Dashboard</span> 
              </a>
            </li>
          
          <li class="treeview">
              <a href="my_profile.php">
                <i class="fa fa-pencil-square-o"></i> <span>Manage Profile</span> 
              </a>
            </li>
          
          
            <li class="treeview">
              <a href="customers.php?p=1">
                <i class="fa fa-user"></i> <span>Manage Customer</span> 
              </a>
            </li>
        <!--
		<li class="treeview">
        <a href="#">
          <i class="fa fa-user"></i> <span>Invoice</span> 
          <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul style="display: none;" class="treeview-menu menu-open">
          <li><a href="cre_invoice.php?p=1"><i class="fa fa-shopping-cart"></i>Create Invoice</a></li>
          <li><a href="list_invoice.php?p=1"><i class="fa fa-thumbs-up"></i>List Invoice</a></li>
        </ul>
      </li>
	  --><li class="treeview">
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
              <a href="cre_invoice.php?p=1">
                <i class="fa fa-file"></i> <span>Generate Invoice</span> 
              </a>
            </li>
			<li class="treeview">
              <a href="sales.php?p=1">
                <i class="fa fa-file"></i> <span>Manage Invoices</span> 
              </a>
            </li>
			<li class="treeview">
              <a href="purchase_transaction.php?p=1">
                <i class="fa fa-file"></i> <span>Purchase Trans</span> 
              </a>
            </li>
            <li class="treeview">
              <a href="inventory_add.php?p=1">
                <i class="fa fa-plus"></i> <span>Add New Stock</span> 
              </a>
            </li>
            <li class="treeview">
              <a href="inventory_list.php?p=1">
                <i class="fa fa-shopping-cart"></i> <span>Stock Transaction</span> 
              </a>
            </li>
			<li class="treeview">
            <a href="neworder.php?p=1">
                <i class="fa fa-plus"></i> <span>Request Order</span> 
              </a>
            </li>
			<li class="treeview">
              <a href="trackorder.php?p=1">
                <i class="fa fa-shopping-cart"></i> <span>Track My Order</span> 
              </a>
            </li>   
          
          <li class="treeview">
              <a href="change_password.php">
                <i class="fa fa-key"></i> <span>Change Password</span> 
              </a>
            </li>
          
             <li class="treeview">
              <a href="settings.php">
                <i class="fa fa-gears"></i> <span>Invoice Settings</span> 
              </a>
            </li>
          <li class="treeview">
              <a href="ind_prf.php">
                <i class="fa fa-gears"></i> <span>My Performance</span> 
              </a>
            </li>   
          
          
		<!--
		<li class="treeview">
        <a href="#">
          <i class="fa fa-user"></i> <span>Order</span> 
          <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul style="display: none;" class="treeview-menu menu-open">
          <li><a href="req_order.php?p=1"><i class="fa fa-shopping-cart"></i>Request Order</a></li>
          <li><a href="delivery.php?p=1"><i class="fa fa-thumbs-up"></i>Delivery Update</a></li>
        </ul>
      </li>
	  -->
		   <li class="treeview">
              <a href="index.php">
                <i class="fa fa-download"></i> <span>Download Center</span> 
              </a>
            </li>
        </ul></section>
        <!-- /.sidebar -->
      </aside>