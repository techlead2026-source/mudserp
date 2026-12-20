<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		  if (!has_permissions('SD_25')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}

     visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Edit Template Details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

	if (isset($_POST['submit'])){
	
	  $qryupdate = "UPDATE `tbl_sev_template` SET `name`='".$_POST['name']."',`content`='".$_POST['editor1']."' WHERE id = '".$_POST['id']."' ";
	  $result = mysqli_query($db, $qryupdate) or die(mysqli_error($db));
	  
	 
	  if(isset($result)){
     visited($_SERVER['REMOTE_ADDR'], 'Updated:Help Desk Management/Updated Template ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
        print'<script>alert ("Template Update successfully");</script>';  
	  } else {
		    print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}


    $qrytransv="select * from tbl_sev_template where id='".$_GET['id']."'";
    $rstransv = mysqli_query($db, $qrytransv) or die (mysqli_error($db));
	  $rowtransv1 = mysqli_fetch_array($rstransv);

		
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
      @media screen and (max-width:786px){
		 .cus-list{
			 margin-top:10px;
		 } 
		 .template-formm{
			 padding:0;
		 }
		 .form-actions .btn.default{
			 margin-right:5px;
		 }
	  }
	  .fa.fa-microphone{
		  position:relative;
		  float:right;
		  bottom:30px;
		  font-size:30px;
		  right:15px;
	  }
      </style> 
        
        <section class="cus-list">
            <div class="container-fluid">
			 <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 template-formm">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Update Template
                                </div>
                            </div>

                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
                                    <input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['name'];?>" id="output">
								<span onclick="startSpeechRecognition('output')"><i class="fa fa-microphone"></i></span>
								<?php include_once '../voice_text/voice_typing.php'; ?>
                                    <br>
                                    <textarea class="ckeditor summernote" name="editor1" id="summernote"><?=$rowtransv1['content'];?></textarea>
                                   <br>
									<div class="form-actions right" style="text-align:right;">
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Update Template</button>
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
<!--<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>-->
<?php include_once("footer.php"); ?>


<?php
}

	 ?>