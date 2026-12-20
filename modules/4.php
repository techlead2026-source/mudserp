<div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Generate Invoice
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <form class="horizontal-form" method="post" action="invoice.php">
                        <div class="form-body">
                          <h3 class="form-section">Please Fill - Invoice Details</h3>
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice To :</label>
                                <select name="userid" id="userid" class="form-control no-border-radius" placeholder="Customer Name" required="">
                                  <option value="">Select Customer Name</option>
                                  <?php echo $cus ?>
                                </select>
                              </div>
                            </div>
                              <div class="form-group col-md-1">
                                   <label class="control-label">&nbsp;</label>
                                   <div class="input-group " data-toggle="modal" data-target="#myModal" title="ADD New Customer">
                                            <span class="input-group-addon form-control ">
                                              <i class="fa fa-plus" ></i>
                                            </span>
                                      </div>
                                </div>
                            <?php
                              /** last invoice no */
                              $invoice="select invoice_no from invoice WHERE company='".$_SESSION['company']."' order by sno DESC limit 1";
                              $invoice1=  mysql_query($invoice);  
                              while($invoice2 = mysql_fetch_array($invoice1)) {
                                $inv = $invoice2['invoice_no'];
                              }
                            ?>
                            <div class="col-md-3">
                              <div class="form-group">
                                  <label class="control-label"><!--/*Invoice No.*/--><span id="invoice_check"> <?php echo '<b>Last Invoice: '.$inv.'</b>'; ?></span> </label>
                                <input name="invoice" id="inv_no" class="form-control no-border-radius" placeholder="Invoice Number" type="text" onkeyup="checkInvoice(this.value)" required>
                                
                                <span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo"><?php echo $inv; ?></span>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Order By</label>
                                <input name="inv_orderby" class="form-control no-border-radius" placeholder="joh@doe.com" type="text">
                              </div>
                            </div>  
                            <div class="col-md-2">
                              <div class="form-group">
                                <label class="control-label">Order No</label>
                                <input name="inv_orderno" class="form-control no-border-radius" placeholder="Order No" type="text">
                              </div>
                            </div>
                          </div>
                          <div class="row">
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice Date</label>
                                <input class="form-control no-border-radius" id="p_date" name="p_date" autocomplete="off" required type="text">
                              </div>
                            </div> 
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Due Date</label>
                                <input class="form-control no-border-radius" id="e_date" name="e_date" autocomplete="off" type="text">
                              </div>
                            </div>
                              <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Invoice Type:</label>
                                <select  name="inv_type" id="inv_type" onchange="change_inv_type();" required class="form-control no-border-radius">
                                    <option value="">Select invoice type</option>
                                    <option value="Product" >Product</option>
                                    <option value="Service" >Service</option>
                                  </select>
                              </div>
                            </div> 
                              <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">GST Type:</label>
                                <select  name="gst_type" id="gst_type" onchange="change_gst_status();" required class="form-control no-border-radius">
                                    <option value="">Select GST Type</option>
                                    <option value="(CGST + SGST)">(CGST + SGST)</option>
                                    <option value="IGST">IGST</option>
                                    <option value="UTGST">UTGST</option>
                                  </select>
                              </div>
                            </div>
                            
                          </div> 
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Email ID(CC)</label>
                                <input name="e_cc" id="e_cc" class="form-control no-border-radius" placeholder="" type="email">
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Remark</label>
                                <input name="remark" id="remark" class="form-control no-border-radius" placeholder="" type="text">
                              </div>
                            </div>
                            <div class="col-md-5">
                              <div class="form-group">
                                  <label class="control-label">Payment Mode <span style="color:red">*</span></label>
                                <div class="form-group form-inline">
                                    <input type='checkbox' name='check_list1[]' value="CASH" >CASH &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="NEFT" >NEFT &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Cheque" >Cheque &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Draft" >Draft &nbsp;&nbsp;
                                    <input type='checkbox' name='check_list1[]' value="Online" >Online
                                </div>
                              </div>
                            </div>
                            
                          </div>
                          <h3 class="form-section">Product And Services<span id="addrow" class="btn btn-primary btn-sm pull-right">Add More</span></h3>
                          <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th> 
                                          <th id='hsn_ty66'>HSN</th>
                                          
                                          <th>Quantity</th>
                                          <th>Rate</th>
                                          <th>Dis. %</th>
                                          <th id='gst_type22'>GST %</th>
                                          <th id='gst_type221'>Net GST</th>
                                          <th>Total</th>
                      <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                        <td>
                                            <select class="a_dataaa order_list no-border-radius" required onchange="get_hsn(this)" data-id="hsn_number1"  name="inv_particulars1" style="width:150px; height:30px"> <option value="">Select Product/Service </option> </select>
                                        </td>
                                        <td>
                                          <textarea class="order_list no-border-radius" type="text" id="inv_description1" name="inv_description1" required placeholder="Write Description" style="width:150px; height:30px"/></textarea>
                                        </td>
                                        <td>
                                            <input class="order_list no-border-radius" type="text" name="hsn_number1" id="hsn_number1" style="width:60px;" required placeholder=""/>
                                        </td>
                                       
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'quantity'),overAllGrand(),test_skill()"  id="inv_quantity1"  min="1" name="inv_quantity1" style="width:70px;" required placeholder="Quantity"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" onkeyup="amountManager(this.value, 1,'rate'),overAllGrand(),test_skill()"  id="inv_rate1"  min="0" step=".0001"  name="inv_rate1" style="width:60px;" required placeholder="Rate"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'discount'),overAllGrand(),test_skill()"  id="inv_discount1"  min="0" max="100" name="inv_discount1" style="width:45px;"  placeholder="Discount %"/>
                                        </td>
                                         <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'tax'),overAllGrand(),test_skill()"  id="inv_tax1" name="inv_tax1" style="width:60px;" required placeholder="Tax %"/>
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_nettax1" value="0" min="1" name="inv_nettax1" style="width:90px;" readonly />
                                        </td>
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_total1"  value="0" min="1" name="inv_total1" style="width:90px;" readonly  />
                                        </td>
                    <td>&nbsp;</td>
                                        </tr>
                                      </tbody>
                                      <tbody>
                                        <tr>
                                          <td  colspan="2">
                                            Total Amount in Words : 
                                          </td>
                                          <td colspan="3">
                                              
                                              <input type="text" style="width:100%;main-height:25px;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly />
                                          </td>
                                          <td  colspan="2">                                           
                                              Total in INR :
                                          </td>
                                          <td colspan="3"> 
                        <input type="text" style="main-height:25px;height:100%; font-weight:bold; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly />
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                              <!--table starts-->
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-6">
                              <div class="portlet box yellow">
                                <div class="portlet-title">
                                  <div class="caption">
                                    <i class="fa fa-gift"></i>
                                    <!--Invoice Note-->
                                    Enter Shipping Address(If Applicable)
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea style='display: none;' name="inv_note" rows="10" style="color:grey;">
<?php print_r($row_company['inv_note']); ?>     
                                  </textarea>
                                  <textarea class="form-control" name="shipped_to" rows="10" style="color:grey;"></textarea>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="portlet box yellow">
                                <div class="portlet-title">
                                  <div class="caption">
                                    <i class="fa fa-envelope-o"></i>
                                    Please Write Email Content
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea class="form-control" id="inv_emailText" name="e_note" rows="10" style="color:grey;"><?php
$message ="Dear Customer,<br><br>

Please find the Attached Invoice against your Purchase Order.
<br>
Kindly Do payment in time to avoid late interest Charges.
<br>
We value your association.

 <br><br>
Happy Business Day !!
<br>
Regards
 <br>
$_SESSION[company]";
echo $message;                      
?>
                                  </textarea>
                                </div>
                              </div>
                            </div>
                          </div>

                        </div>
                        <div class="form-actions">
                          <div class="row">
                            <div class="col-md-12" style="text-align:right;">
                              <button type="submit" name="invoicepage" class="btn btn-primary blue no-border-radius">Generate Invoice</button>
                              <button type="reset" class="btn btn-default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </div>
                      </form>
                      </div>
                    </div>
                  </div>
                </div>