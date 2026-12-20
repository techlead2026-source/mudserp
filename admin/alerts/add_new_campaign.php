<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
		

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Add Whatsapp Campaign Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 



		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
		if(isset($_POST['submit'])){
			if(isset($_POST['run_today'])){
				$run_today= date('Y-m-d');
			}
			else{
			$run_today= '';	
			}
			
			$camp_type= mysqli_real_escape_string($conn,$_POST['camp_type']);
			$lead_status= mysqli_real_escape_string($conn,$_POST['lead_status']);
			$temp_id= mysqli_real_escape_string($conn,$_POST['temp_id']);
			$days= mysqli_real_escape_string($conn,$_POST['days']);
			$end_date= mysqli_real_escape_string($conn,$_POST['end_date']);
			$company_id= mysqli_real_escape_string($conn,$_SESSION['company_id']);
			$lead_status_for_repeat= $_POST['lead_status_for_repeat'];
			$category= mysqli_real_escape_string($conn,$_POST['category']);
			$product= $_POST['product'];
			  
			if (is_array($lead_status_for_repeat)) {
				$final_status = implode(',', $lead_status_for_repeat);
			} 			else {
				$final_status = $lead_status_for_repeat;
					}
					
					if (is_array($product)) {
				$final_product = implode(',', $product);
			} 			else {
				$final_product = $product;
					}
				
if($camp_type == 'One Time')
{
    $qry_select_camp = "SELECT * FROM tbl_wttsup_campaigns
                        WHERE campaign_type='$camp_type'
                        AND lead_status='$lead_status'
                        AND category='$category'
                        AND company_id='".$_SESSION['company_id']."'";

    $rs_count = mysqli_query($conn, $qry_select_camp);

    while($row = mysqli_fetch_assoc($rs_count))
    {
        $db_products  = array_filter(array_map('trim', explode(',', $row['product'])));
        $new_products = array_filter(array_map('trim', explode(',', $final_product)));

        // Check if any selected product already exists
        $common_products = array_intersect($db_products, $new_products);

        if(!empty($common_products))
        {
            echo "<script>
                alert('A WhatsApp template already exists for Category: ".$category.", Lead Status: ".$lead_status.", and Product(s): ".implode(', ', $common_products).". Please delete or update the existing template before creating a new one.');
                window.location.href='add_new_campaign.php';
            </script>";
            exit();
        }
    }
}

// if($camp_type == 'Repeat'){				
    // $qry_select_camp_1 = "SELECT * FROM tbl_wttsup_campaigns WHERE campaign_type='$camp_type' AND lead_status_for_repeat='$final_status'";
    // $rs_count_1 = mysqli_query($conn, $qry_select_camp_1);
    
    // if(mysqli_num_rows($rs_count_1) > 0){
        // echo "<script>
            // alert('A template for the \"Repeat\" campaign type with the selected lead status $final_status already exists. Please delete the existing template before creating a new one.');window.location.href='add_new_campaign.php';
        // </script>";
		// exit(); 
    // } 
// }
 
			
			$qry_insert_camp= "INSERT INTO `tbl_wttsup_campaigns` (campaign_type,temp_id,lead_status,days,end_date,company_id,lead_status_for_repeat,trigger_time,run_today,category,product) 
			values ('$camp_type','$temp_id','$lead_status','$days','$end_date','$company_id','$final_status','".$_POST['trigger_time']."','$run_today','$category','$final_product')";
			mysqli_query($conn,$qry_insert_camp);
		visited($_SERVER['REMOTE_ADDR'], 'Added:Push Alerts Management/Added Whatsapp Campaign ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

			echo "<script>alert('Campaign added successfully');window.location.href='manage_campaign.php';</script>"; 
		}
		
		
		


         
	?>
<link rel="stylesheet" href="https://v1app.borgerp.com/css/bootstrap-multiselect.css">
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
		<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
            <h1></h1>
			
		</div>	 
			
			</div>
       
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 template-formm" style="">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i> Add Lead Nurturing <span id="campaign_name" style="font-weight:bold"></span> Whatsapp Campaign
                                </div>
                            </div>
							 <div class="box-body" style="display: block;">
							<form class="form" action="add_new_campaign.php" method="POST">
							
							<div class="col-md-4">
							<div class="form-group">
							<label>Campaign Type</label>
							<select class="form-control" name="camp_type" required>
							<option value="">--Select Campaign Type--</option>
							<option value="One Time">One Time</option>
							<option value="Repeat">Repeat</option>
							<option value="Retarget">Retarget</option>
							</select>
							</div>
							</div>  
							
							
									<div class="col-md-4">
							<div class="form-group">
							<label>Select Template</label>
							<select class="form-control" name="temp_id" required>
							<option value="">--Select Template--</option>
							<?php
                                    $qrytem="select * from tbl_wttsup_automation_template where company_id='".$_SESSION['company_id']."'";
                                    $rs_temp = mysqli_query($conn,$qrytem) or die (mysqli_error($conn));
                                    
                                    while($row_temp = mysqli_fetch_assoc($rs_temp))
                                    {  
                                    ?>
									<option value="<?php echo $row_temp['id']?>"><?php echo $row_temp['name']?></option>
									<?php
                                    }
                                    ?>
							</select>
							</div>
							</div>
							
							<div class="col-md-4" style="display:none">
							<div class="form-group">
							<label>Lead Status</label>
							<select class="form-control" name="lead_status" id="lead_status">
							<option selected disabled>--Select Lead Status--</option>
							<?php
							
								
								
							 $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
			$rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
			$rowre = mysqli_fetch_assoc($rstransv); 
    
      if($rowre['sales_setup_custom'] =='Activate' && $rowre['lead_status'] =='Yes'){
                                    $qrycat1_1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
                                    $rscat1_1 = mysqli_query($conn,$qrycat1_1) or die (mysqli_error($conn));
                                    $lead_so='';
                                   
                                    $ipi=0;
                                    while($row_1 = mysqli_fetch_assoc($rscat1_1))
                                    {  
                                    $df =  json_decode($row_1['status_data']);
                                        foreach($df as $re)
                                        {
											 
                                        echo $lead_so ="<option value='$re'>$re</option>";
                                       
										}
                                    }
	  }
	   else{
								?>
								<option>New Lead</option>
												<option>Not contacted</option>
												<option>Not interested</option>
												<option>Contacted</option>
												<option>Confirm</option>
												<option>Possible</option>
												<option>Attempted to contact</option>
												<option>To be Contacted later</option>
												<option>Quotation Sent</option>
												<option>Junk Lead</option>
												<option>Lost Lead</option>
												<option>Converted</option>
								<?php
							}
                                    ?>
							
							
							</select>
							</div>
							</div>
							
						




<div class="col-md-4" style="display:none">
    <div class="form-group">
        <label>Lead Status</label>
        <select name="lead_status_for_repeat[]" id="lead_status_for_repeat" class="form-control" multiple="multiple">
		<option value="None">Status is None</option>
            <?php
			
			 $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
			$rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
			$rowre = mysqli_fetch_assoc($rstransv); 
    
      if($rowre['sales_setup_custom'] =='Activate' && $rowre['lead_status'] =='Yes'){
		  
            $qrycat1_1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
            $rscat1_1 = mysqli_query($conn,$qrycat1_1) or die (mysqli_error($conn));
            while($row_1 = mysqli_fetch_assoc($rscat1_1)) {
                $df =  json_decode($row_1['status_data']);
                foreach($df as $re) {
                    echo "<option value='$re'>$re</option>";
                }
            }
	  }
	  else{
								?>
								<option>New Lead</option>
												<option>Not contacted</option>
												<option>Not interested</option>
												<option>Contacted</option>
												<option>Confirm</option>
												<option>Possible</option>
												<option>Attempted to contact</option>
												<option>To be Contacted later</option>
												<option>Quotation Sent</option>
												<option>Junk Lead</option>
												<option>Lost Lead</option>
												<option>Converted</option>
								<?php
							}
                                    ?>
            
        </select>
    </div>
</div>
</div>


<?php 
 $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
            $rscat = mysql_query($qrycat) or die (mysql_error($db));
            $cat='';
            while($rowcat = mysql_fetch_assoc($rscat))
                    {
              $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
            }
?>


								<div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="category" id="product_s" onchange="showUser(this.value)" required>
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
							  
							  
 <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product[]"  id="product" multiple="multiple" required>
                                    <option selected disabled>Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                              </div>




							<div class="container-fluid" style="margin-left:10px;">
							<div class="row">
							<div class="col-md-4" style="display:none">
							<div class="form-group">
							<label>No.of Days</label>
							<input type="number" class="form-control" name="days" id="no_of_days">
							</div>
							</div>
							
							<div class="col-md-4" style="display:none">
							<div class="form-group">
							<label>Trigger Time</label>
							<input type="time" class="form-control" name="trigger_time" id="time">
							</div>
							</div>
							
							<div class="col-md-4" style="display:none;">
							<div class="form-group">
							<label>End Date</label>
							<input type="date" class="form-control" name="end_date" id="end_date">
							</div>
							</div> 

<div class="col-md-4" style="display:none;">
							<div class="form-group">
							<input type="checkbox" class="" name="run_today" id="run_today" value="yes">
							<label>Would you want to run this campaign today?</label>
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
<script src="https://v1app.borgerp.com/js/bootstrap-multiselect.js"></script>

<?php include_once("footer.php"); ?>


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
</script>

<script type="text/javascript">
$(document).ready(function() {

    $('#product').multiselect({
        includeSelectAllOption: true,
        enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        buttonWidth: '100%',
        maxHeight: 250,
		 nonSelectedText: 'Select Lead Status'
    });

});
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


<script>
function showUser(str) {

    if (str == "") {
        document.getElementById("product").innerHTML = "";
        return;
    } else {

        if (window.XMLHttpRequest) {
            xmlhttp = new XMLHttpRequest();
        } else {
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }

        xmlhttp.onreadystatechange = function() {
             if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {

            $('#product').html(xmlhttp.responseText);

            // destroy old
            $('#product').multiselect('rebuild');

        }
        }

        xmlhttp.open("GET","../lead/getservices.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>