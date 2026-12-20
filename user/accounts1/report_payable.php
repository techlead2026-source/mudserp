<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Reports Payable Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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
                <li class="active">Manage Payable Account</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Manage Payable Account</h1>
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
				 <li class="active">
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
                            <h4 class="media-heading"><a href="report_payable_product.php?p=1">Purchase by Product/Service</a></h4>
                            Displays a list of all products/Services contains their respective Purchase Value (INR) in the given date range.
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
                            <h4 class="media-heading"><a href="report_payable_vendor.php?p=1">Purchase by vendor/supplier</a></h4>
                            List of Vendors/Suppliers along with the payment that has been paid to them against purchase.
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
                            <h4 class="media-heading"><a href="report_payable_od.php?p=1">Trade Payable by vendor/supplier</a></h4>
                            List of Vendors/Suppliers along with the Over Draft (OD) payment that has not been paid yet to them against purchase.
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
                            <h4 class="media-heading"><a href="report_payable_ven.php?p=1">List Vendors</a></h4>
                            List all Registered Vendors in the USM along with the their Contact information & details.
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
                            <h4 class="media-heading"><a href="report_payable_tds.php?p=1" class="ketchup" title="">TDS Payable</a></h4>
                            Displays Purcahse Transactions having TDS Payment to be deposited in to your Vendor/supplier's PAN Card ( TDS) Account to the Government.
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
                            <h4 class="media-heading"><a href="report_payable_expense.php?p=1">List Expense Transactions</a></h4>
                            Displays the List of All type of Expenses ( Purcahse, Salary, Company General Expenses & Other expenses) Transactions.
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
                            <h4 class="media-heading"><a href="report_payable_total.php?p=1">Total Paid Payment in the Duration</a></h4>
                            Total Expenses incurred by an enterprise in the given duration ( Date Range).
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
                            <h4 class="media-heading"><a href="report_payable_chk.php?p=1">Debit Cheque Details</a></h4>
                            List the Debit tarnsactions ( Expense, Purcahse, Salary etc.) done by cheque.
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