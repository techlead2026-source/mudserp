<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Reports Recommended Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	  $qryacc_n="select * from account_name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
	  }
	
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
                <li class="active">Recommended Reports</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Recommended Reports</h1>
        </section>
		
		<section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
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
                            <h4 class="media-heading"><a href="report_recommended_debtor.php?p=1">Trade Receivable(Debtors) List</a></h4>
                            Shows list of Trade Receivable(Debtors).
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
                            <h4 class="media-heading"><a href="report_recommended_creditor.php?p=1">Trade Payable(Creditors) List</a></h4>
                            Shows list of Trade Payable(Creditors).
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
                            <h4 class="media-heading"><a href="profit.php">Profit and Loss</a></h4>
                            Shows money an enterprise earned (INCOME) and Enterprises total expenses so that enterprise profitability can be calculated. It's also called Income Statement.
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
                            <h4 class="media-heading"><a href="report_recommended_blncsheet.php">Balance sheet</a></h4>
                            Shows financial statement that summarizes a company's assets, liabilities and shareholders' equity at a specific point in time. These three balance sheet segments give investors an idea as to what the company owns and owes, as well as the amount invested by the shareholders.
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
                            <h4 class="media-heading"><a href="#" class="ketchup" title="">Profit and Loss (VI)</a></h4>
                            Shows money you earned (income) and money you spent (expenses) so you can see how profitable you are. Also called an income statement.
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
                            <h4 class="media-heading"><a href="#">Balance sheet(VI)</a></h4>
                            Lists what you own (assets), what your debts are (liabilities), and what you have invested in your company (equity).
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
                            <h4 class="media-heading"><a href="report_recommended_company.php">Company at a Glance</a></h4>
                            Displays Enterprise sales/Service, Purchase & Expenses in year-over-year comparisons using bar graphs.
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
                            <h4 class="media-heading"><a href="report_recommended_trans.php?p=1">Transaction list by Date Range</a></h4>
                            Displays all type of transactions( Sales/service, Purchase, Expenses, Salary Expenses, Borrowings etc) for which payment has been done completely.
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
                            <h4 class="media-heading"><a href="report_recommended_equity.php?p=1">Equity Statement</a></h4>
                            Displays the statement of Equity.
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
                            <h4 class="media-heading"><a href="report_recommended_cheque.php?p=1">Cheque Details</a></h4>
                            Displays all Payment Transactions done by Cheque ( Details with cheque no.)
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
                            <h4 class="media-heading"><a href="report_recommended_product.php?p=1">Manage Products & Inventrory</a></h4>
                            Displays Product list along with Product availability & inventory Asset value.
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
                            <h4 class="media-heading"><a href="report_recommended_emp.php?p=1">Employee Contact List</a></h4>
                            Displays Employee's List along with their Personal Details (Email, Contact no & Address).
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
                            <h4 class="media-heading"><a href="report_recommended_mngacct.php?p=1">Manage Account Notes</a></h4>
                            List the account Transactions manually added by auditors to adjust or forgotten transactions during any financial Year.This list allows you to update/delete any manually added transaction.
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
                            <h4 class="media-heading"><a href="report_recommended_ser.php?p=1">List Services</a></h4>
                            Displays the List of Services registered in the Goodpickborg.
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
                            <h4 class="media-heading"><a href="report_recommended_bank.php?p=1">List Banks</a></h4>
                            Displays the List of Bank accounts of the company registered in the Goodpickborg. It lists Both type ( Corporate/Non-Corporate) of Bank accounts. But in the Account Audit Reports, Only Corporate Bank Account's transactions are being counted.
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