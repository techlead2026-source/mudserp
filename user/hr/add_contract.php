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
                <li><a href="emp_list.php">Contract Detail</a></li>
                <li class="active">Add Contract</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Add Contract</h1>
        </section>
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Add Contract
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form action="#" class="horizontal-form">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Contact Code</label>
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
                                                    <label class="control-label">Nature of Work</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="Nature of Work" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">No of Employees Required</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="xxx" type="text">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Start Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="12/13/2016" type="date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">End Date</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <input id="firstName" class="form-control" placeholder="12/13/2016" type="date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">Status</label>
                                                </div>
                                                <div class="col-md-7">
                                                    <select class="form-control">
                                                      <option>1</option>
                                                      <option>2</option>
                                                      <option>3</option>
                                                      <option>4</option>
                                                      <option>5</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <button type="submit" data-loading-text="Submitting..." class="no-border-radius demo-loading-btn btn green">
                        <i class="fa fa-plus"></i>  Submit </button>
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
 