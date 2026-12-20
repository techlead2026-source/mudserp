
<?php

include_once('chklogin.php'); 

if ($val==1){

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
		
		
		   if(isset($_POST['submit'])){
			   


  $qry_exist = "select id from mudsborg_ps_alert.email_key_ps where  company_id = '".$_SESSION['company_id']."'";
    $dataExist = mysqli_query($conn, $qry_exist);
    $dataExist = mysqli_num_rows($dataExist);
    if($dataExist > 0){

$qry_update= "update mudsborg_ps_alert.email_key_ps set email_key='".$_POST['email_key']."',company_id='".$_SESSION['company_id']."',company='".$_SESSION['company']."'";
mysqli_query($conn,$qry_update);
echo "<script>alert('key updated successfully');window.location.href='email_outcoming_integration_ps.php';</script>";
     

  
      }
	  
	  else{

       $qry_insert= "INSERT INTO mudsborg_ps_alert.email_key_ps set email_key='".$_POST['email_key']."',company_id='".$_SESSION['company_id']."',company='".$_SESSION['company']."'";
mysqli_query($conn,$qry_insert);
echo "<script>alert('key added successfully');window.location.href='email_outcoming_integration_ps.php';</script>";
     
 
      }

       
   }
   
   
   

   





 ?>

<!----------------------- Start : Your page Content ----------------------->
 <style>
 .content-header{
		  margin-top:40px;
	  }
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
     
     <div  class="content-wrapper" >
        
      
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
        <div class="col-md-12">

          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-user"></i> Email Outgoing Integration
              </div>
            </div>
			</div> 
		</div>
		</div>
		
		 <?php

                    $qry_exist = "select * from mudsborg_ps_alert.email_key_ps where  company_id = '".$_SESSION['company_id']."'";
  $dataExist = mysqli_query($conn,$qry_exist);
 $dataExist = mysqli_fetch_assoc( $dataExist );




                     ?>
					 
					 
		<section class="ivr-section special-div" style="background:white;">
		
		<div class="row">
    <div class="col-sm-12 form-section ">
        <form action="email_outcoming_integration_ps.php" method="POST" >
           

           
			 <div class="row" id="" style="">
                <div class="col-sm-12">
					<label class="control-label">Enter API Key (Received from Provider Portal)</label>
                    <input type="text" value="<?php echo $dataExist['email_key'] ?>" class="form-control" placeholder="Enter Your Key" name="email_key" id="">
                </div> 
            </div>

            
            
   
    </div>
</div>
					<div class="row">
                         <div class="col-sm-12" style="text-align:right; margin-bottom: 5%;">
                    <button class="btn btn-primary" name="submit">Submit</button>
						</div>
						</div>
						</div>
					</form>
					

					
					
					
				</div>
					
		</section>
     </div>
    
	</section>

         
                                 
        
<!----------------------- End : Your page Content ----------------------->
<?php include_once("footer.php");
	}
?>


