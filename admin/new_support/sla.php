<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 if (!has_permissions('SD_10')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}

visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit']))
         {
		//echo $_POST['editor1'];
	$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
	  $rowtransv = mysqli_num_rows($rstransv);
	  if($rowtransv > 0)
	  {
	  $qryupdate = "update support_sla set sla='".$_POST['editor1']."' where company_id='".$_SESSION['company_id']."'";
	  $result = mysqli_query($db,$qryupdate) or die(mysqli_error($db));
	  }
	  else
	  {
	  $qryupdate = "insert into support_sla (sla,company_id) values('".$_POST['editor1']."','".$_SESSION['company_id']."')";
	  $result = mysqli_query($db,$qryupdate) or die(mysqli_error($db));
	  }
	 // echo $qryupdate;
	  if(isset($result))
	  {

visited($_SERVER['REMOTE_ADDR'], 'Saved:Help Desk Management/SLA/SLA Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

        print'<script>alert ("SLA saved successfully");</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}
$qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
	  $rowtransv1 = mysqli_fetch_array($rstransv);
 


	 
	 
		$menu_active="sla";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
	  
	   <style>
	  @media screen and (max-width:700px){
		 .res_dev{
		  margin-top:10px;
	  } 
	  .sla-formm{
		  padding:0;
	  }
	  .form-actions .btn.default{
		  float:right;
		  margin-right:5px;
	  }
	  }
	 
	  </style>
     
        
        <section class="cus-list res_dev">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 sla-formm">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Compose/Edit SLA
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">
-->
                <div class="box box-primary mar-t-20">
                  <div class="box-header">
                    <div class="caption">
                      <h4 class="box-title">Compose/Edit SLA </h4>
                    </div>
                    
                  </div>
                    <div class="box-body">
                                <form role="form" method="post" action="sla.php">
                                    <textarea class="ckeditor" name="editor1" id=""><?php echo $rowtransv1['sla']; ?></textarea>
                                   <br>
									<div class="form-actions right" >
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Save SLA</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once("footer.php"); ?>


<?php
}

	 ?>