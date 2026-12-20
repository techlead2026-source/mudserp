<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section style="height: auto;" class="sidebar">
        <!-- Sidebar user panel -->
        
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo $comp_logo; ?>"
                    style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle"
                    alt="User Image">
            </div>
            <div class="pull-left info">
                <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,19); ?>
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
                if(($_SESSION['level'] =='admin') || ($_SESSION['level'] =='admin_right')) {
                ?>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-file"></i>
                    <span>Add New Task</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu custom_back_sidemenu">
                    <li class="treeview"><a href="<?php echo $task_site_url.'add_task.php';?>"><i class="fa fa-circle-o"></i> <span>General
                                Task</span></a></li>
                    <li class="treeview"><a href="<?php echo $task_site_url.'checklist-task.php';?>"><i class="fa fa-circle-o"></i>
                            <span>Checklist Task</span></a></li>
                    <!--<li  class="treeview"><a href="task_list.php"><i class="fa fa-circle-o"></i> View Task</a></li>-->
                </ul>
            </li>
            <!-- <li  class="treeview"><a href="all_task.php?p=1"><i class="fa fa-bell"></i> <span>Manage All Task</span></a></li>  -->
            <?php 
            }else{
            ?>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-file"></i>
                    <span>Add New Task</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li class="treeview"><a href="<?php echo $task_site_url.'add_task.php?r=task_list';?>"><i class="fa fa-circle-o"></i>
                            <span>General Task</span></a></li>
                    <li class="treeview"><a href="<?php echo $task_site_url.'checklist-task.php?r=task_list';?>"><i class="fa fa-circle-o"></i>
                            <span>Checklist Task</span></a></li>
                    <!--<li  class="treeview"><a href="task_list.php"><i class="fa fa-circle-o"></i> View Task</a></li>-->
                </ul>
            </li>
            <?php
            }
            ?>
            <li class="treeview"><a href="<?php echo $task_site_url.'all_task.php?p=1';?>"><i class="fa fa-bell"></i> <span>Manage All Task</span></a></li>
            <li class="treeview"><a href="<?php echo $task_site_url.'task_list.php?p=1';?>"><i class="fa fa-bullhorn"></i> <span>My To Do Task</span></a></li>
            <li class="treeview"><a href="<?php echo $task_site_url.'group-task.php?p=1';?>"><i class="fa fa-book"></i><span>Group Task</span></a></li>
            <li class="treeview"><a href="<?php echo $task_site_url.'in-progress.php?p=1';?>"><i class="fa fa-calendar"></i> <span>In Progress Task</span></a></li>
            <li class="treeview"><a href="<?php echo $task_site_url.'due-soon.php?p=1';?>"><i class="fa fa-fire"></i> <span>Due Soon Task</span></a></li>
            <li class="treeview"><a href="<?php echo $task_site_url.'completed.php?p=1';?>"><i class="fa fa-calendar-check-o"></i>
                <span>Completed Task</span></a>
            </li>
            <li class="treeview"><a href="<?php echo $task_site_url.'task_status_summary.php?p=1';?>"><i class="fa fa-calendar"></i>
                <span>Analytical Reports</span></a>
            </li>
        </ul>
    </section>
</aside>