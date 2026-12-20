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
		
		$incentive_percentage = $_POST['incentive_percentage'];
		$company_id = $_SESSION['company_id'];

		
		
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
		
		
	
		
		  $qry_update = "update team_incentive set incentive_percentage='$incentive_percentage',
		incentive_slabs='".mysqli_real_escape_string($conn,$slabs)."' where id='".$_POST['id']."'"; 
		mysqli_query($conn,$qry_update);
		echo "<script>alert('updated Successfuly');window.location.href='team_incentive.php?p=1';</script>"; 
		
		
		
	}
	
	$qry_data = "select * from team_incentive where id='".$_GET['id']."'";
	$rs_data = mysqli_query($conn,$qry_data);
	$row_data = mysqli_fetch_assoc($rs_data);
	
	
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
	 <form class="horizontal-form" action="edit_team_incentive.php?p=1" id="" method="post">
	 <input type="hidden" value="<?php echo $row_data['id']?>" name="id">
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
                                       id="month" disabled required="">
                                                                
																
                                         <option value="">Select Month</option>
											<option value="1" <?php if($row_data['month'] == '1'){echo 'selected';}?>>January</option>
											<option value="2" <?php if($row_data['month'] == '2'){echo 'selected';}?>>February</option>
											<option value="3" <?php if($row_data['month'] == '3'){echo 'selected';}?>>March</option>
											<option value="4" <?php if($row_data['month'] == '4'){echo 'selected';}?>>April</option>
											<option value="5" <?php if($row_data['month'] == '5'){echo 'selected';}?>>May</option>
											<option value="6" <?php if($row_data['month'] == '6'){echo 'selected';}?>>June</option>
											<option value="7" <?php if($row_data['month'] == '7'){echo 'selected';}?>>July</option>
											<option value="8" <?php if($row_data['month'] == '8'){echo 'selected';}?>>August</option>
											<option value="9" <?php if($row_data['month'] == '9'){echo 'selected';}?>>September</option>
											<option value="10" <?php if($row_data['month'] == '10'){echo 'selected';}?>>October</option>
											<option value="11" <?php if($row_data['month'] == '11'){echo 'selected';}?>>November</option>
											<option value="12" <?php if($row_data['month'] == '12'){echo 'selected';}?>>December</option>
															 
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
                                     <select class="form-control select2" name="year" id="year" disabled required="">
    <option value="">Select Year</option>

    <?php
    $startYear = 2020;
    $currentYear = date("Y");

    for($year = $currentYear; $year >= $startYear; $year--) {

        $selected = ($row_data['year'] == $year) ? 'selected' : '';

        echo '<option value="'.$year.'" '.$selected.'>'.$year.'</option>';
    }
    ?>
</select>
                                                        </div>
                                                    </div>
                                                </div>
                                             
                                       
                                              
												
												
												<div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Reporting Manager</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon">
                                                                <i class="fa fa-edit"></i>
                                                            </span>
                                                            <select class="form-control select2" name="reporting_manager"
                                                                id="reporting_manager" disabled required 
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
														<option value = "<?php echo $row_name['sno']?>" <?php if($row_data['reporting_manager'] == $row_name['sno']){echo 'selected';}?>><?php echo $row_name['display_username']?></option>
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
                                                         <input type="number" class="form-control" name="incentive_percentage" step="0.01" value="<?php echo $row_data['incentive_percentage'];?>" required>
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
												
												<?php

$slabs = array();

if(!empty($row_data['incentive_slabs']))
{
    $slabs = json_decode($row_data['incentive_slabs'], true);
}
$is_new = empty($row_data['incentive_slabs']);
?>

												
	<div class="row">

    <div class="col-md-12">
        <h4>Incentive Slabs (Below Target)</h4>
    </div>

    <?php
    for($i=0;$i<5;$i++)
    {
        $from = isset($slabs[$i]['from']) ? $slabs[$i]['from'] : '';
        $to = isset($slabs[$i]['to']) ? $slabs[$i]['to'] : '';
        $percent = isset($slabs[$i]['percent']) ? $slabs[$i]['percent'] : '';

   if($is_new)
{
    if($i == 0)
    {
        $from = '0';
        $to = '59.99';
        $percent = '0';
    }
    elseif($i == 1)
    {
        $from = '60';
        $to = '74.99';
        $percent = '1';
    }
    elseif($i == 2)
    {
        $from = '75';
        $to = '89.99';
        $percent = '2';
    }
    elseif($i == 3)
    {
        $from = '90';
        $to = '99.99';
        $percent = '3';
    }
    elseif($i == 4)
    {
        $from = '100';
        $to = '100';
        $percent = '5';
    }
}
    ?>

    <div class="col-md-3">
        <label>From %</label>
        <input type="number"
               class="form-control"
               name="slab<?php echo ($i+1); ?>_from"
               value="<?php echo $from; ?>"
               step="0.01">
    </div>

    <div class="col-md-3">
        <label>To %</label>
        <input type="number"
               class="form-control"
               name="slab<?php echo ($i+1); ?>_to"
               value="<?php echo $to; ?>"
               step="0.01">
    </div>

    <div class="col-md-3">
        <label>Incentive %</label>
        <input type="number"
               class="form-control"
               name="slab<?php echo ($i+1); ?>_incentive"
               value="<?php echo $percent; ?>"
               step="0.01">
    </div>

    <div class="clearfix"></div>
    <br>

    <?php
    }
    ?>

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