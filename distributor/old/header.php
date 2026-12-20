 <body class="skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"></span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>Goodpick-</b>BORG</span>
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
                  <!--<img src="../user/dist/img/user2-160x160.jpg" class="user-image" alt="User Image">-->
                  <span class="hidden-xs" style="font-weight:bold; margin-right:50px;"><?php echo $_SESSION['company']; ?></span>
                </a>
                <ul class="dropdown-menu user-info">
                  <li><a href="my_profile.php"><i class="fa fa-pencil-square-o label-success"></i>My Profile</a></li>
                  <li><a href="change_password.php"><i class="fa fa-key label-danger"></i>Change Password</a></li>
                  <li><a href="index.php"><i class="fa fa-download label-info"></i>Download Center</a></li>
				  <li><a href="logout.php"><i class="fa fa-lock label-success"></i>Log Out</a></li>
                </ul>
              </li>
            
            </ul>
          </div>
        </nav>
      </header>