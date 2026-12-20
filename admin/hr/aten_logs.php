<!DOCTYPE html>
<?php
include_once('chklogin.php');
         if ($val==1)
     {
		 
		 $empid = $_GET['emp_code'];
		 $date = $_GET['s_date'];
		 $qry_emp = "select biometric_employee_code,serial_no_in,serial_no_out,name from employee where eid ='$empid'";
		 $rs_emp = mysql_query($qry_emp,$db);
		 $rowre_emp = mysql_fetch_assoc($rs_emp);
		 $biometric_code = $rowre_emp['biometric_employee_code'];
		 $serial_no_in = $rowre_emp['serial_no_in'];
		 $serial_no_out = $rowre_emp['serial_no_out'];
		 $name = $rowre_emp['name'];
		 
		
		 


	
	  
?>

		<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Emp Code-<?php echo $_GET['emp_code']; ?> </h4>
                    </div>
                    <div class="modal-body">

                    <table border="1" class="table table-hover">
					<thead>
					<tr>
                     <th>Sno.</th>         
                     <th>Employee Code</th>         
                     <th>Employee Name</th>         
                     <th>Log Date</th>         
                     <th>Attendance Time</th>         
                     <th>Direction</th>         
                    </tr>
					</thead>
					<tbody>
					<?php 

					 $qry_bio  = "select * from biometric_attendance_logs where employee_code = '$biometric_code' and attendance_date = '$date' and serial_no IN ('$serial_no_in','$serial_no_out')";
		 $rs_bio = mysql_query($qry_bio,$db);
		 $i = 1;
		 while($rowre_bio = mysql_fetch_assoc($rs_bio)){
			 ?>
			 <tr>
			 <td><?php echo $i++;?></td>
			 <td><?php echo $rowre_bio['employee_code']?></td>
			 <td><?php echo $name?></td>
			 <td><?php echo $rowre_bio['log_date']?></td>
			 <td><?php echo $rowre_bio['attendance_time']?></td>
			 <td><?php echo $rowre_bio['direction']?>(<?php echo $rowre_bio['device_name']?>)</td>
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