<?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo1 = $row_currency['company_logo'];   
$comp_logo = str_replace('../', '/', $comp_logo1);

$qry_currency = "select * from user where userid = '".$_SESSION['user_id']."' and  company_id='".$_SESSION['company_id']."'";
$user_data = mysql_query($qry_currency) or die (mysql_error($db));
$user_data = mysql_fetch_assoc($user_data);
$stage_master_p = $user_data['stage_master_p'];


?>
<?php 
$page_url_link = "//".$_SERVER['HTTP_HOST']."/user/support/";
$page_url = "//".$_SERVER['HTTP_HOST']."/admin/";
$comp_logo=$page_url."".$comp_logo;
?>

      <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo $comp_logo; ?>" style="min-height:30px; min-height:45px; max-width:30px; max-width:45px;" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,17); ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
      </div>
    </div>
    <!-- search form -->
    
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header"><b style="color:white; font-size:16px;">Support Desk</b></li>
      <li class="treeview">
        <a href="<?php echo $page_url_link;?>index.php">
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
    
    
    <!--
     <li class="treeview">
        <a href="#" onclick="openTicket()">
          <i class="fa fa-user"></i>
          <span>Open New Ticket</span>
        </a>
      </li>
	  -->
    
    <li class="treeview">
        <a href="<?php echo $page_url_link;?>list_ticket.php?p=1" >
          <i class="fa fa-user"></i>
          <span>Manage Ticket</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_url_link;?>followup_list.php?p=1" >
          <i class="fa fa-user"></i>
          <span>Next Follow Up</span>
        </a>
      </li>
	  
	  <li class="treeview">
        <a href="<?php echo $page_url_link;?>followup_list_n.php?p=1" >
          <i class="fa fa-user"></i>
          <span>Next Follow Up </span>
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
    <li class="treeview">
        <a href="<?php echo $page_url_link;?>chat/chat.php">
          <i class="fa fa-comments-o"></i>
          <span>Rapid Action Chat</span>
        </a>
      </li>
<!--      <li class="treeview">
        <a href="<?php echo $page_url_link;?>add_contract.php">
          <i class="fa fa-plus"></i> <span>Add AMC</span> 
         - <i class="fa fa-angle-left pull-right"></i>  
        </a>
         </li>-->
    
