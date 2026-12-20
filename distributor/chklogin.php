<?php 
require_once('../config.php');
 // Connects to your Database 
function get_categoryname($product_id)
{
    $qry_product="select * from products where company='".$_SESSION['company']."'and sno='".$product_id."'";
    $rs_product = mysql_query($qry_product) or die (mysql_error($db));
    $product='';
    while($row_product = mysql_fetch_assoc($rs_product))
        {
        $product=$row_product['category'];
        }
   return $product; 
}
function get_product_name($product_id)
{
    $qry_product="select * from products where company='".$_SESSION['company']."'and sno='".$product_id."'";
    $rs_product = mysql_query($qry_product) or die (mysql_error($db));
    $product='';
    while($row_product = mysql_fetch_assoc($rs_product))
        {
        $product=$row_product['product'];
        }
   return $product; 
}
 $check = mysql_query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='distributor') limit 0,1")or die(mysql_error());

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
 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
    $val=1;
}
 }                               
                                
                                ?>


