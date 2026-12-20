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
                        <form method="post" action="lead_add.php?p=1" class="horizontal-form">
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
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input class="form-control no-border-radius" onkeyup="check_mobile();" required="" placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999" name="contact" id="contact">
                                  <span id="pho_msg"></span>
                                </div>
                              </div>  
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" onkeyup="check_email();"  class="form-control no-border-radius" placeholder="Enter email ID">
                                  <span id="ema_msg"></span>
                                </div>
                            </div>
                             <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date</label>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" autocomplete="off" placeholder="Next Follow Date">
                                </div>
                              </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Deal Size</label>
                                  <input class="form-control no-border-radius" type="number" name="dealsize"  autocomplete="off" placeholder="Deal Size">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(billing purpose)</label>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company"   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                            
                            <div class="clearfix"></div>
                            <?php if($data_additional_information) {?>
                             <div class="box-header">
                                <h3 class="box-title"><?php echo $data_additional_information; ?> </h3>
                            </div>
                            <?php } if($rowre['product'] =='Yes'){ ?> 
                           
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product" id="product" >
                                    <option value="">Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                              </div>
                            
                           <?php } ?>
                            <!--<div class="clearfix"></div>-->
                             <?php if($rowre['lead_status'] =='Yes'){  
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
                                  <select class="form-control no-border-radius" name="status" id="status" >
                                    <option value="">Select Status</option>
                                    <option value="Converted">Converted</option> 
                                    <?php echo $lead_st;?>
				  </select>
                                </div>
                              </div>
                             <?php } ?>
                                  <?php if($rowre['lead'] =='Yes'){ ?> 
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <input list="source" class="form-control no-border-radius" name="source">
								  <datalist name="source" id="source" >
                                    <?php echo $source_list; ?>
                                  </datalist>
                                </div>
                              </div>
                             <?php } ?>
                              
                             <div class="clearfix"></div>
                            <?php if($rowre['address'] =='Yes'){ ?> 
<!--                            <div class="box-header">
                                <h3 class="box-title">Address Information</h3>
                            </div>-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Select state</label>
                                <select class="form-control no-border-radius" name="state" id="state" onchange="showCity(this.value)">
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
                                <textarea name="address" style="height: 35px" id="address" class="form-control no-border-radius" placeholder="Address"></textarea>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remarks</label>
                              <textarea name="remark" style="height: 35px" id="remark" class="form-control no-border-radius" placeholder="Remark"></textarea>
                            </div>
                            <?php } ?>
                            <div class="clearfix"></div>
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
                                            <select class="form-control no-border-radius" name="col_<?php echo $row_cat['col_order'];?>"  >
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
                                        <textarea class="form-control no-border-radius"  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $row_cat['value'];?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%4==0){
                                        echo ' <div class="clearfix"></div>';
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