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
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(Used for billing purpose)</label>
                                  <input type="hidden" name="p" id="p" value="<?php echo $_GET['p']; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="lead_adder"  value="<?php echo $rowlead['lead_adder']; ?>"> 
                                    <input type="text" name="lead_company" id="lead_company" class="form-control" placeholder="Company Name" value="<?php echo $rowlead['lead_company']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input type="text" name="person_name" id="person_name" class="form-control" placeholder="Contact Person" value="<?php echo $rowlead['person_name']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input type="text" name="contact" id="contact" class="form-control" readonly="true" placeholder="Contact No." value="<?php$var = $rowlead['contact'];
                                    $newstring = substr($var, -6);
                                    $var = str_replace($newstring, "XXXXXX", $var);
                                    echo $var;?>">
                                  <input type="hidden" name="page_url"  readonly="true" value="<?php echo $_SERVER['HTTP_REFERER']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" class="form-control" placeholder="Email ID" value="<?php echo $rowlead['email']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input type="text" name="p_date" id="p_date" class="form-control" autocomplete="off" placeholder="Reporting Date" value="<?php echo date('d-m-Y',strtotime($rowlead['date'])); ?>" >
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Date</label>
                                  <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" value="<?php echo date('d-m-Y',strtotime($rowlead['next_call'])); ?>" placeholder="Next Follow Date">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Deal Size(<?php echo $cur;?>)</label>
                                  <input type="text" name="dealsize"  class="form-control" autocomplete="off" value="<?php echo $rowlead['dealsize']; ?>" placeholder="Deal Size">
                                </div>
                              </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Expected Closer Date</label>
                                  <input class="form-control no-border-radius" type="text" name="closing_date" id="closing_date" autocomplete="off" placeholder="Select Date" value="<?php echo date('d-m-Y',strtotime($rowlead['closing_date'])); ?>" required>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select name="product_s" id="product_s" class="form-control" onchange="showUser(this.value)" ><option><?php echo $rowlead['product_s']; ?></option><?php echo $cat ?></select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select name="product" id="product" class="form-control" ><option><?php echo $rowlead['product']; ?></option><?php echo $ser ?></select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <!--
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <select name="source" id="source" class="form-control" >
                                    <option><?php echo $rowlead['source']; ?></option>
                                   <?php echo $source_list; ?>
                                  </select>
                                </div>
                              </div>
							  -->
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <input list="source" class="form-control no-border-radius" name="source" value="<?php echo $rowlead['source']; ?>">
								  <datalist name="source" id="source" >
                                    <?php echo $source_list; ?>
                                  </datalist>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select Lead Status</label>
                                  <select name="status" id="status" class="form-control" ><option><?php echo $rowlead['status']; ?></option>
                                    <!--<option>New Lead</option>-->
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <!--<option>Visited</option>-->
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <!--<option>Converted</option>-->
				  </select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/span-->
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select state</label>
                                <select name="state" id="state" class="form-control" placeholder="State" onchange="showCity(this.value)"><option value="<?php echo $rowstate1['sno']; ?>"><?php echo $rowlead['state']; ?></option><?php echo $state; ?></select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select City</label>
                                <select name="city" id="city" class="form-control" placeholder="City" ><option><?php echo $rowlead['city']; ?></option><?php echo $cty; ?><option>Others</option></select>
                              </div>
                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" class="form-control no-border-radius" placeholder="Address"><?php echo $rowlead['address']; ?></textarea>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark"><?php echo $rowlead['remark']; ?></textarea>
                            </div>
                            </div>
                            <div class="form-actions right" style="text-align:right">
                                <button type="submit" name="submit" class="btn blue no-border-radius">Update Lead</button>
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