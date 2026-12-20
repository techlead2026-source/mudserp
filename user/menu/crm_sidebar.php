<!-- Left side column. contains the logo and sidebar -->
<?php $page_link = "https://".$_SERVER['HTTP_HOST']."/user/"; ?>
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
            <li class="header"><b style="color:white; font-size:16px;">Manage Admin Setup</b></li>
            <li class="treeview">
              <a href="<?php echo $page_link;?>/index.php">
                <i class="fa fa-dashboard"></i> <span>Admin Dashboard</span> 
              </a>
            </li>
        
          <!----
              <li class="treeview">
              <a href="license-info.php">
                <i class="fa fa-server"></i> <span>View License Info</span> 
              </a>
            </li>   --->
          
         
          
          
      <!-------    
          <li class="treeview">
              <a href="<?php echo $page_link;?>/users.php?p=1">
                <i class="fa fa-user"></i>
                <span>User Management</span>
              </a>
            </li>   ---->
            
<!--         <li class="treeview">
            <a href="<?php echo $page_link;?>/accounts/sales.php?p=1">
                <i class="fa fa-leaf"></i><span> Manage GST Invoice</span>
                </span>
            </a>   </li>-->
    <!---        <ul class="treeview-menu">
                <li><a href="<?php echo $page_link;?>/accounts/invoice.php?p=1"><i class="fa fa-plus-circle"></i> Generate Invoice</a></li>
                <li><a href="<?php echo $page_link;?>/accounts/sales.php?p=1"><i class="fa fa-plus-circle"></i> Manage Invoices</a></li>
            </ul>
        </li>      --->
   <!----         <li class="treeview">
        <a href="<?php echo $page_link;?>/accounts/invoice.php">
          <i class="fa fa-file"></i>
          <span>Generate Invoice</span>
        </a>
      </li>
       <li class="treeview">
        <a href="<?php echo $page_link;?>/accounts/sales.php?p=1">
          <i class="fa fa-file"></i>
          <span>Manage Invoices</span>
        </a>
      </li>   --->
       <li class="treeview">
            <a href="<?php echo $page_link;?>/accounts/proforma_sales.php?p=1">
                <i class="fa fa-leaf"></i><span> Proforma Invoice</span>
             <!--   <span class="pull-right-container">  -->
               <!---     <i class="fa fa-angle-left pull-right"></i> -->
                </span>
            </a>  </li>
    <!---        <ul class="treeview-menu">
                <li><a href="<?php echo $page_link;?>/accounts/proforma_invoice.php?p=1"><i class="fa fa-plus-circle"></i> Generate Proforma</a></li>
                <li><a href="<?php echo $page_link;?>/accounts/proforma_sales.php?p=1"><i class="fa fa-plus-circle"></i> Manage Proforma</a></li>
            </ul>
        </li>  -->
          
<!--          <li class="treeview">
              <a href="user_security.php?p=1">
                <i class="fa fa-shield"></i>
                <span>User Privilege</span>
              </a>
            </li>
          
           <li class="treeview">
              <a href="services.php?p=1">
                <i class="fa fa-wrench"></i> <span>Manage Services</span> 
              </a>
            </li>   -->
          
           
          <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/lead.php">  
          <i class="fa fa-user"></i>
          <span>Lead Management</span>
         
        </a>   </li>

        <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/qualified-lead.php">  
          <i class="fa fa-user"></i>
          <span>Qualified Lead </span>
         
        </a>   </li>
      
    <!---    <ul style="display: none;" class="treeview-menu menu-open">
		<li class="treeview">
        <a href="lead_add.php">
          <i class="fa fa-plus"></i>
          <span>Add New Lead</span>
        </a>
      </li>
    
    <li class="treeview">
        <a href="lead.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage All Leads</span>
        </a>
      </li><li class="treeview">
        <a href="track_followup.php?p=1">
          <i class="fa fa-user"></i>
          <span>Track Follow ups</span>
        </a>
      </li>
      
      </ul>   -->
    
    <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/track_followup.php?p=1">
          <i class="fa fa-user"></i>
          <span>Pending Follow ups</span>
        </a>
      </li>
      
      </li>
      <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/lead_assign.php?p=1">
          <i class="fa fa-user"></i>
          <span>Lead Distribution</span>
        </a>
      </li>
      
      <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/quotation_list.php?p=1">
          <i class="fa fa-file"></i>
          <span>Manage Quotation</span>
        </a>
      </li>
      
       <li class="treeview">
              <a href="<?php echo $page_link;?>/lead/customers.php?p=1">
                <i class="fa fa-user"></i> <span>Manage Customers</span> 
              </a>
            </li>
      
      
      <li class="treeview">
          <a href="<?php echo $page_link;?>/lead/manage_task.php?p=1">
            <i class="fa fa-files-o"></i>
            <span>Task Management</span>
        <!---    <i class="fa fa-angle-left pull-right"></i>  -->
          </a>  </li>
     <!--     <ul class="treeview-menu">
            <li><a href="add_task.php?p=1"><i class="fa fa-circle-o"></i> Add New Task</a></li>
            <li><a href="manage_task.php?p=1"><i class="fa fa-circle-o"></i> Manage Tasks</a></li>
           
          </ul>
        </li>  -->
	  <li class="treeview"><a href="<?php echo $page_link;?>/lead/location_tracking.php?p=1"><i class="fa fa-circle-o"></i> 
                <span>  Track My Location</span></a></li>
        
        <li class="treeview">
        <a href="">  
          <i class="fa fa-quote-right"></i>
          <span>Team Performance</span>
         <i class="fa fa-angle-left pull-right"></i>
        </a>
      
        <ul style="display: none;" class="treeview-menu menu-open">
		 
      <li class="treeview">
              <a href="<?php echo $page_link;?>/lead/emp_target?p=1">
                <i class="fa fa-user"></i>
                <span>Manage Targets</span>
              </a>
      </li>
	   
        <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/ind_prf.php?p=1">
          <i class="fa fa-bar-chart"></i><span>Achieved Target</span>
        </a>
      </li>
      </ul>
      
      </li>
        
         <li class="treeview">
             <?php     
           if(($ac_type =='free')){
              ?><a href="<?php echo $page_link;?>/lead/analy_rpts.php?p=1"><?php		  
           }else{ ?>
        <a href="<?php echo $page_link;?>/lead/ana_rpts.php?p=1">
           <?php } ?>
          <i class="fa fa-server"></i><span>Analytical Reports</span>
        </a>
      </li>
      
      <li class="treeview">
        <a href="<?php echo $page_link;?>/lead/api_plug.php">
          <i class="fa fa fa-plug"></i><span>Developer APIs</span>
        </a>
      </li>
      
       <li class="treeview">
                <a href="<?php echo $page_link;?>logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span >Log Out</span>
                </a>
                </li>
<!--      <li class="treeview">
        <a href="">  
          <i class="fa fa-quote-right"></i>
          <span>Generate GST Invoice</span>
         <i class="fa fa-angle-left pull-right"></i>
        </a>
      
        <ul style="display: none;" class="treeview-menu menu-open">
	 
	 
      </ul>
      
      </li>-->
      
<!--          <li class="treeview">
              <a href="distributors.php?p=1">
                <i class="fa fa-user"></i>
                <span>Manage Distributor</span>
              </a>
            </li>
          
            <li class="treeview">
              <a href="vendors.php?p=1">
                <i class="fa fa-male"></i> <span>Manage Vendors</span> 
              </a>
            </li>-->
           
			
           
            
            
			
			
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
            
        </ul></section>
        <!-- /.sidebar -->
      </aside>