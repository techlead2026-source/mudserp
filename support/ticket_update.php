<?php 
require_once('../config.php');

if(isset($_POST['submit']))
{
    $qry_tkt="select * from support_tktdetails where tkt_id='".$_POST['id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_tkt=mysql_query($qry_tkt) or die(mysql_error($db));
    $row_tkt=mysql_fetch_array($rs_tkt);
    
    $qry_name="select userid from customer where email='".$row_tkt['cust_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_name=mysql_query($qry_name) or die(mysql_error($db));
    $row_name=mysql_fetch_array($rs_name);
    
    $qry_updt_tkt="update support_tktdetails set status='".$_POST['status']."', level='".$_POST['level']."'  where tkt_id='".$_POST['id']."'";
    $exe_updt_tkt=$conn->query($qry_updt_tkt);
    
    $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,status,level,remark,remark_adder,company_id) values('".$_POST['id']."','".$row_tkt['cust_id']."','".$_POST['status']."','".$_POST['level']."','".$_POST['remark']."','".$row_name['userid']."','".$_SESSION['company_id']."')";
    $exe_qry_tkt=$conn->query($qry_tkt_trans);
    print "<script>window.location='ticket_list.php?p=1'</script>";
}

$qry_tkt="select * from support_tktdetails where tkt_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_tkt=mysql_query($qry_tkt) or die(mysql_error($db));
$row_tkt=mysql_fetch_array($rs_tkt);

?>

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Update Ticket ID #<?php echo $row_tkt['tkt_id']; ?></b></h5>
</div>
<div class="modal-body">

        <!-- form code starts -->
		
		<div class="panel-body">
                    <form role="form" method="post" action="ticket_update.php">
			
                        <div class="row">
			    <div class="form-group col-xs-5 col-md-offset-1">
				<label>Ticket Status</label>
                                <input type="hidden" name="id" value="<?php echo $row_tkt['tkt_id'] ?>">
                                <select name="status" class="form-control input-sm" required>
                                    <!--<option value="">Select Status</option>-->
                                    <option>Reopen</option>
                                    <!--<option>Closed</option>-->
                                </select>
			    </div>
                            
                            <div class="form-group col-xs-5">
				<label>Ticket Priority Level</label>
                                <select name="level" class="form-control input-sm" required>
                                    <option><?php echo $row_tkt['level']; ?></option>
                                    <option>High</option>
                                    <option>Medium</option>
                                    <option>Low</option>
                                </select>
			    </div>
			</div>
			
                        <div class="row">
			    <div class="form-group col-xs-10 col-md-offset-1">
				<label>Reason to Reopen Ticket</label>
                                <textarea name="remark" class="form-control input-sm" placeholder="Reason to Reopen Ticket" required></textarea>
			    </div>
			</div>
                        
                        <div class="row">
                            <div class="form-group col-xs-3 col-md-offset-3">			    			
			    	<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
                            </div>
                            <div class="form-group col-xs-3">
			    	<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                            </div>
			</div>
                        
                    </form>
		</div>
		
	<!--form code ends-->
	
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>


