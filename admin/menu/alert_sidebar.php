
<style>
@media screen and (max-width:768px){
	.sidebar-mini.sidebar-collapse .sidebar-menu > li:hover > .treeview-menu {
            position: relative;
            width:99% !important;
            left: 0;
        }
}
</style>

  <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
			<?php $comp_logo= "../admin/profile_logo/download-3.jpg"?>
              <img src="<?php echo $logo; ?>" style="min-height:30px; max-height:40px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
             
              <p title="<?php echo $_SESSION['company']; ?>"><?php echo substr($_SESSION['company'],0,21); ?></p>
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
                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
              </a>
            </li>
          
		   <li><a href="alerts_setting.php?p=1"><i class="fa fa-cogs"></i><span>Module Setting</span></a></li>
		   
         <li><a href="email_outcoming_integration_ps.php?p=1"><i class="fa fa-paper-plane"></i><span>Outgoing Email Integration </span></a></li>
		 
		
		<li><a href="email_template_stage.php?p=1"><i class="fa fa-envelope"></i><span>Email Templates </span></a></li>
		
		

<li><a href="outgoing_wttsup_integration_ps.php?p=1"><i class="fa fa-paper-plane"></i><span>Outgoing Whatsapp Integration</span> </a></li>

 <li><a href="wttsup_automation_template.php?p=1"><i class="fa fa-whatsapp"></i><span>WA Template </span></a></li>

		    <li class="treeview">
            <a href="#"><i class="fa fa-comments"></i><span>Whatsapp Automation</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>

            <ul class="treeview-menu">
               
                <li><a href="manage_campaign.php?p=1"><i class="fa fa-file"></i><span> Lead Nurturing</span> </a></li>
				<li><a href="whatsaap_history.php?p=1"><i class="fa fa-history"></i><span> View WA History </span></a></li>
            </ul>
        </li>
		
		
		 <li class="treeview">
            <a href="#"><i class="fa fa-comments"></i><span>Email Automation</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
               
                <li><a href="manage_email_lead_campaign.php?p=1"><i class="fa fa-file"></i><span> Lead Nurturing</span> </a></li>
				<li><a href="email_history.php?p=1"><i class="fa fa-history"></i><span> View Email History </span></a></li>
              </a>
            </li>
            </ul>
        </li>
		
	
		
		
		
             <li class="dropdown user user-menu">
                <a href="logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span style="font-weight:bold;">Log Out</span>
                </a>  </li>  
        </ul></section>
        <!-- /.sidebar -->
      </aside>
	  
	  
	  <script>
if (window.innerWidth < 768) {
   var treeviewSpans = document.querySelectorAll('.treeview span:not(.pull-right-container)');
  treeviewSpans.forEach(function(span) {
    var text = span.textContent;
    span.parentNode.replaceChild(document.createTextNode(text), span);
  });
}

</script>