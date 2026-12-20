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
                        <form method="post" action="update_lead.php?p=1" class="horizontal-form">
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
                              <?php //} ?>
                            <!--<div class="clearfix"></div>-->
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input class="form-control no-border-radius" onkeyup="check_mobile();" readonly="" required="" value="<?php echo $rowlead['contact']; ?>" placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999" name="contact" id="contact">
                                  <span id="pho_msg"></span>
                                </div>
                              </div>  
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" onkeyup="check_email();"   value="<?php echo $rowlead['email']; ?>"  class="form-control no-border-radius" placeholder="Enter email ID">
                                  <span id="ema_msg"></span>
                                </div>
                            </div>
                             <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date"  value="<?php echo date('d-m-Y',strtotime($rowlead['date'])); ?>" id="p_date" autocomplete="off" placeholder="Select Date" required>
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
                                  <label class="control-label">Deal Size</label>
                                  <input class="form-control no-border-radius" type="number" name="dealsize" value="<?php echo $rowlead['dealsize']; ?>" autocomplete="off" placeholder="Deal Size">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" value="<?php echo $rowlead['person_name']; ?>" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(billing purpose)</label>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company"  value="<?php echo $rowlead['lead_company']; ?>"  class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                            
                            <div class="clearfix"></div>
                           <?php if($data_additional_information) {?>
                             <div class="box-header">
                                <h3 class="box-title"><?php echo $data_additional_information; ?> </h3>
                            </div>
                            <?php }if($rowre['product'] =='Yes'){ ?> 
                            
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" onchange="showUser(this.value)">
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
                             <?php if($rowre['lead_status'] =='Yes'){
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
//                                    echo $lead_st;
                                 ?> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select <?php echo $lead_field;?></label>
                                  <select class="form-control no-border-radius" name="status" id="status" >
                                    <option><?php echo $rowlead['status']; ?></option>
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
                                  <input list="source" class="form-control no-border-radius" value="<?php echo $rowlead['source']; ?>" name="source">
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
                                <textarea name="address" id="address" style="height: 35px" class="form-control no-border-radius" placeholder="Address"><?php echo $rowlead['address']; ?></textarea>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" style="height: 35px" class="form-control no-border-radius" placeholder="Remark"><?php echo $rowlead['remark']; ?></textarea>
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
                                $v_id =$row_cat['col_order'];
                                  $cus_val =$rowlead['extra_col'.$v_id];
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
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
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
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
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
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <textarea class="form-control no-border-radius"  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?>><?php echo $cus_val;?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-3">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $cus_val;?>" placeholder="<?php echo $row_cat['field_name'];?>">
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