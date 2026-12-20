<!DOCTYPE html>



<?php
include_once('chklogin.php');
     if ($val==1){
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<div style="min-height: 771px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Marketing &amp; Sales</a></li>
		  </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
        </section>
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-cube"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <div class="loader" id="total_lead"></div> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Total Leads
                  </div>
                </div>
                <a class="more" href="lead.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                  <div class="loader" id="followup_lead"></div> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     Total Follow Up Lead
                  </div>
                </div>
                <!--<a class="more" href="report_followup.php?p=1">-->
                <a class="more" href="track_followup.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
                  <div class="loader" id="new_lead"></div> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     New Lead
                  </div>
                </div>
                <a class="more" href="report_follow.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                  <div class="loader" id="conv_lead"></div> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     Converted Leads
                  </div>
                </div>
                <a class="more" href="report_converted.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recently Added Leads</h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="overflow: hidden">
                  <div class="loader1" id="recent_added_list"></div>
                  
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="lead.php" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New Lead</a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box box-success no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent Quotation</h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="overflow: hidden" >
                <div class="loader1" id="recent_quote_list"></div>
                  
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="lead.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Create New Quotation</a>
                </div>
              </div>
            </div>
          </div>
		  
		   <!-- column chart -->
       <!--- Comment For Now , Will Activate Later ----
		<div class="row"> 
      <div class="col-md-6">
      <div class="box box-warning no-border-radius">
      <div id="chart_column" style="width: 100%; height: 400px;"><div id="google-visualization-errors-all-1" style="display: block; padding-top: 2px;"><div id="google-visualization-errors-0" style="font: 0.8em arial, sans-serif; margin-bottom: 5px;"><span style="background-color: rgb(192, 0, 0); color: white; padding: 2px;">Data column(s) for axis #0 cannot be of type string<span style="font-size: 1.1em; font-weight: bold; cursor: pointer; padding-left: 10px; color: black; text-align: right; vertical-align: top;">×</span></span></div></div><div style="position: relative;"><div dir="ltr" style="position: relative; width: 691px; height: 400px;"><div style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;"></div></div><div aria-hidden="true" style="display: none; position: absolute; top: 410px; left: 701px; white-space: nowrap; font-family: Arial; font-size: 8px;">-._.-*^*-._.-*^*-._.-</div><div></div></div></div>
        </div>
      </div>
		
		  
		  
      <div class="col-md-6">
      <div class="box box-warning no-border-radius">
      <div id="donutchart" style="width: 100%; height: 400px;"><div style="position: relative;"><div dir="ltr" style="position: relative; width: 691px; height: 400px;"><div aria-label="A chart." style="position: absolute; left: 0px; top: 0px; width: 100%; height: 100%;"><svg width="691" height="400" aria-label="A chart." style="overflow: hidden;"><defs id="_ABSTRACT_RENDERER_ID_0"></defs><rect x="0" y="0" width="691" height="400" stroke="none" stroke-width="0" fill="#ffffff"></rect><g><text text-anchor="start" x="127" y="54.05" font-family="Arial" font-size="13" font-weight="bold" stroke="none" stroke-width="0" fill="#000000">Status wise lead ratio</text><rect x="127" y="43" width="438" height="13" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect></g><g><rect x="419" y="77" width="146" height="76" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect><g column-id="New Lead"><rect x="419" y="77" width="146" height="13" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect><g><text text-anchor="start" x="437" y="88.05" font-family="Arial" font-size="13" stroke="none" stroke-width="0" fill="#222222">New Lead</text></g><circle cx="425.5" cy="83.5" r="6.5" stroke="none" stroke-width="0" fill="#3366cc"></circle></g><g column-id="Quotation Sent"><rect x="419" y="98" width="146" height="13" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect><g><text text-anchor="start" x="437" y="109.05" font-family="Arial" font-size="13" stroke="none" stroke-width="0" fill="#222222">Quotation Sent</text></g><circle cx="425.5" cy="104.5" r="6.5" stroke="none" stroke-width="0" fill="#dc3912"></circle></g><g column-id="Attempted to contact"><rect x="419" y="119" width="146" height="13" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect><g><text text-anchor="start" x="437" y="130.05" font-family="Arial" font-size="13" stroke="none" stroke-width="0" fill="#222222">Attempted to contact</text></g><circle cx="425.5" cy="125.5" r="6.5" stroke="none" stroke-width="0" fill="#ff9900"></circle></g><g column-id="Contacted"><rect x="419" y="140" width="146" height="13" stroke="none" stroke-width="0" fill-opacity="0" fill="#ffffff"></rect><g><text text-anchor="start" x="437" y="151.05" font-family="Arial" font-size="13" stroke="none" stroke-width="0" fill="#222222">Contacted</text></g><circle cx="425.5" cy="146.5" r="6.5" stroke="none" stroke-width="0" fill="#109618"></circle></g></g><g><path d="M257.01230316097025,152.16571402627173L248.03075790242562,78.91428506567934A123,123,0,0,1,263,78L263,151.8A49.2,49.2,0,0,0,257.01230316097025,152.16571402627173" stroke="#ffffff" stroke-width="1" fill="#109618"></path></g><g><path d="M254.04630840053403,152.62158118807878L240.61577100133508,80.05395297019696A123,123,0,0,1,248.03075790242562,78.91428506567934L257.01230316097025,152.16571402627173A49.2,49.2,0,0,0,254.04630840053403,152.62158118807878" stroke="#ffffff" stroke-width="1" fill="#ff9900"></path></g><g><path d="M251.11362196092824,153.25741924537098L233.28405490232058,81.64354811342747A123,123,0,0,1,240.61577100133508,80.05395297019696L254.04630840053403,152.62158118807878A49.2,49.2,0,0,0,251.11362196092824,153.25741924537098" stroke="#ffffff" stroke-width="1" fill="#dc3912"></path></g><g><path d="M263,151.8L263,78A123,123,0,1,1,233.28405490232058,81.64354811342747L251.11362196092824,153.25741924537098A49.2,49.2,0,1,0,263,151.8" stroke="#ffffff" stroke-width="1" fill="#3366cc"></path><text text-anchor="start" x="256.65603998426224" y="304.6918819052525" font-family="Arial" font-size="13" stroke="none" stroke-width="0" fill="#ffffff">96.1%</text></g><g></g></svg><div aria-label="A tabular representation of the data in the chart." style="position: absolute; left: -10000px; top: auto; width: 1px; height: 1px; overflow: hidden;"><table><thead><tr><th>Status</th><th>No. of leads</th></tr></thead><tbody><tr><td>New Lead</td><td>99</td></tr><tr><td>Quotation Sent</td><td>1</td></tr><tr><td>Attempted to contact</td><td>1</td></tr><tr><td>Contacted</td><td>2</td></tr></tbody></table></div></div></div><div aria-hidden="true" style="display: none; position: absolute; top: 410px; left: 701px; white-space: nowrap; font-family: Arial; font-size: 13px;">Contacted</div><div></div></div></div>
        </div>
      </div>
		</div>
     -->
		  
 	 
		</div>
      </div>


      
<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<script type="text/javascript" src="ajax/custom.js"></script>

<?php
}
?>