 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
  $comp_logo = $row_currency['company_logo']; 
//$comp_logo = str_replace('../', '', $comp_logo1);
 $url2 = "//".$_SERVER['HTTP_HOST']."/admin/".$comp_logo;
 $page_link = "//".$_SERVER['HTTP_HOST']."/admin/support/";
?>
      <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $url2; ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
          <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,19); ?></p>
        
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header"><b style="font-size:16px;">Service Desk</b></li>
      <li class="treeview">
        <a href="<?php echo $page_link; ?>index.php">
          <i class="fa fa-dashboard"></i> <span>Service Dashboard</span> 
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
        <a href="#" onclick="openTicket()">
          <i class="fa fa-plus"></i>
          <span>Open New Ticket</span>
        </a>
      </li>
    
    
    
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>list_ticket.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Tickets</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="<?php echo $page_link; ?>list_ticket2.php?p=1">
          <i class="fa fa-user"></i>
          <span>Recovery</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>ticket_lead_list.php?p=1">
          <i class="fa fa-user"></i>
          <span>Recovery leads</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>revenue_due.php?p=1">
          <i class="fa fa-user"></i>
          <span>Revenue Dues</span>
        </a>
      </li>
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>milestone_adjustment.php?p=1">
          <i class="fa fa-user"></i>
          <span>Settlement Pannel</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>milestone_activity_logs.php?p=1">
          <i class="fa fa-user"></i>
          <span>Milestone Activity Logs</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>milestone_dues.php?p=1">
          <i class="fa fa-user"></i>
          <span>Milestone Dues</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>final_payment_dues.php?p=1">
          <i class="fa fa-user"></i>
          <span>Final Dues</span>
        </a>
      </li>
  
    <li class="treeview">
        <a href="<?php echo $page_link; ?>follow_up_listing_new.php?p=1">
          <i class="fa fa-user"></i>
          <span>Next Follow Up </span>
        </a>
      </li>


 <li class="treeview">
        <a href="#">
          <i class="fa fa-envelope-o"></i>
          <span>Manage ROS Process</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">       
        <li class="treeview">
        <a href="<?php echo $page_link; ?>template_stage.php">
          <i class="fa fa-quote-right"></i>
          <span>Stage Templates</span>
        </a>
      </li>
       <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage-2 Input Master</span>
        </a>
      </li>

       <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_master_stage3.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage-3 Input Master</span>
        </a>
      </li>

       <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage3_details.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage-3 Input Details</span>
        </a>
      </li>

        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_status_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage Status Master</span>
        </a>
      </li>

        <li class="treeview">
        <a href="<?php echo $page_link; ?>activity_logs.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage Status Logs</span>
        </a>
      </li>

        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage1_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage 1 Master</span>
        </a>
      </li>


        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage2_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage 2 Master</span>
        </a>
      </li>


        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage3_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage 3 Master</span>
        </a>
      </li>



        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage4_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage 4 Master</span>
        </a>
      </li>


        <li class="treeview">
        <a href="<?php echo $page_link; ?>letter_stage5_master.php?p=1">
          <i class="fa fa-file"></i>
          <span>Stage 5 Master</span>
        </a>
      </li>

         </ul>
      </li>






      <li class="treeview">
        <a href="<?php echo $page_link; ?>chat/chat.php">
          <i class="fa fa-comments-o"></i>
          <span>Rapid Action Chat</span>
        </a>
      </li>
      <li class="treeview">
        <a href="<?php echo $page_link; ?>admin_chat.php">
          <i class="fa fa-comments-o"></i>
          <span>View Team Chat</span>
        </a>
      </li>
      <!--
	  <li class="treeview">
        <a href="chat/chat.php">
          <i class="fa fa-comment-o"></i>
          <span>Chat</span>
        </a>
      </li>
	  -->
    
    
   
