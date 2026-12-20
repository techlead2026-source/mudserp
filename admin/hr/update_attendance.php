<?php 

include_once('chklogin.php');

//echo $_POST['userid']."<br>";
//echo $_POST['password']."<br>";
//echo $_POST['mobile']."<br>";
//echo $_POST['email'];
//echo $_POST['cus_id'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit customer===--------------
{
	
	   if(isset($_POST['out']))
{	
	$out_time = date("Y-m-d").' '.$_POST['out'].':00';
	$in_time = date("Y-m-d").' '.$_POST['in'].':00';
	
	
	$to_time = strtotime($out_time);
	
$from_time = strtotime($in_time);
//echo round(abs($to_time - $from_time) / 60,2). " minute";
$work_min = round(abs($to_time - $from_time) / 60,2);
$work_minute = ceil($work_min);
$work_hour = $work_min / 60;
$work_min = $work_min % 60;
$work_hour = (int)$work_hour;
$work_min = (int)$work_min;
$work_hour = $work_hour.':'.$work_min;
    if((!$_POST['out']) || (!$_POST['in'])){
    
        $work_hour="0:0";
    }
    
}
else{
	$work_hour = 'NaN:NaN';
}

$date = $_REQUEST['date'];
$from_time = $_REQUEST['in'];
$to_time = $_REQUEST['out'];
$atten_id = $_REQUEST['id'];

$sel_atten = "select date,punch_in,punch_out,empid from attendance where id ='$atten_id'";
$rs_atten = mysqli_query($conn,$sel_atten);
$row_atten = mysqli_fetch_assoc($rs_atten);
$emp_id = $row_atten['empid'];
$punch_in = $row_atten['punch_in'];
$punch_out = $row_atten['punch_out'];
$last_date = $row_atten['date'];

$log_date_in  = date('Y-m-d H:i:s', strtotime("$date $from_time"));
$log_date_out = date('Y-m-d H:i:s', strtotime("$date $to_time"));

 $qry_emp = "SELECT * FROM employee 
            WHERE eid = '$emp_id'
            AND company = '".$_SESSION['company']."'";

$res_emp = mysqli_query($conn, $qry_emp);
$row_emp = mysqli_fetch_assoc($res_emp);

  $name = $row_emp['name'];
$serial_no_in = $row_emp['serial_no_in'];
$serial_no_out = $row_emp['serial_no_out'];
$biometric_employee_code = $row_emp['biometric_employee_code'];

if($punch_in!=$from_time){
$sql_in = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_in','$date','$from_time','','in','','Manual Attendance','$serial_no_in','','success')";
mysqli_query($conn, $sql_in);
}
if($punch_out!=$to_time){
	 $sql_out = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_out','$date','$to_time','','out','','Manual Attendance','$serial_no_out','','success')";
mysqli_query($conn, $sql_out);
}

if($last_date!=$date){
$sql_in = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_in','$date','$from_time','','in','','Manual Attendance','$serial_no_in','','success')";
mysqli_query($conn, $sql_in);	

$sql_out = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_out','$date','$to_time','','out','','Manual Attendance','$serial_no_out','','success')";
mysqli_query($conn, $sql_out);
}

		$query1="update attendance set date='".mysql_real_escape_string($_POST['date'])."' ,punch_in='".mysql_real_escape_string($_POST['in'])."',punch_out='".mysql_real_escape_string($_POST['out'])."' ,work_hour='".$work_hour."', work_minute = '".$work_minute."' where id='".$_POST['id']."'";
		//echo "$query1";
		$rstrans = $conn->query($query1);
		if($rstrans)
{
   echo "success";
}
		else
		{echo "something is wrong, Please try later !";}
	
}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete customer===--------------
{
	//echo "Customer(".$_POST['userid'].") information Deleted.";
	$qry_email="select * from attendance where email='".$_POST['email']."' and sno = '".$_POST['cus_id']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM attendance  WHERE sno='".$_POST['cus_id']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "Customer(".$_POST['userid'].") Deleted !";
		}
		
	}
	
 
}
else if($_POST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add customer===--------------
{
	//echo $_POST['name'];
	//echo $_POST['userid'];
	//echo $_POST['contact'];
	//echo $_POST['email'];
	//echo $_POST['address'];
  	
	$queryck="select * from attendance where name= '".mysql_real_escape_string($_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_POST['name']!='' && $_POST['name']!=' ')
	{	 

		$qry_email="select * from attendance where email='".$_POST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into attendance (name,userid,contact,email,password,address,company,company_id) 
		values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."',
			'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','NA','".mysql_real_escape_string($_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

				$conn->query($query1);
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Customer/Customer Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			print "Customer successfully added";  
		}
		else
		{
			print "This email is already exists, use another email.";  
		}	
	}
	else
	{
		print "Customer already exists"; 
	}
			 
	
	
 
}
else if($_POST['datafor'] == "validCusForm") {
$json = array();
   /* $res = $conn->query("SELECT * FROM user_post ORDER  BY post_date DESC"); while($row=$res->fetch_assoc()) {         $json[]=$row;   } */
 
	if ( $_POST['name']!='' && $_POST['name']!=' ') //------ name valid empty
	{	 
		$queryck="select * from attendance where name= '".mysql_real_escape_string($_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
		$rstrans = $conn->query($queryck);
		$num=  $rstrans->num_rows;
		
		if($num==0) //------ name valid exists
		{
			if ( $_POST['email']!='' && $_POST['email']!=' ') //------ email valid empty
			{
				//-------------------
				$qry_email="select * from attendance where email='".$_POST['email']."'";
				$rs_email=$conn->query($qry_email);
				$num_email=$rs_email->num_rows;
				if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) //------ email valid exists
				{
					if($num_email==0)
					{
						
					$query1="insert into attendance (name,userid,contact,email,password,address,company,company_id) 
					values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."',
						'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','NA','".mysql_real_escape_string($_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

					$conn->query($query1);
					visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Customer/Customer Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
					$error =  6 ; //----- Customer Successfully added.
					}
					else
					{
					$error =  5 ; //-----if Email already exists.
					}	
				}
				else
				{
				$error = 4; // invalid email
				}
				//--------------
			} 
			else 
			{
				$error = 3;// Email can't be empty .
			}
			
		}
		else
		{
			$error =  2 ;  //-----if Name Alredy exists .
		}

	}
	else{
		$error= 1; // Name can't be empty .
	}


	$json[] = $error;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 

?>