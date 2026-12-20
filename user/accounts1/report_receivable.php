<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Manage Receivable Account Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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
                <li class="active">Manage Receivable Account</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Manage Receivable Account</h1>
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
				  <li class="active">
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
                            <h4 class="media-heading"><a href="report_receivable_tds.php?p=1">TDS Receivable</a></h4>
                            Displays Sales/service (Income) Transactions having TDS Payment either to be received from Customers or has been deposited by customer in to your enterprise's PAN Card ( TDS) Account to the Government.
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
                            <h4 class="media-heading"><a href="report_receivable_cus.php?p=1">List Customers</a></h4>
                            List all Registered customers in the USM along with the their Contact information & details.
                        </div>
                    </div>
                </div>
                </div>
				<div class="row">
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="report_receivable_transaction.php?p=1">Transaction List by Customer- (Only Paid)</a></h4>
                            List of Sales/Service (Income) transactions which have been cleared (Paid) by Customers. ( Not showing Transactions containing Over Draft Payment).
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
                            <h4 class="media-heading"><a href="report_receivable_product.php?p=1">Sale by Product/Service</a></h4>
                            List all products/Services contains their respective Sale Volume (INR) in the given date range.
                        </div>
                    </div>
                </div>
                </div>
				<div class="row">
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="report_receivable_customer.php?p=1" class="ketchup" title="">Sale by Customer</a></h4>
                            List of the customers having their paid amount against Sale Volume of Products/Service in the given date range.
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
                            <h4 class="media-heading"><a href="report_receivable_od.php?p=1">Trade Receivable by Customers</a></h4>
                            List of Customers & their respective Over Draft (OD) Amount ( To be Paid by Customer) given against them.
                        </div>
                    </div>
                </div>
                </div>
				<div class="row">
                <div class="col-md-6 mart15">
                    <div class="media">
                        <div class="media-left media-middle">
                            <a href="#">
                                <img class="media-object" src="../lead/images/report.jpg" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="report_receivable_chk.php?p=1">Credit Cheque Details</a></h4>
                            List the Income transactions done by cheque.
                        </div>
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