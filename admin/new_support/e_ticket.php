
<?php

include_once('chklogin.php');

if ($val==1){
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/E-mail For E-Ticketing Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//============================Close===============================// 
		
		

$qry_exist = "select * from user where company_id = '".$_SESSION['company_id']."'";
$dataExist = mysqli_query($db,$qry_exist);
$info1 = mysqli_fetch_assoc($dataExist);
$email_get = $info1['email_get'];

?>

<?php 
   
   
		if(isset($_POST['email_save'])){


			$qry_exist = "select * from user where email_get = '".$_POST['email_get']."' and company != '".$_SESSION['company']."'";
			$dataExist = mysqli_query($db,$qry_exist);
			$info1 = mysqli_fetch_assoc( $dataExist );
			
			if(empty($info1)){
				
			$qryupdt="update user set email_get = '".$_POST['email_get']."'  where company_id = '".$_SESSION['company_id']."'";
				$rsupdt = mysqli_query($db,$qryupdt) or die (mysqli_error($db));
							visited($_SERVER['REMOTE_ADDR'], 'Updated:Help Desk Management/Updated E-mail For E-Ticketing ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

				echo "<script language=javascript>alert('updated successfully');window.location.href='e_ticket.php';</script>"; 

			}else{

				print'<script>alert("Your below support email id being used by company '.$info1['company'].', Kindly update your own correct support desk email id..  ");</script>'; 
				$xyz =  "e_ticket.php";
				echo "<script language=javascript>window.location.href='e_ticket.php';</script>";

			}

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
    margin-top: 2%;
    margin-left: -20px;
	margin-bottom:2%;
}

@media screen and (max-width:768px){
	.btn-primary{
		float:right;
		margin-top:10px;
	}
	.ivr-section{
		padding-bottom:20px;
	}
	
}
 </style>
   <!-- Content Wrapper. Contains page content -->
     
     <div style="min-height: 903px;" class="">
        
        <section class="content-header">
          <h1>E-mail For E-Ticketing</h1>
		  <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
        <div class="col-md-12">

          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> E-mail For E-Ticketing
              </div>
            </div>
			</div> 
		</div>
		</div>
		<section class="ivr-section" style="background:white;">
					<div class="row">
					<div class="col-sm-12 form-section ">
						<form action="e_ticket.php" method="POST">
						<div class="row">
						<div class="col-sm-10 ">
							<input class="form-control" placeholder="Enter Your Email" value="<?php echo $email_get?>" name="email_get">
						</div>
						<div class="col-sm-2  ">	
							<button class="btn btn-primary" name="email_save">Submit</button>
						</div>
						</div>
						</form>
				</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
					 <b><p style="color:red;">Note :  </p></b> 
					 <p>
						1. Pleas enable forwarding of your email id to "sd2016mail2026@borgerp.com" to activate generation of online tickets received to your support email id. 
					 </p>
					 <p>
						2. Auto generation of tickets from your support email id will happen only if your customer is sending / reporting issue to your support email id from his/her registered email id in the borg desk ERP. 
					 </p>
					</div>
				</div>
		
		</section>
     
    
	</section>

</div>           
                                 
             




                          
                    <!--add user contact form starts here-->
      
        <!--ends section here---->
       <script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});
</script>
<!----------------------- End : Your page Content ----------------------->
<?php include_once("footer.php");
	}
?>
