<!DOCTYPE html>
<?php
include_once('chklogin.php');
         if ($val==1)
     {
		 
		 $id = $_GET['id'];
		 $qry_det = "select * from milestone_adjustment where id = '$id'";
		$rs_det =  mysqli_query($conn,$qry_det);
		 $row_det = mysqli_fetch_assoc($rs_det);
		 $tkt_id = $row_det['ticket_id'];
		 
		 $qry_tkt = "select * from support_tktdetails where tkt_id = '$tkt_id'";
		 $rs_tkt = mysqli_query($conn,$qry_tkt);
		 $row_tkt = mysqli_fetch_assoc($rs_tkt);
		 $add_by = $row_tkt['add_by'];
		 
		 $qry_name = "select display_username from user where sno ='$add_by'";
		$rs_name =  mysqli_query($conn,$qry_name);
		$row_name =  mysqli_fetch_assoc($rs_name);
		$creator = $row_name['display_username'];
		
	
		
		
		
		 
		 
		
		 
		
		 


	
	  
?>

		<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Ticket ID-<?php echo $tkt_id ; ?> </h4>
                    </div>
                    <div class="modal-body">

                    <table border="1" class="table table-hover">
					<thead>
					<tr>
                     <th>Sno.</th>         
                     <th>Created By</th>         
                     <th>Approved By</th>         
                     <th>Updated At</th>         
                           
                    </tr>
					</thead>
					<tbody>
					<?php 

				$logs = "select * from milestone_adjustment_logs where milestone_adjustment_id = '$id'";
					$rs_logs = mysqli_query($conn,$logs);
					$i = 1;
					while($row_logs = mysqli_fetch_assoc($rs_logs)){
						
						?>
						
						 <tr>
			 <td><?php echo $i++;?></td>
			 <td><?php echo $creator?></td>
			 <td><?php echo display_usernamebyuserid($row_logs['approved_by'])?></td>
			 <td><?php echo $row_logs['created_at']?></td>
						</tr>
						
						<?php
					}
			 ?>
			 
			 
			
		
			</tbody>
                  
                   
				</table>
				  
				  
                        
 

	</div>

<?php
}


	 ?>