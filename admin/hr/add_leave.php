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
                <li><a href="leave_status.php">Leave Status</a></li>
                <li class="active">Apply Leave</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Apply Leave</h1>
        </section>
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Apply Leave
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">ID</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input class="form-control no-border" placeholder="C02" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Chee Kin" type="text">
                                                </div>
                                            </div><div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Leave Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Nature of Work" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Date</label>
                                                </div>
                                                <div class="col-md-3 text-right">
                                                    <label class="control-label ">From</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input ng-model="data.qual_year" min="0" ng-maxlength="4" name="qual_year" required="" class="form-control" placeholder="from" gt-input-msg="" gt-error-msgs="gtinputerrormsgs" type="number">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-8 text-right">
                                                    <label class="control-label ">To</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input ng-model="data.qual_year" min="0" ng-maxlength="4" name="qual_year" required="" class="form-control" placeholder="To" gt-input-msg="" gt-error-msgs="gtinputerrormsgs" type="number">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Reason</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <textarea name="" id="" cols="30" rows="4" class="form-control"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Leave Detail
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="box-body">
                                              <dl class="dl-horizontal">
                                                <dt>Compoff</dt>
                                                <dd>013</dd>
                                                <dt>PL</dt>
                                                <dd>015</dd>
                                                <dt>CL</dt>
                                                <dd>015</dd>
                                                <dt>SL</dt>
                                                <dd>015</dd>
                                                <dt>LWP</dt>
                                                <dd>015</dd>
                                                <dt>PAL</dt>
                                                <dd>015</dd>
                                                <dt>MAL</dt>
                                                <dd>000</dd>
                                                <dt>Other</dt>
                                                <dd>000</dd>
                                            </dl>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
					<div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Event Calender
                                </div>
                            </div>
                            <div class="portlet-body form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="box-body">
                                              <dl class="dl-horizontal " id="calendar">
                                                <div class="row">
													<div class="col-xs-12">

														<div id="date-popover" class="popover top"
															 style="cursor: pointer; display: block; margin-left: 33%; margin-top: -50px; width: 175px;">
															<div class="arrow"></div>
															<h3 class="popover-title" style="display: none;"></h3>

															<div id="date-popover-content" class="popover-content"></div>
														</div>

														<div id="my-calendar"></div>

													</div>
												   
												</div>
                                            </dl>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <button type="submit" data-loading-text="Submitting..." class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i>  Apply </button>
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
  
</script> 
<!-- Zabuto Calendar -->
<script src="demo/zabuto_calendar.min.js"></script>
<script type="application/javascript">
                $(document).ready(function () {
                    $("#date-popover").popover({html: true, trigger: "manual"});
                    $("#date-popover").hide();
                    $("#date-popover").click(function (e) {
                        $(this).hide();
                    });

                    $("#my-calendar").zabuto_calendar({
                        action: function () {
                            return myDateFunction(this.id, false);
                        },
                        action_nav: function () {
                            return myNavFunction(this.id);
                        },
                        ajax: {
                            url: "demo/show_data.php?action=1",
                            modal: true
                        },
                        legend: [
                            {type: "text", label: "Special event", badge: "00"},
                            {type: "block", label: "Regular event"}
                        ]
                    });
                });

                function myDateFunction(id, fromModal) {
                    $("#date-popover").hide();
                    if (fromModal) {
                        $("#" + id + "_modal").modal("hide");
                    }
                    var date = $("#" + id).data("date");
                    var hasEvent = $("#" + id).data("hasEvent");
                    if (hasEvent && !fromModal) {
                        return false;
                    }
                    $("#date-popover-content").html('You clicked on date ' + date);
                    $("#date-popover").show();
                    return true;
                }

                function myNavFunction(id) {
                    $("#date-popover").hide();
                    var nav = $("#" + id).data("navigation");
                    var to = $("#" + id).data("to");
                    console.log('nav ' + nav + ' to: ' + to.month + '/' + to.year);
                }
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
 