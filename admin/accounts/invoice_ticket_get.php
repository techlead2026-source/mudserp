<?php
    include_once('chklogin.php');
  if ($val==1){
    // $q = $_REQUEST['q'];
$ser='<option value="">Select Tciket </option>';

    $customer_id = $_REQUEST['customer_id'];
$qrypro="select email,name from customer where sno='".$customer_id."' and company='".$_SESSION['company']."'";
$rspro = mysql_query($qrypro) or die (mysql_error($db));
$rowpro = mysql_fetch_assoc($rspro);

// print_r($rowpro);

    $queryck="select * from support_tktdetails where cust_id = '".$rowpro['email']."' and company_id= '".$_SESSION['company_id']."' ";

    // print_r($queryck);

    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
   while($rowpro = mysql_fetch_assoc($rstrans))
{
        $ser.='<option value="'.$rowpro['tkt_id'].'">'.$rowpro['tkt_id'].'</option>';
} 
// echo $ser;


$ser1='<option value="">Select AMC </option>';


    $queryck="select * from contract where distributor = '".$rowpro['name']."' and company= '".$_SESSION['company']."' ";

    // print_r($queryck);

    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
   while($rowpro = mysql_fetch_assoc($rstrans))
{
        $ser1.='<option value="'.$rowpro['sno'].'">'.$rowpro['sno'].'</option>';
} 


$data = ["ticket"=>$ser,"amc"=>$ser1];
echo json_encode($data);


// print_r($sh);
  }
?>