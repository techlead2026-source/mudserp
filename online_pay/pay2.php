<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */
require("libfuncs.php");


?>    
<script type="text/javascript">
        function autoRefresh(){
            document.getElementById('form1').submit();
        }
      
    </script>
    
     
                <?php
                
                $HOST = 'localhost';
$USER = 'gsumer';
$PASS = 'Kp_Sumer@09876';
$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

//                    $Order_Id="25444";
                     $Order_Id = $_REQUEST['order_id'];
                    $Merchant_Param = "";
                    $Merchant_Id = "201343" ;
                    $Redirect_Url = "http://goodpickborg.com/crm/pay1/redirecturl.php";
                    $WorkingKey = "48369F679E228DD9782E116F45BB44F4"; 
                    $accesscode = "AVID82FL24AX51DIXA";
                     $pricefinal = $_REQUEST['amount'];
                    $Checksum = getCheckSum($Merchant_Id,$pricefinal,$Order_Id ,$Redirect_Url,$WorkingKey);
                    $names = $_REQUEST['name'];
                   
                     $emails = $_REQUEST['email'];
                     $phones = $_REQUEST['phone'];
                     $citys = $_REQUEST['city'];
                     $states = $_REQUEST['state'];
                     $zips = $_REQUEST['pincode'];
                     $countrys = $_REQUEST['country'];
                     $addresss = $_REQUEST['address'];
                     $comp_name1 = $_REQUEST['comp_name'];
                     $person_name = $_REQUEST['name'];
                     $plan_type = $_REQUEST['license_type'];
                     
                     
                     
 $query1="insert into borg_crm_demo (comp_name,contact_name,mobile,email,billing_add,plan_type,order_id) "
            . "values ('".$comp_name1."','".$person_name."','".$phones."','".$emails."','".$addresss."','".$plan_type."','".$Order_Id."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                  ?>
            
<script>
	window.onload = function() {
		var d = new Date().getTime();
		document.getElementById("tid").value = d;
	};
</script>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                            
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <!--<h3 class="panel-title"><i class="fa fa-user fa-sm"></i>&nbsp;&nbsp;Order Details</h3>-->
                                </div>
                                <div class="panel-body">
                                    <form method="post" name="myForm" id="payf" action="ccavRequestHandler1.php">
                                        
                                    <table class="table table-hover table-bordered table-striped text-left display" id="payment_list">
                                    <thead>
                                        <input type="hidden" name="tid" id="tid" readonly />
                                        <input type=hidden name="merchant_id" value="<?php echo $Merchant_Id; ?>">
                                        <input type=hidden name="amount" value="<?php echo $pricefinal; ?>">
                                        <input type=hidden name="order_id" value="<?php echo $Order_Id; ?>">
                                        <input type="hidden" name="currency" value="INR"/>
                                        <input type=hidden name="redirect_url" value="<?php echo $Redirect_Url; ?>">
                                        <input type=hidden name="cancel_url" value="<?php echo $Redirect_Url; ?>">
                                        <input type="hidden" name="language" value="EN"/>
                                        <!--input type=hidden name="Checksum" value="<?php echo $Checksum; ?>"-->
                                        <input type="hidden" id="data" onBlur="Sum();" name="billing_name" value="<?php echo $names;?>">
                                        <input type="hidden" name="billing_address" value="<?php echo $addresss;?>">
                                        <input type="hidden" name="billing_city" value="<?php echo $citys;?>"/>
                                        <input type="hidden" name="billing_country" value="India">
                                        <input type="hidden" name="billing_state" value="<?php echo $states;?>"> 
                                        <input type="hidden" name="billing_zip" value="<?php echo $zips;?>">
                                        <input type="hidden" name="billing_tel" value="<?php echo $phones;?>">
                                        <input type="hidden" name="billing_email" value="<?php echo $emails;?>">
                                        <input type="hidden" id="data2" name="delivery_name" value="<?php echo $names;?>">
                                        <input type="hidden" name="delivery_address" value="<?php echo $addresss;?>">
                                        <input type="hidden" name="delivery_city" value="<?php echo $citys;?>"/>
                                        <input type="hidden" name="delivery_country" value="India">
                                        <input type="hidden" name="delivery_state" value="<?php echo $states;?>">
                                        <input type="hidden" name="delivery_tel" value="<?php echo $phones;?>">
                                        <!--input type="hidden" name="delivery_cust_notes"-->
                                        <input type="hidden" name="merchant_param1" value="<?php echo $Merchant_Param; ?>"> 
                                        <input type="hidden" name="delivery_zip" value="<?php echo $zips;?>">
                                        <input type="hidden" name="customer_identifier" value=""/>
                                        <input type="hidden" name="promo_code" value=""/>
                                        <input type="hidden" name="merchant_param2" value=""/>
                                        <input type="hidden" name="merchant_param3" value=""/>
                                        <input type="hidden" name="merchant_param4" value=""/>
                                        <input type="hidden" name="merchant_param5" value=""/>
                                        <input type="hidden" name="customer_identifier" value=""/>
                                    </thead>
                                    <tbody>
                                       
                                        <tr style="display: none;">
                                                <td colspan="4">  
                                                    <INPUT TYPE="submit" class="btn btn-info" id="subn" value="submit">
                                                </td>
                                         </tr> 
                                    </tbody>
                                    </table>
                                 </form> 
                </div></div>
        </div> 
    </div>
    </div>

  
<script type='text/javascript'>//<![CDATA[
refreshcart();
</script>
                </div>
            </div>
    </div>
    </div>
    <script>document.getElementById('payf').submit();</script>