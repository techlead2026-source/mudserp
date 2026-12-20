
<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/config.php');

 // Connects to your Database 
function get_user_name($id,$conn)
{
    $name='';
    $qry_name="select * from user where sno='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'] ?? '';  
    } 
    
    if( $name == ''){
        $qry_name="select * from customer where sno='".$id."'";
        $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
        if($rs_name)
        {
            $row_nam=mysqli_fetch_array($rs_name);   
            $name= $row_nam['name'] ?? '';  
        } 
    }
    echo $name;
}
function get_user_name_1($id,$conn)
{
    $name='';
    $qry_name="select * from user where userid='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    echo $name;
}
 $check = mysqli_query($db,"SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='admin' or level='admin_right' or level='user') limit 0,1")or die(mysqli_error());



 //Gives error if user dosen't exist

 $check2 = mysqli_num_rows($check);

 if ($check2 == 0) {

 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = mysqli_fetch_assoc( $check );

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != $info['password']) {
    //echo '1';
 //echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
	
	$moduleAccess = getModuleAccess($db, $_SESSION['lic_key']);
	$qry_exp = "select support_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = mysqli_query($db,$qry_exp);
	while($row_exp = mysqli_fetch_array($rs_exp))
	{
		$exp_date = $row_exp['support_exp'];
	}
	//echo $exp_date; die;
	if($exp_date >= date("Y-m-d"))
	{
	if(
    $exp_date >= date("Y-m-d") &&
    $info['support'] == 'yes' &&
    in_array('DESK', $moduleAccess)
){
		
		
		//============================code for account expiry==========================//
		
		$company_id = logged_userdata('company_id');
					$company_id_fixed = '404';
					$company_fixed = 'Goodpick Technologies Pvt Ltd';
					$user_company = logged_userdata('company');
					
					 $query_company = "SELECT name FROM customer WHERE customer_company_id = '".$company_id."' AND company = '$company_fixed' AND company_id = '$company_id_fixed' and invoice_type = 'Flat'";
					$rs_company = $conn->query($query_company); 
					$cur_date = date('Y-m-d');

					if ($rs_company && $rs_company->num_rows > 0) {
						$row_company = $rs_company->fetch_assoc(); 
						
						  $query_invoice = "SELECT * FROM proforma_sales WHERE customer = '".$row_company['name']."' and b_id = 0 AND company = '$company_fixed' AND p_date >= '2025-04-01' and due_date < '$cur_date' ORDER BY sno DESC"; 
						$rs_invoice = $conn->query($query_invoice);
						
						if ($rs_invoice) {
							while($row_invoice = $rs_invoice->fetch_assoc()){
								
								$total_credit = 0;
								$query_bank_trans = "SELECT * FROM bank_trans WHERE name = '".$row_company['name']."' AND company = '$company_fixed' AND company_id = '$company_id_fixed' and pi_id = '".$row_invoice['invoice']."' ORDER BY sno ";
								$rs_bank_trans = $conn->query($query_bank_trans);
								if ($rs_invoice) {
									while($row_bank_trans = $rs_bank_trans->fetch_assoc()){
										$total_credit += $row_bank_trans['credit'];
									}
									if($total_credit < $row_invoice['total']){
										if(logged_userdata('level') == 'admin' || logged_userdata('level') == 'admin_right'){
										echo '<script>window.location.href = "'.ADMIN_URL.'/account_expired.php";</script>';
										exit; 
										}else{
											echo "<script language=javascript>alert('Your Account is disabled, Please Contact Administrator');history.back();</script>";
										}
									}
								} else {
									// echo "Bank Trans Query Error: " . $conn->error;
								}
							}
						} else {
							// echo "Invoice Query Error: " . $conn->error;
						}
					} else {
						// echo "Company Query Error: " . $conn->error;
					}
					
		//============================code for account expiry==========================//
    $val=1;
		if($info['esc_lvl']==5)
		{
			$user_department='%%';
		}
		else{
			$user_department=$info['department'];
		}

		if($info['esc_lvl']==5)
		{
			$user_esc_lvl='%%';
		}
		elseif($info['esc_lvl']==0)
		{
			$user_esc_lvl='Not Set';
		}
		else{
			$user_esc_lvl=$info['esc_lvl'];
		}
	}
	else{
		echo "<script language=javascript>alert('Access to this module is disabled . Pls contact Administrator.');history.back();</script>";
		}
	}
	else {
		echo '<script>alert ("Sorry!! Plz buy license for this service.");history.back();</script>';
	}
}
 }                               
                                
                                ?>


