<?php include_once("head.php");
      include_once("header.php"); 
      include_once("sidebar.php"); 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Products Lists</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Products Lists</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Service</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" action="#">
                        <div class="form-body">
                          <div class="form-group add-new">
                            <label class="col-md-4 control-lable text-left">Product Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <select name="category" id="category" class="form-control" placeholder="Service Name">
                                  <option value="">Select Service Category</option>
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
                            </div>
                          </div>
                          <div class="form-group add-new">
                            <label class="col-md-4 control-lable text-left">Product Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <input class="form-control" placeholder="Category Name" type="text">
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Category Description & Features</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <div class="input-icon">
                                  <i class="fa fa-comments"></i>
                                  <textarea class="form-control input-circle" placeholder="Remark" type="text"></textarea>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                <a href="" class="btn btn-circle blue">Reset</a>
                                <a href="" class="btn btn-circle default">Register</a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            <li class="bul-btn"><a href=""><i class="fa fa-download"></i></a>
              
            </li>
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <section class="pro-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Products Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>Product ID</th>
                            <th>Product Category</th>
                            <th>Product Name</th>
                            <th>Remark</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr class="jqte-test">
                            <td>8</td>
                            <td>bulk sms</td>
                            <td>marketing</td>
                            <td>gdfgdfg</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                          <tr class="jqte-test">
                            <td>9</td>
                            <td>c2d desktop</td>
                            <td>hp</td>
                            <td>Branded</td>
                            <td><a href="" class="btn btn-default btn-xs"><i class="fa fa-edit"></i>Edit</a></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                          Showing 1 to 15 of 25 entries
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-12">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <li class="prev disabled"><a href="#" title="First"><i class="fa fa-angle-double-left"></i></a></li>
                            <li class="prev disabled"><a href="#" title="Prev"><i class="fa fa-angle-left"></i></a></li>
                            <li class="active"><a href="#">1</a></li><li><a href="#">2</a></li>
                            <li class="next"><a href="#" title="Next"><i class="fa fa-angle-right"></i></a></li>
                            <li class="next"><a href="#" title="Last"><i class="fa fa-angle-double-right"></i></a></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>