<style>
@media screen and (max-width:768px){
	.sidebar-mini.sidebar-collapse .sidebar-menu > li:hover > .treeview-menu {
            position: relative;
            width:99% !important;
            left: 0;
        }
}
</style>

<?php 
$visited_url = $_SERVER['HTTP_HOST'];
if(empty($comp_logo)){
	$logo= "https://" . $visited_url . "/admin/" . logged_userdata('company_logo');
}
else{
	$logo=$comp_logo;
}
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section style="height: auto;" class="sidebar">
        <!-- Sidebar user panel -->
        
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo $logo; ?>"
                    style="min-height:30px; max-height:40px; min-width:30px; max-width:45px;" class="img-circle"
                    alt="User Image">
            </div>
            <div class="pull-left info">
                <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,21); ?>
                </p>

                <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
        </div>
        <?php
        $userid =$_SESSION['user_id'];
        $company_name =$_SESSION['company'];
        //$userid_= get_user_sno($userid, $company_name, $db);
        //echo "###".SITE_URL_live;
        $task_site_url = SITE_URL_live.'task/';
        ?>
        <!-- search form -->

        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
            <li class="header"><b style="font-size:16px;">Task Management</b></li>
            <li class="treeview">
                <a href="index.php">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            <?php 
                if((logged_userdata('level') =='admin') || (logged_userdata('level') =='admin_right')) {
                ?>
            <li class="treeview">
                <a href="<?php echo $task_site_url.'checklist-task1.php';?>">
                   <i class="fa fa-tasks"></i>
                    <span>Add New Task</span>
                </a>
            </li>

            <?php 
             if((logged_userdata('level') =='admin') || (logged_userdata('level') =='admin_right')) {
                ?>
            <li  class="treeview"><a href="<?php echo $task_site_url.'all_task.php?p=1';?>"><i class="fa fa-bell"></i> <span>Manage All Task</span></a></li> 
            <?php 
        }
            }else{
            ?>
			<?php if(has_permissions('TM_1')){?>
      <li class="treeview">
                <a href="<?php echo $task_site_url.'checklist-task1.php';?>">
                   <i class="fa fa-tasks"></i>
                    <span>Add New Task</span>
                </a>
            </li>
			<?php } ?>
            <?php
            }
            ?>
           <!--  <li class="treeview"><a href="<?php echo $task_site_url.'all_task.php?p=1';?>"><i class="fa fa-bell"></i> <span>Manage All Task</span></a></li> -->
		   
		   <?php if(has_permissions('TM_3')){?>
            <li class="treeview"><a href="<?php echo $task_site_url.'task_list.php?p=1';?>"><i class="fa fa-bullhorn"></i> <span>My To Do Task</span></a></li>
<?php } ?>

