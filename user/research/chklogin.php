<?php 
//require('config.php');
require_once('../config.php');
// Connects to your Database 
function get_user_name($id,$conn)
{
    $name='';
     $qry_name="select * from user where sno='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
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
$check = $conn->query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and level='user' limit 0,1");
print_r($check);
die;
//Gives error if user dosen't exist

$check2 = $check->num_rows;
if ($check2 == 0) {

echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = $check->fetch_assoc();

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != md5($info['password'])) {
    //echo '1';
 //echo "<script language=javascript>alert('incorrect username/password')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
	$qry_exp = "select support_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = $conn->query($qry_exp);
	while($row_exp = $rs_exp->fetch_assoc())
	{
		$exp_date = $row_exp['support_exp'];
	}
	if($exp_date > date("Y-m-d"))
	{
	if($info['research']=='yes')
	{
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
	echo "<script language=javascript>alert('Your Account is disabled, Please Contact Administrator');history.back();</script>";
	}
	}
	else {
	echo '<script>alert ("Sorry!! Plz buy license for this service.");history.back();</script>';
	}
    }
 }                                
                                
?>


