<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  $temp_list=''; 
//                  $comp_list =array('0',$_SESSION['company_id']);
//                  $comp_li =implode("','", $comp_list);
                  function rand_pass(){
    $alphabet = "012ABCDERTYUPXCBMNL567abcdefghijklmnlopzx8934";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
   return implode($pass);
}
                  
                $qrytransv="select * from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    while($rowre = mysql_fetch_assoc($rstransv))
                     {
//                        $plan_type = $rowre['plan_type'];
//                        $order_id = $rowre['order_id'];
                        $name = $rowre['name'];
                        $email = $rowre['email'];
                        $phone = $rowre['mobile'];
                        $billing_add = $rowre['address'];
                     }  
                     $order_id =date('dmyhsi')."".rand_pass();
            $plan_name ="Monthly PRO";
            $plan_price_m ="599";
            $plan_price_t="599";
            $taxable_price="599";
            $amount=$plan_price_t+$plan_price_t*18/100;
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
		<!---	<li><a href="index.php">Marketing & Sales</a></li>  -->
			<li class="active">Buy License</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Buy License</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Buy License
                        </div>
                          
                      </div>
                      <div class="portlet-body form">
                       <form action="http://goodpickborg.com/crm/pay1/pay2.php" method="post">
                <div class="row ">
                    
                   
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Plan Name</label>
                            <select name="license_type"  class="form-control" id="license_type">
                                <option value="1">Monthly PRO</option>
                                <option value="2">Quarterly PRO</option>
                                <option value="3">Yearly PRO</option>
                            </select>
                            <!--<input type="text" class="form-control" name="plan_name" value='<?php echo $plan_name; ?>'  readonly=""/> -->
                            </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> License Price/Month/User</label>
                            <input type="text" class="form-control" id="license_price" name="plan_name" value='<?php echo $plan_price_m; ?>'  readonly=""/> </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Plan Price</label>
                            <input type="text" class="form-control" id="plan_price" name="plan_name" value='<?php echo $plan_price_t; ?>'  readonly=""/> </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> No. of User license</label>
                            <input type="hidden"  name="comp_name"  value="<?php echo $_SESSION['company']; ?>"/>  
                            <input type="hidden"  name="order_id"  value="<?php echo $order_id; ?>"/>  
                            <input type="hidden" class="form-control" name="address" value="<?php echo $billing_add; ?>"  /> 
                            <input type="hidden" class="form-control" name="name" value="<?php echo $name; ?>" placeholder="Enter name" required="required" /> 
                            <input type="hidden" class="form-control" name="email" value="<?php echo $email; ?>" placeholder="Enter email" required="required" /> 
                            <input type="hidden" class="form-control" name="phone" value="<?php echo $phone; ?>" placeholder="Enter Phone Number" required="required" /> 
                            <input type="number" class="form-control" id='user_lic' name="user_lic" value="1" placeholder="No. of User license" required="required" />
                        </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Taxable  Price </label>
                            <input type="text" class="form-control" id='taxable_price' name="taxable_price" value='<?php echo $taxable_price; ?>'  readonly=""/> </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> GST %</label>
                            <input type="text" class="form-control" name="GST_per" value='18'  readonly=""/> </div>
                    </div>
                     <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Grand  Payable </label>
                            <input type="number" class="form-control" name="amount" id="amount" value="<?php echo $amount; ?>" readonly="" /> </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> City</label>
                            <input type="text" class="form-control" name="city" placeholder="Enter City"  /> </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-4 col-md-offset-2">
                        <div class="row">
                            <label class="col-md-12" for="name"> State</label>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="state" class="form-control" >
                                        <option value="">Select State</option>
                                        <option value="Andra Pradesh">Andra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Madya Pradesh">Madya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Orissa">Orissa</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttaranchal">Uttaranchal</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="West Bengal">West Bengal</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                                        <option value="Daman and Diu">Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Lakshadeep">Lakshadeep</option>
                                        <option value="Pondicherry">Pondicherry</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> Pincode</label>
                            <input type="number" class="form-control" name="pincode" placeholder="Enter Pincode"  /> </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Country</label>
                            <input type="text" class="form-control" name="country" value="India" readonly="" /> </div>
                    </div>
                    <div class="col-md-8  col-md-offset-2"> <div class="form-group text-center">
                            <label for="name"><br></label>
                        <input type="submit" value="Pay Now" class="btn btn-primary" name="submit" /> 
                    </div>
                    </div>
                </div>
            </form>
    <!-- BEGIN FORM-->
                        
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
              
            </div>
           
		  </div>
        </section>
      </div>
 <?php include_once("footer.php"); ?>
      
      <script>
  $(document).ready(function() {
    calculateSum();
    $("#user_lic").on("keydown keyup", function() {
         var optionSelected = $('#license_type').find("option:selected");
     var valueSelected  = optionSelected.val();
        calculateSum(valueSelected);
    });
    $('#license_type').change(function () {
     var optionSelected = $(this).find("option:selected");
     var valueSelected  = optionSelected.val();
     calculateSum(valueSelected);
   
//      alert('user_wl'+valueSelected);
 });
     
});
  
function calculateSum(valueSelected) {
    var user_l = $("#user_lic").val(); //parseFloat(this.value);    
     if( valueSelected == '3'){
    $("input#license_price").val('399');
    $("input#plan_price").val('4788');
     var mon_p = $("#plan_price").val();
     var total_p =mon_p*user_l;
     sum = total_p + total_p*18/100;
    $("input#taxable_price").val(total_p.toFixed(2));
    $("input#amount").val(sum.toFixed(2));
    
     }else if(valueSelected == '2')
     {
        $("input#license_price").val('499');
         $("input#plan_price").val('2994');
          var mon_p = $("#plan_price").val();
          var total_p =mon_p*user_l;
          sum = total_p + total_p*18/100;
        $("input#taxable_price").val(total_p.toFixed(2));
        $("input#amount").val(sum.toFixed(2));
     }else{
        $("input#license_price").val('599');
         $("input#plan_price").val('599');
          var mon_p = $("#plan_price").val();
          var total_p =mon_p*user_l;
          sum = total_p + total_p*18/100;
        $("input#taxable_price").val(total_p.toFixed(2));
        $("input#amount").val(sum.toFixed(2));
     }
}
//function calculateSum() {
//    var sum = 0;
//     var user_l = $("#user_lic").val(); //parseFloat(this.value);
//     var mon_p = $("#license_price").val();
//     var total_p =mon_p*user_l;
//     sum = total_p + total_p*18/100;
//    $("input#taxable_price").val(total_p.toFixed(2));
//    $("input#amount").val(sum.toFixed(2));
//}
  </script>
 <?php
}

	 ?>