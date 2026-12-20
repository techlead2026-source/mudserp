<?php
/**************************************
 * Begin selecting currency of company
 **************************************/
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
/**************************************
 * End selecting currency of company
 **************************************/
if($_SESSION['product_type']=='ERP'){
    //include_once('../menu/lead_header.php');
    include_once('../menu/erp.php');
}else if($_SESSION['product_type']=='DESK'){
     include_once('../menu/desk.php');
}else if($_SESSION['product_type']=='TASK'){
     include_once('../menu/task.php');
}
else{
   include_once('../menu/crm.php');  
}
?>
<!--<body class="skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
         Logo 
        <a class="logo" href="../index.php">
           mini logo for sidebar mini 50x50 pixels 
          <?php 
			$main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
            if(in_array('https://'.$visited_url,$main_url))
            { ?>
                        <span class="logo-mini">BORG</span>
                        <span class="logo-lg"><b>BORG SUITE</b></span>
            <?php }
            else{ ?>
                 <span class="logo-mini">XYZ</span> 
                 logo for regular state and mobile devices 
                <?php
                                $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                                $result = mysql_query($query, $db) or die (mysql_error($db));
                                $row= mysql_fetch_assoc($result);
                              
                ?>
                <span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>
            <?php } ?>
          <span class="logo-mini">BORG</span>
           logo for regular state and mobile devices 
          <span class="logo-lg"><b>BORG SUITE </b></span>
        </a>
         Header Navbar: style can be found in header.less 
        <nav class="navbar navbar-static-top" role="navigation">
           Sidebar toggle button
           <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
               Messages: style can be found in dropdown.less
              <li><a href="../lead/index.php"><i class="fa fa-hand-o-up"></i> Marketing & Sales</a></li>
                <li><a href="../accounts/index.php"><i class="fa fa-pencil"></i> Accounting & Finance</a></li>
                <li><a href="../support/index.php"><i class="fa fa-clipboard"></i> Service Desk</a></li>
                <li><a href="../inventory/index.php"><i class="fa fa-file-text-o"></i> Inventory & SCM</a></li>
                <li><a href="../hr/index.php"><i class="fa fa-user-plus"></i> Human Resource</a></li>
              <li class="dropdown messages-menu">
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
                      <li><a href="accounts/index.php"><i class="fa fa-pencil label-success"></i>Accounting & Finance</a></li>
                      <li><a href="support/index.php"><i class="fa fa-clipboard label-warning"></i>Support Desk</a></li>
                      <li><a href="inventory/index.php"><i class="fa fa-file-text-o label-info"></i>Inventory & SCM</a></li>
                      <li><a href="hr/index.php"><i class="fa fa-user-plus label-success"></i>Human Resource</a></li>
                    </ul><div style="background: rgb(0, 0, 0) none repeat scroll 0% 0%; width: 3px; position: absolute; top: 0px; opacity: 0.4; display: block; border-radius: 7px; z-index: 99; right: 1px;" class="slimScrollBar"></div><div style="width: 3px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51) none repeat scroll 0% 0%; opacity: 0.2; z-index: 90; right: 1px;" class="slimScrollRail"></div></div>
                  </li>
                </ul>
              </li>
               Notifications: style can be found in dropdown.less 
              
               Tasks: style can be found in dropdown.less 
              <li class="dropdown tasks-menu">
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
              </li>
               User Account: style can be found in dropdown.less 
              <li class="dropdown user user-menu">
                <a href="../logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span class="hidden-xs" style="color:white; font-weight:bold;">Log Out</span>
                </a>
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
                  <i class="fa fa-building"></i>
				  <span class="hidden-xs" style="color:white; font-weight:bold;"><?php echo $_SESSION['company']; ?></span>
                  <i class="fa fa-caret-down"></i>
				</a>
                <ul class="dropdown-menu user-info">
                  <li><a href="index.php"><i class="fa fa-home label-info"></i>Admin Dashboard</a></li>
                  <li><a href="my_profile.php"><i class="fa fa-pencil-square-o label-success"></i>My Profile</a></li>
                  <li><a href="change_password.php"><i class="fa fa-key label-danger"></i>Change Password</a></li>
                  <li><a href="change_currency.php"><i class="fa fa-usd label-warning"></i>Change Currency</a></li>
                  <li><a href="logout.php"><i class="fa fa-lock label-success"></i>Log Out</a></li>
                </ul>
              </li>
              
			  <li>
                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
              </li>
			  
            </ul>
          </div>
        </nav>
      </header>-->