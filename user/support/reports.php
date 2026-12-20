<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Analytical Reports Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
	
	 include_once("head.php");		
     include_once("header.php");	
   include_once("sidebar.php");
	
	 ?>
<html lang="en">
  <head>
   
	
</style>
  </head>
  <body>
  <div id="main">
    
	
	<div id="page-content-wrapper">
	

        <div style="min-height: 903px;" class="content-wrapper">
        
		<div class="row centered-form ">
		<section class="content-bar">
                    <ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">Analytical Reports</li>
            </ol>
			</section>
			<div style="float:left; width:45%; margin:auto 2% auto 3%;">
			<div class="img" style="float:left; height:70px; width:70px; margin:2%; background-image:url(images/report.jpg)"></div>
			
           <h5 style="font-weight:bold; color:#007ca6;"><a href="reports_details.php?p=1" class="ketchup" title="">Ticket summary - In details</a></h5>
			<p style="font-size:11px; text-align:justify;"></p>
			</div>
			
			<div style="float:left; width:45%; margin:auto 3% auto 2%;">
			<div class="img" style="float:left; height:70px; width:70px; margin:2%; background-image:url(images/report.jpg)"></div>
                        <h5 style="font-weight:bold; color:#007ca6;"><a href="reports_department.php?p=1" class="ketchup" title="">Ticket summary -  Department wise</a></h5>
			<p style="font-size:11px; text-align:justify;"></p>
			</div>
			
			<div style="float:left; width:45%; margin:auto 2% auto 3%;">
			<div class="img" style="float:left; height:70px; width:70px; margin:2%; background-image:url(images/report.jpg)"></div>
                        <h5 style="font-weight:bold; color:#007ca6;"><a href="reports_priority.php?p=1" class="ketchup" title="">Ticket summary -  Priority wise</a></h5>
			<p style="font-size:11px; text-align:justify;"></p>
			</div>
			
			
                    
		</div>
    </div>
      </div>
   <?php include_once("footer.php"); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>



