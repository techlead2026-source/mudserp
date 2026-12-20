<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 	visited($_SERVER['REMOTE_ADDR'], 'Viewed:Push Alerts Management/Viwed Email History ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		 
		 mysqli_set_charset($conn, 'utf8mb4');

 $qrytransv = "select * from mudsborg_ps_alert.email_history_bulk_camp where sno='".$_GET['id']."'";
                  $rstransv = mysqli_query($conn,$qrytransv) or die(mysqli_error($conn));
                 $rowre = mysqli_fetch_assoc($rstransv);

	 ?>

<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span style="color:black; font-size:30px; margin-right:20px;" aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Email History-</h4>
                    </div>
                    <div class="modal-body">
					
				   <div class="table-scrollable" style="overflow-x:scroll;">
                    <table border="1" class="table table-hover">
					<tr>
                        <td style="width: 10%"><b>Subject:-</b></td>
                        <td style="width: 90%"> <?php echo htmlentities($rowre['subject'])?></td>
                        
                    </tr>
					<tr>
                        <td style="width: 10%"><b>Message:-</b></td>
                        <td style="width: 90%"> <?php echo nl2br($rowre['message']); ?></td>
                        
                    </tr>
					</table>
					</div>
                       
 

	</div>

<?php
}

	 ?>