 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo = "../".$row_currency['company_logo']; 
//$comp_logo = str_replace('../', '', $comp_logo1);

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
      <li class="header"><b style=" font-size:16px;">Inventory & SCM</b></li>
      
	 
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>Inventory Dashboard</span> 
      <!---    <i class="fa fa-angle-left pull-right"></i> --->
        </a>
      </li>
    
        
    
    <li class="treeview">
        <a href="add_product.php">
          <i class="fa fa-plus"></i> <span>Add New Product</span> 
        </a>
    </li>

    <li class="treeview">
        <a href="product_list.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>View Products List</span> 
        </a>
    </li>
    <li class="treeview">
        <a href="manage_opening_stock.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>Manage Stock IN</span> 
        </a>  
    </li>
    <li class="treeview">
        <a href="view_lock_stock.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>View Locked Stock</span> 
        </a>  
    </li>
    <li class="treeview">
        <a href="manage_out_stock.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>Manage Stock OUT</span> 
        </a>  
    </li> 
     <li class="treeview">
        <a href="inventory_list.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>View Balance Stock</span> 
      <!---    <i class="fa fa-angle-left pull-right"></i>  --->
        </a>
            
      </li>
    <li class="treeview">
        <a href="stock_transaction.php?p=1"><i class="fa fa-shopping-cart"></i> <span>Stock Transaction</span> </a>
    </li>

    <li class="treeview">
        <a href="warehouse_location.php?p=1">
          <i class="fa fa-home"></i> <span>Warehouse Location</span> 
        </a>
    </li>

    <?php 
      if($_SESSION['product_type']=='SCM'){  } else {
    ?>
	  
	  <li class="treeview">
        <a href="purchase.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>View Purchase</span> 
        </a>
      </li>
	  <li class="treeview">
        <a href="sales.php?p=1">
          <i class="fa fa-tags"></i> <span>View Sales Trans</span> 
        </a>
      </li>
    <?php } ?>
    
     <li class="treeview">
        <a href="neworder.php?p=1">
          <i class="fa fa-plus"></i> <span>Generate Order</span> 
        </a>
      </li>
    
    <li class="treeview">
        <a href="trackorder.php?p=1">
          <i class="fa fa-shopping-cart"></i> <span>Track Your Order</span> 
        </a>
      </li>
    
    <li class="treeview">
        <a href="top_10_sold_products.php?p=1">
          <i class="fa fa-server"></i> <span>Analytical Reports</span> 
        </a>
      </li>
      
  </ul></section>
  <!-- /.sidebar -->
</aside>