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
      <li class="header"><b style="font-size:16px;">Accounting & Finance</b></li>
      <li class="treeview">
        <a href="index.php">
          <i class="fa fa-dashboard"></i> <span>Accounts Dashboard</span> 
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
          <span>All Sales Invoices</span>
        </a>
      </li>
      <li class="treeview">
            <a href="#"><i class="fa fa-leaf"></i><span> Proforma Invoice</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="proforma_invoice.php?p=1"><i class="fa fa-plus-circle"></i> Generate Proforma </a></li>
                <li><a href="proforma_sales.php?p=1"><i class="fa fa-file"></i> Manage Proforma </a></li>
            </ul>
        </li>
      <li class="treeview">
            <a href="#"><i class="fa fa-leaf"></i><span> PO Management</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="po_invoice.php?p=1"><i class="fa fa-plus-circle"></i> Generate PO Out</a></li>
                <li><a href="list_po_invoice.php?p=1"><i class="fa fa-file"></i> Manage PO Out</a></li>
                <li><a href="purchase_po_invoice.php?p=1"><i class="fa fa-plus-circle"></i> Add PO In</a></li>
                <li><a href="list_purchase_po_invoice.php?p=1"><i class="fa fa-file"></i> Manage PO In</a></li>
            </ul>
        </li> 
      
      
   <!--- 
     <li class="treeview">
        <a href="trade_receivable.php?p=1">
          <i class="fa fa-file"></i>
          <span>Trade Receivable</span>
        </a>
      </li>
    ---->
	
	 <li class="treeview">
        <a href="credit_note.php?p=1">
          <i class="fa fa-file-text-o"></i>
          <span>Manage Credit Note</span>
        </a>
      </li>
      
      <li class="treeview">
        <a href="purchase.php?p=1">
          <i class="fa fa-shopping-cart"></i>
          <span>Manage Purchase</span>
        <!--  <i class="fa fa-angle-left pull-right"></i>  --->
        </a>
      </li>
    
    
     <li class="treeview">
        <a href="expenses.php?p=1">
          <i class="fa fa-thumbs-up"></i>
          <span>General Expenses</span>
        </a>
      </li>
	  
	  
     <li class="treeview">
        <a href="salary_expenses.php?p=1">
          <i class="fa fa-thumbs-up"></i>
          <span>Salary Expenses</span>
        </a>
      </li>
    
     <li class="treeview">
        <a href="fixed_expenses.php?p=1">
          <i class="fa fa-thumbs-up"></i>
          <span>Fixed Asset Bills</span>
        </a>
      </li>
    
    <!--
        <ul style="display: none;" class="treeview-menu">
          <li><a href="purchase_add.php"><i class="fa fa-shopping-cart"></i> Purchase Bill</a></li>
          <li><a href="expenses_add.php"><i class="fa fa-thumbs-up"></i> Expenses</a></li>
        </ul>
      </li>


      <li class="treeview">
        <a href="salary.php?p=1">
          <i class="fa fa-money"></i>
          <span>View Salary</span>
        </a>
      </li>
-->
      <li class="treeview">
        <a href="banking.php?p=1">
          <i class="fa fa-bank"></i> <span>Bank Transactions</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="banking_ticket.php?p=1">
          <i class="fa fa-bank"></i> <span>Bank Transactions ticket</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="banking_ticket_update.php?p=1">
          <i class="fa fa-bank"></i> <span>Bank Transactions Update</span>
        </a>
      </li>
    
    <li class="treeview">
       <a href="borrowing_list.php?p=1">                                  
        <i class="fa fa-bank"></i> <span>Finance/Opening</span>
        </a>
      </li>
		<li class="treeview">
			<a href="productwise.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Product Wise Sales</span>
			</a>
		</li>
		<li class="treeview">
			<a href="orderbywise.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Order By Sales</span>
			</a>
		</li>
		<li class="treeview">
			<a href="individual_incentive.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Incentive MIS</span>
			</a>
		</li>
	  
		<li class="treeview">
			<a href="in.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Enhance Incentive MIS</span>
			</a>
		</li>
		
		
		<li class="treeview">
			<a href="monthly_sales_driver.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Monthly Sales Driver</span>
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
          <i class="fa fa-tag"></i><span>Company Taxation</span>
        </a>
      </li>
    <!--
     <li class="treeview">
              <a href="vconnect.php">
                <i class="fa fa-share-alt"></i>
                <span>SMS/Email Alerts</span>
              </a>
            </li>
    
    <li class="treeview">
        <a href="settings.php">
          <i class="fa fa-gears"></i><span>Account Settings</span>
        </a>
      </li>   -->
  </ul></section>
  <!-- /.sidebar -->
</aside>