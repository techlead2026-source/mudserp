  <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="../<?php echo $comp_logo; ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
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
            <li class="header"><b style="font-size:16px;">Manage Admin Setup</b></li>
            <li class="treeview <?php if($menu_active == 'select_template'){ echo 'active'; } ?>">
              <a href="select_templates.php">
                <i class="fa fa-user"></i> <span>Send Email</span> 
              </a>
            </li>
            <li class="treeview <?php if($menu_active == 'email_temp_view'){ echo 'active'; } ?>">
              <a href="view_templates.php">
                <i class="fa fa-dashboard"></i> <span>View Email Templates</span> 
              </a>
            </li>
            <li class="treeview <?php if($menu_active == 'email_temp_add'){ echo 'active'; } ?>">
              <a href="generate_templates.php">
                <i class="fa fa-dashboard"></i> <span>Add Templates</span> 
              </a>
            </li>
            <li class="treeview <?php if($menu_active == 'transactions'){ echo 'active'; } ?>">
              <a href="transactions.php?p=1">
                <i class="fa fa-user"></i> <span>Transactions</span> 
              </a>
            </li>
            
        </ul></section>
        <!-- /.sidebar -->
      </aside>