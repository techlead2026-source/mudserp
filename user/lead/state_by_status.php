<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
// BEGIN select list code of reports
  $qry_report="select report_name,page_name from report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
   $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Stats by Sales Person Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  // BEGIN select list code of reports
    $qry_report="select report_name,page_name from report_select";
      $rs_report = mysql_query($qry_report) or die (mysql_error($db));
      $select_report='<option value="">Select Report Type</option>';
     while($row_report = mysql_fetch_assoc($rs_report))
       {
       $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
     }
     $select_report.='<option value="state_by_status.php">Stats by Status</option>';
  // END select list code of reports

 if(isset($_POST['submit'])) {
        $s_date = date('Y-m-d',strtotime($_POST['s_date']));
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
        $aaa = "date between '".$s_date."' and '".$e_date."'";
        $bbb = "converted_date between '".$s_date."' and '".$e_date."'";
     } else {
        $aaa = "date like '%%'";
        $bbb = "converted_date like '%%'";
     }

  //. ==== Find User Ids======
     $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
    $userid = "'" . $rsuser['name'] . "'";
    $qryuser = "select name from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $i = 1;
        $userid .= ',' . "'" . $rowuser['name'] . "'";
        if ($i = 1) {
            $manager2 = "'" . $rowuser['name'] . "'";
        } else {
            $manager2 .= ',' . "'" . $rowuser['name'] . "'";
        }
        $i++;

        // One Level Manaager's User Found
        if(!empty($rowuser['name'])){
            $qryuserL1 = "select name from user where manager='" . $rowuser['name'] . "' and company='" . $_SESSION['company'] . "'";
            $rsuserL1 = mysql_query($qryuserL1) or die(mysql_error($db));
            while ($rowuserL1 = mysql_fetch_array($rsuserL1)) {
                $userid .= ',' . "'" . $rowuserL1['name'] . "'";
            }
        }

        // One Level Manager User's Found #END
    }
    $rowuser_no = mysql_num_rows($rsuser);

    if (isset($manager2)) {
        $qryuser1 = "select name from user where manager IN (" . $manager2 . ") and company='" . $_SESSION['company'] . "'";
        //echo $qryuser1;
        $rsuser1 = mysql_query($qryuser1) or die(mysql_error($db));
        while ($rowuser1 = mysql_fetch_array($rsuser1)) {
            $userid .= ',' . "'" . $rowuser1['name'] . "'";
        }
    }

  // == Find User Ids #END =======

    
   
  
    
    //** query for New Lead Reported and conversion rate by Product/Service starts here
  $rpt_pro = '[["Product","lead_number"]';
  $cnvt_pro = '[["Product","lead_number"]';
   $qry_rpt_pro = "select distinct status from lead_info where $aaa and company='".$_SESSION['company']."' ";
  $rs_rpt_pro = mysql_query($qry_rpt_pro, $db) or die (mysql_error($db));
  
  while ($row_rpt_pro = mysql_fetch_array($rs_rpt_pro))
  {
    $qryrptp="select * from lead_info where $aaa and status='".$row_rpt_pro['status']."' and company='".$_SESSION['company']."' and assign_to in (".$userid.")";
      $rstrptp = mysql_query($qryrptp, $db) or die (mysql_error($db));
      $rowrptp = mysql_num_rows($rstrptp);
    $rpt_pro .= ',["'.$row_rpt_pro['status'].'",'.$rowrptp.']';
    
    
    $qrycnvtp="select * from lead_info where $bbb and status='".$row_rpt_pro['status']."' and status='Converted' and company='".$_SESSION['company']."'";
      $rstcnvtp = mysql_query($qrycnvtp, $db) or die (mysql_error($db));
      $rowcnvtp = mysql_num_rows($rstcnvtp);
    
    if($rowrptp != 0)
    {
    $rowcnvtp = round($rowcnvtp*100/$rowrptp,2);
    }
    else
    {
    $rowcnvtp = 0;  
    }
    
    $cnvt_pro .= ',["'.$row_rpt_pro['product'].'",'.$rowcnvtp.']';
    
  }
  $rpt_pro .= ']';
  $cnvt_pro .= ']';
    
    
    //** query for New Lead Reported and conversion rate by Product/Service ends here
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->
 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>    
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <li><a href="index.php">Marketing & Sales</a></li>
                <li><a href="ana_rpts.php">Analytical Reports</a></li>
                <li class="active"><a href="state_by_status.php?p=1">Stats by Status</a></li>
            </ol>
        </section>
       
        
        <section class="content-header">
        <div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Stats by Status</h1>
     </div>
     <div class="col-md-7 col-sm-7 col-xs-7">
      <form class="mart15" method="post" action="report_select.php" style="float:right;">
          <div class="col-md-9">
            <div class="form-group">
              <select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
              <?php echo $select_report; ?>
              </select>
            </div>
          </div>
    </form>
    </div>
    </div>  
        </section>

        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="post" action="state_by_status.php?p=1">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select From Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select To Date">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                            
                        </form>
                        
                    </div>
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Stats by Status
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;">
                               
<div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="new_pro" style="height: 400px; width:178%;float:left;"></div>
  <table align="right" style="font-size:10px; text-align:center;">
  <tr><td>Ex: 15(22%) - </td><td> No. of leads reported(% share by status of leads ) </td></tr>
  </table>
</div>
  

<div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left; visibility:hidden;" >
  
  <div id="con_pro" style="height: 400px; width:98%;float:left;"></div>
  <table align="right" style="font-size:10px; text-align:center;">
  <tr><td>Ex: 50(33%) - </td><td> % Conversion(% share by Product/Service of leads) </td></tr>
  </table>

</div>

                                
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
  <!-- java script starts for New Leads Reported by Product/Service -->
  
   <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
      var data = google.visualization.arrayToDataTable(
      <?php echo $rpt_pro; ?>
          );

        var options = {
          title: 'State by Status',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_pro'));
        chart.draw(data, options);
      }
    </script>
  <!-- java script ends for New Leads Reported by Product/Service -->
  
   
    <!-- java script starts for conversion rate by Product/Service -->
  <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
    var data = google.visualization.arrayToDataTable(
    <?php echo $cnvt_pro; ?>
    );

        var options = {
          title: 'Conversion Rate by Product/Service',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('con_pro'));
        chart.draw(data, options);
      }
    </script>
  <!-- java script ends for conversion rate by Product/Service --> 
    <script type="text/javascript">
        window.onload = function ()
        {
            // The plain javascript api is very similar to the jquery version with some exceptions.
            // There is no chaining like in the jquery api. So when you create a instance it
            // will return all methods and properties.
            //
            var $scrollbar = document.getElementById("scrollbar1")
                    , scrollbar = tinyscrollbar($scrollbar)
                    ;

            // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

            // Here is a example how you can bind the move event to the scrollbar container.
            //
            $scrollbar.addEventListener("move", function ()
            {
                console.log(scrollbar.contentPosition);
            }, false);
        }
    </script>
    <?php
} //end of check login if condition
?>