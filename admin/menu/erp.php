
  
  <?php include 'common_function.php';?>
 <!--<script src="//adminlte.io/themes/AdminLTE/dist/js/adminlte.min.js"></script>-->
<body class="<?php echo $theme_set_d =theme_set($db,$_SESSION['company_id']); ?>  sidebar-mini"> 

<!--<style>
#loader{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.5);

    z-index:999999;
}
.loader-spinner{
    position:absolute;
    top:50%;
    left:50%;
    width:60px;
    height:60px;
    margin:-30px 0 0 -30px;
    border:6px solid #ddd;
    border-top:6px solid #007bff;
    border-radius:50%;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    100%{transform:rotate(360deg);}
}
</style>
<div id="loader">
    <div class="loader-spinner"></div>
</div>-->

    <div class="wrapper">
<?php 
//echo $page_link."KKR#4";
$main_url=array('https://app.goodpickborg.com');
                       $visited_url=$_SERVER['HTTP_HOST'];
                       
                       $page_link =$c_base_url_live; //"https://".$visited_url;?>
      <header class="main-header">
        <!-- Logo -->
        <a class="logo" href="<?php echo $page_link;?>/admin/index.php">
          <!-- mini logo for sidebar mini 50x50 pixels -->
                   <?php 


      

            // if(in_array('https://'.$visited_url,$main_url))
                   
            if(1==1)
            { ?>

                        <span class="logo-mini">Muds</span>
                        <span class="logo-lg"><b>MUDS ERP</b></span>
            <?php }
            else{ ?>
<!--                 <span class="logo-mini">XYZ</span> -->
                <!-- logo for regular state and mobile devices -->
                <?php
                                $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                                $result = mysql_query($query, $db) or die (mysql_error($db));
                                $row= mysql_fetch_assoc($result);
                              
                ?>
                <span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>
            <?php } ?>