<!--    <li class="treeview">
    <a href="<?php echo $page_url_link;?>list_contract.php">
    <i class="fa fa-thumbs-up"></i><span>Manage AMC</span>
    </a></li>-->
     <li class="treeview">
    <a href="<?php echo $page_url_link; ?>amc-dues.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Add New AMC</span>
    </a></li>
    <li class="treeview">
    <a href="<?php echo $page_url_link; ?>list_contract.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Manage AMC</span>
    </a></li>
   
    <li class="treeview">
    <a href="<?php echo $page_url_link; ?>script_master.php?p=1">
    <i class="fa fa-thumbs-up"></i><span>Manage Script</span>
    </a></li>
	
	
	 <li class="treeview">
        <a href="<?php echo $page_link; ?>sla.php">
          <i class="fa fa-quote-right"></i>
          <span>Manage SLA</span>
        </a>
      </li>
    
     <!--<li class="treeview">
        <a href="<?php echo $page_url_link;?>customers.php?p=1">
          <i class="fa fa-user"></i>
          <span>Customers</span>
        </a>
      </li>  -->
      <li class="treeview">
        <a href="<?php echo $page_url_link;?>services.php?p=1">
          <i class="fa fa-rocket"></i>
          <span>View Services</span>
        </a>
      </li>
      <li class="treeview">
        <a href="<?php echo $page_url_link;?>sla.php">
          <i class="fa fa-quote-right"></i>
          <span>View SLA</span>
        </a>
      </li>

      <li class="treeview">
        <a href="<?php echo $page_url_link; ?>template.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Manage Templates</span>
        </a>
      </li>


       <li class="treeview">
        <a href="<?php echo $page_url_link; ?>agreement_list.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Agreement List</span>
        </a>
      </li>


      <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage-2 Input Master</span>
        </a>
      </li>


        <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_master_stage3.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage-3 Input Master</span>
        </a>
      </li>


      <?php 

      if ($stage_master_p == 'yes') {
        

        ?>
      <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_status_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage Status</span>
        </a>
      </li>
        <?php

      }else{


        ?>
              <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_status_master_seprate.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage Status</span>
        </a>
      </li>

        <?php
      }

      ?>
      <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_stage1_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage 1 Master</span>
        </a>
      </li>
       <li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_stage2_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage 2 Master</span>
        </a>
      </li><li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_stage3_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage 3 Master</span>
        </a>
      </li><li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_stage4_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage 4 Master</span>
        </a>
      </li><li class="treeview">
        <a href="<?php echo $page_url_link; ?>letter_stage5_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Stage 5 Master</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="<?php echo $page_url_link; ?>auto_proforma_sales.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Auto Generated PI</span>
        </a>
      </li>
	   
    <li class="treeview">
        <a href="<?php echo $page_url_link; ?>milestone_adjustment.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Settlement Pannel</span>
        </a>
      </li>
    <li class="treeview">
        <a href="<?php echo $page_url_link; ?>revenue_dues.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Revenue Dues</span>
        </a>
      </li>
	  
	   <li class="treeview">
        <a href="<?php echo $page_url_link; ?>revenue_due_master.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Revenue Dues Master</span>
        </a>
      </li>
		 
    <li class="treeview">
        <a href="<?php echo $page_url_link; ?>milestone_dues.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Milestone Dues</span>
        </a>
      </li>
		
	<li class="treeview">
        <a href="<?php echo $page_url_link; ?>final_payment_dues.php?p=1">
          <i class="fa fa-quote-right"></i>
          <span>Final Dues</span>
        </a>
      </li>
	  
	 
	  
	  <li class="treeview">
        <a href="#">
          <i class="fa fa-envelope-o"></i>
          <span>Reports</span>
        <i class="fa fa-angle-left pull-right"></i>
        </a>
                    <ul class="treeview-menu">       

     <li  class="treeview"><a href="rta_customer_pending_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Customer Pending Report</a></li>
     <li  class="treeview"><a href="rta_pending_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Pending Count Report</a></li>
     <li  class="treeview"><a href="rta_query_stage2_report.php?p=1"><i class="fa fa-pencil"></i> RTA Query Count Report</a></li>
     <li  class="treeview"><a href="mis_report.php?p=1"><i class="fa fa-pencil"></i> MIS Count Report</a></li>
	   <li  class="treeview"><a href="customer_pending_mis.php?p=1"><i class="fa fa-envelope-o"></i> Customer Pending MIS Report</a></li>


            </ul>




         </li>
		 
		  <li class="treeview">
              <a href="email_history_report.php?p=1">
               <i class="fa fa-envelope-o"></i> <span>Email Report</span> 
              </a>
            </li>

      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>sales_person_report.php?p=1">
          <i class="fa fa-file"></i>
          <span>Analytical Reports</span>
        </a>
      </li>
	  
	  
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>milestone_revenue_recovery.php?p=1">
          <i class="fa fa-file"></i>
          <span>Milestone Revenue Recovery</span>
        </a>
      </li>
	  
	  
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>ros_execution_room.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>ROS Execution Room</span>
        </a>
      </li>
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>ros_execution_room1.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>ROS Execution Room (RM)</span>
        </a>
      </li>
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>tat_mis.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>TAT MIS Month Wise</span>
        </a>
      </li>
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>tat_mis_year.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>TAT MIS Year Wise</span>
        </a>
      </li>
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>hold_for_payment.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Hold For Payment</span>
        </a>
      </li>
      <li class="treeview">
        <!--<a href="reports_details.php?p=1">-->
        <a href="<?php echo $page_url_link;?>milestone_wise_receivable.php?p=1">
          <i class="fa fa-calendar"></i>
          <span>Milestone wise Receivable</span>
        </a>
      </li>
	  
	  
     
  </ul>
</section>
  <!-- /.sidebar -->
</aside>




