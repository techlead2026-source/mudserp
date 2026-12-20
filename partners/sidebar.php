 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
//$comp_logo1 = $row_currency['logo'];   
//$comp_logo = str_replace('../', '', $comp_logo1);
$comp_logo = $row_currency['company_logo']; 

?>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
              <div class="pull-left image"><br>
              <!--<img src="<?php echo $comp_logo; ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">-->
            </div>
              <div class="pull-left info" style="left: 0px;">
             
              <p title="<?php echo $_SESSION['company']; ?>"><?php echo substr($_SESSION['company'],0,19); ?></p>
              <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
          </div>
          <!-- search form -->
          
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header"><b style="color:white; font-size:16px;">Manage Setup</b></li>
           
             <li class="treeview">
            <a href="add_company.php?p=1">  <i class="fa fa-plus"></i> <span>Add New Company </span>  </a>
        </li>
            
            
            <li class="treeview">
              <a href="list_company.php?p=1">
                <i class="fa fa-dashboard"></i> <span> List All Companies</span> 
              </a>
            </li> 
       
          <li class="treeview">
            <a href="manage_comp_in_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Add Admin Lic.</span>  </a>
        </li>   
        
         <li class="treeview">
            <a href="view_lic.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Admin Lic. Summary </span>  </a>
        </li>
            
        <li class="treeview">
            <a href="comp_in_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span> Admin Lic. In </span>  </a>
        </li>
        <li class="treeview">
            <a href="comp_out_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Admin Lic. Out </span>  </a>
        </li>
        
        
         <li class="treeview">
            <a href="manage_in_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span> Add User Lic.</span>  </a>
        </li>     
         
        <li class="treeview">
            <a href="view_users.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>User Lic. Summary </span>  </a>
        </li>
            
       
     <!---   
        <li class="treeview">
            <a href="in_trans_1.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Company Lic. In Trans</span>  </a>
        </li>
        <li class="treeview">
            <a href="out_trans_1.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>  Company Lic. Out Trans</span>  </a>
        </li>
      --->
       
        <li class="treeview">
            <a href="in_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span> User Lic. In </span>  </a>
        </li>
        <li class="treeview">
            <a href="out_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>User Lic. Out </span>  </a>
        </li>
        
        <li class="treeview">
            <a href="logout.php">  <i class="fa fa-lock"></i> <span> Log Out </span>  </a>
        </li> 
          
           
            
            
			 
        </ul></section>
        <!-- /.sidebar -->
      </aside>