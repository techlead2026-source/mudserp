<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Analytical Reports Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="index.php"><i class="fa fa-home"></i>Account Manager</a></li>
                <li class="active">Analytical Reports</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Analytical Reports</h1>
        </section>
		
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li>
                    <a href="report_recommended.php">Recommended Reports</a>
                  </li>
                  <li class="active">
                    <a href="report_management.php?p=1">Analytical Reports</a>
                  </li>
				  <li>
                    <a href="report_receivable.php?p=1">Manage Receivable Account</a>
                  </li>
				                    <li>
                    <a href="report_payable.php?p=1">Manage Payable Account</a>
                  </li>
				  <li>
                    <a href="report_payee.php?p=1">Payroll Reports</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
		
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="#">Sales Performance</a></h4>
                            Displays comparative analysis of Monthly Sales Volume (INR) of current & Previous finanacial years by using bar graghs.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="#">Expense Performance</a></h4>
                            Displays comparative analysis of Monthly Expenses of current & Previous finanacial years by using bar graghs.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="#">Purchase Performance</a></h4>
                            Displays comparative analysis of Monthly Purchase Volume (INR) of current & Previous finanacial years by using bar graghs.
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="#">Company OverView</a></h4>
                            Displays sales/Service, Purchase, Expenses, Profit/Loss for the selected financial Year. It also shows the comparative analysis of Business Earned by the Source of Lead.
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!----------------------- End : Your page Content ----------------------->
    <?php include_once("footer.php"); ?>
    <?php
}
?>