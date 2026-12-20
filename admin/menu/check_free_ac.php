<?php
function k_lead_setting_status($db,$company_id){
    $data="";
    $lea_box='Yes';
    $qrytransv="select * from sales_setup where company_id='".$company_id."'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowre = mysql_fetch_assoc($rstransv); 
     $data_additional_information='';
      if($rowre['sales_setup_custom'] =='Activate'){ 
          if($rowre['lead_status'] =='3') { $lea_c='Required'; }else if($rowre['lead_status'] =='5') {  $lea_c='Required'; } else if($rowre['lead_status'] =='4') {  $lea_edi='readonly'; }else if($rowre['lead_status'] =='No'){ $lea_box='No';}
           $data=$lea_box;
      }  else{
          $data='No';
      }
    return $data;  
}
function k_lead_status_custom($db,$company_id){
    $qrycat1="select * from custom_lead_status where company_id='".$company_id."'";
    $rscat1 = mysql_query($qrycat1,$db) or die (mysql_error($db));
    $lead_st="";
    /*$lead_st='<option value="New Lead">New Lead</option> 
                                       <option value="Converted">Converted</option> 
                                       <option value="Visited">Visited</option>';*/
    $lead_field='';
    while($row_cat1 = mysql_fetch_assoc($rscat1))
    {  
        $lead_field = $row_cat1['field_name'];
        $df =  json_decode($row_cat1['status_data']);
        foreach($df as $re)
        {
            $lead_st .="<option value='$re'>$re</option>";
        }
    }
    return $lead_st;  
}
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