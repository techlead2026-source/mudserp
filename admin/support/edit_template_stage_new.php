<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit'])){
	
	  $qryupdate = "UPDATE `template_stage2` SET `type`='".$_POST['name']."',`text`='".$_POST['editor1']."' WHERE id = '".$_POST['id']."' ";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  
	 
	  if(isset($result)){
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Template Update', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
        print'<script>alert ("Template Update successfully");</script>';  
	  } else {
		    print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}


    $qrytransv="select * from template_stage2 where id='".$_GET['id']."'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);

		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      
       
        
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Update Stage Template
                                </div>
                            </div>

                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
                                    <input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['type'];?>" readonly />
									
									
									 
									 
                                    <br>
                                    <textarea class="ckeditor" name="editor1" id="editor1"><?=$rowtransv1['text'];?></textarea>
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
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once("footer.php"); ?>


<?php
}

	 ?>