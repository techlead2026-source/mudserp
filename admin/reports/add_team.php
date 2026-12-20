<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
 
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
	
	
	
	if(isset($_POST['submit'])){
		$user_no = $_POST['user_no'];
		$qry_userid = "select userid from user where sno ='$user_no'";
		$rs_userid = mysqli_query($conn,$qry_userid);
		$row_userid = mysqli_fetch_assoc($rs_userid);
		$userid = $row_userid['userid'];
		
		$manager_level = $_POST['manager_level'];
		$user_level = $manager_level - 1;
		
		
		   if($manager_level == '7')
    {
        $check_qry = "
        SELECT id
        FROM team_management
        WHERE reporting_level='7'
        AND month='".$_POST['month']."'
        AND year='".$_POST['year']."'
        AND company_id='".$_SESSION['company_id']."'
        LIMIT 1
        ";

        $check_rs = mysqli_query($conn,$check_qry);

        if(mysqli_num_rows($check_rs) > 0)
        {
            echo "<script>
            alert('An admin reporting hierarchy already exists for the selected month and year. Please edit the existing record instead of creating a duplicate.');
           window.location.href='add_team.php?p=1';
            </script>";
            exit;
        }
    }
	
	
	 $check_qry_user = "
        SELECT id
        FROM team_management
        WHERE user_sno='$user_no'
        AND month='".$_POST['month']."'
        AND year='".$_POST['year']."'
        AND company_id='".$_SESSION['company_id']."'
        LIMIT 1
        ";
        $check_rs_user = mysqli_query($conn,$check_qry_user);
		if(mysqli_num_rows($check_rs_user) > 0)
        {
            echo "<script>
            alert('this employee already exists for selected month and year.pls select another User/Employee Name');
           window.location.href='add_team.php?p=1';
            </script>";
            exit;
        }
	
		
		$qry_insert = "insert into team_management set user_sno = '$user_no',
		userid = '$userid',reporting_level = '".$_POST['manager_level']."',month = '".$_POST['month']."',year = '".$_POST['year']."',reporting_manager = '".$_POST['manager']."',
		company_id = '".$_SESSION['company_id']."',user_level = '$user_level'
		";
		mysqli_query($conn,$qry_insert);
		echo "<script>alert('Added Successfuly');window.location.href='user_list.php?p=1';</script>"; 
		
	}
	
	?>
	
	<div style="min-height: 903px;" class="content-wrapper">
	 <section class="user-info">
        <div class="container-fluid">
            <div class="row">
	<div class="col-md-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-user"></i> Add New Team
                                    </div>
                                </div>
                                <div class="portlet-body form">
	 <form class="horizontal-form" action="add_team.php?p=1" id="" method="post">
                                     <div class="form-body">
                                      <div class="row">
									  
									  
									   <div class="col-md-6">
                                       <div class="form-group">
                                     <label class="control-label">Select Month</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
									    <select class="form-control select2" name="month"
                                       id="month" required="">
                                                                
																
                                         <option value="">Select Month</option>
											<option value="1">January</option>
											<option value="2">February</option>
											<option value="3">March</option>
											<option value="4">April</option>
											<option value="5">May</option>
											<option value="6">June</option>
											<option value="7">July</option>
											<option value="8">August</option>
											<option value="9">September</option>
											<option value="10">October</option>
											<option value="11">November</option>
											<option value="12">December</option>
															 
                                                            </select>
                                     
                                                        </div>
                                                    </div>
                                                </div>
												
												
												  <div class="col-md-6">
                                       <div class="form-group">
                                     <label class="control-label">Select Year</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
									    <select class="form-control select2" name="year" id="year" required="">
   <option value="">Select Year</option>

<?php
$startYear = 2020;
$currentYear = date("Y"); 

for($year = $currentYear; $year >= $startYear; $year--) {
    echo '<option value="'.$year.'">'.$year.'</option>';
}
?>
</select>
                                     
                                                        </div>
                                                    </div>
                                                </div>
												
									  
                                      <div class="col-md-6">
                                       <div class="form-group">
                                     <label class="control-label">User/Employee Name</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                      <select class="form-control select2" name="user_no"
                                       id="user_no" required="">
                                                                
																
                                         <option value="">Select User</option>
																
                                              <?php 
											$qry_user = "SELECT sno, display_username,userid 
												 FROM user 
												 WHERE company_id = '".$_SESSION['company_id']."' 
												 AND LOWER(user_status) = 'active'";
											$rs_user = mysqli_query($conn,$qry_user);
											while($row_user = mysqli_fetch_assoc($rs_user)){
												?>
												<option value = "<?php echo $row_user['sno']?>"><?php echo $row_user['display_username']?>(<?php echo $row_user['userid']?>)</option>
												
												<?php
											
											}			   
											?>
															 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                             
                                       
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Level</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="manager_level"
                                                                id="manager_level" required=""
                                                                onchange="selectManager(this.value);">
                                                                <option value="">Select Reporting level</option>
                                                                <option value="7">Admin</option>
                                                                <option value="6">L6</option>
                                                                <option value="5">L5</option>
                                                                <option value="4">L4</option>
                                                                <option value="3">L3</option>
                                                                <option value="2">L2</option>
                                                               
                                                               
                                                              
                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6" id="manager_div">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Manager Name</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="manager" id="manager">
                                                                <option value="">Select Reporting Manager</option>

                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                        
                                            </div>
                                        </div>
                                        <div class="form-actions" style="text-align:right;">
                                            <input type="submit" name="submit" value="Submit" class="btn blue">
                                           
                                            <button class="btn default" type="button">Reset</button>
                                        </div>
                                    </form>
									
									   </div>
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
	
	
	
   
   <script type="text/javascript">
function selectManager(level){
	
	if(level == '7'){
        $('#manager_div').hide();
        $('#manager').val('');
        return false;
    }else{
        $('#manager_div').show();
    }

    var month = $('#month').val();
    var year  = $('#year').val();

    if(month == '' || year == ''){
        alert('Please select Month and Year first');
        $('#manager_level').val('');
        return false;
    }

    $.ajax({
        url:'ajax_get_manager.php',
        type:'GET',
        data:{
            q:level,
            month:month,
            year:year
        },
        success:function(response){
            $('#manager').html(response);
        }
    });

}
</script>

<?php include_once("footer.php");?>


	<?php
	
}
   ?>