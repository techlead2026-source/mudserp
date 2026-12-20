
<?php 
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
    
    if( $name == ''){
        $qry_name="select * from customer where sno='".$id."'";
        $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
        if($rs_name)
        {
            $row_nam=mysqli_fetch_array($rs_name);   
            $name= $row_nam['name'];  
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
 $check = mysql_query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='admin' or level='admin_right') limit 0,1")or die(mysql_error());



 //Gives error if user dosen't exist

 $check2 = mysql_num_rows($check);

 if ($check2 == 0) {

 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = mysql_fetch_assoc( $check );

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != md5($info['password'])) {
    //echo '1';
 //echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
	$qry_exp = "select acc_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = mysql_query($qry_exp,$db);
	while($row_exp = mysql_fetch_array($rs_exp))
	{
		$exp_date = $row_exp['acc_exp'];
	}
	if($exp_date > date("Y-m-d"))
	{
	if($info['research']=='yes')
	{
    $val=1;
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


