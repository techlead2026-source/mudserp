<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
    if ($val==1){
	 
		visited($_SERVER['REMOTE_ADDR'], 'Visited:HR Manager/ Add Incentive Conversion Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	
      
		if (isset($_POST['submit'])){
			$eid  = mysqli_real_escape_string($conn,$_POST['eid']);
			$month = mysqli_real_escape_string($conn,$_POST['month']);
			$year  = mysqli_real_escape_string($conn,$_POST['year']);

			$qry_sel = "select * from tbl_incentive_master where emp_id = '$eid' and month = '$month' and year = '$year'";
			$rs_sel = mysqli_query($conn,$qry_sel);
			if(mysqli_num_rows($rs_sel)>0){

				echo "<script>alert('Data Already Exists');window.location.href='add_incentive_conversion.php?p=1';</script>";
				
			}
	
			$percentage = $_POST['percentage'];
			$no_of_conversion_from = $_POST['no_of_conversion_from'];
			$no_of_conversion = $_POST['no_of_conversion'];
			$from_percent = $_POST['from_percent'];
			$to_percent = $_POST['to_percent'];
			$incentive_percent = $_POST['incentive_percent'];
			

			// $emp_sno = "select sno from employee where eid = '$eid'";
			// $rs_emp = mysqli_query($conn,$emp_sno);
			// $rowre_emp = mysqli_fetch_assoc($rs_emp);
			$emp_sno = $eid = '';

			for($i=0; $i<php8_count($percentage); $i++){
				$per = mysqli_real_escape_string($conn,$percentage[$i]);
				$conv_from = mysqli_real_escape_string($conn,$no_of_conversion_from[$i]);
				$conv = mysqli_real_escape_string($conn,$no_of_conversion[$i]);
				$from_per = mysqli_real_escape_string($conn,$from_percent[$i]);
				$to_per = mysqli_real_escape_string($conn,$to_percent[$i]);
				$incentive_per = mysqli_real_escape_string($conn,$incentive_percent[$i]);

				$qry_ins = "INSERT INTO tbl_incentive_master 
							SET emp_id='$eid',
								month='$month',
								emp_sno='$emp_sno',
								year='$year',
								percentage='$per',
								from_conversion_count='$conv_from',
								conversion_count='$conv',
								from_percent='$from_per',
								to_percent='$to_per',
								incentive_percent='$incentive_per',
								company_id = '".$_SESSION['company_id']."'";

				mysqli_query($conn,$qry_ins);
				visited($_SERVER['REMOTE_ADDR'], 'Visited:HR Manager/Incentive Conversion Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
				print'<script>alert ("Incentive Conversion added successfully.");window.location="add_incentive_conversion.php?p=1";</script>';  
			}
		}
		
	  
	 




		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
		
    $employee = $ecode = '';
		// $qrytra="select distinct(eid) from employee where p_type='Permanent'  and  company='".$_SESSION['company']."' order by eid DESC" ;    
    // $rstr = mysql_query($qrytra) or die (mysql_error($db));
    // while($rst = mysql_fetch_assoc($rstr))
    // { 
        // $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
        
    // } 



 ?>


  


	






      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="incentive_conversion.php?p=1">Manage Incentive Conversion</a></li>
                <li class="active">Add Incentive Conversion</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add</h1>
        </section>
   
   
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="add_incentive_conversion.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
							<!--
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Employee</label>
                                  <select name="eid" id="eid" class="form-control select2" required>
								  <option value="">-- Select Employee --</option>
								  <?php echo $ecode ?>
								  </select>
                                </div>
                              </div>
							 -->
							   <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Month</label>
                                  <select name="month" id="month" class="form-control select2" required>
								  <option value="">-- Select Month --</option>
								  <option value = "1">January</option>
								  <option value = "2">February</option>
								  <option value = "3">March</option>
								  <option value = "4">April</option>
								  <option value = "5">May</option>
								  <option value = "6">June</option>
								  <option value = "7">July</option>
								  <option value = "8">August</option>
								  <option value = "9">September</option>
								  <option value = "10">October</option>
								  <option value = "11">November</option>
								  <option value = "12">December</option>
								  </select>
                                </div>
                              </div>
							  
							 <div class="col-md-3">
								<div class="form-group">
									<label class="control-label">Select Year</label>
									<select name="year" id="year" class="form-control select2" required>
										<option value="">-- Select Year --</option>

										<?php
										$current_year = date("Y");
										for($i = $current_year; $i >= 2025; $i--){
											echo "<option value='$i'>$i</option>";
										}
										?>

									</select>
								</div>
							</div>
						</div>
					<div class="row">
					<div class="col-md-8">
						<div class="form-group">
							<div class="row mb-2">
								<div class="col-md-3">
									<label class="control-label">Percentage </label>
								</div>
								<div class="col-md-3">
									<label class="control-label">No. of Conversions From </label>
								</div>
								<div class="col-md-3">
									<label class="control-label">No. of Conversions To </label>
								</div>
								<div class="col-md-3">
									<label class="control-label">Incentive Percentage </label>
								</div>
							</div>
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="300 +" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="301.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="1000.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							
							

							
									<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="276 - 300" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="276.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="300.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							
							
							
									<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="251 - 275" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="251.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="275.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							
							
									<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="226 - 250" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="226.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="250.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							
								
									<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="201 - 225" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="201.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="225.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>

							
							
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="176 - 200" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="176.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="200.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
					
							
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="151 - 175" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="151.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="175.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							
							
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="126 - 150" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="126.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="150.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="101 - 125" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="101.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="125.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="100 - 100" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="100.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="100.00" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="70 - 99.99" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="70.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="99.99" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							<div class="row mb-2">
								<div class="col-md-3">
									<input type="text" class="form-control" value="50 - 69.99" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="50.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="69.99" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-3">
									<input type="text" class="form-control" value="1 - 49.99" name="percentage[]" readonly>
									<input type="hidden" class="form-control" value="1.00"  name="from_percent[]" readonly>
									<input type="hidden" class="form-control" value="49.99" name="to_percent[]" readonly>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion_from[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" class="form-control" name="no_of_conversion[]" required>
								</div>
								<div class="col-md-3">
									<input type="number" step="0.01" class="form-control" name="incentive_percent[]" required>
								</div>
							</div>

						</div>
					</div>

							  
							  
					</div>
                            <div class="form-actions right" style="text-align:right;">
								<button type="submit" name="submit" class="btn blue no-border-radius">Add</button>
							   <button type="reset" class="btn default no-border-radius">Reset</button>
                              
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