<!--          <span class="logo-mini">BORG</span>
           logo for regular state and mobile devices 
          <span class="logo-lg"><b>BORG SUITE </b></span>-->
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
           <span class="sr-only">Toggle navigation</span>  
          <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span> 
          </a>  
          <div class="navbar-custom-menu pull-left main_menu">
            <ul class="nav navbar-nav">
                <?php
                $qrytransv_mu="select * from select_module where company_id='".$_SESSION['company_id']."'";
                $rstransv_mu = mysql_query($qrytransv_mu, $db) or die (mysql_error($db));
                $rowre_mu = mysql_fetch_assoc($rstransv_mu); 
                if($rowre_mu){

                  $user_id = $_SESSION['user_id'];
                  
                  if ($user_id == "MMPL" or $user_id == "mmpl" or $user_id == "Mmpl" ) {
                    if($rowre_mu['re'] =='Yes'){ 
                       ?> <li><a href="<?php echo $page_link."/admin/";?>research/index.php"> Research  </a></li><?php 
                    }
                  }


                     if($rowre_mu['ms'] =='Yes'){ 
                       ?> <li><a href="<?php echo $page_link."/admin/";?>lead/index.php"> Marketing & Sales</a></li><?php 
                    } 
                    if($rowre_mu['af'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/admin/";?>accounts/index.php"> Accounts Book</a></li><?php  
                    } 
                    if($rowre_mu['sd'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/admin/";?>support/index.php"> Service Desk</a></li><?php  
                    } 
                    if($rowre_mu['iss'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/admin/";?>inventory/index.php"> Inventory & SCM</a></li><?php  
                    } 
                    if($rowre_mu['hr'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/admin/";?>hr/index.php"> Human Resource</a></li><?php  
                    } 
					?>
					<li><a href="<?php echo $page_link."/admin/";?>alerts/index.php">Push Alert</a></li>
					
					<li><a href="<?php echo $page_link."/admin/";?>reports/index.php">MIS Report</a></li>
					
					<?php
                    if($rowre_mu['task_s'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/task/";?>index.php"> Task Force</a></li><?php  
                    } 
                   $before_dis_gst= $rowre_mu['gst_dis'] ;
                }else{
                    $before_dis_gst='No';
                ?>
              <!-- Messages: style can be found in dropdown.less-->
             <li><a href="<?php echo $page_link."/admin/";?>lead/index.php"> Marketing & Sales</a></li>
                <li><a href="<?php echo $page_link."/admin/";?>accounts/index.php"> Accounts Book</a></li>
                <li><a href="<?php echo $page_link."/admin/";?>support/index.php"> Service Desk</a></li>
                <li><a href="<?php echo $page_link."/admin/";?>inventory/index.php"> Inventory & SCM</a></li>
                <li><a href="<?php echo $page_link."/admin/";?>hr/index.php"> Human Resource</a></li>
                <li><a href="<?php echo $page_link."/task/";?>index.php"> Task Force</a></li>
                <?php }?>
            </ul>
          </div>
          <div class="navbar-custom-menu pull-right">
            <ul class="nav navbar-nav">
            <!--              <li class="dropdown messages-menu">
                <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-cubes"></i>
                  <span class="title" style="color:white; font-weight:bold;">Select Module</span>
          <i class="fa fa-caret-down"></i>
                </a>
                <ul class="dropdown-menu">
                    
                  <li>
                     inner menu: contains the actual data 
                    <div style="position: relative; overflow: hidden; width: auto; height: 216px;" class="slimScrollDiv"><ul style="overflow: hidden; width: 100%; height: 216px;" class="menu">
                      <li><a href="lead/index.php"><i class="fa fa-hand-o-up label-danger"></i>Marketing & Sales</a></li>
                      <li><a href="accounts/index.php"><i class="fa fa-pencil label-success"></i>Accounting</a></li>
                      <li><a href="support/index.php"><i class="fa fa-clipboard label-warning"></i>Support Desk</a></li>
                      <li><a href="inventory/index.php"><i class="fa fa-file-text-o label-info"></i>Inventory & SCM</a></li>
                      <li><a href="hr/index.php"><i class="fa fa-user-plus label-success"></i>Human Resource</a></li>
                    </ul><div style="background: rgb(0, 0, 0) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: block; border-radius: 7px; z-index: 99; right: 1px;" class="slimScrollBar"></div><div style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 0.2; z-index: 90; right: 1px;" class="slimScrollRail"></div></div>
                  </li>
                </ul>
              </li>-->
              <!-- Notifications: style can be found in dropdown.less -->
              
              <!-- Tasks: style can be found in dropdown.less -->
<!--              <li class="dropdown tasks-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-building"></i>
                  <span class="title" style="color:white; font-weight:bold;">Company List</span>
                </a>
                <ul class="dropdown-menu company-info">
                  <li>
                     inner menu: contains the actual data 
                    <div style="position: relative; overflow: hidden; width: auto; height: 200px;" class="slimScrollDiv"><ul style="overflow: hidden; width: 100%; height: 200px;" class="menu">
                      <li><a href=""><i class="fa fa-plus label-success"></i>Add New Company</a></li>
                      <li><a href=""><i class="fa fa-building label-info"></i>Company Name</a></li>
                      <li><a href=""><i class="fa fa-building label-info"></i>Company Name</a></li>
                      <li><a href=""><i class="fa fa-building label-info"></i>Company Name</a></li>
                    </ul><div style="background: rgb(0, 0, 0) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: block; border-radius: 7px; z-index: 99; right: 1px;" class="slimScrollBar"></div><div style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 0.2; z-index: 90; right: 1px;" class="slimScrollRail"></div></div>
                  </li>
                </ul>
              </li>-->
              <!-- User Account: style can be found in dropdown.less -->





                 <li class="dropdown messages-menu">
        <a href="lead/lead_whatsapp_chat.php?p=1">
          <i class="fa fa-bell"></i>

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
            
              <li class="dropdown messages-menu">
                <a class="profile_icon" aria-expanded="false" hr
                ef="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-plus"></i>
                </a> 
                 
                <ul class="dropdown-menu">
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>lead/lead_add.php">
                        <i class="fa fa-plus"></i> <span>Add New Lead</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>lead/neworder.php">
                        <i class="fa fa-plus"></i> <span>Request Order</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/invoice.php">
                        <i class="fa fa-plus"></i> <span>Generate Invoice</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/proforma_invoice.php?p=1">
                        <i class="fa fa-plus"></i> <span>Generate Proforma Invoices</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/po_invoice.php?p=1">
                        <i class="fa fa-plus"></i> <span>Generate PO Out</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/purchase_po_invoice.php?p=1">
                        <i class="fa fa-plus"></i> <span>Generate PO IN</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/expenses_add.php?p=1">
                        <i class="fa fa-plus"></i> <span>Add Expenses</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/fixed_asset_add.php?p=1">
                        <i class="fa fa-plus"></i> <span>Add Fixed Assets</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/borrowing_add.php?p=1">
                        <i class="fa fa-plus"></i> <span>Add Bank Transactions</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>accounts/banking_ob.php?p=1">
                        <i class="fa fa-plus"></i> <span>Add Finance and Opening</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="#" onclick="openTicket()">
                        <i class="fa fa-plus"></i> <span>Open New Ticket</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>support/amc-dues.php?p=1">
                        <i class="fa fa-plus"></i> <span>Add New AMC</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="#" onclick="openTemplate()">
                        <i class="fa fa-plus"></i> <span>Add New Template</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>inventory/add_product.php">
                        <i class="fa fa-plus"></i> <span>Add Product</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>inventory/inventory_add.php">
                        <i class="fa fa-plus"></i> <span>Add New Stock</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>inventory/out-stock.php">
                        <i class="fa fa-plus"></i> <span>Add Out Stock</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>inventory/warehouse_location_add.php">
                        <i class="fa fa-plus"></i> <span>Add New Warehouse</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>inventory/neworder.php?p=1">
                        <i class="fa fa-plus"></i> <span>Generate New Order</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>hr/add_emp.php">
                        <i class="fa fa-plus"></i> <span>Add On Roll Employee</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>hr/add_emp.php?job_type=contract">
                        <i class="fa fa-plus"></i> <span>Add Contract Employee</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>hr/add_emp.php?job_type=Trainee&p=1">
                        <i class="fa fa-plus"></i> <span>Add Trainee</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>hr/salary_add.php?p=1">
                        <i class="fa fa-plus"></i> <span>Prepare Salary</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/admin/";?>hr/apply_claim.php?p=1">
                        <i class="fa fa-plus"></i> <span>Apply Claim</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/task/";?>add_task.php">
                        <i class="fa fa-plus"></i> <span>Add New General Task</span> 
                      </a>
                    </li>
                    <li class="treeview">
                      <a href="<?php echo $page_link."/task/";?>checklist-task.php">
                        <i class="fa fa-plus"></i> <span>Add New Checklist Task</span> 
                      </a>
                    </li>
                </ul>
              </li>

              <?php if($_SESSION['level'] = 'admin'){ ?>
              <li><a class="profile_icon" href="<?php echo $page_link."/admin/";?>buy_license.php" target="_blank"><i class="fa fa-shopping-bag"></i> </a></li>
              <?php } ?>
              
              <li class="dropdown messages-menu">
                <a class="profile_icon" aria-expanded="false" hr
                ef="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-cog"></i>
                  <!--<span class="title" style="font-weight:bold;">Profile Setting</span>
          <i class="fa fa-caret-down"></i>-->
                </a> 
                 
                <ul class="dropdown-menu">
              
      
              
           <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>my_profile.php">
                <i class="fa fa-pencil-square-o label-info"></i> <span>Profile Management</span> 
              </a>
            </li>
       
             
<!--             <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>custom_dashboard.php">
                <i class="fa fa-gears label-danger"></i> <span>Custom Dashboard</span> 
              </a>
            </li> -->
             <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>sales_setup.php">
                <i class="fa fa-pencil label-warning"></i> <span>Custom Setup Options</span> 
              </a>
            </li>  
             <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>emp_lead_assign.php">
                <i class="fa fa-pencil label-warning"></i> <span>Employees Auto Lead Assign</span> 
              </a>
            </li>  
         <!---    <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>customer_setup.php">
                <i class="fa fa-pencil label-warning"></i> <span>Custom Customer Setup Options</span> 
              </a>
            </li>  --->
            
            <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>lead_settings.php">
                <i class="fa fa-gears label-danger"></i> <span>Module Settings</span> 
              </a>
            </li>
			
			 <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>task_category.php">
                <i class="fa fa-gears label-danger"></i> <span>Task Category Master</span> 
              </a>
            </li>
			
			<li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>task_notify.php">
                <i class="fa fa-gears label-danger"></i> <span>Email Templates for task update's</span> 
              </a>
            </li>
			
			<li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>wa_task_notify.php">
                <i class="fa fa-gears label-danger"></i> <span>WA Templates for task update's</span> 
              </a>
            </li>
			
			 <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>task_status_master.php">
                <i class="fa fa-gears label-danger"></i> <span>Task Status & Color Code Master</span> 
              </a>
            </li>
			
			 <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>facebook_integration.php">
                <i class="fa fa-gears label-danger"></i> <span>Facebook Integration</span> 
              </a>
            </li>
			
			  <li  class="treeview">
          <a href="<?php echo $page_link."/admin/";?>fb_field_master.php">
              <i class="fa fa-pencil label-warning"></i> Map Facebook Custom Fields
          </a>
      </li>

            <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>ivr_settings.php">
                <i class="fa fa-gears label-danger"></i> <span>IVR Settings</span> 
              </a>
            </li>
            
      <li class="treeview">
        <a href="<?php echo $page_link."/admin/";?>set_notification_email.php">
          <i class="fa fa-envelope-o label-info"></i> <span>Set Email Notification</span>
        </a>
      </li> 

      <li class="treeview">
        <a href="<?php echo $page_link."/admin/";?>set_notification_sms.php">
          <i class="fa fa-envelope-o label-info"></i> <span>Set SMS Notification</span>
        </a>
      </li> 

      <li class="treeview">
        <a href="<?php echo $page_link."/admin/";?>leadofy_account_setting.php">
          <i class="fa fa-pencil-square-o label-info"></i> <span>Leadofy Account Setting</span>
        </a>
      </li> 
            
       <li class="treeview">
         <a href="<?php echo $page_link."/admin/hr/";?>public_settings.php?p=1">
         <i class="fa fa-shopping-cart label-success"><span></i>Payroll Settings</span>
         </a>
      </li>
	  
	    <li class="treeview">
         <a href="<?php echo $page_link."/admin/";?>document_pending_stage1.php?p=1">
         <i class="fa fa-file"><span></i>Document Pending stage1</span>
         </a>
      </li>
	  
	  <li class="treeview">
         <a href="<?php echo $page_link."/admin/";?>document_pending_stage2.php?p=1">
         <i class="fa fa-file"><span></i>Document Pending stage2</span>
         </a>
      </li>
	  
	  <li class="treeview">
         <a href="<?php echo $page_link."/admin/";?>document_pending_stage3.php?p=1">
         <i class="fa fa-file"><span></i>Document Pending stage3</span>
         </a>
      </li>
	  
	  <li class="treeview">
         <a href="<?php echo $page_link."/admin/";?>document_pending_stage4.php?p=1">
         <i class="fa fa-file"><span></i>Document Pending stage4</span>
         </a>
      </li>
	  
	  <li class="treeview">
         <a href="<?php echo $page_link."/admin/";?>document_pending_stage5.php?p=1">
         <i class="fa fa-file"><span></i>Document Pending stage5</span>
         </a>
      </li>
	  
	  
	<!--   <li class="treeview">
         <a href="<?php echo $page_link."/admin/hr/";?>incentive_conversion.php?p=1">
         <i class="fa fa-shopping-cart label-success"><span></i>Incentive Conversion</span>
         </a>
      </li>
	  
	   <li class="treeview">
         <a href="<?php echo $page_link."/admin/hr/";?>wave_off_view.php?p=1">
         <i class="fa fa-shopping-cart label-success"><span></i>Conversion Wave off Settings</span>
         </a>
      </li>-->
      
      <li  class="treeview">
          <a href="<?php echo $page_link."/admin/";?>select_sms.php">
              <i class="fa fa-pencil label-warning"></i> SMS Engine
          </a>
      </li>
	  
	
              
      <li  class="treeview">
         <a href="<?php echo $page_link."/admin/";?>select_templates.php">
             <i class="fa fa-clipboard label-success"></i> Email Engine</a></li>
             
             <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>change_password.php">
                <i class="fa fa-key label-warning"></i> <span>Change Password</span> 
              </a>
            </li>
          
            <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>change_currency.php">
                <i class="fa fa-usd label-success"></i> <span>Change Currency</span> 
              </a>
            </li>
        
          
            <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>activity_logs.php">
                <i class="fa fa-server label-info"></i> <span>View Activity Logs</span>
              </a>
            </li>
<!--            <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>activity_logs.php">
                <i class="fa fa-server label-info"></i> <span>View Activity Logs</span>
              </a>
            </li>
           -->
             <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>theme-setting.php">
                <i class="fa fa-cogs label-warning"></i> <span>Theme Setting</span>
              </a>
            </li>
			 <li class="treeview">
              <a href="<?php echo $page_link."/admin/";?>company_invoice.php">
                <i class="fa fa-file-text-o label-warning"></i> <span>Sub Company Master</span>
              </a>
            </li>
       
            <li class="treeview">
              <a href="<?php echo $page_link;?>/logout.php" > 
                <i class="fa fa-lock label-danger"></i>
                  <span >Log Out</span>
              </a>
            </li>
              
              
              
              
              </ul>
                   </li>


                <li>
                <a class="profile_icon" href="#"><svg class="Xy" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M6,8c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM12,20c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM6,20c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM6,14c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM12,14c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM16,6c0,1.1 0.9,2 2,2s2,-0.9 2,-2 -0.9,-2 -2,-2 -2,0.9 -2,2zM12,8c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM18,14c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2zM18,20c1.1,0 2,-0.9 2,-2s-0.9,-2 -2,-2 -2,0.9 -2,2 0.9,2 2,2z"></path></svg></a>
              </li>
<!--                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
                  <i class="fa fa-building"></i>
          <span class="hidden-xs" style="color:white; font-weight:bold;"><?php echo $_SESSION['company']; ?></span>
                  <i class="fa fa-caret-down"></i>
        </a>-->
<!--                <ul class="dropdown-menu user-info">
                  <li><a href="index.php"><i class="fa fa-home label-info"></i>Admin Dashboard</a></li>
                  <li><a href="my_profile.php"><i class="fa fa-pencil-square-o label-success"></i>My Profile</a></li>
                  <li><a href="change_password.php"><i class="fa fa-key label-danger"></i>Change Password</a></li>
                  <li><a href="change_currency.php"><i class="fa fa-usd label-warning"></i>Change Currency</a></li>
                  <li><a href="logout.php"><i class="fa fa-lock label-success"></i>Log Out</a></li>
                </ul>-->
             
              <!--
        <li>
                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
              </li>
        -->
            </ul>
          </div>
        </nav>
      </header>
	  
	  <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
		
		<?php 
$qry_int = "select screenshot_interval from user_task where company_id='".$_SESSION['company_id']."'";
$rs_int = mysqli_query($conn,$qry_int);
$row_int = mysqli_fetch_assoc($rs_int);

$screenshot_interval = !empty($row_int['screenshot_interval']) 
    ? $row_int['screenshot_interval'] 
    : 3;
?>
<script>
// var isDownload = false;

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('btn_download');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('dow-btn');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('dld');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('export-btn');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

</script>

<script>

// $(window).on('load', function () {
    // $('#loader').fadeOut();
// });

// $(window).on('beforeunload', function () {
    // if (!isDownload) {
        // $('#loader').show();
    // }
// });
</script>

<script>

function captureERPPage() {

    console.log("Screenshot Started : " + new Date());

    html2canvas(document.body, {
        scale: 0.7
    }).then(function(canvas) {

        let image = canvas.toDataURL("image/jpeg", 0.6);

       fetch(window.location.origin + "/admin/save_screenshot.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                image: image,
                page: window.location.href
            })
        })
        .then(response => response.text())
        .then(data => {
            console.log("Screenshot Saved :", data);
        })
        .catch(error => {
            console.log("Fetch Error :", error);
        });

    })
    .catch(error => {
        console.log("Canvas Error :", error);
    });
}

var screenshotInterval = <?php echo $screenshot_interval; ?>;

var intervalMs = screenshotInterval * 60 * 1000;

setInterval(function () {
    captureERPPage();
}, intervalMs);

// setTimeout(function () {
    // captureERPPage();
// }, 5000);

</script>
        
