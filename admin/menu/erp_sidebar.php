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
            <li class="header"><b style="font-size:16px;">Manage Admin Setup</b></li>
            <li class="treeview">
              <a href="index.php">
                <i class="fa fa-dashboard"></i> <span>Admin Dashboard</span> 
              </a>
            </li>
          
            <li class="treeview">
              <a href="customers.php?p=1">
                <i class="fa fa-user"></i> <span>Manage Customers</span> 
              </a>
            </li>     
              <li class="treeview">
              <a href="license-info.php?p=1">
                <i class="fa fa-server"></i> <span>User License Info</span> 
              </a>
            </li>
          
          <?php
           $qry_name = "select * from user where user_managment = 'Active' and sno = '".$_SESSION['user_sno']."' ";
          

                      $rs_name = mysqli_query($conn, $qry_name);
           
              $row_name = mysqli_fetch_array($rs_name);
              if($row_name){

              }else{
                ?>


          <li class="treeview">
              <a href="users.php?p=1">
                <i class="fa fa-user"></i>
                <span>  User Management</span>
              </a>
            </li>
                <?php
              }
        ?>
          
          
          
             <!--<li class="treeview"><a href="lead_mis.php"><i class="fa fa-hand-o-up" text-alignment="left"></i> Missed Dial</a></li>-->
     
            
               <li class="treeview">
              <a href="view_team_structure.php?p=1">
                <i class="fa fa-user"></i>
                <span>View Team Structure</span>
              </a>
            </li>
            
            

            <?php 
            $user_id = $_SESSION['user_id'];
             if ($user_id == "mmpl" or $user_id == 'demo' or $user_id == 'Akansha Goyal' or $user_id='K P SINGH' ) {
          ?>
            
       <li class="treeview">
              <a href="user_security.php?p=1">
                <i class="fa fa-shield"></i>
                <span> Set User Privilege</span>
              </a>
            </li>

          <?php  } ?>
            
        
            
            <li class="treeview">
              <a href="distributors.php?p=1">
                <i class="fa fa-user"></i>
                <span>Manage Distributor</span>
              </a>
            </li>
            
             <li class="treeview">
              <a href="vendors.php?p=1">
                <i class="fa fa-male"></i> <span>Manage Vendors</span> 
              </a>
            </li>
           
            
            <li class="treeview">
              <a href="services.php?p=1">
                <i class="fa fa-wrench"></i> <span>Manage Services</span> 
              </a>
            </li>


             <li class="treeview">
              <a href="script_master.php?p=1">
                <i class="fa fa-wrench"></i> <span>Manage Script</span> 
              </a>
            </li>
          
             <li class="treeview">
              <a href="department_setting.php?p=1">
                <i class="fa fa-pencil-square-o"></i> <span>Set Department</span> 
              </a>
            </li>
			
			
			<?php 
			if(logged_userdata('level') =='admin' || logged_userdata('userid') =='Borg Team' || logged_userdata('userid') =='Master User' || logged_userdata('userid') == 'K P SINGH' || logged_userdata('userid') =='Dummy User'){
			?>
				<!--<li class="treeview">
					<a href="#">
						<i class="fa fa-envelope-o"></i>
						<span>Team Incentive</span>
						<i class="fa fa-angle-left pull-right"></i>
					</a>
					<ul class="treeview-menu">       
						<li  class="treeview"><a href="user_list.php?p=1"><i class="fa fa-pencil"></i> Team Group</a></li>
						<li  class="treeview"><a href="team_incentive.php"><i class="fa fa-clipboard"></i>Team Incentive</a></li>
					</ul>
				</li>-->
			<?php 
			}
			?>
	   


            <li class="treeview">
				<a href="#">
					<i class="fa fa-envelope-o"></i>
					<span>Push Notifications</span>
					<i class="fa fa-angle-left pull-right"></i>
				</a>
        
				<ul class="treeview-menu">       


					<li  class="treeview"><a href="select_sms.php?p=1"><i class="fa fa-pencil"></i> SMS Engine</a></li>
					<li  class="treeview"><a href="stage_timer_master.php"><i class="fa fa-clipboard"></i> Stage Timer Master</a></li>

					<li  class="treeview"><a href="select_email_template.php?p=1"><i class="fa fa-envelope-o"></i> Email Engine</a></li>
					<li  class="treeview"><a href="email_triger_ros_weekly1.php?p=1"><i class="fa fa-envelope-o"></i> Weekly Email</a></li>
					<li  class="treeview"><a href="email_history.php?p=1"><i class="fa fa-plus"></i> Email History</a></li>
					<li  class="treeview"><a href="email_updates.php?p=1"><i class="fa fa-plus"></i> Email Updates</a></li>
					<li class="treeview"><a href="email_history_new.php?p=1"><i class="fa fa-plus"></i> Push Email History</a></li> 
					<li  class="treeview"><a href="add_template_whatsaap.php?p=1"><i class="fa fa-plus"></i> Template Engine</a></li>
					<li  class="treeview"><a href="select_whatsaap_template.php?p=1"><i class="fa fa-whatsapp"></i> Whatsapp Engine</a></li>
					<li  class="treeview"><a href="whatsaap_history.php?p=1"><i class="fa fa-plus"></i> Whatsapp History</a></li>

				</ul>
			</li>
  

            <li class="treeview">
        <a href="#">
          <i class="fa fa-envelope-o"></i>
          <span>Reports</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>
                    <ul class="treeview-menu">       

     <li  class="treeview"><a href="rta_customer_pending_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Customer Pending Report</a></li>
	 
	 <li  class="treeview"><a href="vr_pending_stage5_report.php?p=1"><i class="fa fa-pencil"></i> VR Pending Report</a></li>
	 
     <li  class="treeview"><a href="rta_pending_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Pending Count Report</a></li>
     <li  class="treeview"><a href="rta_query_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Query Count Report</a></li>
     <li  class="treeview"><a href="mis_report.php?p=1"><i class="fa fa-pencil"></i> MIS Count Report</a></li>
	  <li  class="treeview"><a href="email_history_report.php?p=1"><i class="fa fa-envelope-o"></i> Email Report</a></li>
	  <li  class="treeview"><a href="cp_whatsapp_report.php?p=1"><i class="fa fa-envelope-o"></i> CP Whatsapp Report</a></li>
	  <li  class="treeview"><a href="cp_whatsapp7_report.php?p=1"><i class="fa fa-envelope-o"></i> CP Whatsapp 7 Report</a></li>
	  <li  class="treeview"><a href="cp_whatsapp15_report.php?p=1"><i class="fa fa-envelope-o"></i> CP Whatsapp 15 Report</a></li>
	  <li  class="treeview"><a href="cp_whatsapp30_report.php?p=1"><i class="fa fa-envelope-o"></i> CP Whatsapp 30 Report</a></li>
	  <li  class="treeview"><a href="cp_whatsapp60_report.php?p=1"><i class="fa fa-envelope-o"></i> CP Whatsapp 60 Report</a></li>
	   <li  class="treeview"><a href="customer_pending_mis.php?p=1"><i class="fa fa-envelope-o"></i> Customer Pending MIS Report</a></li>


            </ul>




         </li>
         
       
          
        
       <!---     
            <li class="treeview">
              <a href="category_list.php?p=1">
                <i class="fa fa-wrench"></i> <span>Manage Category</span> 
              </a>
            </li>  ---->
        			
			<!----
            <li class="treeview">
              <a href="vconnect.php">
                <i class="fa fa-share-alt"></i>
                <span>Vconnect</span>
              </a>
            </li>

            <li class="treeview">
              <a href="http://support.borgsoftware.com" target="_blank">
                <i class="fa fa-download"></i> <span>Tips & Help</span>
              </a>
            </li>
    -->      
    
             <li class="dropdown user user-menu">
                <a href="logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span class="hidden-xs" style="font-weight:bold;">Log Out</span>
                </a>  </li>  
        </ul></section>
        <!-- /.sidebar -->
      </aside>