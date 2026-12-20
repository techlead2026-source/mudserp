<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
 
		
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
                <li class="active">Employee Profile</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Employee Profile</h1>
        </section>
        <section class="emp-profile">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-user"></i>
                                    Photo
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="control-label">Photo</label>
                                                <div class="col-md-12 col-sm-12 no-padding">
                                                    <div class="col-md-6 col-sm-12 no-padding">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                                              <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image" alt="">
                                                            </div>
                                                            <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-sm-12">
                                                    <div>
                                                        <span class="btn default btn-file">
                                                        <span class="fileinput-new">
                                                        Select image </span>
                                                        <span class="fileinput-exists">
                                                        Change </span>
                                                         <input name="profileImage" type="file">
                                                        </span>
                                                        <a href="#" class="btn red fileinput-exists mart10" data-dismiss="fileinput">
                                                        Remove </a>
                                                    </div>
                                                    <div class="clearfix mart10">
                                                        <span class="label label-danger">
                                                        NOTE! </span> <br>Image Size must be (872px by 724px)
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Personal Information
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">First Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Chee Kin" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Birth date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="12 March" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Blood Group</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="B+" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Father's Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="kumar" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Marital Status</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Single" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Marriage Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="12 march" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Spouse Name</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="kumar" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Nationality</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Indian" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Residential Status</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control">Rent</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Place Of Birth</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control">Kanpur</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Religion</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control">Hindu</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">International Employee</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-control">No</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Physically Challenged</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input class="form-control" placeholder="No" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Employee Identity
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Document Type</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control">
                                                        <option>--Select Option--</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                        <option>3</option>
                                                        <option>4</option>
                                                        <option>5</option>
                                                        <option>6</option>
                                                        <option>7</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Education
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Qualification</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control">
                                                        <option>--Select Option--</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                        <option>3</option>
                                                        <option>4</option>
                                                        <option>5</option>
                                                        <option>6</option>
                                                        <option>7</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5 text-right">
                                                    <label class="control-label ">From</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input ng-model="data.qual_year" min="0" ng-maxlength="4" name="qual_year" required="" class="form-control" placeholder="from" gt-input-msg="" gt-error-msgs="gtinputerrormsgs" type="number">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5 text-right">
                                                    <label class="control-label ">To</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input ng-model="data.qual_year" min="0" ng-maxlength="4" name="qual_year" required="" class="form-control" placeholder="from" gt-input-msg="" gt-error-msgs="gtinputerrormsgs" type="number">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5 text-right">
                                                    <label class="control-label ">Institute</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input class="form-control" placeholder="from" type="text">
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
                                        <i class="fa fa-calendar"></i>Current Position
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                    <form action="#" class="horizontal-form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Department<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Employee Name" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Designation<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Business Development Executive" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Grade <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="G5" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Location <span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Delhi" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Reporting To<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Niraj Kumar" value="" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i>Joining Details
                                    </div>
                            </div>
                            <div class="portlet-body form">
                                    <form action="#" class="horizontal-form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Joined On<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="15 Feb 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Confirmation Date<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="14 Aug 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Status<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Confirmed" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Probation Period<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Delhi" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Notice Period<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Niraj Kumar" value="" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Address
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Present<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="15 Feb 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Permanent<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="14 Aug 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Contact<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Confirmed" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Emergency<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Delhi" value="" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Background Check
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Verification Status<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="15 Feb 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Verification Completed on<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="14 Aug 2014" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Agency Name<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Confirmed" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-md-5 control-label">Remarks<span class="required">* </span></label>
                                                    <div class="col-md-7">
                                                        <input class="form-control" name="fullName" placeholder="Delhi" value="" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                        <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-calendar"></i>Remarks
                                    </div>
                                </div>
                                <div class="portlet-body form">
                                    <form action="#" class="horizontal-form">
                                        <div class="form-body">
                                            <div class="row">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                        </div>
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

<script type="text/javascript">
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
 <!-------------------- ends : SELECT --------------->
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
   
   //----------- select ==============
  


</script> 


 
<?php 
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
}  ///----------- Main Closing of chklgn
?>
 