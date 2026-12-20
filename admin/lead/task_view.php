<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
$aaa ="and a.sno='".$_REQUEST['id']."' and a.company_id='".$_SESSION['company_id']."'";
//    $qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
     $qrytra="select a.*, b.name, b.userid,b.contact,b.email,b.source,b.address from task_details a join customer b on b.sno = a.customer_id $aaa ";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $row = mysql_fetch_assoc($rstr);
//    print_r($row);
    $cno = $row['sno']; 

	 ?>

<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Task ID-<?php echo $row['sno']; ?> </h4>
                    </div>
                    <div class="modal-body">
                        <table border="1" class="table table-hover">
					<tr>
                                            <td><b>Assign Date</b></td>
                    <td><?php echo $row['add_date']; ?></td>
					<td><b> Schedule Date</b></td>
                    <td><?php echo $row['assign_date']; ?></td>
					
                    </tr>
					
                    <tr>
                        <td><b>Task Details</b></td>
                        <td colspan="3"><?php echo $row['task_cnt']; ?></td> 
                    </tr>
                    <tr>
                        <td><b>Sales Person Remarks</b></td>
                        <td colspan="3"><?php echo $row['sales_input']; ?></td> 
                    </tr>
                    <tr>
                        <td><b>Manager Remarks</b></td>
                        <td colspan="3"><?php echo $row['review']; ?></td> 
                    </tr>
					
					<tr>
					<td><b>Company Name</b></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><b>Contact Person</b></td>
					<td><?php echo $row['userid']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Contact No.</td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><b>Email</b></td>
					<td><?php echo $row['email']; ?></td>
                    </tr>
					
					 
					
					 
					<tr>
					<td><b>Lead Source</b></td>
                    <td><?php echo $row['source']; ?></td>
                    <td><b>&nbsp;</b></td>
					<td>&nbsp;</td>
                    </tr>
					
					 
					
					<tr>
					<td><b>Address</b></td>
                                        <td colspan="3"><?php echo $row['address']; ?></td>
                                        </tr>
					 
				</table>
				  

 

	</div>

<?php
}

	 ?>