<!--     <li class="treeview">
        <a href="<?php echo $page_link; ?>add_contract.php">
          <i class="fa fa-plus"></i> <span>Add New AMC</span> 
         - <i class="fa fa-angle-left pull-right"></i>  
        </a>
         </li>-->
     <li class="treeview">
    <a href="<?php echo $page_link; ?>amc-dues.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Add New AMC</span>
    </a></li>
    <li class="treeview">
    <a href="<?php echo $page_link; ?>list_contract.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Manage AMC</span>
    </a></li>
   
    <li class="treeview">
    <a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Manage AMC Dues</span>
    </a></li>
    
       
    
      <li class="treeview">
        <a href="<?php echo $page_link; ?>customers.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Customers</span>
        </a>
      </li>
	  
	  
      <li class="treeview">
        <a href="<?php echo $page_link; ?>banking_ticket_update.php?p=1">
          <i class="fa fa-user"></i>
          <span>Bank Transactions</span>
        </a>
      </li>
	  
      <li class="treeview">
        <a href="<?php echo $page_link; ?>services.php?p=1">
          <i class="fa fa-rocket"></i>
          <span>Manage Services</span>
        </a>
      </li>
   <!--- 
     <li class="treeview">
              <a href="vconnect.php">
                <i class="fa fa-share-alt"></i>
                <span>Email/SMS Alerts</span>
              </a>
            </li>
    --->

     <li class="treeview">
        <a href="#">
          <i class="fa fa-file"></i>
          <span>Manage Agreement</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>


        
			<ul class="treeview-menu">       
			  <li class="treeview">
				<a href="<?php echo $page_link; ?>sla.php">
				  <i class="fa fa-circle-o"></i> 
				  <span>Update Agreement</span>
				</a>
			  </li>

			   <li class="treeview">
				<a href="<?php echo $page_link; ?>agreement_list.php?p=1">
				  <i class="fa fa-circle-o"></i>
				  <span>Agreement List</span>
				</a>
			  </li>
			   <li class="treeview">
				<a href="<?php echo $page_link; ?>muds_fee_correction.php?p=1">
				  <i class="fa fa-circle-o"></i>
				  <span>Muds Fee Correction</span>
				</a>
			  </li>
			</ul>

      <li class="treeview">
        <a href="<?php echo $page_link; ?>template.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Manage Templates</span>
        </a>
      </li>
	  
	  
	  
      <li class="treeview">
        <a href="<?php echo $page_link; ?>agreement_template.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Agreement Templates </span>
        </a>
      </li>
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>quotation_service_category.php?p=1">
          <i class="fa fa-file-text-o"></i>
          <span>Sub Service Master</span>
        </a>
      </li>
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>quotation_service_master.php?p=1">
          <i class="fa fa-clipboard"></i>
          <span>Package Master</span>
        </a>
      </li>
	  
      <li class="treeview">
        <a href="<?php echo $page_link; ?>milestones.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Milestone Stage Master</span>
        </a>
      </li>


     


   <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_link; ?>email_template_stage.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Email Template</span>
        </a>
      </li>

      
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_link; ?>help_desk_status.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Analytical Reports</span>
        </a>
      </li>
	  
	  
     <li class="treeview">
        <a href="#">
          <i class="fa fa-file"></i>
          <span>Policy Update lists</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>


        
			<ul class="treeview-menu">       
			  <li class="treeview">
				<a href="<?php echo $page_link; ?>update_policy_eligible_ticket.php">
				  <i class="fa fa-circle-o"></i> 
				  <span>Eligble Tickets</span>
				</a>
			  </li>

			   <li class="treeview">
				<a href="<?php echo $page_link; ?>policy_customer_wise.php?p=1">
				  <i class="fa fa-circle-o"></i>
				  <span>Stored Eligible Customers</span>
				</a>
			  </li>
			   <li class="treeview">
				<a href="<?php echo $page_link; ?>email_history_test.php?p=1">
				  <i class="fa fa-circle-o"></i>
				  <span>Email Report</span>
				</a>
			  </li>
			</ul>
      </li>
  <!---  <li class="treeview">
        <a href="settings.php">
          <i class="fa fa-gears"></i>
          <span>Support Settings</span>
        </a>
      </li>  -->
  </ul>
</section>
  <!-- /.sidebar -->
</aside>


