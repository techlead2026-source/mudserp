<?php 


include_once('chklogin.php');
	if ($val==1)
	{
		
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc")
		{
			$id = $_REQUEST['id'];
        	//$qry = "DELETE FROM `claim_trans` WHERE `id` =".$id." AND `company_id`=".$_SESSION['company_id']."";
			$qry = "DELETE FROM `claim_trans` WHERE `id` =".$id;
			//echo $qry;
			$result = $conn->query($qry);
			if ($result){
				echo 1;
			}else{
            	echo 0;
            }
		}
    
    	if(isset($_POST['datafor']) && $_POST['datafor'] == "rowupdate")
		{
        	$datemodified = date('Y-m-d', strtotime($_POST['tydate']));
			$qry = "UPDATE `claim_trans` SET `descrip` = '".$_POST['descrip']."',`date` = '$datemodified',`amount` = '".$_POST['amount']."' ,`status` = '".$_POST['status']."' WHERE `id` =".$_POST['rowid'];
        	$result = $conn->query($qry);
			if ($result){
//                            $avv = $_POST['status'];
//                            echo "<script>alert('test');</script>";
                            if($_POST['status'] == 'Approved')
                            {
                                
//                               $_POST['rowid'] 
                                            //---------------------------------Start Send Sms FOR New Order-------------------------------
                         $qry_amc_details="select * from hr_setting  where sms_alert_sup = '1' and sms_alert_user='1' and company_id = '".$_SESSION['company_id']."'";
                        $rs_amc_details = mysql_query($qry_amc_details, $db) or die (mysql_error($db));
                        while($row_amc_details = mysql_fetch_array($rs_amc_details))
                        {
                            $company_id = $row_amc_details['company_id'];     
                            $p_userid=$row_amc_details['sms_userid'];
                            $p_pswd=$row_amc_details['sms_pswd'];
                            $p_senderid=$row_amc_details['sms_senderid']; 


                           $qrytrans1="select * from user where level = 'admin' and company_id = '".$company_id."'";
                            $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
                            while($rowtrans1 = mysql_fetch_array($rstrans1))
                            {
                            $mobile = $rowtrans1['mobile']; 
                            $partner_id = $rowtrans1['r_type'];
                             $company_name = $rowtrans1['company'];
                            /***************
                            *BEGIN Selecting Business Partner sms account details And URL
                            ****************/

                           $qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
                            $rs_partner=mysql_query($qry_partner, $db);
                            $row_partner=mysql_fetch_array($rs_partner);    
                            $p_sms_api=$row_partner['sms_api']; 

                            $api = str_replace("[@username]",$p_userid,$p_sms_api);
                            $api = str_replace("[@password]",$p_pswd,$api);
                           $user_api = str_replace("[@sender]",$p_senderid,$api); 
                        //    $sms_url = "http://smsby2.in/sendsms.php?username=$userid&password=$pswd&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T";
                            }  
                            $claim_row_id = $_POST['rowid'];
                            $qrydist2cla="select * from claim_trans where id='".$claim_row_id."'";
                            $rsdist2cla = mysql_query($qrydist2cla) or die (mysql_error($db)); 
                            while($rowdist2cla = mysql_fetch_assoc($rsdist2cla))
                              {
                               $user_empcode=$rowdist2cla['empcode'];
                                 $qrydist2="select * from employee where eid='".$user_empcode."' and company='".$_SESSION['company']."';";
                                    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
                                    while($rowdist2 = mysql_fetch_assoc($rsdist2))
                                      {
                                      $emp_phone=$rowdist2['contact'];
                                      }
                                      if($emp_phone!='')
                                      {
                                //       echo    $user_api;
                                        $cu_msg = 'Hi Mr '.$rowdist2['name'].', Your Requested claim has been approved.Team-HR. '.$company_name; 
                                        sendsms_hr($emp_phone,$cu_msg,$user_api);  
                                      }
                              } 
                            
                           


                            } 
                        //---------------------------------End Send Sms FOR New Order-------------------------------



                            
				echo 1;
			}else{
            	echo 0;
            }
		}
	}else{
    	echo "You don't have permission of this page.";
    }
}
      function sendsms_hr($user_phone,$cu_msg,$user_api)
        {
           $number = urlencode($user_phone);
           $msg = urlencode($cu_msg); 
           $api = str_replace("[@number]",$number,$user_api);
           $api = str_replace("[@msg]",$msg,$api);

             $url2=$api;
           $aa=file_get_contents($url2);
        }
    

?>