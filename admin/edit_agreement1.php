<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
// print_r($_SESSION);
// die;

       // $get_sno_decode = base64_decode($_GET['customer_id']);
       $get_sno_decode =$_GET['customer_id'];
       $sla_id =$_GET['sla_id'];

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit']))
         {

	  $qryupdate = "update support_sla set sla='".$_POST['editor1']."' where company_id='".$_SESSION['company_id']."' and sno ='".$_POST['sla_id']."' ";
	   $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  
	  
	  if(isset($result))
	  {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA/SLA Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
echo "<script>alert('sla updated successfully');</script>";	 					  	 
       header("Location: edit_agreement1.php?customer_id=".$_POST['customer_id']."&sla_id=".$_POST['sla_id']."&p=1");
        exit;

	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
}



    $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and sno = '".$sla_id."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);

	
	
	




		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>
	
	
	<style>
/* Allow vertical resize */
.cke {
    resize: both !important;
}

/* REMOVE fixed height restriction */
.cke_contents {
    height: auto !important;
    min-height: 400px !important;
}

/* AdminLTE / Bootstrap fix */
.box,
.box-body,
.content-wrapper,
.form-group {
    overflow: visible !important;
}
</style>



<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
        
           <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Compose / Agreement</li>
          </ol>
        </section>
                    <div class="container-fluid"> 

                <div class="box box-primary mar-t-20">
                  <div class="box-header">
                    <div class="caption">
                      <h4 class="box-title">Compose/Agreement </h4>
                    </div>
                    
                  </div>

                  
                    <div class="box-body">
                                <form role="form" method="post" action="edit_agreement1.php">


<input type="hidden" name="sla_id" value="<?php echo $rowtransv1['sno']?>">

                                     <textarea class="ckeditor" name="editor1" id="editor1" >
                                      <?php 

echo $rowtransv1['sla'];

                                       ?>

                                      </textarea>
                                   <br>
               

                                   <input type="hidden" name="customer_id" value="<?php echo $get_sno_decode; ?>">
                                   <center>

                  <div class="form-actions " >
                <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Update Agreement</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>


</div>

                                  
                           
                                </form>
								 </div>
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
	 
	 


  <script>


    $(document).ready(function(){
var save = $("#save").hide();
var save = $("#reset").hide();
    });
    
    function change(){


      alert("Not editable , Agreement already Approved !! ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }

    function chang(){


      alert("Not editable , Agreement already generate !! ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }
  </script>
  
  
<script>
CKEDITOR.replace('editor1', {
    resize_enabled: true,
    resize_dir: 'vertical',  // ONLY height
    height: 400
});
</script>

