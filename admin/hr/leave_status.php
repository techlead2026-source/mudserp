<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Leave Status</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Leave Status</h1>
            

            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a href="apply_leave.php"><i class="fa fa-plus"></i></a>
                </li>
                <!-- Add Customer Modal box-->
                <!--- bulk Modal box-->
                <li class="bul-btn"><a data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                  <!-- Download Modal -->
                  <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header buk-bg">
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                          <h4 class="modal-title" id="myModalLabel">Register Customer using Excel file</h4>
                        </div>
                        <div class="modal-body mart15">
                          <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                            <div class="form-body padlr20">
                              <div class="form-group text-center">
                                <input id="exampleInputFile1" name="file" title="Example : filename.csv " required="" type="file">
                              </div>
                              <div class="form-group mart30">
                                  <div class="form-action">
                                  <div class="">
                                    
                                    <input name="upload" value="Upload File" class="btn btn-circle btn-success" type="submit">
									<input name="reset" value="Reset" class="btn btn-circle btn-info" type="reset">
                                  </div>
                                </div>
                              </div>
                              <div class="form-group mart30">
                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                              </div>
                              <div class="form-group">
                                <a class="btn btn-default btn-outline" href="sample customer.csv">Click here to download sample CSV file.</a>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form action="download_cus.php" method="get">
                        <input name="userid" value="'.$_GET['userid'].'" type="hidden">
                        <input name="mobile" value="'.$_GET['mobile'].'" type="hidden">
                        <button type="submit" class="dow-btn" value="Export Customer Details"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
              </ul>
                


        </section>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave status
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-bordered table-hover">
                            <thead>
                              <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Leave Type</th>
                                <th>Reason</th>
                                <th>Applied on</th>
                                <th>Status</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>001</td>
                                <td>Niraj Bharti</td>
                                <td>14/04/2016</td>
                                <td>Sick</td>
                                <td>Not Feeling Well</td>
                                <td>13/04/2016</td>
                                <td><span class="active">Pending</span></td>
                                <td><p><a href="edit_leave.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                                </tr>
                                <tr>
                                <td>001</td>
                                <td>Niraj Bharti</td>
                                <td>14/04/2016</td>
                                <td>Sick</td>
                                <td>Not Feeling Well</td>
                                <td>13/04/2016</td>
                                <td><span class="active">Pending</span></td>
                                <td><p><a href="edit_leave.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                                </tr>
                                <tr>
                                <td>001</td>
                                <td>Niraj Bharti</td>
                                <td>14/04/2016</td>
                                <td>Sick</td>
                                <td>Not Feeling Well</td>
                                <td>13/04/2016</td>
                                <td><span class="active">Pending</span></td>
                                <td><p><a href="edit_leave.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                                </tr>
                                <tr>
                                <td>001</td>
                                <td>Niraj Bharti</td>
                                <td>14/04/2016</td>
                                <td>Sick</td>
                                <td>Not Feeling Well</td>
                                <td>13/04/2016</td>
                                <td><span class="active">Pending</span></td>
                                <td><p><a href="edit_leave.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                                </tr>
                                <tr>
                                <td>001</td>
                                <td>Niraj Bharti</td>
                                <td>14/04/2016</td>
                                <td>Sick</td>
                                <td>Not Feeling Well</td>
                                <td>13/04/2016</td>
                                <td><span class="active">Pending</span></td>
                                <td><p><a href="edit_leave.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                          Showing 1 to 9 of 9 entries
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-12">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <li class="prev"><a href="http://localhost/uidesign/admin/customers.php?p=1" title="First"><i class="fa fa-angle-double-left"></i></a></li><li class="active"><a href="http://localhost/uidesign/admin/customers.php?p=1">1</a></li><li class="next"><a href="http://localhost/uidesign/admin/customers.php?p=1" title="Last"><i class="fa fa-angle-double-right"></i></a></li>                          </ul>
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
<!-- End : Your page Content -->
<?php 
 include_once("footer.php"); 
 ?>
 <!--------------------starts : SELET  --------------->
<script src="plugins/ang/select/select2.full.min.js"></script>
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
<script type="text/javascript">
   //----------- STarts : SELECT  ==============
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
});
   //----------- Ends : SELECT  ================
   //----------- Starts : PF/ESI  ==============

   //----------- Ends : PF/ESI  ==============
  

</script> 


 
<?php 
   //----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
}  ///----------- Main Closing of chklgn
?>
 