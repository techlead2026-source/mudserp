<?php 
include_once('chklogin.php');
     if ($val==1)
     {
           visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Downloads Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
  
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Dashboard <small>reports & statistics</small></h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
            <div class="container-fluid">
                <div class="row centered-form">
                    <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
                    <h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
                    </div>
                    <!------------------------------>
                    <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:black;"><b>Download Center </b></h3>
			 			</div>
						
						
			 			<div class="panel-body" style="text-align:left;">
						<h4>USM 1.0</h4>
									<ul>
									<li><a href="../USM 1.0 Overview.pdf" target="_blank">USM 1.0-Overview</a></li>
									<li><a href="../USM-Get Started Guide.pdf" target="_blank">Quick Get Started Guide</a></li>
                                                                        <li><a href="../USM 8.3.2.0-Overview.pdf" target="_blank">USM 8.3.2.0-Overview</a></li>
									</ul>
									<hr>
						<h4>USM - Account Manager</h4>
									<ul>
									<li><a href="../USM 1.0-Account Manager.pdf" target="_blank">USM User Manual 1.0.1 - Account Manager </a></li>
									<li><a href="../FAQs-USM 1.0-Account Manager.pdf" target="_blank">FAQs - USM 1.0 - Account Manager</a></li>
									<li><a href="../Accounts  Definitions.pdf" target="_blank">Basic Account Definitions</a></li>
									</ul>
									<hr>
									
						<h4>USM - Lead Manager</h4>
									<ul>
									<li><a href="../FAQs-USM 1.0-Lead Manager.pdf" target="_blank">FAQs - USM 1.0 - Lead Manager </a></li>
									</ul>
                                                <hr>
									
						<h4>USM - Support Manager</h4>
									<ul>
									<li><a href="../USM Support Manager- User Manual ( USM 8.2.1.0).pdf" target="_blank">USM Support Manager- User Manual ( USM 8.2.1.0)</a></li>
                                                                        <li><a href="../USM Help Desk & Priority Definitions.pdf" target="_blank">USM Help Desk & Priority Definitions</a></li>
									</ul>
                                                
                                                </div>
					
					
	    		</div>
    		</div>
                    <!------------------------------>
           </div>
    </div>
</div>

	 <?php include_once("footer.php");
	 
	}

 ?>