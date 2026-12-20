<?php
$phone_c=$email_c=$rep_c=$comp_nam=$pro_c=$lea_c=$le_c=$add_c=$deal_s_c='';
$phone_edi=$email_edi=$rep_edi=$comp_edi=$pro_edi=$lea_edi=$le_edi=$add_edi=$deal_s_edi='';
$pro_box =$lea_box =$le_box=$add_box=$deal_s_box ='Yes';

if($rowre['phone_no_c'] =='3') { $phone_c='Required'; }else if($rowre['phone_no_c'] =='5') {  $phone_c='Required'; } else if($rowre['phone_no_c'] =='4') {  $phone_edi='readonly'; }
if($rowre['email_id_c'] =='3') { $email_c='Required'; }else if($rowre['email_id_c'] =='5') {  $email_c='Required'; } else if($rowre['email_id_c'] =='4') {  $email_edi='readonly'; }
if($rowre['company_person_c'] =='3') { $comp_nam='Required'; }else if($rowre['company_person_c'] =='5') {  $comp_nam='Required'; }else if($rowre['company_person_c'] =='4') {  $comp_edi='readonly'; }
if($rowre['reporting_date_c'] =='3') { $rep_c='Required'; }else if($rowre['reporting_date_c'] =='5') {  $rep_c='Required'; }else if($rowre['reporting_date_c'] =='4') {  $rep_edi='readonly'; }

