<!DOCTYPE html>
<?php

	if (isset($_POST['submit'])){
		 mysqli_set_charset($db, "utf8mb4");
    if(!empty($_POST['name'])){ 
      $qryupdate = "insert into tbl_support_chat_template (name, content, company_id) values('".mysqli_real_escape_string($db,$_POST['name'])."','".mysqli_real_escape_string($db,$_POST['editor1'])."','".$_SESSION['company_id']."')";
      $result = mysqli_query($db, $qryupdate) or die(mysqli_error($db));
	        visited($_SERVER['REMOTE_ADDR'], 'Added:Help Desk Management/Added Chat Template ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    

      print'<script>alert ("Template saved successfully");window.location.href="chat_template.php";</script>';  
    } else {
      print'<script>alert ("There is some error, please try again");window.location.href="chat_template.php";</script>';
    }
	 
}

		
		     
	?>

<!----------------------- Start : Your page Content ----------------------->
	<style>
	.fa.fa-microphone{
		    float: right;
    bottom: 27px;
    position: relative;
    font-size: 21px;
    right: 20px;
}
	
	</style>
      <!-- Content Wrapper. Contains page content -->
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!---<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Add Template
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Add Template </h4>
                                </div>
                                <div class="caption pull-right">
                                  <span onclick="openchatTemplate()" class="fa fa-times-circle-o fa-2x ticket-cross"></span>
                                </div>    
                                 
                            </div>
                            <div class="box-body">
                                <form role="form" method="post" action="">
                                    <input type="text" name="name" class="form-control" placeholder="Subject" id="output">
									<span onclick="startSpeechRecognition('output')"><i class="fa fa-microphone"></i></span>
								<?php include_once '../voice_text/voice_typing.php'; ?>
                                    <br>
                                    <textarea class="form-control" name="editor1" id="" placeholder="Enter Content Here..."></textarea>
                                   <br>
									<div class="form-actions right" style="text-align:right;">
									 <button type="reset" class="btn default no-border-radius">Reset</button>
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius" style="margin:0px 10px">Save Template</button>
                             
                              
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
