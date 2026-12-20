<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
        $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';  
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
	  
	$qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row = mysql_fetch_assoc($rstr);
	 $cno = $row['sno']; 

	 ?>

<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Lead ID-<?php echo $clead_id[$cno]; ?> </h4>
                    </div>
                    <div class="modal-body">
                        <table border="1" class="table table-hover">
					<tr>
					<td><b>Tracking ID</b></td>
                    <td><?php echo $cno; ?></td>
                    <td><b>Lead Status</b></td>
					<td><?php echo $row['status']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Added By</b></td>
                    <td><?php echo $row['lead_adder']; ?></td>
                    <td><b>Assigned To</b></td>
					<td><?php echo $row['assign_to']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Company Name</b></td>
                    <td><?php echo $row['lead_company']; ?></td>
                    <td><b>Contact Person</b></td>
					<td><?php echo $row['person_name']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Contact No.</td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><b>Email</b></td>
					<td><?php echo $row['email']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Reporting Date</b></td>
                    <td><?php echo date('d-m-Y',strtotime($row['date'])); ?></td>
                    <td><b>Next Follow Date</b></td>
					<td><?php echo date('d-m-Y',strtotime($row['next_call'])); ?></td>
                    </tr>
					
					<tr>
					<td><b>Category</b></td>
                    <td><?php echo $row['product_s']; ?></td>
                    <td><b>Product/Service</b></td>
					<td><?php echo $row['product']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Lead Source</b></td>
                    <td><?php echo $row['source']; ?></td>
                    <td><b>Lead Status</b></td>
					<td><?php echo $row['status']; ?></td>
                    </tr>
					
					<tr>
					<td><b>State</b></td>
                    <td><?php echo $row['state']; ?></td>
                    <td><b>City</b></td>
					<td><?php echo $row['city']; ?></td>
                    </tr>
					
					<tr>
					<td><b>Address</b></td>
                                        <td colspan="3"><?php echo $row['address']; ?></td>
                                        </tr>
					<tr>
                    <td><b>Remark</b></td>
					<td colspan="3"><?php echo $row['remark']; ?></td>
                    </tr>
				</table>
				  

 

	</div>

<?php
}

	 ?>