if($rowre['deal_size'] =='3') { $deal_s_c='Required'; }else if($rowre['deal_size'] =='5') {  $deal_s_c='Required'; }else if($rowre['deal_size'] =='4') {  $deal_s_edi='readonly'; }else if($rowre['deal_size'] =='No'){ $deal_s_box='No';}
if($rowre['product'] =='3') { $pro_c='Required'; }else if($rowre['product'] =='5') {  $pro_c='Required'; }else if($rowre['product'] =='4') {  $pro_edi='readonly'; }else if($rowre['product'] =='No'){ $pro_box='No';}
if($rowre['lead_status'] =='3') { $lea_c='Required'; }else if($rowre['lead_status'] =='5') {  $lea_c='Required'; } else if($rowre['lead_status'] =='4') {  $lea_edi='readonly'; }else if($rowre['lead_status'] =='No'){ $lea_box='No';}
if($rowre['lead'] =='3') { $rep_c='Required'; }else if($rowre['lead'] =='5') {  $rep_c='Required'; }else if($rowre['lead'] =='4') {  $le_edi='readonly'; }else if($rowre['lead'] =='No'){ $le_box='No';}
if($rowre['address'] =='3') { $rep_c='Required'; }else if($rowre['address'] =='5') {  $rep_c='Required'; }else if($rowre['address'] =='4') {  $add_edi='readonly'; }else if($rowre['address'] =='No'){ $add_box='No';}
//echo $pro_box;
//echo "KKR INDIA";
?> 
<div class="container-fluid">
            <div class="row"> 
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Update Lead
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="update_lead_new.php?p=1" class="horizontal-form">
                          <div class="form-body">
                          
                            <!--/row--> 
                            <!--<div class="row">-->
                              
                            <div class="box-header">
                                <h3 class="box-title">Basic Information </h3>
                            </div>
                           
                          
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Greeting Alert</label>
                                  <select class="form-control no-border-radius" name="alert">
                                    <option value="">Greeting Alert</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                  </select>
                                  <input type="hidden" name="p" id="p" value="<?php echo $_GET['p']; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="lead_adder"  value="<?php echo $rowlead['lead_adder']; ?>"> 
                                     <input type="hidden" name="page_url"  readonly="true" value="<?php echo $_SERVER['HTTP_REFERER']; ?>" >
                                </div>
                              </div> 
							  
							  
								<div class="col-md-1">
                                <div class="form-group">
                                  <label class="control-label ">Code</label>
                                    <select id="countryCode" class="form-control" name="country_code">
									  <option value="+91"<?= trim($rowlead['country_code'] == '+91') ? 'selected' : ''?>>India (+91)</option>
									  <option value="+1" <?= trim($rowlead['country_code'] == '+1') ? 'selected' : ''?>>United States (+1)</option> 
									  <option value="+44" <?= trim($rowlead['country_code'] == '+44') ? 'selected' : ''?> >United Kingdom (+44)</option>
									  <option value="+61" <?= trim($rowlead['country_code'] == '+61') ? 'selected' : ''?> >Australia (+61)</option>
									  <option value="+81"<?= trim($rowlead['country_code'] == '+81') ? 'selected' : ''?> >Japan (+81)</option>
									  <option value="+49" <?= trim($rowlead['country_code'] == '+49') ? 'selected' : ''?>>Germany (+49)</option>
									  <option value="+33" <?= trim($rowlead['country_code'] == '+33') ? 'selected' : ''?> >France (+33)</option>
									  <option value="+86"<?= trim($rowlead['country_code'] == '+86') ? 'selected' : ''?> >China (+86)</option>
									  <option value="+39" <?= trim($rowlead['country_code'] == '+39') ? 'selected' : ''?> >Italy (+39)</option>
									  <option value="+7" <?= trim($rowlead['country_code'] == '+7') ? 'selected' : ''?> >Russia (+7)</option>
									  <option value="+55"<?= trim($rowlead['country_code'] == '+55') ? 'selected' : ''?> >Brazil (+55)</option>
									  <option value="+27" <?= trim($rowlead['country_code'] == '+27') ? 'selected' : ''?> >South Africa (+27)</option>
									</select> 
									
                                </div>
                              </div> 
                              <?php //} ?>
                            <!--<div class="clearfix"></div>-->
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                 <!--  <input class="form-control no-border-radius" onkeyup="check_mobile();" <?php echo $phone_c; echo $phone_edi; ?> value="<?php echo $rowlead['contact']; ?>" placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999" name="contact" id="contact">
                                  <span id="pho_msg"></span>  -->

                                  <?php


                                  if ($_SESSION['user'] == 'Master User') {
                                  ?>
                                   <input class="form-control no-border-radius" onkeyup="check_mobile();" <?php echo $phone_c; echo $phone_edi; ?>  value=" <?php echo $rowlead['contact'];?>" placeholder="Enter Contact No" type="text" name="contact"  id="contact" onClick="updatecall()">


                                  <?php


                                  }else{

                                    ?>

                                   <input class="form-control no-border-radius"  onkeyup="check_mobile();" <?php echo $phone_c; echo $phone_edi; ?>  value=" <?php $var = $rowlead['contact'];$newstring = substr($var, -6);
                                      $var = str_replace($newstring, "XXXXXX", $var);
                                      echo $var;?>" placeholder="Enter Contact No" type="text" readonly  onClick="updatecall()">

                                   <input class="form-control no-border-radius" onkeyup="check_mobile();" <?php echo $phone_c; echo $phone_edi; ?>  value=" <?php echo $rowlead['contact'];?>" placeholder="Enter Contact No" type="hidden" name="contact"  id="contact" onClick="updatecall()">

                                    <?php

                                  }

                           ?>



                                  <span id="pho_msg"></span>
                                </div>
                              </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" onkeyup="check_email();" <?php echo $email_c; echo $email_edi; ?>   value="<?php echo $rowlead['email']; ?>"  class="form-control no-border-radius" placeholder="Enter email ID">
                                  <span id="ema_msg"></span>
                                </div>
                            </div>
                             <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date"  value="<?php echo date('d-m-Y',strtotime($rowlead['date'])); ?>" id="p_date" autocomplete="off" placeholder="Select Date" <?php echo $rep_c; echo $rep_edi; ?>>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date</label>
                                  <input class="form-control no-border-radius" type="text" name="s_date"  value="<?php echo date('d-m-Y',strtotime($rowlead['next_call'])); ?>" id="s_date" autocomplete="off" placeholder="Next Follow Date">
                                </div>
                              </div>
                           <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" value="<?php echo $rowlead['person_name']; ?>" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                            
                              <div class="clearfix"></div>
                               <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Designation</label>
                                  <input class="form-control no-border-radius" type="text" name="designation" value="<?php echo $rowlead['designation']; ?>" autocomplete="off" placeholder="Designation">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(billing purpose)</label>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company" <?php echo $comp_nam; echo $comp_edi; ?> value="<?php echo $rowlead['lead_company']; ?>"   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Expected Closer Date</label>
                                  <input class="form-control no-border-radius" type="text" name="closing_date" id="closing_date" autocomplete="off" placeholder="Select Date" value="<?php echo date('d-m-Y',strtotime($rowlead['closing_date'])); ?>" required>
                                </div>
                              </div>
                            <div class="clearfix"></div>
                           <?php if($data_additional_information) {?>
                             <div class="box-header">
                                <h3 class="box-title"><?php echo $data_additional_information; ?> </h3>
                            </div>
                            <?php }if($pro_box =='Yes'){ ?> 
                            
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" <?php echo $pro_c; if($pro_edi) { echo "disabled"; } ?> id="product_s" onchange="showUser(this.value)">
                                   <option><?php echo $rowlead['product_s']; ?></option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product" id="product" >
                                    <option><?php echo $rowlead['product']; ?></option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                              </div>
                            
                           <?php } ?>
                            
                            <!--<div class="clearfix"></div>-->
                             <?php if($lea_box =='Yes'){
                                  $qrycat1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
                                    $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                                    $lead_st='';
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
                                 ?> 
                              
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select <?php echo $lead_field;?></label>
                                  <select class="form-control no-border-radius" <?php echo $lea_c; if($lea_edi) { echo "disabled"; } ?> name="status" id="status" >
                                    <option><?php echo $rowlead['status']; ?></option>
                                       <!--<option value="New Lead">New Lead</option> 
                                       <option value="Converted">Converted</option> 
                                       <option value="Visited">Visited</option>-->
                                    <?php echo $lead_st;?>
				  </select>
                                </div>
                              </div>
                             <?php } ?>
                                  <?php if($le_box =='Yes'){
                                       $qrycat1_1="select * from custom_lead_source where company_id='".$_SESSION['company_id']."'";
                                    $rscat1_1 = mysql_query($qrycat1_1) or die (mysql_error($db));
                                    $lead_so='';
                                    $lead_field='';
                                    $ipi=0;
                                    while($row_1 = mysql_fetch_assoc($rscat1_1))
                                    {  
                                        $lead_field = $row_1['field_name'];
                                    $df =  json_decode($row_1['status_data']);
                                        foreach($df as $re)
                                        {
                                        $lead_so.="<option value='$re'>$re</option>";
                                        }
                                    }
                                      ?> 
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label><?php echo $lead_field;?></label>
                                  <select class="form-control no-border-radius" <?php echo $le_c; if($le_edi) { echo "disabled"; } ?> name="source" id="source" >
                                    <option><?php echo $rowlead['source']; ?></option>
                                    <?php echo $lead_so; ?>
                                  </select>
                                </div>
                              </div>
                             <?php } ?>
                              <?php
