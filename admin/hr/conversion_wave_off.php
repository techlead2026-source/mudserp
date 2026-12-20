<!DOCTYPE html>
<?php
include_once('chklogin.php');
    if ($val==1){
	 
		visited($_SERVER['REMOTE_ADDR'], 'Visited:HR Manager/ Add Incentive Conversion Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	
      
		if (isset($_POST['submit'])){
			$individual_amount  = mysqli_real_escape_string($conn,$_POST['individual_amount']);
			$team_amount = mysqli_real_escape_string($conn,$_POST['team_amount']);
			$floor_amount  = mysqli_real_escape_string($conn,$_POST['floor_amount']);
			$month  = mysqli_real_escape_string($conn,$_POST['month']);
			$year  = mysqli_real_escape_string($conn,$_POST['year']);
			$company_id  = mysqli_real_escape_string($conn,$_SESSION['company_id']);

			$qry_sel = "select * from tbl_wave_off where company_id = '$company_id' and month ='$month' and year='$year'";
			$rs_sel = mysqli_query($conn,$qry_sel);
			if(mysqli_num_rows($rs_sel)>0){
				

				echo "<script>alert('Data for this month and year alreay exists');window.location.href='conversion_wave_off.php?p=1';</script>";
				
			}
			else{
				$insert = "insert into tbl_wave_off set 
				individual_amount = '$individual_amount',
				team_amount = '$team_amount',
				floor_amount = '$floor_amount',
				month = '$month',
				year = '$year',
				company_id ='$company_id'";
				mysqli_query($conn,$insert);
				echo "<script>alert('Data added successfully');window.location.href='wave_off_view.php?p=1';</script>";
			
			}
	
			

				
		}
		
	  
	 




		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
			



 ?>


  


	






      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="incentive_conversion.php?p=1">Manage Incentive Conversion</a></li>
                <li class="active">Add Conversion Wave off</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add Conversion Wave off</h1>
        </section>
   
   
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add Conversion Wave off
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                       <form method="post" action="conversion_wave_off.php?p=1" class="horizontal-form">

  
	
	
										<div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Month</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                      <select class="form-control select2" name="month"
                                       id="month" required="">
                                                                
																
                                         <option value="">Select Month</option>
											<option value="1">January</option>
											<option value="2">February</option>
											<option value="3">March</option>
											<option value="4">April</option>
											<option value="5">May</option>
											<option value="6">June</option>
											<option value="7">July</option>
											<option value="8">August</option>
											<option value="9">September</option>
											<option value="10">October</option>
											<option value="11">November</option>
											<option value="12">December</option>
															 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
												
												
												
												   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Year</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="year" id="year" required="">
   <option value="">Select Year</option>

<?php
$startYear = 2020;
$currentYear = date("Y"); 

for($year = $currentYear; $year >= $startYear; $year--) {
    echo '<option value="'.$year.'">'.$year.'</option>';
}
?>
</select>
                                                        </div>
                                                    </div>
                                                </div>
												
												
												 <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Individual (Self Target Plus CWT Team)</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
									    </span>
									     <input type="number"
                       step="0.01"
                       class="form-control"
                       name="individual_amount"
                       placeholder="Enter Amount" value = "0"
                       required>
                                      
                                            </div>
                                                    </div>
                                                </div>
												
												
												 <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Team (Team Target Plus CWT per Member)</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
									    </span>
									    <input type="number"
                       step="0.01"
                       class="form-control"
                       name="team_amount"
                       placeholder="Enter Amount" value = "0"
                       required>
                                      
                                            </div>
                                                    </div>
                                                </div>
												
												
												
										 <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Floor (L5+ Team under L5 to L1 Plus CWT for whole team)</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
									    </span>
									    <input type="number"
                       step="0.01"
                       class="form-control"
                       name="floor_amount"
                       placeholder="Enter Amount" value = "0"
                       required>
                                      
                                            </div>
                                                    </div>
                                                </div>

  

<div class="row">
 <div class="col-md-12">
    <div class="form-actions right text-end">
        <button type="submit" name="submit"
                class="btn blue no-border-radius">
            Add
        </button>

        <button type="reset"
                class="btn default no-border-radius">
            Reset
        </button>
    </div>
    </div>
    </div>

</form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  <script src="jquery.datetimepicker.full.min.js"></script>
  <script src="tinyscrollbar.js"></script>
  <script type="text/javascript">
    jQuery('#datetimepicker').datetimepicker();
    jQuery('#datetimepicker2').datetimepicker();

  </script>
 
   <script type="text/javascript">
            window.onload = function()
            {
                // The plain javascript api is very similar to the jquery version with some exceptions.
                // There is no chaining like in the jquery api. So when you create a instance it
                // will return all methods and properties.
                //
                var $scrollbar = document.getElementById("scrollbar1")
                ,   scrollbar  = tinyscrollbar($scrollbar)
                ;

                // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

                // Here is a example how you can bind the move event to the scrollbar container.
                //
                $scrollbar.addEventListener("move", function()
                {
                    console.log(scrollbar.contentPosition);
                }, false);
            }
        </script>
		
		
		 <script>
							
				$('select').select2();			
                              
function get_order(b)
{
    // var pat2 = $("#userid").find(':selected').attr('data-idd'); //$(b).data('idd');
    // var bb =$(b).val();
                var pat2 = document.getElementById("userid").value;

    // $.get('customer_invoice_cnt.php', {customer_name:bb}, function(result){
    //     $('#inv_orderno').val(result);
    // });
    // $.get('customer_shipped_to.php', {customer_id:pat2}, function(result){
    //     $('#shipped_to').val(result);
    // });

    console.log(pat2);

    $.get('bank_trans_ticket_get.php', {customer_id:pat2}, function(result){
            var data = JSON.parse(result);
                    console.log(data['ticket']);

        $('#ticket_no').html(data['ticket']);
        $('#amc_no').html(data['amc']);
        $('#invoice_no').html(data['invoice']);
        $('#milestone').html(data['milestone']);
    //     var selOpts = "";
    //      for (i=0;i<result.length;i++)
    //         {
    //             var id = result[i]['id'];
    //             // var val = data[i]['laboratory_name'];
    //             selOpts += "<option value='"+id+"'>"+id+"</option>";
    //         }
    //         $('#ticket_no').append(selOpts);


    });
}  
                            </script>
        
<?php
} //end of check login if condition 
?>