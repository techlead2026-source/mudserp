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
            <li class="active">Services Management</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Services Management</h1>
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
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Category</label>
                            <div class="col-md-4">
                              <div class="input-group">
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
                            <div class="col-md-4">
                              <label class="col-md-3 control-label text-center">
                                <span data-original-title="Add New Category" title="" data-toggle="tooltip" data-placement="right">
                                  <a href="" class="new-cat yellow-cat" data-toggle="modal" data-target="#deModal"><i class="fa fa-plus"></i></a>
                                </span>
                              </label>
                            </div>
                          </div>
                          <div class="form-group add-new">
                            <label class="col-md-4 control-lable text-left">Add New Category</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <input class="form-control" placeholder="New Category Name" type="text">
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Name</label>
                            <div class="col-md-8">
                              <div class="input-group">
                                <input class="form-control" placeholder="Enter Service Name.." type="text">
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Remark</label>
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
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Services Management
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Service ID</th>
                            <th>Service Category</th>
                            <th>Service Name</th>
                            <th>Remark</th>
                            <th>Status</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <tr id="row1">
                            <td><input class="wd50" type="text" readonly="readonly" id="nameid1" value ="1" ></td>
                            <td><input class="wd50" type="text" readonly="readonly" id="name1" value ="10"></td>
                            <td><input class="wd150" type="text" readonly="readonly" id="state1" value ="Messaging Services"></td>
                            <td><input class="wd150" type="text" readonly="readonly" id="city1" value ="bulk sms services"></td>
                            <td><input class="wd150" type="text" readonly="readonly" id="phone1" value ="This is good thing."></td>
                            <td >
                              <button id="nwbtn1" onclick="editable('1','nwbtn1')"  type="button" value="Edit" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></button>  
                            </td>
                            <td>
                            <button id="delbtn1" onclick="delbtn('1','delbtn1')"  type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i></button>
                              <button id="cancel1" onclick="rowCancel('1','nwbtn1')"  type="button" class="hide-btn btn btn-primary btn-sm"><i class="fa fa-close"></i></button>
                            </td>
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
        <!--ENDS SERVICES LISTS-->
      </div>
<!-- End : Your page Content -->

 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
 $(document).ready(function(){
     $(".new-cat").click(function(){
        $(".add-new").show();
    });
});
 </script>
 