<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
		 // error_reporting(E_ALL);
// ini_set('display_errors', '1');

			    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Edit Whatsapp Campaign Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 



		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
		if(isset($_POST['submit'])){
			$camp_type= mysqli_real_escape_string($conn,$_POST['camp_type']);
			$lead_status= mysqli_real_escape_string($conn,$_POST['lead_status']);
			$temp_id= mysqli_real_escape_string($conn,$_POST['temp_id']);
			$days= mysqli_real_escape_string($conn,$_POST['days']);
			$end_date= mysqli_real_escape_string($conn,$_POST['end_date']);
			$category= mysqli_real_escape_string($conn,$_POST['category']);
			$product= $_POST['product'];
			$company_id= mysqli_real_escape_string($conn,$_SESSION['company_id']);
			$lead_status_for_repeat= $_POST['lead_status_for_repeat'];
			if (is_array($lead_status_for_repeat)) {
				$final_status = implode(',', $lead_status_for_repeat);
			} 			else {
				$final_status = $lead_status_for_repeat;
					}
			$id= mysqli_real_escape_string($conn,$_POST['id']);
			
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
                        AND company_id='".$_SESSION['company_id']."'
                        AND id!='$id'";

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
                alert('A WhatsApp template already exists for Category: ".$category.", Lead Status: ".$lead_status.", and Product(s): ".implode(', ', $common_products).". Please remove or update the existing template before saving.');
                window.location.href='edit_campaign.php?id=$id';
            </script>";
            exit();
        }
    }
}


// if($camp_type == 'Repeat'){				
    // $qry_select_camp_1 = "SELECT * FROM tbl_wttsup_campaigns WHERE campaign_type='$camp_type' AND lead_status_for_repeat='$final_status' AND id!='$id'";
    // $rs_count_1 = mysqli_query($conn, $qry_select_camp_1);
    
    // if(mysqli_num_rows($rs_count_1) > 0){
        // echo "<script>
            // alert('A template for the \"Repeat\" campaign type with the selected lead status $final_status already exists. Please delete the existing template before creating a new one.');window.location.href='edit_campaign.php?id=$id';
        // </script>";
		// exit(); 
    // } 
// }    
			
			$qry_update_camp= "UPDATE tbl_wttsup_campaigns set campaign_type='$camp_type',temp_id='$temp_id',lead_status='$lead_status',days='$days',end_date='$end_date',lead_status_for_repeat='$final_status',trigger_time='".$_POST['trigger_time']."',category='$category',product='$final_product' where id='$id'";
			mysqli_query($conn,$qry_update_camp);
					visited($_SERVER['REMOTE_ADDR'], 'Updated:Push Alerts Management/Updated Whatsapp Campaign ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

			echo "<script>alert('campaign updated successfully');window.location.href='manage_campaign.php';</script>"; 
		}  
		
		
		
		
		
		  $qrytransv="select * from tbl_wttsup_campaigns where id='".$_REQUEST['id']."'";
      $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
      $rowre = mysqli_fetch_assoc($rstransv);
         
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
                                  <i class="fa fa-cogs"></i> Edit Lead Nurturing <span id="campaign_name" style="font-weight:bold"><?php echo $rowre['campaign_type']?></span> Whatsapp Campaign
                                </div>
                            </div>
							 <div class="box-body" style="display: block;">
							<form class="form" action="edit_campaign.php" method="POST">
							<input type="hidden" value="<?= $rowre['id']?>" name="id">
							<div class="col-md-4">
							<div class="form-group">
							<label>Campaign Type</label>
							<select class="form-control" name="camp_type" disabled required>
							<option selected disabled>--Select Campaign Type--</option>
							<option value="One Time" <?php if($rowre['campaign_type']=='One Time'){echo 'selected';}?>>One Time</option>
							<option value="Repeat" <?php if($rowre['campaign_type']=='Repeat'){echo 'selected';}?>>Repeat</option>
							<option value="Retarget" <?php if($rowre['campaign_type']=='Retarget'){echo 'selected';}?>>Retarget</option>
							</select>
							<input type="hidden" value="<?php echo $rowre['campaign_type'] ?>" name="camp_type"> 
							</div>
							</div>  
							
							
													<div class="col-md-4">
							<div class="form-group">
							<label>Select Template</label>
							<select class="form-control" name="temp_id" required>
    <option selected disabled>--Select Template--</option>
    <?php
    $qrytem = "SELECT * FROM tbl_wttsup_automation_template WHERE company_id = '".$_SESSION['company_id']."'";
    $rs_temp = mysqli_query($conn, $qrytem) or die(mysqli_error($conn));

    while($row_temp = mysqli_fetch_assoc($rs_temp)) {
        $selected = ($rowre['temp_id'] == $row_temp['id']) ? 'selected' : '';
    ?>
        <option value="<?php echo $row_temp['id']; ?>" <?php echo $selected; ?>><?php echo $row_temp['name']; ?></option>
    <?php
    }
    ?>
