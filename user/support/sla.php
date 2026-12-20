<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 


$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);
 


	 
	 
		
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

     <!--  <div style="min-height: 903px;" class="content-wrapper">
 -->     <section class="content-bar" style="height: 50px !important;">
          <!-- <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Service Desk</a></li>
            <li><a href="list_contract.php">Manage Contract</a></li>
            <li><a href="amc-dues.php">Add New AMC</a></li>
            <li class="active">Manage AMC Dues</li>
          </ol> -->
        </section> 
        <section class="content-header">
         <!--  <h1>SLA</h1> -->
        </section>
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                       <!--  <div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left"> -->

                                       <div class="box box-primary">
                  <div class="box-header">
                                  <i class=""></i>SLA
                                </div>
                            

                            <div class="box-body" style="display: block;">
                               
                                    <textarea class="ckeditor" name="editor1" id="editor1" readonly><?php echo $rowtransv1['sla']; ?></textarea>
                                
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/basic/ckeditor.js"></script>
 <?php include_once("footer.php"); ?>

<?php
}

	 ?>