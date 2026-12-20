<?php
$phone_c=$email_c=$rep_c=$comp_nam=$pro_c=$lea_c=$le_c=$add_c=$deal_s_c='';
$pro_box =$lea_box =$le_box=$add_box =$deal_s_box='Yes';
if($rowre['phone_no_c'] =='3') { $phone_c='Required'; }else if($rowre['phone_no_c'] =='5') {  $phone_c='Required'; }
if($rowre['email_id_c'] =='3') { $email_c='Required'; }else if($rowre['email_id_c'] =='5') {  $email_c='Required'; }
if($rowre['company_person_c'] =='3') { $comp_nam='Required'; }else if($rowre['company_person_c'] =='5') {  $comp_nam='Required'; }
if($rowre['reporting_date_c'] =='3') { $rep_c='Required'; }else if($rowre['reporting_date_c'] =='5') {  $rep_c='Required'; }

if($rowre['deal_size'] =='3') { $deal_s_c='Required'; }else if($rowre['deal_size'] =='5') {  $deal_s_c='Required'; }else if($rowre['deal_size'] =='4') { $deal_s_c='Required'; }else if($rowre['deal_size'] =='No'){ $deal_s_box='No';}
if($rowre['product'] =='3') { $pro_c='Required'; }else if($rowre['product'] =='5') {  $pro_c='Required'; }else if($rowre['product'] =='4') {  $pro_c='Required'; }else if($rowre['product'] =='Yes') {  $pro_box='Yes'; } else{ $pro_box='No';}
if($rowre['lead_status'] =='3') { $lea_c='Required'; }else if($rowre['lead_status'] =='5') {  $lea_c='Required'; }else if($rowre['lead_status'] =='4') {  $lea_c='Required'; }  else if($rowre['lead_status'] =='Yes') {  $lea_box='Yes'; } else{ $lea_box='No';}
if($rowre['lead'] =='3') { $le_c='Required'; }else if($rowre['lead'] =='5') {  $le_c='Required'; } else if($rowre['lead'] =='4') {  $le_c='Required'; } else if($rowre['lead'] =='Yes') {  $le_box='Yes'; } else{ $le_box='No';}
if($rowre['address'] =='3') { $add_c='Required'; }else if($rowre['address'] =='5') {  $add_c='Required'; } else if($rowre['address'] =='4') {  $add_c='Required'; }   else if($rowre['address'] =='Yes') {  $add_box='Yes'; }else{ $add_box='No';}

