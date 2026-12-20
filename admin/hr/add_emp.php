<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Add Employee Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      

		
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
            <li><a href="emp_list.php?p=1">Employee List</a></li>
            <li class="active">Add Employee</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Employee</h1>
        </section>
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Add Employee
                                </div>
                            </div>
                            <?php $page_url='permanent_emp.php';
                                                        if($_REQUEST['job_type']=='contract'){
                                                            $page_url='contract_emp.php';
                                                        }elseif($_REQUEST['job_type']=='Trainee'){
                                                            $page_url='trainee_emp.php';
                                                        }elseif($_REQUEST['job_type']=='DailyWages'){
                                                            $page_url='daily_wages_emp.php';
                                                        }else{
                                                          $page_url='permanent_emp.php';  
                                                        }
                                                            ?>
                            <div class="portlet-body form">
                                <form action="<?php echo $page_url; ?>" id="add_emp" class="horizontal-form" method="post" enctype="multipart/form-data">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <div class="form-group">
                                                    <label class="control-label">First Name</label>
                                                    <input id="emp_name" name="emp_name" class="form-control" placeholder="Enter First Name Only" type="text" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label">Date Of Birth</label>
                                                    <input id="emp_dob" name="emp_dob" class="form-control" placeholder="Date of Birth" type="text" required>
                                                </div>
												<div class="form-group">
													<label class="control-label ">Gender</label>
													<select class="form-control select2" name="emp_sex" id="gender" data-minimum-input-length="0" value="<?php echo $dprt; ?>" data-placeholder="Select gender" required>
														<option value="">Select Gender</option>
														<option value="male">Male</option>
														<option value="female">Female</option>
														<option value="other">Other</option>
													</select>
												</div>
                                                <div class="form-group">
                                                    <label class="control-label">Reporting Manager</label>
													<input id="reporting_to" name="reporting_to" class="form-control" placeholder="Reporting Manager" required type="text">
													<!--  
                                                    <select class="form-control">
                                                        <option>Select Manager</option>
                                                        <option>Vivek Singh</option>
                                                        <option>Niraj Kumar</option>
                                                        <option>Nitesh Kumar</option>
                                                        <option>Deepak Sir</option>
                                                    </select>
													-->
													<div class="calendar-demo"></div>

                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label">Job Type</label>                                                    
                                                    <div class="col-md-12 col-sm-12 no-padding">
                                                    <?php
                                                        if($_REQUEST['job_type']=='contract'){
                                                            ?>
                                                        <label class="radio-inline">
                                                            <input type="radio" checked="checked" name="inlineRadioOptions" id="inlineRadio2" value="c">Contract
                                                        </label>
                                                            <?php
                                                        }
                                                        elseif($_REQUEST['job_type']=='Trainee'){
                                                            ?>
                                                         <label class="radio-inline">
                                                          <input type="radio" name="inlineRadioOptions" checked="checked" id="inlineRadio1" value="t" required>Trainee
                                                        </label> 
                                                        <?php } elseif($_REQUEST['job_type']=='DailyWages'){
                                                            ?>
                                                         <label class="radio-inline">
                                                          <input type="radio" name="inlineRadioOptions" checked="checked" id="inlineRadio1" value="w" required>Daily Wages
                                                        </label> 
                                                        <?php } else { ?>
                                                        <label class="radio-inline">
                                                          <input type="radio" name="inlineRadioOptions" checked="checked" id="inlineRadio3" value="p">Permanent
                                                        </label>
                                                            <?php
                                                        }
                                                    ?>
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12">
                                                <div class="form-actions">
                                                    <input type="submit" name="submit2" class="btn blue no-border-radius" value="Next" />
                                                <!--<button type="submit" id="addEmp_sumbit" class="btn blue no-border-radius"> Next</button>-->
                                                  <button type="reset" class="btn default no-border-radius">Reset</button>
                                                  
                                                </div>
                                            </div>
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
 <?php include_once("footer.php"); ?>
         <script>
$(function() {
$('#emp_dob').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#emp_dob').datepick(); 
});
</script>
 <!--------------------starts : date type working at all --------------->
<!--<script src="//cdn.jsdelivr.net/webshim/1.14.5/polyfiller.js"></script>-->
 <!-------------------- ends : date type working at all --------------->
 <script type="text/javascript">
//---------- job Type status handling ----------
 var posturl = "";var formid="add_emp";
$('input[name="inlineRadioOptions"]').change(function(){ 
	var manageradiorel = $('input[name="inlineRadioOptions"]:checked').val();
	if(manageradiorel == "p"){
		 posturl = "permanent_emp.php";
	}else if(manageradiorel == "c"){
		posturl = "contract_emp.php";
	}else if(manageradiorel == "t"){
		posturl = "trainee_emp.php";
	}else if(manageradiorel == "w"){
		posturl = "daily_wages_emp.php";
	}
//        alert('KKR'+posturl);
        $('form#add_emp').attr("action",posturl);
});
//---------- form submit --------------
$('#addEmp_sumbit').click(function(e) {
    alert('KKR'+posturl);
    if(posturl != ""){
		$('form#add_emp').attr("action",posturl);
                e.preventDefault();
	}
})
//---------------- date ------------------------

//        webshims.setOptions('forms-ext', {types: 'date'});
//        webshims.polyfill('forms forms-ext');
 </script>


<?php
}

	 ?>