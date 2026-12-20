<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="../dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo $_SESSION['company']; ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>
    <!-- search form -->
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header">MAIN NAVIGATION</li>
      <li class="treeview">
        <a href="../index.php">
          <i class="fa fa-dashboard"></i> <span>Dashboard</span> 
        </a>
      </li>
     <!--
	 <li class="treeview">
        <a href="#">
          <i class="fa fa-user"></i> <span>Manage Ticket</span> 
          <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul style="display: none;" class="treeview-menu menu-open">
          <li><a href="list_ticket.php"><i class="fa fa-thumbs-up"></i>View Tickets</a></li>
        </ul>
      </li>
	  -->
	  <li class="treeview">
        <a href="../list_ticket.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Ticket</span>
        </a>
      </li>
      <li class="treeview">
        <a href="chat/chat.php">
          <i class="fa fa-comment-o"></i>
          <span>Chat</span>
        </a>
      </li>
      <li class="treeview">
        <a href="../customers.php?p=1">
          <i class="fa fa-user"></i>
          <span>Customers</span>
        </a>
      </li>
      <li class="treeview">
        <a href="../services.php?p=1">
          <i class="fa fa-rocket"></i>
          <span>Services</span>
        </a>
      </li>
      <li class="treeview">
        <a href="../sla.php">
          <i class="fa fa-quote-right"></i>
          <span>SLA</span>
        </a>
      </li>
      <li class="treeview">
        <a href="../reports.php">
          <i class="fa fa-calendar"></i>
          <span>Analytical Reports</span>
        </a>
      </li>
  </ul>
</section>
  <!-- /.sidebar -->
</aside>