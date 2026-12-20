<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll Reports Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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
                <li class="active">Payroll Reports</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Payroll Reports</h1>
        </section>
		
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li>
                    <a href="report_recommended.php">Recommended Reports</a>
                  </li>
                  <li>
                    <a href="report_management.php?p=1">Analytical Reports</a>
                  </li>
				  <li>
                    <a href="report_receivable.php?p=1">Manage Receivable Account</a>
                  </li>
				 <li>
                    <a href="report_payable.php?p=1">Manage Payable Account</a>
                  </li>
				  <li class="active">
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
                            <h4 class="media-heading"><a href="#">Activities & Time by employee</a></h4>
                            Displays the activity duration of any project/service for customers.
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
                            <h4 class="media-heading"><a href="report_payee_emp.php?p=1">Employee Contact List</a></h4>
                            Displays the list of employees register in the USM with their details of contact information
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
                            <h4 class="media-heading"><a href="#">Salary Credited by employee</a></h4>
                            Displays the salary amount credited to a employee in the given duration along with the details of salary components.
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
                            <h4 class="media-heading"><a href="#">PF payable by employee</a></h4>
                            List the PF contribution for a employee by the company.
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
                            <h4 class="media-heading"><a href="#" class="ketchup" title="">TDS/Tax payable by employee</a></h4>
                            List the TDS/Tax payable deducted from the employee salary.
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
                            <h4 class="media-heading"><a href="#">ESI payable by employee</a></h4>
                            List the ESI account Payable by the company & deducted from employee salary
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