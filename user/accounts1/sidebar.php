   <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo1 = $row_currency['company_logo'];   
$comp_logo = str_replace('../', '/', $comp_logo1);

?>
<?php $page_url = "http://".$_SERVER['HTTP_HOST']."/admin/";
$comp_logo=$page_url."".$comp_logo;


include_once('../menu/check_free_ac.php');
if($_SESSION['product_type']=='ERP'){
    include_once('../menu/accounts_sidebar.php');
}else{
   include_once('../menu/crm_sidebar.php');  
}
?>


<!--<aside class="main-sidebar">
   sidebar: style can be found in sidebar.less 
  <section style="height: auto;" class="sidebar">
     Sidebar user panel 
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $comp_logo; ?>" style="min-height:30px; min-height:45px; max-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p title="<?php echo $_SESSION['company']; ?>"><?php echo substr($_SESSION['company'],0,17); ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
    
     /.search form 
     sidebar menu: : style can be found in sidebar.less 
    <ul class="sidebar-menu">
      <li class="header"><b style="color:white; font-size:16px;">Accounting & Finance</b></li>
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>Dashboard</span> 
        </a>
      </li>
    
      <li class="treeview">
        <a href="invoice.php">
          <i class="fa fa-file"></i>
          <span>Generate Invoice</span>
        </a>
      </li>
    
     <li class="treeview">
        <a href="sales.php?p=1">
          <i class="fa fa-file"></i>
          <span>Sales Invoices</span>
        </a>
      </li>
      <li class="treeview">
            <a href="#"><i class="fa fa-leaf"></i><span> Proforma Invoice</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="proforma_invoice.php?p=1"><i class="fa fa-plus-circle"></i> Generate Invoice</a></li>
                <li><a href="proforma_sales.php?p=1"><i class="fa fa-file"></i> List Invoice</a></li>
            </ul>
        </li>
  --  
     <li class="treeview">
        <a href="trade_receivable.php?p=1">
          <i class="fa fa-file"></i>
          <span>Trade Receivable</span>
        </a>
      </li>
    -
      
      <li class="treeview">
        <a href="purchase_add.php">
          <i class="fa fa-shopping-cart"></i>
          <span>Purchase Bill</span>
          <i class="fa fa-angle-left pull-right"></i>  -
        </a>
      </li>
    
    <li class="treeview">
        <a href="expenses_add.php">
          <i class="fa fa-thumbs-up"></i>
          <span>General Expenses</span>
        </a>
    </li>
    <li class="treeview">
        <a href="fixed_asset_add.php">
          <i class="fa fa-thumbs-up"></i>
          <span>Fixed Assets</span>
        </a>
    </li>
     <li class="treeview">
        <a href="expenses_add.php">
          <i class="fa fa-thumbs-up"></i>
          <span>Expenses</span>
        </a>
      </li>
    
        <ul style="display: none;" class="treeview-menu">
          <li><a href="purchase_add.php"><i class="fa fa-shopping-cart"></i> Purchase Bill</a></li>
          <li><a href="expenses_add.php"><i class="fa fa-thumbs-up"></i> Expenses</a></li>
        </ul>
      </li>

-
      <li class="treeview">
        <a href="salary.php?p=1">
          <i class="fa fa-money"></i>
          <span>View Salary</span>
        </a>
      </li>
   - 
        
      <li class="treeview">
        <a href="banking.php?p=1">
          <i class="fa fa-bank"></i> <span>Banking</span>
        </a>
      </li>
      <li class="treeview">
        <a href="acc_chart.php?p=1">
          <i class="fa fa-bar-chart-o"></i><span>My Account Chart</span>
        </a>
      </li>
      <li class="treeview">
        <a href="report_recommended_debtor.php?p=1">
          <i class="fa fa-server"></i><span>Analytical Reports</span>
        </a>
      </li>
      <li class="treeview">
        <a href="taxation.php">
          <i class="fa fa-tag"></i><span>Taxation</span>
        </a>
      </li>
  </ul></section>
   /.sidebar 
</aside>-->