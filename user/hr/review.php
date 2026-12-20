<?php 
include_once('chklogin.php');



if ($val==1)
{
		 $eee = $_GET['id'];  
    $qry4ddc ="select * from `request_leave` where company_id='".$_SESSION['company_id']."' and id ='".$eee."' ";
	//echo $qry4ddc;
	$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
	while ($row_data = mysql_fetch_array($rs4ddc)) 
	{
		$type 		 = $row_data['type'];
	    $reason      = $row_data['reason'];
		$s_date      = $row_data['s_date'];
		$e_date      = $row_data['e_date'];

	}	
if(isset($_POST['submit']))
{	
$qrytrans="UPDATE `request_leave` SET type='".$_POST['emp_lev']."',reason='".$_POST['lev_com']."',s_date='".date('Y-m-d',strtotime($_POST['s_date']))."',e_date='".date('Y-m-d',strtotime($_POST['e_date']))."' where id='".$_POST['id']."'";
$restrans = $conn->query($qrytrans); 
echo "<script>alert('Updated successfully');window.location='request.php?p=1';</script>";
}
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
                <li><a href="request.php?p=1">Request Leave</a></li>
                <li class="active"> Edit Leave</li>
            </ol>
        </section>
        <section class="content-header">
          <h1>Edit Leave</h1>
        </section>
	<!---------------------------------------    Basic Detail    --------------------------------------->
        <section class="emp-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-calendar"></i>Request Leave
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <form class="horizontal-form" action="review.php" method="post" >
                                    <div class="form-body">
                                        <div class="row">
                                           
											<!-- // $name $dob $reporting -->
                                          <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">LEAVE TYPE</label>
                                                </div>
										  <div class="col-md-7">
													<select class="form-control" name="emp_lev" id="type"  required>
															<option><?php echo $type;?></option>
																						  <option>Compoff</option>
							  <option>PL</option>
							  <option>CL</option>
							  <option>SL</option>
							  <option>LWP</option>
							  <option>PAL</option>
							  <option>MAL</option>
													</select>
												</div>
												 <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label">REASON FOR LEAVE</label>
                                                </div>
                                                <div class="col-md-7">
													<input class="form-control" type="text" name="lev_com" value="<?php echo $reason;?>"/>
													<input name="id" type="hidden" value="<?php echo $eee;?>"/>
                                                </div>
												
                                            </div>
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">FROM DATE</label>
                                                </div>
                                                <div class="col-md-7">
													<input id="startdate" name="s_date" class="form-control"  value="<?php echo date('d-m-Y',strtotime($s_date)) ;?>" type="text" required>
                                                </div>
												
                                            </div>
											<div class="form-group">
                                                <div class="col-md-5">
                                                    <label class="control-label ">TO DATE</label>
                                                </div>
                                                <div class="col-md-7">
													<input id="enddate" name="e_date" class="form-control"  value="<?php echo date('d-m-Y',strtotime($e_date)) ;?>" type="text" required>
                                                </div>
												
                                            </div>
                                              
									       </div>
                                    
                                                                                        <div class="col-md-12 col-sm-12 "><br>
                        <center><button type="submit" name="submit" class="btn btn-info">
                        <i class="fa fa-plus"></i> Update </button>
						<a href="request.php?p=1" class=" btn btn-danger ">
                        <i class="fa fa-minus"></i> Cancel </a></center>
                    </div>
                            
                        </div>
                    </div>
	
	
                  
					</div>
					</div>
				</form>
                </div>
            </div>
        </section>
     
</div>

<!-- End : Your page Content -->
<?php 
 include_once("footer.php"); 
 ?>
 <!--------------------starts : SELET  --------------->















<?php 
 include_once("footer.php"); 
}
 ?>
 <script>
$(function() {
 
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#enddate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#enddate').datepick();
});
</script>