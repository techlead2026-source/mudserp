<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
 
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
	
	
	
	if(isset($_POST['update'])){
		
		// $manager_level = $_POST['manager_level'];
		// $user_level = $manager_level - 1;
	
		
		 $qry_insert = "update team_management set reporting_manager = '".$_POST['manager']."' where id='".$_POST['id']."'";
		mysqli_query($conn,$qry_insert);
		echo "<script>alert('updated Successfuly');window.location.href='user_list.php?p=1';</script>"; 
		
		
		
	}
	
	$id = $_GET['id'];
	$qry_sel = "select * from team_management where id ='$id'";
	$rs_sel = mysqli_query($conn,$qry_sel);
	$row_sel = mysqli_fetch_assoc($rs_sel);
	
	?>
	
	<div style="min-height: 903px;" class="content-wrapper">
	 <section class="user-info">
        <div class="container-fluid">
            <div class="row">
	<div class="col-md-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-user"></i> Edit Reporting Manager
                                    </div>
                                </div>
                                <div class="portlet-body form">
	 <form class="horizontal-form" action="edit_team.php?p=1" id="" method="post">
	 <input type ="hidden" name ="id" value ="<?php echo $row_sel['id']?>">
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
                                       id="month" required="" disabled>
                                                                
																
                                         <option value="">Select Month</option>

<option value="1"  <?php if($row_sel['month'] =='1'){echo 'selected';} ?>>January</option>

<option value="2"  <?php if($row_sel['month'] =='2'){echo 'selected';} ?>>February</option>

<option value="3"  <?php if($row_sel['month'] =='3'){echo 'selected';} ?>>March</option>

<option value="4"  <?php if($row_sel['month'] =='4'){echo 'selected';} ?>>April</option>

<option value="5"  <?php if($row_sel['month'] =='5'){echo 'selected';} ?>>May</option>

<option value="6"  <?php if($row_sel['month'] =='6'){echo 'selected';} ?>>June</option>

<option value="7"  <?php if($row_sel['month'] =='7'){echo 'selected';} ?>>July</option>

<option value="8"  <?php if($row_sel['month'] =='8'){echo 'selected';} ?>>August</option>

<option value="9"  <?php if($row_sel['month'] =='9'){echo 'selected';} ?>>September</option>

<option value="10" <?php if($row_sel['month'] =='10'){echo 'selected';} ?>>October</option>

<option value="11" <?php if($row_sel['month'] =='11'){echo 'selected';} ?>>November</option>

<option value="12" <?php if($row_sel['month'] =='12'){echo 'selected';} ?>>December</option>
															 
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
									    <select class="form-control select2" name="year" id="year" required="" disabled>
    <option value="">Select Year</option>

    <?php
    $startYear = 2020;
    $currentYear = date("Y");

    for($year = $currentYear; $year >= $startYear; $year--) {
    ?>
    
    <option value="<?php echo $year; ?>" 
        <?php if($row_sel['year'] == $year){ echo 'selected'; } ?>>
        
        <?php echo $year; ?>
        
    </option>

    <?php } ?>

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
                                      <select class="form-control" name="user_no"
                                       id="user_no" required="" disabled>
                                                                
																
                                         <option value="">Select User</option>
																
                                              <?php 
											$qry_user = "SELECT sno, display_username,userid 
             FROM user 
             WHERE company_id = '".$_SESSION['company_id']."' 
             AND LOWER(user_status) = 'active'";
											$rs_user = mysqli_query($conn,$qry_user);
											while($row_user = mysqli_fetch_assoc($rs_user)){
												
												?>
												<option value = "<?php echo $row_user['sno']?>" <?php if($row_sel['user_sno'] == $row_user['sno']){echo 'selected';}?>><?php echo $row_user['display_username']?>(<?php echo $row_user['userid']?>)</option>
												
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
                                                            <select class="form-control" name="manager_level"
                                                                id="manager_level" required=""
                                                                onchange="selectManager(this.value);" disabled>
                                                               
																  <option value="" <?php if($row_sel['reporting_level'] ==''){echo 'selected';}?>>Select Reporting level</option>
                                                                <option value="7" <?php if($row_sel['reporting_level'] =='7'){echo 'selected';}?>>Admin</option>
                                                                <option value="6" <?php if($row_sel['reporting_level'] =='6'){echo 'selected';}?>>L6</option>
                                                                <option value="5" <?php if($row_sel['reporting_level'] =='5'){echo 'selected';}?>>L5</option>
                                                                <option value="4" <?php if($row_sel['reporting_level'] =='4'){echo 'selected';}?>>L4</option>
                                                                <option value="3" <?php if($row_sel['reporting_level'] =='3'){echo 'selected';}?>>L3</option>
                                                                <option value="2" <?php if($row_sel['reporting_level'] =='2'){echo 'selected';}?>>L2</option>
                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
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
                                            <input type="submit" name="update" value="Update" class="btn blue">
                                           
                                            <button class="btn default" type="button">Reset</button>
                                        </div>
                                    </form>
									
									   </div>
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
	
	
	
   <script>
$(document).ready(function(){
    selectManager($('#manager_level').val());
});
</script>
 <script type="text/javascript">
 
 
function selectManager(level){

    var month = $('#month').val();
    var year  = $('#year').val();
    var selected_manager = '<?php echo $row_sel["reporting_manager"]; ?>';

    $.ajax({
        url:'ajax_get_manager.php',
        type:'GET',
        data:{
            q:level,
            month:month,
            year:year,
            selected:selected_manager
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