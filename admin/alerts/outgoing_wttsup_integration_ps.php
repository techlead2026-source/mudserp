
<?php

include_once('chklogin.php');

if ($val==1){
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
		
		




		
  
  
  
  

  
  
  
  
		   if(isset($_POST['whatsaap_mobile'])){
			   
	
			   

  $qry_exist = "select id from mudsborg_ps_alert.whatsapp_key_ps where  company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){


      if(!empty($_POST['intract_key'])){
        $qryupdt="update mudsborg_ps_alert.whatsapp_key_ps set intract_key = '".$_POST['intract_key']."' , status ='".$_POST['whatsaap_type']."'  where  company_id = '".$_SESSION['company_id']."'";
        $rsupdt = mysqli_query($conn,$qryupdt) or die (mysqli_error($conn));
      }
	  

  
      }else{

        if(!empty($_POST['intract_key'])){

        $qryupdt1="insert into mudsborg_ps_alert.whatsapp_key_ps (added_by,company,status,intract_key,company_id) values ('".$_SESSION['user_id']."','".$_SESSION['company']."','".$_POST['whatsaap_type']."','".$_POST['intract_key']."','".$_SESSION['company_id']."')";
        $rsupdt1 = mysqli_query($conn,$qryupdt1) or die (mysqli_error($conn));
        }
		

      }

        print'<script>alert("Updated Successfully");</script>'; 
    echo "<script language=javascript>window.location.href='outgoing_wttsup_integration_ps.php';</script>";

   }
   
   
   

   





 ?>

<!----------------------- Start : Your page Content ----------------------->
 <style>

 .ivr-section .row{
	margin-right: 15px;
    margin-left: 15px;
 }
.form-control{
	margin-bottom:2%;
}
.form-section{
    margin-top: 5%;
    margin-left: -20px;
	margin-bottom:2%;
}
.content-wrapper{
	margin : 0px;
	margin-left -20px;
}
	@media screen and (max-width:768px){
	.btn-primary{
		margin-right:30px; 
	}
	.special-div{
		margin-bottom:20px;
	}
	.form-actions .btn{
		margin-right:5px;
	}
	.content-header{
		  margin-top:80px;
	  }
}
@media screen and (max-width:365px){
	.content-header h1{
		font-size:23px;
	}
	.close-buttonnn{
		margin-bottom:8px;
	}
}
 </style>
   <!-- Content Wrapper. Contains page content -->
     
     <div  class="content-wrapper">
        
        <section class="content-header" style="">
		<h1>What's App Outgoing Integration</h1>
		

        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
        <div class="col-md-12">

          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> What's App Outgoing Integration
              </div>
            </div>
			</div> 
		</div>
		</div>
		
		 <?php

                    $qry_exist = "select * from mudsborg_ps_alert.whatsapp_key_ps where  company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysqli_query($conn,$qry_exist);
 $dataExist = mysqli_fetch_assoc( $dataExist );




                     ?>
					 
					 
		<section class="ivr-section special-div" style="background:white;">
		
		<div class="row"> 
    <div class="col-sm-12 form-section ">
        <form action="outgoing_wttsup_integration_ps.php" method="POST" >
            <div class="row">
                <div class="col-sm-12" style="margin-bottom: 2%;">
					<label class="control-label">Select WhatsApp Service API Provider Name</label>
                    <select class="form-control" name="whatsaap_type">
                        <option value="interakt">Interakt</option>
                    </select>
                </div>
            </div>
            <div class="row" id="interakt_key_field">
                <div class="col-sm-12">
					<label class="control-label">Enter API Key (Received from Provider Portal)</label>
                    <input type="text" value="<?php echo $dataExist['intract_key'] ?>" class="form-control" placeholder="Enter Your Interakt Key" name="intract_key" id="intract_key">
                </div>
            </div>
    </div>
</div>
					<div class="row">
                         <div class="col-sm-12" style="text-align:right; margin-bottom: 5%;">
                    <button class="btn btn-primary" name="whatsaap_mobile">Submit</button>
						</div>
						</div>
						</div>
					</form>

				</div>	
		</section>
     </div>
	</section>

<?php include_once("footer.php");
	}
?>


