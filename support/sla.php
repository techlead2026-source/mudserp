<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	
$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'";
$rstransv = $conn->query($qrytransv);
$rowtransv1 = $rstransv->fetch_array();
  ?>
<html lang="en">
  <head>
	<script type="text/javascript" src="../ckeditor/ckeditor_basic.js"></script>
    <?php include_once('head.php'); ?>
        <style>
            p {
               text-align: left;
            }
        </style>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper" style="min-height:450px;">
	
	
        <div class="container" style="border:0px;">
		
            <div class="row centered-form">
		<ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">SLA</li>
            </ol>
        <center>
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>SLA</b></h3>
			 			</div>
						
			 			<div class="panel-body">
                                                    <p>
                                     <?php echo $rowtransv1['sla']; ?>
                                      
			</p>
			
                                     
			    	</div>
	    		</div>
    		</div>
			</center>
    	</div>
		
    </div>
      </div>
    <?php include_once('footer.php'); ?>
  </body>
</html>
<?php
}
	 ?>
