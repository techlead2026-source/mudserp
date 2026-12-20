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
            $plan_price_m ="1799";
            $plan_price_t="1799";
            $total_price="1799";
            $amount=$plan_price_t+$plan_price_t*18/100;
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
    <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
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
                       <form action="https://mudserp.co.in/online_pay/razorpay/pay.php" method="post">


<input type="hidden" name="comp_name" value="<?php echo $_SESSION['company']; ?>"/>  
<input type="hidden" name="order_id" value="<?php echo $order_id; ?>"/>  
<input type="hidden" name="address" value="<?php echo $billing_add; ?>"  /> 
<input type="hidden" name="name" value="<?php echo $name; ?>" /> 
<input type="hidden" name="email" value="<?php echo $email; ?>" /> 
<input type="hidden" name="phone" value="<?php echo $phone; ?>" /> 
<input type="hidden" name="product_type" id="product_type" value="<?=$_SESSION['product_type'];?>">
<input type="hidden" name="r_type" id="r_type" value="<?=$_SESSION['r_type'];?>">
<input type="hidden" name="admin_lic_amt" id="admin_lic_amt">

<!--- Razar Pay -------->
<input type="hidden" name="item_name" value="Buy License">
<input type="hidden" name="item_description" value="Online Buy License">
<input type="hidden" name="item_number" value="<?php echo $order_id; ?>">
<!--<input type="hidden" name="amount" value="49.99">
<input type="hidden" name="address" value="<?php echo $billing_add; ?>">-->
<input type="hidden" name="currency" value="INR"> 
<input type="hidden" name="cust_name" value="<?php echo $name; ?>">               
<!--<input type="hidden" name="email" value="<?php echo $email; ?>">-->
<input type="hidden" name="contact" value="<?php echo $phone; ?>">  
<!------ Razar Pay #End ---->



                <div class="row ">

                  <h4 class=" col-md-offset-2">Have A Promo Coupon Code?</h4>
                  <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Promo Coupon Code</label>
                            <input type="text" class="form-control" name="coupon" id="coupon" autocomplete="off" onchange="getCouponCode(this.value)" placeholder="Enter Valid Discount Code if Applicable" />
                            <span class="coupon"></span>
                        </div>
                    </div>
                    <br>
                    <input type="hidden" name="c_id" id="c_id">
                    <input type="hidden" name="c_amount" id="c_amount">
                    <input type="hidden" name="c_dis_type" id="c_dis_type">
                   

                    <hr class="col-md-12">

                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> License Type </label> <br>
                            <label>
                              <input type="radio" onclick="license_type_fn('1')" name="lic_type" value="1" checked /> User
                            </label>
                            <label>
                              <input type="radio" onclick="license_type_fn('2')" name="lic_type" value="2" /> Super Admin
                            </label>
                            <label>
                              <input type="radio" onclick="license_type_fn('3')" name="lic_type" value="3" /> Both 
                            </label>
                        </div>
                    </div>
                    
                   
                    <div class="col-md-4">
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
                    
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> License Price/Month/User</label>
                            <input type="text" class="form-control" id="license_price" name="plan_name" value='<?php echo $plan_price_m; ?>'  readonly=""/> </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> Plan Price</label>
                            <input type="text" class="form-control" id="plan_price" name="plan_price" value='<?php echo $plan_price_t; ?>'  readonly=""/> </div>
                    </div>
                     <div class="col-md-4 col-md-offset-2">

                      <div class="row">
                        <div class="col-md-6 admin_lic_cls" style="display: none;">
                          <div class="form-group">
                              <label for="name"> Super Admin license</label>
                              <input type="number" class="form-control" id='admin_lic' name="admin_lic" value="1" disabled />
                          </div>
                        </div>
                        <div class="col-md-12 user_lic_cls">
                          <div class="form-group">
                              <label for="name"> No. of User license</label>
                              <input type="number" class="form-control" id='user_lic' name="user_lic" value="1" placeholder="No. of User license" required="required" min="1" />
                          </div>
                        </div>
                      </div>


                        
                    </div>
                    <div class="col-md-4 ">
                        <div class="form-group">
                            <label for="name"> Total Amount </label>
                            <input type="text" class="form-control" id='total_price' name="total_price" value='<?php echo $total_price; ?>'  readonly=""/> </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> Discount Amount </label>
                            <input type="text" class="form-control" name="dis_amounts" id="dis_amounts" readonly="" value="0" /> </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> Taxable Amount </label>
                            <input type="text" class="form-control" name="taxable_price" id="taxable_price" value="<?php echo $total_price; ?>" readonly="" /> </div>
                    </div>
                    
                    <div class="col-md-4 col-md-offset-2">
                        <div class="form-group">
                            <label for="name"> GST %</label>
                            <input type="text" class="form-control" name="GST_per" id="GST_per" value='18'  readonly=""/> </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="name"> Total Payable </label>
                            <input type="number" class="form-control" name="amount" id="amount" value="<?php echo $amount; ?>" readonly="" /> </div>
                    </div>
                    
                    <div class="col-md-4 col-md-offset-2" style="display: none;">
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
                    <div class="col-md-4 " style="display: none;">
                        <div class="form-group">
                            <label for="name"> Pincode</label>
                            <input type="number" class="form-control" name="pincode" placeholder="Enter Pincode"  /> </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2" style="display: none;">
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
      


