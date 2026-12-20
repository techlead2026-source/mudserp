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
		$month = $_POST['month'];
		$year = $_POST['year'];
		$tl_id = $_POST['tl_id'];
		$atl_id = $_POST['atl_id'];
		$incentive_percentage = $_POST['incentive_percentage'];
		//$incentive_percentage_below = $_POST['incentive_percentage_below'];
		$company_id = $_SESSION['company_id'];
		$reporting_manager = $_POST['reporting_manager'];
		
		
		$slabs = json_encode(array(
    array(
        'from' => $_POST['slab1_from'],
        'to' => $_POST['slab1_to'],
        'percent' => $_POST['slab1_incentive']
    ),
    array(
        'from' => $_POST['slab2_from'],
        'to' => $_POST['slab2_to'],
        'percent' => $_POST['slab2_incentive']
    ),
    array(
        'from' => $_POST['slab3_from'],
        'to' => $_POST['slab3_to'],
        'percent' => $_POST['slab3_incentive']
    ),
    array(
        'from' => $_POST['slab4_from'],
        'to' => $_POST['slab4_to'],
        'percent' => $_POST['slab4_incentive']
    ),
    array(
        'from' => $_POST['slab5_from'],
        'to' => $_POST['slab5_to'],
        'percent' => $_POST['slab5_incentive']
    )
));
		
		
	
		
		 $qry_insert = "insert into team_incentive set month = '$month',
		year = '$year',tl = '".$tl_id."',atl = '".$atl_id."',incentive_percentage='$incentive_percentage',
		incentive_slabs='".mysqli_real_escape_string($conn,$slabs)."',
		reporting_manager='$reporting_manager',
		company_id = '".$_SESSION['company_id']."'"; 
		mysqli_query($conn,$qry_insert);
		echo "<script>alert('Added Successfuly');window.location.href='team_incentive.php?p=1';</script>"; 
		
		
		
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
                                        <i class="fa fa-user"></i> Add Team Incentive
                                    </div>
                                </div>
                                <div class="portlet-body form">
	 <form class="horizontal-form" action="add_team_incentive.php?p=1" id="" method="post">
                                     <div class="form-body">
                                      <div class="row">
									  
									  
                                      <div class="col-md-6">
                                       <div class="form-group">
                                     <label class="control-label">Month</label>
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
                                     <label class="control-label">Year</label>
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
                                             
                                       
                                               <!-- <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">L3</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="tl_id"
                                                                id="tl_id" 
                                                                >
																<option value="">--Select L3--</option>
                                                               <?php 
															   $qry_tl = "select * from team_management where user_level ='3'";
															  $rs_tl =  mysqli_query($conn,$qry_tl);
															  while($row_tl = mysqli_fetch_assoc($rs_tl)){
																  
																  ?>
																<option value="<?php echo $row_tl['user_sno']?>"><?php echo display_usernamebyuserid($row_tl['userid'])?>(<?php echo $row_tl['userid']?>)</option>  
																  <?php
															  }
															   ?>
                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
												
												
                                                    <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">L2</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="atl_id"
                                                                id="atl_id"
                                                                >
																<option value="">--Select L2--</option>
                                                               <?php 
															   $qry_tl = "select * from team_management where user_level ='2'";
															  $rs_tl =  mysqli_query($conn,$qry_tl);
															  while($row_tl = mysqli_fetch_assoc($rs_tl)){
																  
																  ?>
																<option value="<?php echo $row_tl['user_sno']?>"><?php echo display_usernamebyuserid($row_tl['userid'])?>(<?php echo $row_tl['userid']?>)</option>  
																  <?php
															  }
															   ?>
                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>-->
												
												
												<div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Manager</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="reporting_manager"
                                                                id="reporting_manager" required 
                                                                >
																<option value="">--Select Reporting Manager--</option>
                                                             
																<?php 
																 $qrytrans_team = "select DISTINCT(reporting_manager) from team_management where company_id ='".$_SESSION['company_id']."'";
																$resul_team =  mysqli_query($conn,$qrytrans_team);  
																		while($row_team = mysqli_fetch_assoc($resul_team)){
																			$qry_name = "select sno,display_username from user where sno='".$row_team['reporting_manager']."'";
														$rs_name = mysqli_query($conn,$qry_name);
														$row_name = mysqli_fetch_assoc($rs_name);
														
														?>
														<option value = "<?php echo $row_name['sno']?>"><?php echo $row_name['display_username']?></option>
														<?php
															
																		}
																?>
                                                            </select>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
												
												
												 <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Incentive Percentage (Above Target Sales)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                         <input type="number" class="form-control" name="incentive_percentage" step="0.01" required>
                                                        </div>
                                                    </div>
                                                </div>
												
												<!-- <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Incentive Percentage (Below or Equal to Target Sales)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
															<input type="number" class="form-control" name="incentive_percentage_below" step="0.01" required>
                                                         
                                                        </div>
                                                    </div>
                                                </div>-->
												
												<div class="row">

    <div class="col-md-12">
        <h4>Incentive Slabs (Below Target)</h4>
    </div>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number" class="form-control" name="slab1_from" value="0" step="0.01">
    </div>
    <div class="col-md-3">
        <label>To %</label>
        <input type="number" class="form-control" name="slab1_to" value="59.99" step="0.01">
    </div>
    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number" class="form-control" name="slab1_incentive" value="0" step="0.01">
    </div>

    <div class="clearfix"></div><br>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number" class="form-control" name="slab2_from" value="60" step="0.01">
    </div>
    <div class="col-md-3">
        <label>To %</label>
        <input type="number" class="form-control" name="slab2_to" value="74.99" step="0.01">
    </div>
    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number" class="form-control" name="slab2_incentive" value="1" step="0.01">
    </div>

    <div class="clearfix"></div><br>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number" class="form-control" name="slab3_from" value="75" step="0.01">
    </div>
    <div class="col-md-3">
        <label>To %</label>
        <input type="number" class="form-control" name="slab3_to" value="89.99" step="0.01">
    </div>
    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number" class="form-control" name="slab3_incentive" value="2" step="0.01">
    </div>

    <div class="clearfix"></div><br>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number" class="form-control" name="slab4_from" value="90" step="0.01">
    </div>
    <div class="col-md-3">
        <label>To %</label>
        <input type="number" class="form-control" name="slab4_to" value="99.99" step="0.01">
    </div>
    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number" class="form-control" name="slab4_incentive" value="3" step="0.01">
    </div>

    <div class="clearfix"></div><br>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number" class="form-control" name="slab5_from" value="100" step="0.01">
    </div>
    <div class="col-md-3">
        <label>To %</label>
        <input type="number" class="form-control" name="slab5_to" value="100" step="0.01">
    </div>
    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number" class="form-control" name="slab5_incentive" value="5" step="0.01">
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
function getatl(str) {
	//alert(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else {
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("atl_id").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET", "getatl.php?q=" + str, true);
        xmlhttp.send();
    }

}
</script>

<?php include_once("footer.php");?>


	<?php
	
}
   ?>