<div style="height: auto;" class="content-wrapper">
  <section class="navbar-custom-menu1 menu-landscape col-md-12" id="sidebar_width">
    <ul class="nav navbar-nav">
      <li id="menu1" class="menu_cstm <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>index.php">Dashboard</a></li>

      <li id="menu2" class="menu_cstm <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_ticket.php?p=1">Ticket</a></li>
     
        <li id="menu3" class="menu_cstm <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_url_link;?>chat/chat.php">RAC</a></li>

       <!--  <li id="menu4" class="menu_cstm  <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="admin_chat">Team Chat</a></li> -->
 

        <li id="menu4" class="menu_cstm <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_contract.php?p=1"> AMC Contract</a></li>
          <li id="menu5" class="menu_cstm <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list-amc-dues.php?p=1"> AMC Dues</a></li>

          <li id="menu6" class="menu_cstm <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>services.php?p=1"> View Services</a></li>

          <li id="menu7" class="menu_cstm <?php if($menu_active == 'sales_person_report'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>sales_person_report.php?p=1"> Report</a></li>
          <li id="menu8" class="menu_cstm <?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="#"> CDR</a></li>
          <li id="menu9" class="menu_cstm <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>template.php?p=1"> Template</a></li>
          <li id="menu10" class=""><a href="#" onclick="openTicket()">Open New Ticket</a></li>
          <li id="menu11" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>sla.php">SLA</a></li>

        <!--  <li id="menu3" class="menu_cstm <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_ticket.php?p=1"> Tickets</a></li>
      <li id="menu4" class="menu_cstm <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>chat/chat.php">Rapid Action Chat </a></li>
      <li id="menu5" class="menu_cstm <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>amc-dues.php?p=1">Add New AMC</a></li>
      <li id="menu6" class="menu_cstm <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_contract.php?p=1">Manage AMC</a></li>
      <li id="menu7" class="menu_cstm <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list-amc-dues.php?p=1">Manage AMC Dues</a></li>
      <li id="menu8" class="menu_cstm <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>services.php?p=1">Manage Services</a></li>
      <li id="menu9" class="menu_cstm <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>sla.php">Manage SLA</a></li>
      <li id="menu10" class="menu_cstm <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>help_desk_status.php?p=1">Analytical Reports</a></li> -->
      
      <li class="icon_menu_right">
          <span class="other_menu" onclick="otherMenuDiv()"><i class="fa fa-ellipsis-v"></i></span>
          <div class="search_icon_div" id="other_menu_div">
            <ul class="list-unstyled">
              <li id="menu1_1" class="<?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>index.php">Dashboard</a></li>

              <li id="menu1_2" class="<?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_ticket.php?p=1">Manage Tickets</a></li>
              <li id="menu1_3" class="<?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>chat/chat.php">Rapid Chat Action</a></li>
              <li id="menu1_4" class="<?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>amc-dues.php?p=1">Add New AMC</a></li>
              <li id="menu1_5" class="<?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list_contract.php?p=1">Manage AMC</a></li>
              <li id="menu1_6" class="<?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>list-amc-dues.php?p=1">Manage AMC Dues</a></li>
              <li id="menu1_7" class="<?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>services.php?p=1">Manage Services</a></li>
              <li id="menu1_8" class="<?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="#">CDR</a></li>
              <li id="menu1_9" class="<?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>template.php?p=1">Template</a></li>
              <li id="menu1_10" class=""><a href="#" onclick="openTicket()">Open New Ticket</a></li>
              <li id="menu1_11" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_url_link; ?>sla.php">SLA</a></li>
            </ul>
          </div>
      </li>

    </ul>
    
  </section>


  <section class="addTicketPage" id="addTicketPage">
    <?php include_once('add_ticket1.php'); ?>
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
      var sidebarWidth = document.getElementById('sidebar_width').clientWidth;
      var totalItem = Math.ceil((sidebarWidth / 160));
      var max_width = Math.ceil((100 / totalItem));
      for (var i = 1; i < totalItem; i++) {
        document.getElementById("menu1_"+i).style.display = "none";
        document.getElementById("menu"+i).style.display = "block";
        var pObj = document.getElementById ("menu"+i);
        pObj.style.maxWidth = max_width + "%";
      }
      
      
  </script>