 <?php 
	$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
	$rs_currency = mysqli_query($db,$qry_currency) or die (mysqli_error($db));
	$row_currency = mysqli_fetch_assoc($rs_currency);
	$comp_logo = $row_currency['company_logo'];
	$url2 = "//".$_SERVER['HTTP_HOST']."/admin/".$comp_logo;
	$page_link = "//".$_SERVER['HTTP_HOST']."/admin/support/";  
?>
 
<style>
#sidebar_width { 
	display:grid;
}
@media only screen and (max-width: 768px) {
	.navbar-custom-menu1 ul{
		display:none;
	}
}
@media only screen and (max-width: 500px){
	#sidebar_width { 
		margin-top: 30px !important;
	}
}
</style>
<?php 
$visited_url = $_SERVER['HTTP_HOST'];
?>
 <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section style="height: auto;" class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
		<div class="pull-left image">
			<img src="<?php echo "https://" . $visited_url . "/admin/" . logged_userdata('company_logo'); ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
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
		<?php if(has_permissions('SD_1')){?>
			<li class="treeview">
   <!--<a href='<?php echo $page_link; ?>add_ticket.php?p=1' 
      onclick='window.open("<?php echo $page_link; ?>add_ticket.php?p=1", "newwindow", "width=1300,height=600"); return false;'>-->
	  <a
		href="javascript:void(0);" 
		title="Track" 
		onclick="openInNewTab('<?php echo $page_link; ?>add_ticket.php?p=1')">
	  
      <i class="fa fa-plus"></i><span>Open New Ticket</span>
   </a>
</li>

		<?php }?>
		<?php if(has_permissions('SD_2')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>list_ticket.php?p=1">
					<i class="fa fa-user"></i><span>Manage Tickets</span>
				</a>
			</li>
		<?php }?>
		
    <li class="treeview">
        <a href="<?php echo $page_link; ?>today_update_ticket.php?p=1">
            <i class="fa fa-refresh"></i>
            <span>Today's Updated Ticket</span>
        </a>
    </li>

		
		<?php if(has_permissions('SD_3')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>chat/chat.php">
					<i class="fa fa-comments-o"></i><span>Rapid Action Chat</span>
				</a>
			</li>
	    <?php }?>
		<?php if(has_permissions('SD_4')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>admin_chat.php">
					<i class="fa fa-comments-o"></i><span>View Team Chat</span>
				</a>
			</li>
	    <?php }?>

    
		<?php if(has_permissions('SD_5')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>amc-dues.php?p=1">
					<i class="fa fa-thumbs-up"></i><span>Add New AMC</span>
				</a>
			</li>
		<?php }?>
		<?php if(has_permissions('SD_6')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>list_contract.php?p=1">
					<i class="fa fa-thumbs-up"></i><span>Manage AMC</span>
				</a>
			</li>
		<?php }?>
		<?php if(has_permissions('SD_7')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">
					<i class="fa fa-thumbs-up"></i><span>Manage AMC Dues</span>
				</a>
			</li>
		<?php }?>
    
      
		<?php if(has_permissions('SD_8')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>customers.php?p=1">
					<i class="fa fa-user"></i><span>Manage Customers</span>
				</a>
			</li>
	    <?php }?> 
		 
		<?php if(has_permissions('SD_9')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>services11.php?p=1">
					<i class="fa fa-rocket"></i><span>Manage Services</span>
				</a>
			</li>
	    <?php }?>
		<?php if(has_permissions('SD_10')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>sla.php">
					<i class="fa fa-quote-right"></i><span>Manage SLA</span>
				</a>
			</li>
	    <?php }?> 
		<?php if(has_permissions('SD_11')){?>
			<li class="treeview">
				<a href="<?php echo $page_link; ?>template.php?p=1">
					<i class="fa fa-quote-right"></i><span>Manage Templates</span>
				</a>
			</li>
        <?php }?>
	</ul>
</section>
  <!-- /.sidebar -->
</aside>



