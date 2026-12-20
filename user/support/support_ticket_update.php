<?php
	include_once('chklogin.php');
		
		$tkt_id=$_POST['id'];
		

	if(isset($_POST['ticket_priority']))
	{

		$level = $_POST['ticket_priority'];

		$sql_upd = "update support_tktdetails set level = '$level' where tkt_id = '$tkt_id'";

		$result = mysqli_query($conn, $sql_upd);

		if($result)
		{

			//$result = $conn->query($sql);
			echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			echo "Updated not completed.".mysqli_error(die($conn));
		}
	}
	
	
	if (isset($_POST['country_name']) && isset($_POST['state_name'])) {
    $country_name = $_POST['country_name'];
    $state_name = $_POST['state_name'];
  

    $sql_upd = "UPDATE support_tktdetails SET country_name = '$country_name', state_name = '$state_name' WHERE tkt_id = '$tkt_id'";
    
    $result = mysqli_query($conn, $sql_upd);

    if ($result) {
        echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='../support/edit_ticket.php?id=".$tkt_id."';</script>";
    } else {
        echo "Update not completed: " . mysqli_error($conn);
    }
}


	if(isset($_POST['ticket_status']))
	{
		$status = $_POST['ticket_status'];

		$sql_upd = "update support_tktdetails set status = '$status' where tkt_id = '$tkt_id'";

		$result = mysqli_query($conn, $sql_upd);

		if($result)
		{
                    if($status =='Closed')
                    {
//                        print_r($_SESSION);
                        $comp_id=$_SESSION['company_id'];
                        $query_data = "SELECT * FROM support_tktdetails join customer on support_tktdetails.cust_id=customer.email where customer.company_id = '$comp_id' and support_tktdetails.tkt_id = '$tkt_id'";
                        $data = mysqli_query($conn, $query_data);
                        $row = mysqli_fetch_array($data);
//                        print_r($row);
                        if($row['contact'])
                        {
                            $qrytrans1="select * from user where level = 'admin' and company_id = '".$comp_id."'";
                            $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
                            while($rowtrans1 = mysql_fetch_array($rstrans1))
                            {
                            $mobile = $rowtrans1['mobile'];
                            $company1 = $rowtrans1['company'];
                            $partner_id = $rowtrans1['r_type'];
                            $a_userid = $rowtrans1['userid'];

                            /***************
                            *BEGIN Selecting Business Partner sms account details And URL
                            ****************/
//                         print_r($_SESSION);
                            $qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
                            $rs_partner=mysql_query($qry_partner, $db);
                            $row_partner=mysql_fetch_array($rs_partner);    
                            $p_sms_api=$row_partner['sms_api'];
                            
                             $qry_support="SELECT * from user_support where userid='".$a_userid."' and company_id = '".$comp_id."'";
                            $rs_support=mysql_query($qry_support, $db);
                            $row_support=mysql_fetch_array($rs_support); 
                            
                            $p_userid=$row_support['sms_userid'];
                            $p_pswd=$row_support['sms_pswd'];
                            $p_senderid=$row_support['sms_senderid'];
                        //    $p_partner_url=$row_partner['url'];
                            $p_partner_url="BROG SUITE";

                            $api = str_replace("[@username]",$p_userid,$p_sms_api);
                            $api = str_replace("[@password]",$p_pswd,$api);
                            $user_api = str_replace("[@sender]",$p_senderid,$api);                             
                            $user_api = str_replace("[@number]",$row['contact'],$user_api); 
                           $message="Dear Customer,Ticket Id- ".$row['tkt_id']."   regarding ".$row['subject']."  has been resolved & closed. We value your association. Thanks- ".$row['company'];
                          $message = urlencode($message);
                           $user_api = str_replace("[@msg]",$message,$user_api); 
//                            echo $user_api;
                            $aa=file_get_contents($user_api);
                        //    $sms_url = "http://smsby2.in/sendsms.php?username=$userid&password=$pswd&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T";

                            }
                        }
                    }
			//$result = $conn->query($sql);
			//header("Location:../support/edit_ticket.php?id=".$tkt_id."");


			echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			echo "Updated not completed.".mysqli_error(die($conn));
		}
	}


	if(isset($_POST['assign']))
	{
		$department = $_POST['assign_department'];
		$esc_lvl = $_POST['assign_escalation'];
		$userid = $_POST['assign_user'];

	
		
		$sql_upd_assign = "update support_tktdetails, customer set support_tktdetails.department = '$department', support_tktdetails.esc_lvl = '$esc_lvl',customer.userid = '$userid' where support_tktdetails.tkt_id = '$tkt_id' and customer.email='$email'";

		//$sql_upd_user = "update customer set userid = '$userid' where email='".$row['cust_id']."' ";

		
		$result = mysqli_query($conn, $sql_upd_assign);

		

		if($result)
		{

			//$result = $conn->query($sql);
			echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			echo "Updated not completed.".mysqli_error(die($conn));
		}
	}
	
?>