<?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo = $row_currency['company_logo']; 
//$comp_logo = str_replace('../', '', $comp_logo1);
$url2 = "//".$_SERVER['HTTP_HOST']."/admin/".$comp_logo;
$page_link = "//".$_SERVER['HTTP_HOST']."/admin/support/";
?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section style="height: auto;" class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo $url2; ?>"
                    style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle"
                    alt="User Image">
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
                <a href="<?php echo $page_link; ?>add_ticket.php">
                    <i class="fa fa-plus"></i>
                    <span>Open New Ticket</span>
                </a>
            </li>



            <li class="treeview">
                <a href="<?php echo $page_link; ?>list_ticket.php?p=1">
                    <i class="fa fa-user"></i>
                    <span>Manage Tickets</span>
                </a>
            </li>
            <li class="treeview">
                <a href="<?php echo $page_link; ?>chat/chat.php">
                    <i class="fa fa-comments-o"></i>
                    <span>Rapid Action Chat</span>
                </a>
            </li>
            <li class="treeview">
                <a href="<?php echo $page_link; ?>admin_chat.php">
                    <i class="fa fa-comments-o"></i>
                    <span>View Team Chat</span>
                </a>
            </li>
            <!--
        	  <li class="treeview">
                <a href="chat/chat.php">
                  <i class="fa fa-comment-o"></i>
                  <span>Chat</span>
                </a>
              </li> -->

                <!--     <li class="treeview">
                    <a href="<?php echo $page_link; ?>add_contract.php">
                      <i class="fa fa-plus"></i> <span>Add New AMC</span> 
                     - <i class="fa fa-angle-left pull-right"></i>  
                    </a>
             </li>-->
            <li class="treeview">
                <a href="<?php echo $page_link; ?>amc-dues.php?p=1">
                    <i class="fa fa-thumbs-up"></i><span>Add New AMC</span>
                </a>
            </li>
            <li class="treeview">
                <a href="<?php echo $page_link; ?>list_contract.php?p=1">
                    <i class="fa fa-thumbs-up"></i><span>Manage AMC</span>
                </a>
            </li>

            <li class="treeview">
                <a href="<?php echo $page_link; ?>list-amc-dues.php?p=1">
                    <i class="fa fa-thumbs-up"></i><span>Manage AMC Dues</span>
                </a>
            </li>

            <li class="treeview">
                <a href="<?php echo $page_link; ?>customers.php?p=1">
                    <i class="fa fa-user"></i>
                    <span>Manage Customers</span>
                </a>
            </li>
            <li class="treeview">
                <a href="<?php echo $page_link; ?>services.php?p=1">
                    <i class="fa fa-rocket"></i>
                    <span>Manage Services</span>
                </a>
            </li>
            <!--- 
                <li class="treeview">
                  <a href="vconnect.php">
                    <i class="fa fa-share-alt"></i>
                    <span>Email/SMS Alerts</span>
                  </a>
                </li>
            --->
            <li class="treeview">
                <a href="<?php echo $page_link; ?>sla.php">
                    <i class="fa fa-quote-right"></i>
                    <span>Manage SLA</span>
                </a>
            </li>

            <li class="treeview">
                <!--<a href="reports_details.php?p=1">-->
                <a href="<?php echo $page_link; ?>help_desk_status.php?p=1">
                    <i class="fa fa-calendar"></i>
                    <span>Analytical Reports</span>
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