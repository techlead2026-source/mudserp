<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	
	 
	 
    $menu_active="";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<head>
  </head>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->

      

      
       
        
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Add Ticket
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">-->
                            <div class="box box-primary">
                              <div class="box-header">
                                  <div class="caption pull-left">
                                  <h4 class="box-title">Add Ticket </h4>
                                  </div>
                                  
                              </div>
                              <div class="box-body">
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