<?php include 'common_function.php';?>

<body class="<?php echo $theme_set_d =theme_set($db,$_SESSION['company_id']); ?> sidebar-mini">
    <div class="wrapper">
        <?php 
        
        if($_SESSION['level']=='admin'){
            ?>
            <?php $page_link = "//".$_SERVER['HTTP_HOST']."/admin/"; ?>
            <header class="main-header">
                <!-- Logo -->
                <a class="logo" href="<?php echo $page_link;?>index.php">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <?php 
                        $main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
                        $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                        $result = mysql_query($query, $db) or die (mysql_error($db));
                        $row= mysql_fetch_assoc($result);
                        $brand_name = $row['brand_name'];
                        //              echo "KKR INDIA";
                        
                        $af=""; 
                        if(in_array('https://'.$visited_url,$main_url))
                        { 
                            $af="done"; 
                            ?>
                            <span class="logo-mini">BORG</span>
                            <span class="logo-lg"><b>BORG TASK</b></span>
                            <?php 
                        }
                        else{ 
                            ?>
                            <!-- <span class="logo-mini">XYZ</span> -->
                            <!-- logo for regular state and mobile devices -->

                            <span class="logo-lg"><b><?php echo $brand_name; // $row['brand_name']; ?></b></span>
                            <?php } 
                        ?>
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
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">


                            <!---      <li class="dropdown user user-menu">
                            <a href="#" > 
                              <i class="#"></i>
                               <span class="hidden-xs" style="color:white; font-weight:bold;">CRM FOR SMALL BUSINESS</span> 
                            </a>
                        </li> -->

                            <!-- Messages: style can be found in dropdown.less-->
                            <li><a href="<?php echo $page_link;?>/lead_mis.php"><i class="fa fa-hand-o-up"
                                        text-alignment="left"></i> Missed Dial</a></li>
                            <li><a href="<?php echo $page_link;?>/select_sms.php"><i class="fa fa-pencil"></i> SMS
                                    Engine</a></li>
                            <li><a href="<?php echo $page_link;?>/select_templates.php"><i class="fa fa-clipboard"></i>
                                    Email Engine</a></li>
                            <?php if( $af=="done") { ?>
                            <li><a href="<?php echo $page_link;?>/buy_license.php" target="_blank"><i
                                        class="fa fa-clipboard"></i> Buy License</a></li>
                            <?php } ?>
                            <!--<li><a href="send_email.php"><i class="fa fa-clipboard"></i> Email Engine</a></li>-->
                                    <!--             <li><a href="inventory/index.php"><i class="fa fa-file-text-o"></i> Inventory & SCM</a></li>
                            <li><a href="hr/index.php"><i class="fa fa-user-plus"></i> Human Resource</a></li>  -->
                                    <!---     <li class="dropdown messages-menu">
                            <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                              <i class="fa fa-cubes"></i>
                              <span class="title" style="color:white; font-weight:bold;"><?php echo $_SESSION['company']; ?></span>
                              <i class="fa fa-caret-down"></i>
                            </a>   -->

                            <li class="dropdown messages-menu">
                                <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-cubes"></i>
                                    <span class="title" style="">Profile & Settings</span>
                                    <i class="fa fa-caret-down"></i>
                                </a>

                                <ul class="dropdown-menu">

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>/my_profile.php">
                                            <i class="fa fa-pencil-square-o label-danger"></i> <span>Profile
                                                Management</span>
                                        </a>
                                    </li>
                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>/users.php?p=1">
                                            <i class="fa fa-user"></i>
                                            <span>User Management</span>
                                        </a>
                                    </li>
                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>/service_settings.php">
                                            <i class="fa fa-gears label-warning"></i> <span>Module Settings</span>
                                        </a>
                                    </li>
                                    <!-- <li class="treeview">
                                        <a href="<?php echo $page_link;?>/user_security.php?p=1&tab=3">
                                            <i class="fa fa-shield"></i> <span> Set User Privilege</span>
                                        </a>
                                    </li> -->
                                    
                                    <!-- <li class="treeview">
                                        <a href="<?php echo $page_link."/";?>sales_setup.php">
                                            <i class="fa fa-pencil label-warning"></i> <span>Custom Setup Options</span>
                                        </a>
                                    </li> -->
                                    <!-- <li class="treeview">
                                        <a href="<?php echo $page_link;?>/lead/new_lead_email.php">
                                            <i class="fa fa-gears label-info"></i> <span>Set Mail Notification</span>
                                        </a>
                                    </li> -->

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>/license-info.php">
                                            <i class="fa fa-server label-success"></i> <span>View License Info</span>
                                        </a>
                                    </li>



                                    <!-- <li class="treeview">
                                        <a href="<?php echo $page_link;?>lead/category_list.php?p=1">
                                            <i class="fa fa-wrench label-danger"></i> <span>Manage Service Category</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>services.php?p=1">
                                            <i class="fa fa-wrench label-warning"></i> <span>Manage Services</span>
                                        </a>
                                    </li> -->

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>change_password.php">
                                            <i class="fa fa-key label-info"></i> <span>Change Password</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>change_currency.php">
                                            <i class="fa fa-usd label-success"></i> <span>Change Currency</span>
                                        </a>
                                    </li>


                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>activity_logs.php">
                                            <i class="fa fa-server label-info"></i> <span>View Activity Logs</span>
                                        </a>
                                    </li>
                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>theme-setting.php">
                                            <i class="fa fa-cogs label-warning"></i> <span>Theme Setting</span>
                                        </a>
                                    </li>
                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>logout.php">
                                            <i class="fa fa-lock label-danger"></i>
                                            <span>Log Out</span>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                            <!--              <li class="dropdown messages-menu">
                                <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                                  <i class="fa fa-cubes"></i>
                                  <span class="title" style="color:white; font-weight:bold;"><?php // echo $_SESSION['company']; ?></span>
                                  <i class="fa fa-caret-down"></i>
                                </a>
                                <ul class="dropdown-menu">
                                   <li><a href="lead/index.php"><i class="fa fa-hand-o-up label-danger"></i>Marketing & Sales</a></li>
                                      <li><a href="accounts/index.php"><i class="fa fa-pencil label-success"></i>Accounting & Finance</a></li>
                                      <li><a href="support/index.php"><i class="fa fa-clipboard label-warning"></i>Support Desk</a></li>
                                      <li><a href="inventory/index.php"><i class="fa fa-file-text-o label-info"></i>Inventory & SCM</a></li>
                                      <li><a href="hr/index.php"><i class="fa fa-user-plus label-success"></i>Human Resource</a></li>
                                   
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
                                </ul>
                              </li>-->
                                        <!--
                              <li>
                                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                              </li>
                              -->
                        </ul>
                    </div>
                </nav>
            </header>
            <?php
        }else{
            ?>
            <?php $page_link = "//".$_SERVER['HTTP_HOST']."/user/"; ?>
            <header class="main-header">
                <!-- Logo -->
                <a class="logo" href="<?php echo $page_link;?>index.php">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <?php 
                        $main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
                        $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                        $result = mysql_query($query, $db) or die (mysql_error($db));
                        $row= mysql_fetch_assoc($result);
                        $brand_name = $row['brand_name'];
                        //              echo "KKR INDIA";
                        
                        $af=""; 
                        if(in_array('https://'.$visited_url,$main_url))
                        { 
                            $af="done"; 
                            ?>
                            <span class="logo-mini">BORG</span>
                            <span class="logo-lg"><b>BORG TASK</b></span>
                            <?php 
                        }
                        else{ 
                            ?>
                            <!-- <span class="logo-mini">XYZ</span> -->
                            <!-- logo for regular state and mobile devices -->

                            <span class="logo-lg"><b><?php echo $brand_name; // $row['brand_name']; ?></b></span>
                            <?php } 
                        ?>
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
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">


                            <!---<li class="dropdown user user-menu">
                                <a href="#" > 
                                  <i class="#"></i>
                                   <span class="hidden-xs" style="color:white; font-weight:bold;">CRM FOR SMALL BUSINESS</span> 
                                </a>
                            </li> -->

                            <!-- Messages: style can be found in dropdown.less-->
                            <li><a href="<?php echo $page_link;?>/lead_mis.php"><i class="fa fa-hand-o-up"
                                        text-alignment="left"></i> Missed Dial</a></li>
                            <li><a href="<?php echo $page_link;?>/select_sms.php"><i class="fa fa-pencil"></i> SMS
                                    Engine</a></li>
                            <li><a href="<?php echo $page_link;?>/select_templates.php"><i class="fa fa-clipboard"></i>
                                    Email Engine</a></li>
                            <?php if( $af=="done") { ?>
                            <!-- <li><a href="<?php echo $page_link;?>/buy_license.php" target="_blank"><i
                                        class="fa fa-clipboard"></i> Buy License</a></li> -->
                            <?php } ?>
                            <!--<li><a href="send_email.php"><i class="fa fa-clipboard"></i> Email Engine</a></li>-->
                                    <!--             <li><a href="inventory/index.php"><i class="fa fa-file-text-o"></i> Inventory & SCM</a></li>
                            <li><a href="hr/index.php"><i class="fa fa-user-plus"></i> Human Resource</a></li>  -->
                                    <!---     <li class="dropdown messages-menu">
                            <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                              <i class="fa fa-cubes"></i>
                              <span class="title" style="color:white; font-weight:bold;"><?php echo $_SESSION['company']; ?></span>
                              <i class="fa fa-caret-down"></i>
                            </a>   -->

                            <li class="dropdown messages-menu">
                                <a aria-expanded="false" href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-cubes"></i>
                                    <span class="title" style="">Profile & Settings</span>
                                    <i class="fa fa-caret-down"></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>/my_profile.php">
                                            <i class="fa fa-pencil-square-o label-danger"></i> <span>Profile
                                                Management</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>lead/category_list.php?p=1">
                                            <i class="fa fa-wrench label-danger"></i> <span>View Category</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>services.php?p=1">
                                            <i class="fa fa-wrench label-warning"></i> <span>View Services</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link;?>change_password.php">
                                            <i class="fa fa-key label-info"></i> <span>Change Password</span>
                                        </a>
                                    </li>

                                    <li class="treeview">
                                        <a href="<?php echo $page_link1;?>logout.php">
                                            <i class="fa fa-lock label-danger"></i>
                                            <span>Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>

            <?php
        }
        ?>

        