<script type="text/javascript">

  calculateSum();

  function license_type_fn(types){
    var lic_type = types;

    if(lic_type == '1'){
      $('.user_lic_cls').css('display', 'inline-block');
      $('.user_lic_cls').removeClass('col-md-6');
      $('.user_lic_cls').addClass('col-md-12');
      $('.admin_lic_cls').css('display', 'none');
    } else if(lic_type == '2'){
      $('.admin_lic_cls').css('display', 'inline-block');
      $('.admin_lic_cls').removeClass('col-md-6');
      $('.admin_lic_cls').addClass('col-md-12');
      $('.user_lic_cls').css('display', 'none');
    } else {
      $('.admin_lic_cls').css('display', 'inline-block');
      $('.user_lic_cls').css('display', 'inline-block');
      $('.user_lic_cls').removeClass('col-md-12');
      $('.admin_lic_cls').removeClass('col-md-12');
      $('.admin_lic_cls').addClass('col-md-6');
      $('.user_lic_cls').addClass('col-md-6');
    }

    calculateSum();

  }

  $("#user_lic").on("change", function() {
      calculateSum();
    });
    $('#license_type').change(function () {
     calculateSum();
  });


  function getCouponCode(c_code){
    var c_code = c_code;

    $.ajax({
      url: "find_coupon_code.php",
      type: "POST",
      data: "c_code="+c_code,
      dataType: 'JSON',
      success: function (response) {
        if(response[0].id){
          $('.coupon').html("<span class='text-success'>Coupon Available!!"+response[0].name+"</span>");
          $('#c_id').val(response[0].id);
          $('#c_amount').val(response[0].amount);
          $('#c_dis_type').val(response[0].dis_type);
        } else {
          alert("Invalid Coupon Code!!!");
          $('#coupon').val("");
          $('.coupon').html("");
          $('#c_id').val("");
          $('#c_amount').val("");
          $('#c_dis_type').val("");
        }

        calculateSum();

      }
    });
  }

  

  function calculateSum(){
    var user_l = $("#user_lic").val();
    var license_type = $("#license_type").val();
    var c_amount = $('#c_amount').val();
    var c_dis_type = $('#c_dis_type').val();
    var lic_type = $("input[name='lic_type']:checked").val();
    var product_type = $('#product_type').val();

    if(license_type == '1'){
      var license_price = '1799';
      var month = '1';
      if(product_type == 'ERP'){
        var admin_license_price = '1799';
      } else {
        var admin_license_price = '1799';
      }
    } else if(license_type == '2'){
      var license_price = '1499';
      var month = '3';
      if(product_type == 'ERP'){
        var admin_license_price = '1499';
      } else {
        var admin_license_price = '1499';
      }
    } else {
      var license_price = '1199';
      var month = '12';
      if(product_type == 'ERP'){
        var admin_license_price = '1199';
      } else {
        var admin_license_price = '1199';
      }
    }

    if(lic_type == '1'){
      var price_per_month = license_price;
      var plan_price = parseInt(license_price*month);
      var total_price = parseInt(license_price*month*user_l);
    } else if(lic_type == '2'){
      var price_per_month = admin_license_price;
      var plan_price = parseInt(admin_license_price*month);
      var total_price = parseInt(admin_license_price*month);
    } else {
      var price_per_month = parseInt(license_price) + parseInt(admin_license_price);
      var plan_price = parseInt(admin_license_price*month)+parseInt(license_price*month);
      var total_price = parseInt(admin_license_price*month)+parseInt(license_price*month*user_l); 
    }

    if(c_dis_type == '2'){
      var dis_amounts = parseInt((total_price*c_amount)/100);
    } else {
      var dis_amounts = parseInt(c_amount*user_l);
    }

    if(dis_amounts){
      dis_amounts = dis_amounts;
    } else {
      dis_amounts = 0;
    }


    var taxable_price = parseInt(total_price-dis_amounts);
    var amount = parseInt(taxable_price)+parseInt(taxable_price*0.18);

    $('#license_price').val(price_per_month);
    $('#plan_price').val(plan_price);
    $('#total_price').val(total_price);
    $('#taxable_price').val(taxable_price);
    $('#amount').val(amount);
    $('#dis_amounts').val(dis_amounts);
    $('#admin_lic_amt').val(admin_license_price);
  }
</script>


 <?php
}

   ?>