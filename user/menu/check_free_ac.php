<?php
$qrytrans_v="select * from user where userid='".$_SESSION['user_id']."'";
//$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
//$rowre = mysql_fetch_assoc($rstransv);
 $check = mysql_query($qrytrans_v)or die(mysql_error());
$inv_lim =$lead_lim=0;
$ac_type='';
while($info = mysql_fetch_array( $check )) 	
 {
   $ac_type =$info['ac_type'];
   $inv_lim =$info['inv_lim'];
   $lead_lim =$info['lead_lim'];
}
//echo $lead_lim;
$lic_msg ='<div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Generate Invoices
                        </div>
                          
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <div class="form-body">
                             
                            <h1 class="alert alert-info" role="alert">Hey !! You have reached Free limit of this month, Please buy license to continue.<h1>
                          </div> 
                        <!-- END FORM-->
                      </div>
                    </div>
                    ';
        $ms='<div class="container-fluid"><h1 class="alert alert-info" role="alert">Hey !! You have reached Free limit of this month, Please buy license to continue.</h1></div>';
?>
<style>
    .alert{
        font-size: 27px !important;

text-align: center !important;
/*margin-top: 150px !important;*/
    }
</style>