<?php if(has_permissions('TM_4')){?>
            <li class="treeview"><a href="<?php echo $task_site_url.'group-task.php?p=1';?>"><i class="fa fa-users"></i>
<span>My Group Task</span></a></li>  
<?php } ?>
<?php if(has_permissions('TM_8')){?>
							 <li class="treeview"><a href="<?php echo $task_site_url.'today_update_task.php';?>"><i class="fa fa-refresh"></i>
                            <span>Today Updated Task</span></a></li>
								<?php } ?>

					  <li class="treeview">
                <a href="#">
                   <i class="fa fa-eye"></i>
				   

                    <span>Track My Tasks</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu custom_back_sidemenu">
				<?php if(has_permissions('TM_5')){?>
                    <li class="treeview"><a href="<?php echo $task_site_url.'pending_task.php?p=1';?>"><i class="fa fa-circle-o"></i> <span>Pending Task</span></a></li>
				<?php } ?>
				<?php if(has_permissions('TM_6')){?>
                    <li class="treeview"><a href="<?php echo $task_site_url.'in-progress.php?p=1';?>"><i class="fa fa-circle-o"></i>
                            <span> In Progress Task</span></a></li>
				<?php } ?>
				
								<?php if(has_permissions('TM_7')){?>
							 <li class="treeview"><a href="<?php echo $task_site_url.'due-soon.php';?>"><i class="fa fa-circle-o"></i>
                            <span> Due Soon Task</span></a></li>
								<?php } ?>
								<?php if(has_permissions('TM_8')){?>
							 <li class="treeview"><a href="<?php echo $task_site_url.'completed.php';?>"><i class="fa fa-circle-o"></i>
                            <span>Completed Task</span></a></li>
								<?php } ?>
								<!--<?php if(has_permissions('TM_8')){?>
							 <li class="treeview"><a href="<?php echo $task_site_url.'today_update_task.php';?>"><i class="fa fa-circle-o"></i>
                            <span>Today Updated Task</span></a></li>
								<?php } ?> -->
                   
                </ul>
            </li>
			
			


			  <li class="treeview">
                <a href="#">
                  <i class="fa fa-play-circle"></i>

                    <span>Track Task Timer</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu custom_back_sidemenu">
				 <li class="treeview">
              <a href="task_timer_on.php?p=1">
                <i class="fa fa-circle-o"></i> <span>Task Timer ON</span> 
              </a>
            </li> 
				<?php
			if((logged_userdata('level') =='admin') || (logged_userdata('level') =='admin_right')) {
                ?>
			 <li class="treeview">
              <a href="task_editss.php?p=1">
                <i class="fa fa-circle-o"></i> <span>Time Sheet</span> 
              </a>
            </li>  	
			<?php 
			}
			?>
				
								
                   
                </ul>
            </li>
			
			
          
 	
			
			
			  <li class="treeview">
                <a href="#">
                  <i class="fa fa-calendar"></i>


                    <span>Event Calendar</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu custom_back_sidemenu">
				<?php if(has_permissions('TM_9')){?>
                    <li class="treeview"><a href="<?php echo $task_site_url.'add_events.php?p=1';?>"><i class="fa fa-circle-o"></i> <span>  Add New Event</span></a></li>
				<?php } ?>
				<?php if(has_permissions('TM_10')){?>
                    <li class="treeview"><a href="<?php echo $task_site_url.'all_event.php?p=1';?>"><i class="fa fa-circle-o"></i>
                            <span> Event Calendar</span></a></li>
				<?php } ?>
				
								<?php if(has_permissions('TM_11')){?>
							 <li class="treeview"><a href="<?php echo $task_site_url.'task_calender.php';?>"><i class="fa fa-circle-o"></i>
                            <span>Task Calendar</span></a></li>
								<?php } ?>
                   
                </ul>
            </li>
			
			
			<li class="treeview">
		<a href="all_screenshots.php?p=1">
		      <i class="fa fa-camera"></i> <span>View Screenshots</span> 
		</a>
		</li>
			
			




			<?php if(has_permissions('TM_5')){?>
			<!--<li class="treeview"><a href="<?php echo $task_site_url.'pending_task.php?p=1';?>"><i class="fa fa-bullhorn"></i> <span>Pending Task</span></a></li>-->
			<?php } ?>
			
			<?php if(has_permissions('TM_6')){?>
			
           <!-- <li class="treeview"><a href="<?php echo $task_site_url.'in-progress.php?p=1';?>"><i class="fa fa-calendar"></i> <span>In Progress Task</span></a></li>
			
			<?php } ?>
			
			<?php if(has_permissions('TM_7')){?>
            <li class="treeview"><a href="<?php echo $task_site_url.'due-soon.php?p=1';?>"><i class="fa fa-fire"></i> <span>Due Soon Task</span></a></li>
			<?php } ?>
			
			<?php if(has_permissions('TM_8')){?>
            <li class="treeview"><a href="<?php echo $task_site_url.'completed.php?p=1';?>"><i class="fa fa-calendar-check-o"></i>
                <span>Completed Task</span></a>
            </li>-->
			<?php } ?>
			
			<?php if(has_permissions('TM_9')){?>
            <!-- <li class="treeview"><a href="<?php echo $task_site_url.'add_events.php?p=1';?>"><i class="fa fa-plus"></i>
                <span>Add Events </span></a>
            </li>-->
			<?php } ?>
			
			<?php if(has_permissions('TM_10')){?>
           <!--  <li class="treeview"><a href="<?php echo $task_site_url.'all_event.php?p=1';?>"><i class="fa fa-calendar-check-o"></i>
                <span>Events List </span></a>
            </li>-->
			<?php } ?>
			
			<?php if(has_permissions('TM_11')){?>
             <!--  <li class="treeview"><a href="<?php echo $task_site_url.'all_task_calender.php?p=1';?>"><i class="fa fa-calendar-check-o"></i>
                <span>Task Calender </span></a>
            </li>-->
            <?php } ?>
			
			
			
			
			
			
           <!-- <li class="treeview"><a href="<?php echo $task_site_url.'task_status_summary.php?p=1';?>"><i class="fa fa-calendar"></i>
                <span>Analytical Reports</span></a>
            </li>-->
        </ul>
    </section>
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