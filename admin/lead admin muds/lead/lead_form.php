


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
                            <div class="row">
  
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select Lead Status</label>
                                  <select class="form-control no-border-radius" name="status" id="status" >
                                    <option value="">Select Status</option>
                                    <?php
                                    $qrycat1_1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
                                    $rscat1_1 = mysql_query($qrycat1_1) or die (mysql_error($db));
                                    $lead_so='';
                                   
                                    $ipi=0;
                                    while($row_1 = mysql_fetch_assoc($rscat1_1))
                                    {  
                                    $df =  json_decode($row_1['status_data']);
                                        foreach($df as $re)
                                        {
                                        echo $lead_so ="<option value='$re'>$re</option>";
                                        }
                                    }
                                    ?>
                                    <!--<option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Visited</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>-->
				  </select>
                                </div>
                              </div>
                                
                                 <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <input list="source" class="form-control no-border-radius" name="source">
								  <datalist name="source" id="source" >
                                    <?php echo $source_list; ?>
                                  </datalist>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Greeting Alert</label>
                                  <select class="form-control no-border-radius" name="alert">
                                    <option value="">Greeting Alert</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input class="form-control no-border-radius" onkeyup="check_mobile();" placeholder="Enter Contact No" required="" type="number" min="1000000000" max="99999999999999999999" name="contact" id="contact">
                                  <span id="pho_msg"></span>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" onkeyup="check_email();"  class="form-control no-border-radius"  placeholder="Enter email ID">
                                  <span id="ema_msg"></span>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date"  id="p_date" autocomplete="off" placeholder="Select Date" required="">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date</label>
                                  <?php $date = date('Y-m-d'); ?>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" autocomplete="off" placeholder="Next Follow Date" value="<?php echo date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ));?>">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Deal Size (<?php echo $cur;?>)</label>
                                  <input class="form-control no-border-radius" type="number" name="dealsize"  autocomplete="off" placeholder="Deal Size">
                                </div>
                              </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Expected Closer Date</label>
                                  <input class="form-control no-border-radius" type="text" name="closing_date" id="closing_date" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product" id="product" >
                                    <option value="">Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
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
                                  <select class="form-control no-border-radius" name="source" id="source" >
                                    <option value="">Select Source</option>
                                    <?php echo $source_list; ?>
                                  </select>
                                </div>
                              </div>
							  -->
                                                          
                                                           <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(Used for billing purpose)</label>
                                  <input type="text" name="lead_company" onkeyup="check_company();" id="lead_company"   class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                  <span id="comp_msg"></span>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                            
                              <!--/span-->
                            </div>
                            <!--/span-->
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select state</label>
                                <select class="form-control no-border-radius" name="state" id="state" onchange="showCity(this.value)">
                                  <option value="">Select state</option>
                                  <?php echo $state; ?>
                                </select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select City</label>
                                <select class="form-control no-border-radius" name="city" id="city" >
                                  <option value="">Select city</option>
                                  <?php echo $cty; ?>
                                </select>
                              </div>
                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" class="form-control no-border-radius" placeholder="Address"></textarea>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark"></textarea>
                            </div>
                            </div>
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