<div style="height: auto;" class="content-wrapper">
  <section class="navbar-custom-menu1 menu-landscape col-md-12 col-xs-12" id="sidebar_width">
    <ul class="nav navbar-nav">
     
      <!-------------->
      <li id="menu1" class="menu_cstm <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
      <li id="menu2" class="menu_cstm <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_ticket.php?p=1">Tickets</a></li>
      <li id="menu3" class="menu_cstm <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>chat/chat.php">RAC</a></li>
      <li id="menu4" class="menu_cstm <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>admin_chat.php">Team Chat</a></li>
      <li id="menu5" class="menu_cstm <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_contract.php?p=1">AMC Contract</a></li>
      <li id="menu6" class="menu_cstm <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">AMC Dues</a></li>
      <li id="menu7" class="menu_cstm <?php if($menu_active == 'customers'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>customers.php?p=1">Customers</a></li>
      <li id="menu8" class="menu_cstm <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>help_desk_status.php?p=1">Reports</a></li>
      <li id="menu9" class="menu_cstm <?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>cdr.php?p=1">CDR</a></li>
      <li id="menu10" class="menu_cstm <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>template.php?p=1">Templates</a></li>
      <li id="menu11" class="menu_cstm <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>sla.php">SLA</a></li>
      <li id="menu12" class="menu_cstm <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>services.php?p=1">Services</a></li>
      <li id="menu13" class="menu_cstm"><a href="#" onclick="openTicket()">Open Ticket</a></li>
      <li id="menu14" class="menu_cstm <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>amc-dues.php?p=1">Add AMC</a></li>
      
      
      
      
      <li class="icon_menu_right">
          <span class="other_menu" onclick="otherMenuDiv()"><i class="fa fa-ellipsis-v"></i></span>
          <div class="search_icon_div" id="other_menu_div">
            <ul class="list-unstyled">

              <!--<li id="menu1_1" class=" <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
              <li id="menu1_2" class=" <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_ticket.php?p=1">Tickets</a></li>
              <li id="menu1_3" class=" <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>chat/chat.php">RAC</a></li>
              <li id="menu1_4" class=" <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>admin_chat.php">Team Chat</a></li>
              <li id="menu1_5" class=" <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_contract.php?p=1">AMC Contract</a></li>
              <li id="menu1_6" class=" <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">AMC Dues</a></li>
              <li id="menu1_7" class=" <?php if($menu_active == 'customers'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>customers.php?p=1">Customers</a></li>
              <li id="menu1_8" class=" <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>help_desk_status.php?p=1">Reports</a></li>
              <li id="menu1_9" class=" <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>cdr.php?p=1">CDR</a></li>
              <li id="menu1_10" class=" <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>template.php?p=1">Templates</a></li>
              <li id="menu1_11" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>sla.php">SLA</a></li>
              <li id="menu1_12" class=" <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>services.php?p=1">Services</a></li>
              <li id="menu1_13" class=""><a href="#" onclick="openTicket()">Open Ticket</a></li>
              <li id="menu1_14" class=" <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>amc-dues.php?p=1">Add AMC</a></li>-->


              <li id="menu1_1" class=" <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
              <li id="menu1_2" class=" <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_ticket.php?p=1">Tickets</a></li>
              <li id="menu1_3" class=" <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>chat/chat.php">RAC</a></li>
              <li id="menu1_4" class=" <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>admin_chat.php">Team Chat</a></li>
              <li id="menu1_5" class=" <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_contract.php?p=1">AMC Contract</a></li>
              <li id="menu1_6" class=" <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">AMC Dues</a></li>
              <li id="menu1_7" class=" <?php if($menu_active == 'customers'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>customers.php?p=1">Customers</a></li>
              <li id="menu1_8" class=" <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>help_desk_status.php?p=1">Reports</a></li>
              <li id="menu1_9" class=" <?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>cdr.php?p=1">CDR</a></li>
              <li id="menu1_10" class=" <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>template.php?p=1">Templates</a></li>
              <li id="menu1_11" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>sla.php">SLA</a></li>
              <li id="menu1_12" class=" <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>services.php?p=1">Services</a></li>
              <li id="menu1_13" class=""><a href="#" onclick="openTicket()">Open Ticket</a></li>
              <li id="menu1_14" class=" <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>amc-dues.php?p=1">Add AMC</a></li>

              
            </ul>
          </div>
      </li>
    </ul>
    
  </section>


  <section class="addTicketPage" id="addTicketPage">
    <?php include_once('add_ticket.php'); ?>
  </section>


  <script type="text/javascript">
  function otherMenuDiv(){
    var x = document.getElementById("other_menu_div");
    if (x.style.display === "block") {
      $("#other_menu_div").slideUp("slow");
    } else {
      $("#other_menu_div").slideDown("slow");
    }
  }

  function openTicket(){
    var x = document.getElementById("addTicketPage");
    if (x.style.display === "block") {
      $("#addTicketPage").slideUp("slow");
    } else {
      $("#addTicketPage").slideDown("slow");
    }
  }
  </script>

  <script type="text/javascript">
      /*var sidebarWidth = document.getElementById('sidebar_width').clientWidth;
      var totalItem = Math.ceil((sidebarWidth / 160));
      for (var i = 1; i < totalItem; i++) {
        document.getElementById("menu1_"+i).style.display = "none";
        document.getElementById("menu"+i).style.display = "inline-block";
      }
      */

      var sidebarWidth = document.getElementById('sidebar_width').clientWidth;
      var totalItem = Math.ceil((sidebarWidth / 120));
      var max_width = Math.ceil((100 / totalItem));
      var max_width1 = (max_width - 1);
      for (var i = 1; i < totalItem; i++) {
        document.getElementById("menu1_"+i).style.display = "none";
        document.getElementById("menu"+i).style.display = "block";
        var pObj = document.getElementById ("menu"+i);
        pObj.style.maxWidth = max_width1 + "%";
      }
  </script>