//                            echo "KKR INDIA".$deal_s_box;
                            if($deal_s_box == 'Yes'){
                                ?>
                            <div class="col-md-3">
                                 <div class="form-group">
                                    <label class="control-label">Deal Size (<?php echo $curre['currency']?>)</label>
                                    <input class="form-control no-border-radius" type="number" name="dealsize" <?php echo $deal_s_c; echo $deal_s_edi; ?> value="<?php echo $rowlead['dealsize']; ?>" autocomplete="off" placeholder="Deal Size">
                                  </div>
                              </div>    
                                <?php
                            }
                            ?>
                             <!--<div class="clearfix"></div>-->
                            <?php if($add_box =='Yes'){ ?> 
<!--                            <div class="box-header">
                                <h3 class="box-title">Address Information</h3>
                            </div>-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select state</label>
                                <select class="form-control no-border-radius" <?php echo $add_c;  echo $add_edi; ?> name="state" id="state" onchange="showCity(this.value)">
                                 <option value="<?php echo $rowstate1['sno']; ?>"><?php echo $rowlead['state']; ?></option>
                                  <?php echo $state; ?>
                                </select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select City</label>
                                <select class="form-control no-border-radius" name="city" id="city" >
                                  <option><?php echo $rowlead['city']; ?></option>
                                  <?php echo $cty; ?>
                                </select>
                              </div>
                            </div>
                            
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" <?php echo $add_c; ?> style="height: 35px" class="form-control no-border-radius" placeholder="Address"><?php echo $rowlead['address']; ?></textarea>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" style="height: 35px" class="form-control no-border-radius" placeholder="Remark"><?php echo $rowlead['remark']; ?></textarea>
                            </div>
                            <?php } ?>
                            <!--<div class="clearfix"></div>-->
                            <?php if($rowre['other_info'] =='Yes'){ 
                                $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=0;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                { $ipi++;
                                $v_id =$row_cat['col_order'];
                                  $cus_val =$rowlead['extra_col'.$v_id];
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                    echo "<option $d_d value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                       $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="radio" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    }elseif($row_cat['type'] == 'checkbox'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      $d_d='';
                                                    if($cus_val ==$re){$d_d='selected';}
                                                      echo ' <label>
                                                    <input type="checkbox" '.$d_d.' name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'textarea'){
                                          ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                        <textarea style="    height: 34px;" class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?><?php echo $cus_val;?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?> </label>
                                        <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%4==0){
//                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                ?> 
                            
                              <?php } ?>
                            <div class="clearfix"></div>
                            <div class="form-actions right" style="text-align:right;">
							              <button type="submit" name="submit" class="btn blue no-border-radius"> Update Lead</button>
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
          <!-- Important Note about page -->
     
		<!-- /Important Note about page --> 
		  </div>

      <script type="text/javascript">
function updatecall() {
  onClick='alert("Remove XXXXXX from displayed masked number before update.")';
}
</script>