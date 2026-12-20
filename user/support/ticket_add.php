<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	
	 
	 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<head>
	<?php include_once('head.php'); ?>
  </head>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
<!--       <div style="min-height: 903px;" class="content-wrapper">
 -->        <section class="content-bar" style="height: 50px !important;">
         <!--  <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Support Desk</a></li>
            <li class="active">Add Ticket</li>
          </ol> -->
        </section>
        <section class="content-header">
          <h1>Add Ticket</h1>
        </section>
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class=""></i>Add Ticket
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">
                                <h4>Support Task has been added successfully !!</h4>
                                <br>
                                <button type="button" onclick="closeWindow()" class="btn btn-warning btn-sm">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>


<?php
}

	 ?>

<script type="text/javascript">
  function closeWindow(){
    window.close();
  }
  
</script>