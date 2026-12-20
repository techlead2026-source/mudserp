<?php include_once("head.php");
      include_once("header.php"); 
      include_once("sidebar.php"); 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Product Inventory</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Product Inventory</h1>
        </section>
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a aria-expanded="true" data-toggle="tab" href="#product">List Product Inventory</a>
                  </li>
                  <li>
                    <a aria-expanded="false" data-toggle="tab" href="#add_product">Add Product</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="tab-content">
                <div id="product" class="tab-pane fade padd-15 active in">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="form-inline">
                      <div class="form-group">
                        <select class="form-control" name="select">
                          <option value="">Select...</option>
                          <option value="%%">Category Name</option>
                          <option value="bulk sms ">bulk sms </option>
                          <option value="aaloo">aaloo</option>
                          <option value="Messaging Services">Messaging Services</option>
                          <option value="c2d desktop">c2d desktop</option>
                          <option value="SIM Sales">SIM Sales</option>
                          <option value="cables ">cables </option>
                          <option value="Web Development">Web Development</option>
                          <option value="New Paper ads">New Paper ads</option>
                          <option value="SKF-BALL BEARING">SKF-BALL BEARING</option>
                          <option value="NBC-ROLLER BRG">NBC-ROLLER BRG</option>
                          <option value="E commerce">E commerce</option>
                          <option value="Two Wheeler Oils">Two Wheeler Oils</option>
                          <option value="Social Books">Social Books</option>
                          <option value="Festival sms">Festival sms</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <select class="form-control" name="select">
                          <option value="">Select...</option>
                          <option value="Modern History">Modern History</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <select name="product" class="form-control" name="select">
                          <option value="%%">Product Name</option>
                          <option value="marketing">marketing</option>
                          <option value="hp">hp</option>
                          <option value="co-axial cable">co-axial cable</option>
                          <option value="ofc 6 core frp">ofc 6 core frp</option>
                          <option value="transactional">transactional</option>
                          <option value="6205-BALL BEARING">6205-BALL BEARING</option>
                          <option value="6206-BALL BEARING">6206-BALL BEARING</option>
                          <option value="30205 ROLLER BEARING">30205 ROLLER BEARING</option>
                          <option value="Cricket Bat">Cricket Bat</option>
                          <option value="Force 4T. Premium 20W40 API SL/MA2">Force 4T. Premium 20W40 API SL/MA2</option>
                          <option value="Force 4T. Premium 20W40 API SL/MA2-0.90 Ltr">Force 4T. Premium 20W40 API SL/MA2-0.90 Ltr</option>
                          <option value="23423424243423423">23423424243423423</option>
                          <option value="sdfgsdgdg">sdfgsdgdg</option>
                          <option value="nitrogen">nitrogen</option>
                          <option value="Hydrogen">Hydrogen</option>
                          <option value="xyz test">xyz test</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <button class="btn blue" type="button">Search</button>
                      </div>
                    </form>
                  </div>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption pull-left">
                        <i class="fa fa-bricks"></i>
                        Product Inventory
                      </div>
                    </div>
                    <div class="portlet-body">
                      <div class="table-scrollable">
                        <table class="table table-hover">
                          <thead>
                            <tr>
                              <th>Product ID</th>
                              <th>Product Category</th>
                              <th>Sub-Category</th>
                              <th>Product Name</th>
                              <th>Quantity</th>
                              <th>Current Asset Value</th>
                              <th>Remark</th>
                              <th>Updated</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>1</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>2</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>3</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>4</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>5</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>6</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>7</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>8</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                            <tr>
                              <td>9</td>
                              <td>bulk sms </td>
                              <td></td>
                              <td>marketing</td>
                              <td>0.00</td>
                              <td>0</td>
                              <td>gdfgdfg</td>
                              <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    </div>
                  </div>
                </div>
                <div id="add_product" class="tab-pane fade padd-15">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-gift"></i>Add New Product
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <form action="#" class="form-horizontal">
                        <div class="form-body">
                          <div class="form-group">
                            <div class="col-md-offset-3 col-md-4">
                              <select name="category" id="category" class="form-control no-border-radius" selected>
                                <option value="">Select Product Category</option>
                                <option value="bulk sms ">bulk sms </option>
                                <option value="aaloo">aaloo</option>
                                <option value="Messaging Services">Messaging Services</option>
                                <option value="c2d desktop">c2d desktop</option>
                                <option value="SIM Sales">SIM Sales</option>
                                <option value="cables ">cables </option>
                                <option value="Web Development">Web Development</option>
                                <option value="New Paper ads">New Paper ads</option>
                                <option value="SKF-BALL BEARING">SKF-BALL BEARING</option>
                                <option value="NBC-ROLLER BRG">NBC-ROLLER BRG</option>
                                <option value="E commerce">E commerce</option>
                                <option value="Two Wheeler Oils">Two Wheeler Oils</option>
                                <option value="Social Books">Social Books</option>
                                <option value="Festival sms">Festival sms</option>
                              </select>
                            </div>
                            <label class="col-md-3 control-label text-center">
                              <span title="Add New Category" data-toggle="tooltip" data-placement="right">
                                <a href="" class="new-cat yellow-cat" data-toggle="modal" data-target="#deModal"><i class="fa fa-plus"></i></a>


                                <!-- Modal -->
                                <div id="deModal" class="modal fade" role="dialog">
                                  <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Add New Category</h4>
                                      </div>
                                      <div class="modal-body">
                                        <form class="form-horizontal" action="#">
                                          <div class="form-body padlr20">
                                            <div class="form-group">
                                              <label class="col-md-4 control-label">New Category Name</label>
                                              <div class="col-md-6">
                                                <input class="form-control no-border-radius" placeholder="New Category Name" type="text">
                                              </div>
                                            </div>
                                            <div class="form-group mart30">
                                              <div class="form-action text-center">
                                                <div class="">
                                                  <a href="" class="btn blue no-border-radius">Add New Category</a>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </form>                                      
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>

                                  </div>
                                </div>

                              </span>
                            </label>
                          </div>
                          <div class="form-group">
                            <div class="col-md-offset-3 col-md-4">
                              <select name="sub_category" id="sub_category" class="form-control no-border-radius">
                                <option value="">Select Product Sub-Category</option>
                                <option value="Modern History">Modern History</option>
                              </select>
                            </div>
                            <label class="col-md-3 control-label">
                              <span title="New Sub Category" data-toggle="tooltip" data-placement="right">
                                <a href="" class="sub-cat green" data-toggle="modal" data-target="#deModal2"><i class="fa fa-tag"></i></a>
                                <!-- Modal -->
                                <div id="deModal2" class="modal fade" role="dialog">
                                  <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">New Sub Category</h4>
                                      </div>
                                      <div class="modal-body">
                                        <form class="form-horizontal" action="#">
                                          <div class="form-body padlr20">
                                            <div class="form-group">
                                              <label class="col-md-4 control-label">New Sub Category</label>
                                              <div class="col-md-6">
                                                <input class="form-control no-border-radius" placeholder="New Sub Category Name" type="text">
                                              </div>
                                            </div>
                                            <div class="form-group mart30">
                                              <div class="form-action text-center">
                                                <div class="">
                                                  <a href="" class="btn blue no-border-radius">Add New Sub Category</a>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </form>                                      
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>

                                  </div>
                                </div>
                              </span>
                            </label>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name</label>
                            <div class="col-md-4">
                              <input class="form-control no-border-radius" placeholder="Product Name" type="text">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-4">
                              <div class="input-icon">
                                <i class="fa fa-comments"></i>
                                <textarea class="form-control input-circle" placeholder="Remark" type="text"></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-actions">
                          <div class="row">
                            <div class="col-md-offset-3 col-md-9">
                              <button type="submit" class="btn btn-lg blue">Reset</button>
                              <button type="button" class="btn btn-lg default">Add Product</button>
                            </div>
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
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
 $(document).ready(function(){
  $("#tip1").attr("aria-hidden","true");
  $("#tip2").attr("aria-hidden","true");
  $("#tip1").addClass("hidden");
  $("#tip2").addClass("hidden");
 </script>