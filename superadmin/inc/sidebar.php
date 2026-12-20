<?php
function activeMenu($currect_page){
  $url_array =  explode('/', $_SERVER['REQUEST_URI']) ;
  $url = end($url_array);  
  if($currect_page == $url){
  //if (str_contains($currect_page, $url)) { 
      echo 'active';
  } 
}
?>
  
  
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="../admin/profile_logo/ceo.jpg" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
             
              <p title="Super Admin">Super Admin</p>
              <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
          </div>
          <!-- search form -->
          
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header"><b style="font-size:16px;">Manage Admin Setup</b></li>
            <li class="treeview <?php activeMenu('index.php');?>">
              <a href="index.php">
                <i class="fa fa-dashboard"></i> <span>Admin Dashboard</span> 
              </a>
            </li>
          
                
            <li class="treeview <?php activeMenu('list_company.php?p=1');?>">
              <a href="list_company.php?p=1">
                <i class="fa fa-server"></i> <span>List Company</span> 
              </a>
            </li>

            <li class="treeview <?php activeMenu('add_company.php?p=1');?>">
              <a href="add_company.php?p=1">
                <i class="fa fa-server"></i> <span>Add New Company</span> 
              </a>
            </li>

            <li class="treeview <?php activeMenu('view_lic.php?p=1');?>">
              <a href="view_lic.php?p=1">
                <i class="fa fa-server"></i> <span>View Licence</span> 
              </a>
            </li>

          
            <li class="treeview <?php activeMenu('list_partner.php?p=1');?>">
                <a href="#">
                    <i class="fa fa-envelope-o"></i>
                    <span>Business Partner</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
            
                <ul class="treeview-menu">       
                    <li  class="treeview"><a href="list_partner.php?p=1"><i class="fa fa-pencil"></i> List Business Partner</a></li>
                    <li  class="treeview"><a href="add_partner.php?p=1"><i class="fa fa-pencil"></i> Add Business Partner</a></li>
                    <li  class="treeview"><a href="licence_trans.php?p=1"><i class="fa fa-pencil"></i> Licence Trasections</a></li>
                    <li  class="treeview"><a href="licence_trans_1.php?p=1"><i class="fa fa-pencil"></i> Licence Trasections New</a></li>
                    <li  class="treeview"><a href="add_licence.php?p=1"><i class="fa fa-pencil"></i> Add Licence</a></li>
                    <li  class="treeview"><a href="rem_licence.php?p=1"><i class="fa fa-pencil"></i> Remove Licence</a></li>
                </ul>
            </li>

            <li class="treeview <?php activeMenu('access.php?p=1');?>">
              <a href="access.php?p=1">
                <i class="fa fa-server"></i> <span>Access Level Management</span> 
              </a>
            </li>

            <li class="treeview <?php activeMenu('changeName.php?p=1');?>">
              <a href="changeName.php?p=1">
                <i class="fa fa-server"></i> <span>Change Company Name</span> 
              </a>
            </li>

            <li class="treeview <?php activeMenu('emailengine.php?p=1');?>">
              <a href="emailengine.php?p=1">
                <i class="fa fa-server"></i> <span>Email Engine</span> 
              </a>
            </li>

            <li class="treeview <?php activeMenu('coupon.php?p=1');?>">
              <a href="coupon.php?p=1">
                <i class="fa fa-server"></i> <span>Coupon</span> 
              </a>
            </li>
         
       
          
        
       
    
            <li class="dropdown user user-menu">
                <a href="logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span class="hidden-xs" style="font-weight:bold;">Log Out</span>
                </a>  
            </li>  
        </ul></section>
        <!-- /.sidebar -->
      </aside>