<div style="height: auto;" class="content-wrapper"> 
	<section class="navbar-custom-menu1 menu-landscape col-md-12 col-xs-12" id="sidebar_width">
		<ul class="nav navbar-nav">
			<li id="menu1" class="menu_cstm <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
			<?php if(has_permissions('SD_2')){?>
				<li id="menu2" class="menu_cstm <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_ticket.php?p=1">Tickets</a></li>
			<?php }?>
			<?php if(has_permissions('SD_3')){?>
				<li id="menu3" class="menu_cstm <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>chat/chat.php">RAC</a></li>
			<?php }?>
			<?php if(has_permissions('SD_4')){?>
				<li id="menu4" class="menu_cstm <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>admin_chat.php">Team Chat</a></li>
			<?php }?>
			<?php if(has_permissions('SD_6')){?>
				<li id="menu5" class="menu_cstm <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_contract.php?p=1">AMC Contract</a></li>
			<?php }?>
			<?php if(has_permissions('SD_7')){?>
				<li id="menu6" class="menu_cstm <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">AMC Dues</a></li>
			<?php }?>
			<?php if(has_permissions('SD_8')){?>
				<li id="menu7" class="menu_cstm <?php if($menu_active == 'customers'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>customers.php?p=1">Customers</a></li>
			<?php }?>
			<?php if(has_permissions('SD_27')){?>
				<li id="menu8" class="menu_cstm <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"></li>
			<?php }?>
			<?php if(has_permissions('SD_28')){?>
				<li id="menu9" class="menu_cstm <?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>cdr.php?p=1">CDR</a></li>
			<?php }?>
			<?php if(has_permissions('SD_11')){?>
				<li id="menu10" class="menu_cstm <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>template.php?p=1">Templates</a></li>
			<?php }?>
			<?php if(has_permissions('SD_10')){?>
				<li id="menu11" class="menu_cstm <?php if($menu_active == 'sla'){ echo "active"; } ?>"></li>
			<?php }?>
			<?php if(has_permissions('SD_9')){?>
				<li id="menu12" class="menu_cstm <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>services.php?p=1">Services</a></li>
			<?php }?>
			<?php if(has_permissions('SD_1')){?>
				<li id="menu13" class="menu_cstm"><a href="#" onclick="openTicket()">Open Ticket</a></li>
			<?php }?> 
			<?php if(has_permissions('SD_5')){?>
				<li id="menu14" class="menu_cstm <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>amc-dues.php?p=1">Add AMC</a></li>
			<?php }?>
      
			<li class="icon_menu_right">
				<span class="other_menu" onclick="otherMenuDiv()"><i class="fa fa-ellipsis-v"></i></span>
				<div class="search_icon_div" id="other_menu_div">
					<ul class="list-unstyled">
							<li id="menu1_1" class=" <?php if($menu_active == 'index'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>index.php">Dashboard</a></li>
						<?php if(has_permissions('SD_2')){?>
							<li id="menu1_2" class=" <?php if($menu_active == 'list_ticket'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_ticket.php?p=1">Tickets</a></li>			
						<?php }?>
						<?php if(has_permissions('SD_3')){?>
							<li id="menu1_3" class=" <?php if($menu_active == 'chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>chat/chat.php">RAC</a></li>
						<?php }?>
						<?php if(has_permissions('SD_4')){?>
							<li id="menu1_4" class=" <?php if($menu_active == 'admin_chat'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>admin_chat.php">Team Chat</a></li>
						<?php }?>
						<?php if(has_permissions('SD_5')){?>
							<li id="menu1_5" class=" <?php if($menu_active == 'list_contract'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list_contract.php?p=1">AMC Contract</a></li>
						<?php }?>
						<?php if(has_permissions('SD_7')){?>
							<li id="menu1_6" class=" <?php if($menu_active == 'list-amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">AMC Dues</a></li>
						<?php }?>
						<?php if(has_permissions('SD_8')){?>
							<li id="menu1_7" class=" <?php if($menu_active == 'customers'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>customers.php?p=1">Customers</a></li>
						<?php }?>
						<?php if(has_permissions('SD_27')){?>
							<li id="menu1_8" class=" <?php if($menu_active == 'help_desk_status'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>help_desk_status.php?p=1">Reports</a></li>
						<?php }?>
						<?php if(has_permissions('SD_28')){?>
							<li id="menu1_9" class=" <?php if($menu_active == 'cdr'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>cdr.php?p=1">CDR</a></li>
						<?php }?>
						<?php if(has_permissions('SD_11')){?>
							<li id="menu1_10" class=" <?php if($menu_active == 'template'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>template.php?p=1">Templates</a></li>
						<?php }?>
						<?php if(has_permissions('SD_10')){?>
							<li id="menu1_11" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>sla.php">SLA</a></li>
						<?php }?>
						<?php if(has_permissions('SD_9')){?>
							<li id="menu1_12" class=" <?php if($menu_active == 'services'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>services.php?p=1">Services</a></li>
						<?php }?>
						<?php if(has_permissions('SD_1')){?>
							<li id="menu1_13" class=""><a href="#" onclick="openTicket()">Open Ticket</a></li>
						<?php }?>
						<?php if(has_permissions('SD_5')){?>
							<li id="menu1_14" class=" <?php if($menu_active == 'amc-dues'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>amc-dues.php?p=1">Add AMC</a></li>
						<?php }?>
						<?php if(has_permissions('SD_10')){?>
							<li id="menu1_14" class=" <?php if($menu_active == 'sla'){ echo "active"; } ?>"><a href="<?php echo $page_link; ?>sla.php?p=1">SLA</a></li>
						<?php }?>
					</ul>
				</div>
			</li>
		</ul>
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
  <script>
if (window.innerWidth < 768) {
  var treeviewSpans = document.querySelectorAll('.treeview span');
  treeviewSpans.forEach(function(span) {
    var text = span.textContent;
    span.parentNode.replaceChild(document.createTextNode(text), span);
  });
}
</script>
<script>
function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

    window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
}
</script>