?> 
<div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add New Lead
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="lead_add_new.php?p=1" class="horizontal-form">
                          <div class="form-body">
                          
                            <!--/row-->
                            <!--<div class="row">-->
                              
                            <div class="box-header">
                                <h3 class="box-title">Basic Information </h3>
                            </div>
                           
                             <?php //if($rowre['greeting'] =='Yes'){ ?> 
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Greeting Alert</label>
                                  <select class="form-control no-border-radius" name="alert">
                                    <option value="">Greeting Alert</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                  </select>
                                  
                                </div>
                              </div>
                              <?php //} ?>
                            <!--<div class="clearfix"></div>-->
                            <input type="hidden" name="phone_no_duplicate" value="<?=$rowre['phone_no_duplicate'];?>">
                            <input type="hidden" name="company_duplicate" value="<?=$rowre['company_duplicate'];?>">
                            <input type="hidden" name="email_duplicate" value="<?=$rowre['email_duplicate'];?>">
                              <div class="col-md-1">
                                <div class="form-group">
                                  <label class="control-label ">Code</label>
                                    <select id="countryCode" class="form-control" name="country_code">
									  <option value="+91">India (+91)</option>
									  <option value="+1">United States (+1)</option> 
									  <option value="+44">United Kingdom (+44)</option>
									  <option value="+61">Australia (+61)</option>
									  <option value="+81">Japan (+81)</option>
									  <option value="+49">Germany (+49)</option>
									  <option value="+33">France (+33)</option>
									  <option value="+86">China (+86)</option>
									  <option value="+39">Italy (+39)</option>
									  <option value="+7">Russia (+7)</option>
									  <option value="+55">Brazil (+55)</option>
									  <option value="+27">South Africa (+27)</option>
									</select> 
									
                                </div>
                              </div>  
							  <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <?php if($rowre['phone_no_duplicate'] =='2'){ ?> 
                                    <input class="form-control no-border-radius" <?php echo $phone_c;?> placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999999999999" name="contact" id="contact">
                                  <?php } else { ?>
                                    <input class="form-control no-border-radius" onkeyup="check_mobile();" <?php echo $phone_c;?> placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999999999999" name="contact" id="contact">
                                  <?php } ?>
                                  <span id="pho_msg"></span>
                                </div>
                              </div>  
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <?php if($rowre['email_duplicate'] =='2'){ ?>
                                  <input type="email" name="email" id="email"  class="form-control no-border-radius" placeholder="Enter email ID" <?php echo $email_c;?>>
                                <?php } else { ?>
                                  <input type="email" name="email" id="email" onkeyup="check_email();"  class="form-control no-border-radius" placeholder="Enter email ID" <?php echo $email_c;?>>
                                <?php } ?>
                                  <span id="ema_msg"></span>
                                </div>
                            </div>
                             <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" autocomplete="off" placeholder="Select Date" <?php echo $rep_c;?>>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date 1</label>
                                  <?php $date = date('Y-m-d'); ?>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" autocomplete="off" placeholder="Next Follow Date" value="<?php echo date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ));?>">
                                </div>
                              </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                            
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Designation</label>
                                  <input class="form-control no-border-radius" type="text" name="designation" value="" autocomplete="off" placeholder="Designation">
                                </div>
                              </div>
                              
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(billing purpose)</label>
                                  <?php if($rowre['company_duplicate'] =='2'){ ?>
                                  <input type="text" name="lead_company" id="lead_company" <?php echo $comp_nam;?>   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                <?php } else { ?>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company" <?php echo $comp_nam;?>   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                <?php } ?>
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label"> Expected Closer Date</label>
                                  <input class="form-control no-border-radius" type="text" name="closing_date" id="closing_date" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                            <div class="clearfix"></div>
                            <?php if($data_additional_information) {?>
                             <div class="box-header">
                                <h3 class="box-title"><?php echo $data_additional_information; ?> </h3>
                            </div>
                            <?php } if($pro_box =='Yes'){ ?> 
                           
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" <?php echo $pro_c;?> onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <!--<select class="form-control no-border-radius select2" name="product" multiple="multiple" id="product" >-->
                                  <select class="form-control no-border-radius" name="product"  id="product" >
                                    <option value="">Select Product / Service</option>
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
                                    $ipi=0;
                                    while($row_cat1 = mysql_fetch_assoc($rscat1))
                                    {  
                                        $lead_field = $row_cat1['field_name'];
                                    $df =  json_decode($row_cat1['status_data']);
                                        foreach($df as $re)
                                        {
                                        $lead_st.="<option value='$re'>$re</option>";
                                        }
                                    }
                                    ?>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select <?php echo $lead_field;?></label>
                                  <select class="form-control no-border-radius" <?php echo $lea_c; ?> name="status" id="status" >
                                    <option value="">Select Status</option>
                                    <!--<option value="New Lead">New Lead</option>
                                    <option value="Converted">Converted</option> 
                                    <option value="Visited">Visited</option>-->
                                    <?php echo $lead_st;?>
				  </select>
                                </div>
                              </div>
                             <?php } ?>
                                  <?php if($le_box=='Yes'){
                                      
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
                                  <input type="hidden" name="lead_sour" value="lead_sour" />
                                  <select class="form-control no-border-radius" <?php echo $le_c ;?> name="source" id="source" >
                                     <option value="">Select Source</option>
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
                                    <label class="control-label">Deal Size(<?php echo $cur;?>)</label>
                                    <input class="form-control no-border-radius" type="number" name="dealsize" <?php echo $deal_s_c;; ?> value="" autocomplete="off" placeholder="Deal Size">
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
                                <label>Select State</label>
                                <select class="form-control no-border-radius" <?php echo $add_c;?> name="state" id="state" onchange="showCity(this.value)">
                                  <option value="">Select state</option>
                                  <?php echo $state; ?>
                                </select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select City</label>
                                <select class="form-control no-border-radius" name="city" id="city" >
                                  <option value="">Select city</option>
                                  <?php echo $cty; ?>
                                </select>
                              </div>
                            </div>
                            
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" style="height: 35px" id="address" class="form-control no-border-radius" <?php echo $add_c;?> placeholder="Address"></textarea>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remarks</label>
                              <textarea name="remark" style="height: 35px" id="remark" class="form-control no-border-radius" placeholder="Remark"></textarea>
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
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" name="col_<?php echo $row_cat['col_order'];?>" <?php echo $row_cat['field_r'];?> >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    echo "<option value='$re'>$re</option>";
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
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="radio" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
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
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="checkbox" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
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
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <textarea style="    height: 34px;" class="form-control no-border-radius" <?php echo $row_cat['field_r'];?>  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" <?php echo $row_cat['field_r'];?> type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $row_cat['value'];?>" placeholder="<?php echo $row_cat['field_name'];?>">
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
							<button type="submit" name="submit" class="btn blue no-border-radius"> Add Lead</button>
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
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	“Add new Lead” tab displays a form to fill lead details to generate auto analytical reports for analysis &amp; follow-up by sales person.
		<br>2.	Goodpickborg requests you to provide accurate lead details so that analytical reports can be useful &amp; must be correct report card of sales/ Marketing Team.
		<br>3.	Make sure that Company/Person Name, contact no &amp; Reporting Date must be entered correctly as it would not be editable once form is submitted.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>