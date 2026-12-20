<!DOCTYPE html>
<?php
include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");
     if ($val==1)
     {
		 
		

  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/ Edit Default Whatsapp Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

mysqli_set_charset($conn, "utf8mb4"); 	 					  	 



		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		 /*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/
		//==============================================================// 
		
		
		if(isset($_POST['submit'])){
			
			  
			
			
			$id= mysqli_real_escape_string($conn,$_POST['id']);
			$label_name= mysqli_real_escape_string($conn,$_POST['label_name']);
			$template_name= mysqli_real_escape_string($conn,$_POST['template_name']);
			$message= mysqli_real_escape_string($conn,$_POST['message']);
			$company_id= mysqli_real_escape_string($conn,$_SESSION['company_id']);
			
			  
			

 
			
			 $qry_update_camp= "UPDATE `whatsapp_template` set label='$label_name',template_name='$template_name',content='$message',company_id='$company_id' where id='$id'";  
			
			mysqli_query($conn,$qry_update_camp);
			  	visited($_SERVER['REMOTE_ADDR'], 'Updated:Task Management/Updated Default Whatsapp Template ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

			echo "<script>alert('Template updated successfully');window.location.href='wa_task_notify.php';</script>"; 
		}
		
		
		



$qry_select= "select * from whatsapp_template where id='".$_GET['id']."'";
$result_qry= mysqli_query($conn,$qry_select);
$rowre= mysqli_fetch_assoc($result_qry);


         
	?>
	
		
	
	
<link rel="stylesheet" href="../css/bootstrap-multiselect.css">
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
		 .content-header{
			 margin-top:80px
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
        <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-header" style="">
		
       
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 template-formm" style="">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i> Edit Template
                                </div>
                            </div>
							 <div class="box-body" style="display: block;">
							<form class="form" action="edit_template.php" method="POST">
							
							<input type="hidden" value="<?php echo $rowre['id']?>" name="id">
							
							
							<div class="col-md-4">
							<div class="form-group">
							<label>Label Name</label>
							<input type="text" class="form-control" name="label_name" value="<?php echo$rowre['label'] ?>" required>
							</div>
							</div> 
							
							
							<div class="col-md-4">
							<div class="form-group">
							<label>Template Name</label>
							<input type="text" class="form-control" name="template_name" value="<?php echo $rowre['template_name'] ?>" readonly required>
							</div>
							</div>  
							


							<div class="col-md-12">
							<div class="form-group">
							<label>Message</label>
							<textarea class="form-control" name="message" id="content" rows="5"><?php echo $rowre['content'] ?></textarea>
							</div>
							</div>
							
							
							
							
							
							<div class="col-md-12 text-right" style="padding-bottom:20px;">
						<button type="reset" class="btn btn-secondary">Reset</button>							
					<button class="btn btn-primary" name="submit">Submit</button>
</div>

							
							
                           </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>




<?php
}

	 ?>
	 


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../js/bootstrap-multiselect.js"></script>

<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/footer.php"); ?>


<script type="text/javascript"> 
    $(document).ready(function() {
        $('#lead_status_for_repeat').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            buttonWidth: '100%',
            maxHeight: 250,
            nonSelectedText: 'Select Lead Status'
        });
    });
	
	
	function fetchcontent(template_name){
		
		if(template_name !== "") {
	$.ajax({
		
		url:'get_content.php',
		type: 'GET',
		data: {template_name:template_name},
		success: function(response){
			 $('#content').val(response.trim()); 
		}
	});
	 }
		
	}
</script>


<script>

$('form').submit(function(e){
    var type = $('select[name="camp_type"]').val();
	var leadStatusRepeat = $('#lead_status_for_repeat').val();
    
    if(type === "One Time" && $('#lead_status').val() === null){
        alert("Please select a lead status for One Time campaign");
        return false;
    }

    if(type === "Repeat" || type === "Retarget"){
         if (!leadStatusRepeat || leadStatusRepeat.length === 0) {
        alert('Please select at least one Lead Status for "' + type + '" Campaign.');
        return false; 
    }
        // if($('#no_of_days').val() <= 0){
            // alert("Number of days should be greater than 0");
            // return false;
        // }
        if($('#end_date').val() === ''){
            alert("End date is required for this campaign");
            return false;
        }
    }

}); 



$(document).ready(function(){
    $('select[name="camp_type"]').change(function(){
        var selectedVal = $(this).val();
        
        if (selectedVal === "One Time") {
            $('.col-md-4:has(#lead_status)').show();
			$('#campaign_name').text('One Time');
        } else {
			 $('#lead_status').val('');
            $('.col-md-4:has(#lead_status)').hide();
        }
		
		 if (selectedVal === "Repeat" || selectedVal === "Retarget") {
            $('.col-md-4:has(#no_of_days)').show();
			$('#campaign_name').text(selectedVal);
        } else {
			 $('#no_of_days').val('');
            $('.col-md-4:has(#no_of_days)').hide();
        }
		
		 if (selectedVal === "Repeat" || selectedVal === "Retarget") {
            $('.col-md-4:has(#time)').show();
        } else {
			 $('#time').val('');
            $('.col-md-4:has(#time)').hide();
        }
		
		if (selectedVal === "Repeat" || selectedVal === "Retarget") {
            $('.col-md-4:has(#lead_status_for_repeat)').show();
        } else {
			 $('#lead_status_for_repeat').val('');
            $('.col-md-4:has(#lead_status_for_repeat)').hide();
        }
		
		 if (selectedVal === "Repeat" || selectedVal === "Retarget") {
            $('.col-md-4:has(#end_date)').show();
            $('.col-md-4:has(#run_today)').show();
        } else {
			 $('#end_date').val('');
			 $('#run_today').prop('checked', false);
            $('.col-md-4:has(#end_date)').hide();
            $('.col-md-4:has(#run_today)').hide();
        }
		
		
    });
});
</script>
<script>
    // Set today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('end_date').setAttribute('min', today);
</script>