 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
  $comp_logo = $row_currency['company_logo'];
//$comp_logo = str_replace('../', '', $comp_logo1);
 $url2 = "//".$_SERVER['HTTP_HOST']."/admin/".$comp_logo;
 $page_link = "//".$_SERVER['HTTP_HOST']."/admin/research/";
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
      <li class="header"><b style="font-size:16px;">Tizori  Desk</b></li>
      <li class="treeview">
        <a href="<?php echo $page_link; ?>index.php">
          <i class="fa fa-dashboard"></i> <span>Tizori Dashboard</span> 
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
        <a href="<?php echo $page_link; ?>add_contacts.php" >
          <i class="fa fa-plus"></i>
          <span>Open New Contacts</span>
        </a>x
      </li>
    
    
    
	  <li class="treeview">
        <a href="<?php echo $page_link; ?>list_contact1.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Contacts</span>
        </a>
      </li>  
    <li class="treeview">
        <a href="<?php echo $page_link; ?>list_contact_cart.php?p=1">
          <i class="fa fa-user"></i>
          <span>Manage Cart</span>
        </a>
      </li>

 <li class="treeview">
        <a href="<?php echo $page_link; ?>list_contact_des.php?p=1">
          <i class="fa fa-user"></i>
          <span>Contact Distribution</span>
        </a>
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

              <li id="menu1_1" class=" <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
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