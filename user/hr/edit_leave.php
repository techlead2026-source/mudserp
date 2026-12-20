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
                <li><a href="leave_status.php">Leave Status</a></li>
                <li class="active">View Leave</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>View Leave</h1>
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
                                            <div class="col-md-5">
                                                <label class="control-label">Status</label>
                                            </div>
                                            <div class="col-md-7">
                                                <select class="form-control">
                                                    <option>
                                                        Option one
                                                    </option>
                                                    <option>
                                                        Option two
                                                    </option>
                                                    <option>
                                                        Option three
                                                    </option>
                                                </select>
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
                    <div class="col-md-12 col-sm-12">
                        <button type="submit" data-loading-text="Submitting..." class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i>  Apply </button>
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
     <script>
    $("#pf").click(function () {
       if (this.checked){
        $("#show-pf").show();
    }
        else{
            $("#show-pf").hide();
        }
   });
    $("#esi").click(function () {
       if (this.checked){
        $("#show-esi").show();
    }
        else{
            $("#show-esi").hide();
        }
   });
    </script>