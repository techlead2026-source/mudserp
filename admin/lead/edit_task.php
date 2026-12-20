<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Add New Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
 $aaa ="and a.sno='".$_REQUEST['id']."' and a.company_id='".$_SESSION['company_id']."'";
//    $qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
     $qrytra="select a.*, b.name, b.userid,b.contact,b.email,b.source,b.address from task_details a join customer b on b.sno = a.customer_id $aaa ";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $row = mysql_fetch_assoc($rstr);
//    print_r($row);
//    $cno = $row['sno']; 
 		
if (isset($_POST['submit']))
 {
	  $p_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
          $emp_id =$_REQUEST['emp_id'];
          $task_sno =$_REQUEST['task_sno'];
          $query1="update task_details set emp_id='".mysql_real_escape_string($_REQUEST['emp_id'])."',"
        . " customer_id='".mysql_real_escape_string($_REQUEST['cus_id'])."',"
                  . " assign_date='".mysql_real_escape_string($p_date)."',"
        . " task_cnt='".mysql_real_escape_string($_REQUEST['task_cnt'])."',"
        . " review='".mysql_real_escape_string($_REQUEST['review'])."',"
        . " sales_input='".mysql_real_escape_string($_REQUEST['sales_input'])."' "
        . " where sno='".$_REQUEST['task_sno']."' and company_id='".$_SESSION['company_id']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
 

visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Manager/Task Management/Update Task/Task Added Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

    print'<script>alert ("Task successfully Update");</script>';  
	 print'<script>window.location="manage_task.php?p=1"</script>';
 
}

$qrycat="select * from customer where company='".$_SESSION['company']."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
$cat_name='';
while($rowcat = mysql_fetch_assoc($rscat))
	{
     $select_c='';
    if($row['customer_id'] ==$rowcat['sno']){
        $select_c='selected';
    }
  $cat_name.='<option '.$select_c.' value="'.$rowcat['sno'].'">'.$rowcat['userid'].'</option>';
}

//$qrystate="select * from user where department='Sales' and company='".$_SESSION['company']."'";
// $qrystate="select * from user where level!='distributor' and level!='admin' and lead='Yes' and company='".$_SESSION['company']."'";
 $qrystate="select * from user where level='user'  and lead='Yes' and company='".$_SESSION['company']."'";
$rsstate = mysql_query($qrystate) or die (mysql_error($db));
$emp_list='';
while($rowstate = mysql_fetch_assoc($rsstate))
{
     $select_e='';
    if($row['emp_id'] ==$rowstate['userid']){
        $select_e='selected';
    }
  $emp_list.='<option '.$select_e.' value="'.$rowstate['userid'].'">'.$rowstate['name'].'</option>';
}


/*********************
*start lead source list
**********************/
$qry_source="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$_SESSION['company_id']."';";
$rs_source = mysql_query($qry_source) or die (mysql_error($db));
$source_list='';
while($row_source = mysql_fetch_assoc($rs_source))
{
  $source_list.="<option value='".$row_source['name']."'>";
}
/*********************
*stop lead source list
**********************/

 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#p_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li class="active">Update Task</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Task</h1>
        </section>
      
       
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Update Task
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="edit_task.php?p=1" class="horizontal-form">
                          <div class="form-body">
                             
                            
                            <div class="row">
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Employee </label>
                                  <select class="form-control no-border-radius" name="emp_id" >
                                  <option value="">Select Employee </option>
                                  <?php echo $emp_list; ?>
                                </select>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Select Customer </label>
                                  <select class="form-control no-border-radius" name="cus_id" >
                                  <option value="">Select Customer</option>
                                  <?php echo $cat_name; ?>
                                </select>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Schedule Date</label>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" value="<?php echo date('d-m-Y',strtotime($row['assign_date']));?>" autocomplete="off" placeholder="Schedule Date">
                                </div>
                              </div>
                              
                            </div>
                             
                            <div class="row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label>Task Description</label>
                                <input type="hidden" name="task_sno" value="<?php echo $_REQUEST['id'];?>" />
                                <textarea name="task_cnt" class="form-control no-border-radius" placeholder="Task Description"><?php echo $row['task_cnt'];?></textarea>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <label>Sales Person Remarks</label>
                              <textarea name="sales_input"  class="form-control no-border-radius" placeholder="Sales Input"><?php echo $row['sales_input'];?></textarea>
                            </div>
                            <div class="col-md-4">
                              <label>Manager Remarks</label>
                              <textarea name="review"  class="form-control no-border-radius" placeholder="Review"><?php echo $row['review'];?></textarea>
                            </div>
                            </div>
                            <div class="form-actions right" style="text-align:right;">
							<button type="submit" name="submit" class="btn blue no-border-radius"> Update Task</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                            </div>
							
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          
		  </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
   

<?php
} //end of check login if condition
?>