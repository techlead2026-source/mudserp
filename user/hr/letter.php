<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         $qry_total="select * from lead_info where company='".$_SESSION['company']."'";
         $rs_total=mysql_query($qry_total);
         $total=mysql_num_rows($rs_total);
         
         $qry_new="select * from lead_info where status='New Lead' and company='".$_SESSION['company']."'";
         $rs_new=mysql_query($qry_new);
         $new=mysql_num_rows($rs_new);
         
         $qry_converted="select * from lead_info where status='Converted' and company='".$_SESSION['company']."'";
         $rs_converted=mysql_query($qry_converted);
         $converted=mysql_num_rows($rs_converted);
         
         $qry_not_int="select * from lead_info where status='Not interested' and company='".$_SESSION['company']."'";
         $rs_not_int=mysql_query($qry_not_int);
         $not_int=mysql_num_rows($rs_not_int);
         
         $qry_quo_snt="select * from lead_info where status='Quotation Sent' and company='".$_SESSION['company']."'";
         $rs_quo_snt=mysql_query($qry_quo_snt);
         $quo_snt=mysql_num_rows($rs_quo_snt);
         
         $today=date('Y-m-d');
         $qry_followup="select * from lead_info where next_call='".$today."' and company='".$_SESSION['company']."'";
         $rs_followup=mysql_query($qry_followup);
         $followup=mysql_num_rows($rs_followup);
         
         //lead by source
         $qry_web="select * from lead_info where source='Web Search' and company='".$_SESSION['company']."'";
         $rs_web=mysql_query($qry_web);
         $web=mysql_num_rows($rs_web);
         
         $qry_tv="select * from lead_info where source='TV Media' and company='".$_SESSION['company']."'";
         $rs_tv=mysql_query($qry_tv);
         $tv=mysql_num_rows($rs_tv);
         
         $qry_ref="select * from lead_info where source='Referral' and company='".$_SESSION['company']."'";
         $rs_ref=mysql_query($qry_ref);
         $ref=mysql_num_rows($rs_ref);
         
         $qry_call="select * from lead_info where source='Cold Calling' and company='".$_SESSION['company']."'";
         $rs_call=mysql_query($qry_call);
         $call=mysql_num_rows($rs_call);
         
         $qry_chat="select * from lead_info where source='Chat' and company='".$_SESSION['company']."'";
         $rs_chat=mysql_query($qry_chat);
         $chat=mysql_num_rows($rs_chat);
         
         $qry_print="select * from lead_info where source='Print Media' and company='".$_SESSION['company']."'";
         $rs_print=mysql_query($qry_print);
         $print=mysql_num_rows($rs_print);
         
         $qry_mobile="select * from lead_info where source='Mobile Messaging' and company='".$_SESSION['company']."'";
         $rs_mobile=mysql_query($qry_mobile);
         $mobile=mysql_num_rows($rs_mobile);
         
         $qry_mail="select * from lead_info where source='Mass Mailing' and company='".$_SESSION['company']."'";
         $rs_mail=mysql_query($qry_mail);
         $mail=mysql_num_rows($rs_mail);
         
         $qry_other="select * from lead_info where source='Other Source' and company='".$_SESSION['company']."'";
         $rs_other=mysql_query($qry_other);
         $other=mysql_num_rows($rs_other);

		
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
            <li class="active">Letters List</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Letters List</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a href="add_letter.php"><i class="fa fa-plus"></i></a><li>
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
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Letters List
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
                            <th>S.No</th>
                            <th>Letters Template</th>
                            <th>Serial no</th>
                            <th>Employee</th>
                            <th>Prepared On</th>
                            <th>Prepared By</th>
                            <th>Remarks</th>
                            <th>Action</th>
                          </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>1</td>
                                <td>Address Proof Letter</td>
                                <td>LETTER001</td>
                                <td>Niraj</td>
                                <td>29/7/2015</td>
                                <td>Vivek</td>
                                <td>Remarks</td>
                                <td><p><a href="add_letter.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Address Proof Letter</td>
                                <td>LETTER002</td>
                                <td>Niraj</td>
                                <td>29/7/2015</td>
                                <td>Vivek</td>
                                <td>Remarks</td>
                                <td><p><a href="add_letter.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Address Proof Letter</td>
                                <td>LETTER003</td>
                                <td>Niraj</td>
                                <td>29/7/2015</td>
                                <td>Vivek</td>
                                <td>Remarks</td>
                                <td><p><a href="add_letter.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Address Proof Letter</td>
                                <td>LETTER004</td>
                                <td>Niraj</td>
                                <td>29/7/2015</td>
                                <td>Vivek</td>
                                <td>Remarks</td>
                                <td><p><a href="add_letter.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Address Proof Letter</td>
                                <td>LETTER005</td>
                                <td>Niraj</td>
                                <td>29/7/2015</td>
                                <td>Vivek</td>
                                <td>Remarks</td>
                                <td><p><a href="add_letter.php" class="btn purple"><i class="fa fa-edit"></i>View/Edit</a></p>
                                    <p><a href="" class="btn red"><i class="fa fa-close"></i>Delete</a><p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                          Showing 1 to 9 of 9 entries                        </div>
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
 <?php include_once("footer.php"); ?>
 <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script type="text/javascript" src="libs/jquery.slimscroll.min.js"></script>
<script type="text/javascript">

		  var rpt_web=<?php echo $web ?>+0;
		  var rpt_tv=<?php echo $tv ?>+0;
		  var rpt_ref=<?php echo $ref ?>+0;
		  var rpt_cold=<?php echo $call ?>+0;
		  var rpt_chat=<?php echo $chat ?>+0;
		  var rpt_print=<?php echo $print ?>+0;
		  var rpt_mob=<?php echo $mobile ?>+0;
		  var rpt_mass=<?php echo $mail ?>+0;
		  var rpt_oth=<?php echo $other ?>+0;
		  
var chart = AmCharts.makeChart("chartdiv", {
    "type": "pie",
    "theme": "light",
    "innerRadius": "40%",
    "gradientRatio": [-0.4, -0.4, -0.4, -0.4, -0.4, -0.4, 0, 0.1, 0.2, 0.1, 0, -0.2, -0.5],
    "dataProvider": [ {
    "country": "Web Search",
    "litres": rpt_web
  }, {
    "country": "Other Source",
    "litres": rpt_oth
  }, {
    "country": "Referal",
    "litres": rpt_ref
  }, {
    "country": "Print Media",
    "litres": rpt_print
  }, {
    "country": "Mass Calling",
    "litres": rpt_mass
  }, {
    "country": "Mobile Messaging",
    "litres": rpt_mob
  }, {
    "country": "Cold Calling",
    "litres": rpt_cold
  }, {
    "country": "TV Media",
    "litres": rpt_tv
  }, {
    "country": "Chat",
    "litres": rpt_chat
  } ],
  "balloonText": "[[value]]",
    "valueField": "litres",
    "titleField": "country",
    "balloon": {
        "drop": true,
        "adjustBorderColor": false,
        "color": "#FFFFFF",
        "fontSize": 16
    },
    "export": {
        "enabled": true
    }
});
</script>
<?php
}

	 ?>