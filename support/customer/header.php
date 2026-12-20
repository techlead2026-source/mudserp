<?php
      $rs_name = $conn->query("select * from customer where email='".$_SESSION['user_id']."'");
      $row_name = $rs_name->fetch_assoc();
	 $pdf_file_link_ = $_SERVER['DOCUMENT_ROOT'];
   $pdf_file_link_ .= "/admin/menu/common_function.php";
//   echo $path_link;
   include_once($pdf_file_link_); 
      ?>
 
 <body class="<?php echo theme_set($db,$_SESSION['company_id']); ?> sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a class="logo">
          <?php 
			$main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
            if(in_array('https://'.$visited_url,$main_url))
            { ?>
                        <span class="logo-mini">BORG</span>
                        <span class="logo-lg"><b>BORG SUITE</b></span>
            <?php }
            else{ ?>
               <span class="logo-mini">MUDS</span>
                        <span class="logo-lg"><b>MUDS ERP</b></span>
                
                <?php
                                 $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                                $result = mysql_query($query, $db) or die (mysql_error($db));
                                $row= mysql_fetch_assoc($result);
                              
                ?>
                <span class="logo-mini"><b><?php echo substr($row['brand_name'],0,5); ?></b></span>
                <span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>
            <?php } ?>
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
              
              
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <!--<img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image">-->
                  <span class="hidden-xs" style="font-weight:bold; "><?php echo substr($row_name['name'],0,35); ?></span>
                </a>
              </li>
<!--           -     <ul class="dropdown-menu user-info">
                  <li><a href="my_profile.php"><i class="fa fa-pencil-square-o label-success"></i>My Profile</a></li>
                  <li><a href="change_password.php"><i class="fa fa-key label-danger"></i>Change Password</a></li>-->
                  <li><a href="../logout.php"><i class="fa fa-lock label-success"></i>Log Out</a></li>
                <!--</ul>-->  
              </li>
            
            </ul>
          </div>
        </nav>
      </header>