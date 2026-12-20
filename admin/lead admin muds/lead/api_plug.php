<!DOCTYPE html>
<?php 
  include_once('chklogin.php');
  if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:API Plugins Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 


    ?>
	<div style="min-height: 903px;" class="content-wrapper">
	<section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                <li class="active">API Plugins</li>
                <!--<li class="active">Stats by Sales Person</li>-->
            </ol>
        </section>
		<section class="content-header">
          <h1>About API Plugins</h1>
        </section>
		<section class="pro-list">
                    <div class="container-fluid">
                      <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                           <!--BEGIN SAMPLE TABLE PORTLET-->
                          <div class="portlet box yellow">
                            <div class="portlet-title">
                              <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>API Plugins
                              </div>
                              <div class="tools pull-right">
                                <a title="" data-original-title="" href="javascript:;" class="reload">
                                 <!-- <i class="fa fa-refresh"></i>-->
                                </a>
                              </div>
                            </div>
                            <div class="portlet-body" style="display: block;">
                              <div class="table-scrollable">
	<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title" > Online Enquiry Form API</h3>
		</div>
	<div class="box-body">
		https://app.goodpickborg.com/api/leadAdd.php?<u>userid=$userid&apikey=$apikey</u>&company_name=$company_name&mobile=$mobile</br>&person_name=$person_name&email=$email&lead_source=&lead_source&address=$address&remark=$remark&auto_assign_distributor=false&succ_url=$succ_url
		
                <br><br><center><b>API Fields and Variable Details</b></center>
                
		<br>1.	Userid and Apikey fields are mandatory, rest are optional.
		<br>   $userid = login id of Goodpickborg and <br>$apikey = unique key provided by Goodpickborg 
		<br>2.	$ompany_name = Name of Lead's Company
		<br>3.  $mobile = Lead's mobile No
		<br>4.  $person_name = Lead's Contact Person
		<br>5.  $email = Lead's email ID
    <br>6.  $lead_source= Source of Lead / Marketing Channel </br>( Exactly what has been defined as source in Custom Configuration)
		<!---<br>6.  $state, $city, $address = These are address of coustomer.--->
    <br>7.  $address = Address of Lead
		<br>8.	$remark = Lead's remark 
    <br>9.  $auto_assign_distributor=false / true  ('true'If Auto Distribution is enabled)<br>
    10.  $succ_url=After save to redirect your own application       
		</div>
		</div>
		<div class="table-scrollable">
	<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title" > Missed Call API</h3>
		</div>
	     <div class="box-body" >
	    http://app.goodpickborg.com/api/missedcall.php?campid=$campid&mobile=$mobile&missed_call_number=$Missed_call_number
            <b><br><br><center>API Fields and Variable Details </b></center>
		<br>1.	$campid = key provided by your missesd call service provider
		<br>2.	$mobile = Caller mobile No.
        <br>3.  $Missed_call_number = Called Mobile No ( Missed call Number)
		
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
    <?php include_once("footer.php"); ?>
   <?php
  }
   ?>