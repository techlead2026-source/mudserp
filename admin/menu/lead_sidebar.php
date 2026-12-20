    <!-- Left side column. contains the logo and sidebar -->
	
	<?php 
	function has_permissions($permissionss){
	
	$qry_user = "select level from user where company_id='".$_SESSION['company_id']."' and sno='" . $_SESSION['user_sno'] . "'";
$rs_user = mysql_query($qry_user) or die (mysql_error($db));
$row_user = mysql_fetch_assoc($rs_user);
           
		$querys = "SELECT permissions FROM user_permissions WHERE user_id = '" . $_SESSION['user_sno'] . "'";
		$rs_selects = mysql_query($querys) or die(mysql_error());;

		$rows = mysql_fetch_assoc($rs_selects);
		
		if(!empty($rows)){
			$permissions_arrayss = explode(',',$rows['permissions']);
		}else{
			$query = "SELECT permissions FROM user_permissions WHERE user_id = '0'";
			$rs_select = mysql_query($query) or die(mysql_error());;
			$row = mysql_fetch_assoc($rs_select);
			$permissions_arrayss = explode(',',$row['permissions']);
		}
		if (in_array($permissionss,$permissions_arrayss) || ($row_user['level'] == 'admin')) {
			return true; 
		} else {
			return false;  
		}
	}
	?>
	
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
      <!--<li class="header"><b style="color:white; font-size:16px;"><?php echo $_SESSION['company']; ?></b></li>-->
      <li class="header"><b style=" font-size:16px;">Marketing & Sales</b></li>
      <!--<li class="header"><b style="color:white; font-size:16px;">Marketing & Sales</b></li>-->
            <li class="treeview">
              <a href="index.php">
                <i class="fa fa-dashboard"></i> <span>Sales Dashboard</span> 
              </a>
            </li>
			
		<!---	  <li class="treeview">
				<a href="#">
				  <i class="fa fa-tag"></i> <span>Basic Setup</span> 
				  <i class="fa fa-angle-left pull-right"></i>
				</a>
				<ul style="display: none;" class="treeview-menu menu-open">
				  <!--<li><a href="my_profile.php"><i class="fa fa-pencil-square-o"></i>Update Profile</a></li>>
				  <li><a href="settings.php"><i class="fa fa-gears"></i>Settings</a></li>
				  <li><a href="category_list.php?p=1"><i class="fa fa-tag"></i>Category/Project</a></li>
				  <li><a href="product_list.php?p=1"><i class="fa fa-square"></i>Products</a></li>
				  <li><a href="service.php?p=1"><i class="fa fa-square"></i>Services</a></li>
				  <!--<li><a href="change_password.php"><i class="fa fa-key"></i>Change Password</a></li>-
				</ul>
			  </li>  -->


         <li class="treeview">
        <a href="lead_whatsapp_chat.php?p=1">
          <i class="fa fa-bell"></i>

          <span>Whatsapp Notification
            <span class="fa-stack fa-1x">

           
            <span style=" position: relative;
            margin-top: -60%;" class="badge">
          <?php
              $result=mysql_query("SELECT count(*) as total from chat_bot where status = 0  ");
                                          $data=mysql_fetch_assoc($result);
        echo $data['total'];

         ?>

        </span>
          </span>
        </a>
      </li>


        <li class="treeview">
        <a href="lead_add.php">
          <i class="fa fa-plus"></i>
          <span>Add New Lead</span>
        </a>
      </li>
	  
	 <?php if(has_permissions('manage_all_raw_leads')){?>
	      <li class="treeview">
        <a href="raw_leads.php?p=1">
          <i class="fa fa-user"></i>
          <span>All Lead Data
        </span>
          </span>
        </a>
      </li>
	 <?php } ?>
	 
	  
	  
    
    <li class="treeview">
        <a href="lead.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage All Leads
            <!--  <i class="fa fa-bell">2</i> -->
            
        </span>


              <!--  $result=mysql_query("SELECT count(*) as total from chat_bot where status = 0  and customer_id = '".mysql_real_escape_string($rowtrans['contact'])."' ");
                                $data=mysql_fetch_assoc($result);

                                // echo $rowtrans['contact'];

                                if($data['total'] > 0){

 -->


          </span>
        </a>
      </li>

      <li class="treeview">
        <a href="qualified-lead.php?p=1">
          <i class="fa fa-user"></i>
          <span>Qualified Leads</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="lead_assign.php?p=1">
          <i class="fa fa-user"></i>
          <span>Lead Distribution</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="track_followup.php?p=1">
          <i class="fa fa-user"></i>
          <span>Pending Followup</span>
        </a>
      </li>
    
     <li class="treeview">
        <a href="#">
          <i class="fa fa-shopping-cart"></i>
          <span>Manage Quotation</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>
         
         <ul class="treeview-menu">
            <li><a href="generate_quote.php"><i class="fa fa-circle-o"></i> Generate New Quote</a></li>
            <li><a href="quotation_list.php?p=1"><i class="fa fa-circle-o"></i> Manage All Quotes</a></li>
            <li><a href="services.php?p=1"><i class="fa fa-circle-o"></i> Service Description</a></li>
            <li><a href="product_list.php?p=1"><i class="fa fa-circle-o"></i> Product Description</a></li>
            <li><a href="category_list.php?p=1"><i class="fa fa-circle-o"></i> Category Description</a></li>
            <li><a href="quotation_template.php?p=1"><i class="fa fa-circle-o"></i> Quotation Template</a></li>
           
          </ul>
         
      </li>
    <li class="treeview">
          <a href="#">
            <i class="fa fa-files-o"></i>
            <span>Task Management</span>
            <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li><a href="add_task.php?p=1"><i class="fa fa-circle-o"></i> Add New Task</a></li>
            <li><a href="manage_task.php?p=1"><i class="fa fa-circle-o"></i> Manage Tasks</a></li>
           
          </ul>
        </li>
	  <li class="treeview"><a href="location_tracking.php?p=1"><i class="fa fa-circle-o"></i> 
                <span>  Track My Location</span></a></li>
<!--    <li class="treeview">S
        <a href="add_task?p=1">
          <i class="fa fa-plug"></i>
          <span>Add Task</span>
        </a>
    </li>
    <li class="treeview">
        <a href="manage_task.php?p=1">
          <i class="fa fa-line-chart"></i>
          <span>Manage Task</span>
        </a>
    </li>-->
    <li class="treeview">
        <a href="emp_target?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Targets</span>
        </a>
    </li>
	   
    <li class="treeview">
          <a href="#">
            <i class="fa fa-bar-chart"></i>
            <span>View Performance</span>
            <i class="fa fa-angle-left pull-right"></i> </a>
            <ul class="treeview-menu">
        <li><a href="ind_prf.php?p=1"><i class="fa fa-bar-chart"></i>Team Performance</a></li>
        <li><a href="dis_ind_prf.php?p=1"> <i class="fa fa-bar-chart"></i>Distr.Performance</a></li>
            </ul>
          </li>
      
           <li class="treeview">
        <a href="ana_rpts.php">
          <i class="fa fa-bar-chart"></i><span>Analytical Reports</span>
        </a>
      </li>
      
      <li class="treeview">
          <a href="#">
            <i class="fa fa-shopping-cart"></i>
            <span>Manage Orders</span>
            <i class="fa fa-angle-left pull-right"></i> </a>
            
          <ul class="treeview-menu">            
             <li><a href="neworder.php"><i class="fa fa-plus"></i>Request Order</a></li>
             <li><a href="trackorder.php?p=1"><i class="fa fa-shopping-cart"></i>Track Your Orders </a></li>
      
            </ul>
      </li>
      
            <li class="treeview">
        <a href="lead_log.php?p=1">
          <i class="fa fa-cubes"></i><span>All Followup Logs</span>
        </a>
      </li>
    
    
    
      
    

    

      
    
	  
	
     
   <!--- 
      <li><a href="settings.php"><i class="fa fa-gears"></i>Settings</a></li>
    -->
	  <!--
	  <li class="treeview">
        <a href="activity_logs.php">
          <i class="fa fa-server"></i><span>Activity Logs</span>
        </a>
      </li>
	  -->
	  <li class="treeview">
        <a href="api_plug.php">
          <i class="fa fa fa-plug"></i><span>Developer APIs</span>
        </a>
      </li>

  </ul>
</section>
  <!-- /.sidebar -->
</aside>