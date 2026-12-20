<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited: Dashboard page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//
 ?>
<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Download Center</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Download Center <small>reports & statistics</small></h1>
        </section>
        <!-- new section starts here-->
          <section class="down-info">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="down-group">
                    <h2 class="title">USM - Unified SME Manager</h2>
                    <ul>
                      <li>USM 1.0-Overview <i class="fa fa-download"></i></li>
                      <li>Quick Get Started Guide<i class="fa fa-download"></i></li>
                      <li>USM 8.3.2.0-Overview<i class="fa fa-download"></i></li>
                    </ul>
                  </div>
                  <div class="down-group">
                    <h2 class="title">USM - Account Manager</h2>
                    <ul>
                      <li>USM User Manual 1.0.1 - Account Manager<i class="fa fa-download"></i></li>
                      <li>FAQs - USM 1.0 - Account Manager<i class="fa fa-download"></i></li>
                      <li>Basic Account Definitions<i class="fa fa-download"></i></li>
                    </ul>
                  </div>
                  <div class="down-group">
                    <h2 class="title">USM - Lead Manager</h2>
                    <ul>
                      <li>FAQs - USM 1.0 - Lead Manager<i class="fa fa-download"></i></li>
                    </ul>
                  </div>
                  <div class="down-group">
                    <h2 class="title">USM - Support Manager</h2>
                    <ul>
                      <li>USM Support Manager- User Manual ( USM 8.2.1.0)<i class="fa fa-download"></i></li>
                      <li>USM Help Desk & Priority Definitions<i class="fa fa-download"></i></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </section>
        <!--ends section here-->
      </div>
      
  
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
  <?php
}
?>  