</select>

							</div>
							</div>
							
							
							<div class="col-md-4">
							<div class="form-group">
							<label>Lead Status</label>
							<select class="form-control" name="lead_status" id="lead_status">
							
							<?php 
							if($rowre['lead_status']!=''){
							?>
							<option><?php echo $rowre['lead_status']?></option>
							<?php 
							} 
							else{
								?>
							<option selected disabled>--Select Lead Status--</option>
							<?php							
							}
							?>
							<?php
							
							 $qrytransv_1="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
			$rstransv_1 = mysqli_query($conn,$qrytransv_1) or die (mysqli_error($conn));
			$rowre_1 = mysqli_fetch_assoc($rstransv_1); 
    
      if($rowre_1['sales_setup_custom'] =='Activate' && $rowre_1['lead_status'] =='Yes'){
		  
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
							
							
<div class="col-md-4">
    <div class="form-group">
        <label>Lead Status</label>
        <select name="lead_status_for_repeat[]" id="lead_status_for_repeat" class="form-control" multiple="multiple">
            <option value="None" <?php if (in_array('None', explode(',', $rowre['lead_status_for_repeat']))) echo 'selected'; ?>>
                Status is None
            </option>

            <?php
            $selected_statuses = explode(',', $rowre['lead_status_for_repeat']);

            $qrytransv = "SELECT * FROM sales_setup WHERE company_id='" . $_SESSION['company_id'] . "'";
            $rstransv = mysqli_query($conn, $qrytransv) or die(mysqli_error($conn));
            $rowress = mysqli_fetch_assoc($rstransv);

            if ($rowress['sales_setup_custom'] == 'Activate' && $rowress['lead_status'] == 'Yes') {
                $qrycat1_1 = "SELECT * FROM custom_lead_status WHERE company_id='" . $_SESSION['company_id'] . "'";
                $rscat1_1 = mysqli_query($conn, $qrycat1_1) or die(mysqli_error($conn));
                while ($row_1 = mysqli_fetch_assoc($rscat1_1)) {
                    $df = json_decode($row_1['status_data']);
                    foreach ($df as $re) {
                        $selected = in_array($re, $selected_statuses) ? 'selected' : '';
                        echo "<option value='$re' $selected>$re</option>";
                    }
                }
            } else {
                $default_statuses = [
                    "New Lead", "Not contacted", "Not interested", "Contacted", "Confirm", "Possible",
                    "Attempted to contact", "To be Contacted later", "Quotation Sent",
                    "Junk Lead", "Lost Lead", "Converted"
                ];
                foreach ($default_statuses as $re) {
                    $selected = in_array($re, $selected_statuses) ? 'selected' : '';
                    echo "<option value='$re' $selected>$re</option>";
                }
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
									<option><?php echo $rowre['category']; ?></option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
							  
							  
                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product[]" id="product" multiple required>


</select>

                                </div>
                              </div>
							
							
	
							
							<div class="container-fluid" style="margin-left:10px;">
							<div class="row">
							<div class="col-md-4" style="">
							<div class="form-group">
							<label>No.of Days</label>
							<input type="number" class="form-control" name="days" id="no_of_days" value="<?php echo $rowre['days']?>">
							</div>
							</div>
							
							<div class="col-md-4">
							<div class="form-group">
							<label>Trigger Time</label>
							<input type="time" class="form-control" name="trigger_time" id="time" value="<?php echo $rowre['trigger_time']?>">
							</div>
							</div>
							
							<div class="col-md-4" style="">
							<div class="form-group">
							<label>End Date</label>
							<input type="date" class="form-control" name="end_date" id="end_date" value="<?php echo $rowre['end_date']?>">
							</div>
							</div>  
							</div>  
							
							<div class="col-md-12 text-right" style="padding-bottom:20px;">
						<button type="reset" class="btn btn-secondary">Reset</button>							
					<button class="btn btn-primary" name="submit">Update</button>
</div>

							
							
                           </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>

<?php include_once("footer.php"); ?>


<?php
}

	 ?>
	 
	
<script src="https://v1app.borgerp.com/js/bootstrap-multiselect.js"></script>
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

<script>
var selectedProducts = "<?php echo $rowre['product']; ?>".split(',');
</script>
<script>
$(document).ready(function() {

    $('#product').multiselect({
        includeSelectAllOption: true,
        enableFiltering: true,
        enableCaseInsensitiveFiltering: true,
        buttonWidth: '100%',
        maxHeight: 250,
        nonSelectedText: 'Select Product / Service'
    });

    // onload category ke according products load karo
    var cat = $('#product_s').val();
    showUser(cat);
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
    function toggleFieldsBasedOnCampType(selectedVal) {
        if (selectedVal === "One Time") {
            $('.col-md-4:has(#lead_status)').show();
        } else {
            $('.col-md-4:has(#lead_status)').hide();
        }

        if (selectedVal === "Repeat" || selectedVal === "Retarget") {
            $('.col-md-4:has(#no_of_days)').show();
            $('.col-md-4:has(#end_date)').show();
            $('.col-md-4:has(#lead_status_for_repeat)').show();
			$('.col-md-4:has(#time)').show();
        } else {
            $('.col-md-4:has(#no_of_days)').hide();
            $('.col-md-4:has(#end_date)').hide();
            $('.col-md-4:has(#lead_status_for_repeat)').hide();
			$('.col-md-4:has(#time)').hide();
        }
    }

    // Trigger on change
    $('select[name="camp_type"]').change(function(){
        var selectedVal = $(this).val();
        toggleFieldsBasedOnCampType(selectedVal);
    });

    // Also run once on page load in case it's an edit with pre-selected value
    var initialVal = $('select[name="camp_type"]').val();
    toggleFieldsBasedOnCampType(initialVal);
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
        $("#product").html('');
        return;
    }

    $.ajax({
        url: "../lead/getservices.php",
        type: "GET",
        data: { q: str, selected: selectedProducts },
        success: function(data) {

            $("#product").html(data);
			$('#product').val(selectedProducts);

            $('#product').multiselect('rebuild');

        }
    });

}
</script>