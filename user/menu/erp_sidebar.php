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
             
              <p title="<?php echo $_SESSION['company']; ?>"><?php echo substr($_SESSION['company'],0,19); ?></p>
              <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
          </div>
          <!-- search form -->
          
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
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
	<!----		
            <li class="treeview">
              <a href="customers.php?p=1">
                <i class="fa fa-user"></i> <span>View Customers</span> 
              </a>
            </li>  -->
 
       <!---     <li class="treeview">
              <a href="vendors.php?p=1">
                <i class="fa fa-male"></i> <span>Vendors</span> 
              </a>
            </li>  --->
            <li class="treeview">
              <a href="services.php?p=1">
                <i class="fa fa-wrench"></i> <span>View Services</span> 
              </a>
            </li>

             <li class="treeview">
              <a href="select_whatsaap_template.php?p=1">
                <i class="fa fa-whatsapp"></i> <span>Whatsapp Engine</span> 
              </a>
            </li>
          
          <li class="treeview">
              <a href="change_password.php">
                <i class="fa fa-key"></i> <span>Change Password</span> 
              </a>
            </li>
			 
			
      <!---    
		   <li class="treeview">
              <a href="http://support.borgsoftware.com" target="_blank">
                <i class="fa fa-download"></i> <span>Tips & Help</span> 
              </a>
            </li>
-->
        </ul>
        
        </section>
        <!-- /.sidebar -->
      </aside>