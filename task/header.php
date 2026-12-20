<?php
/**************************************
 * Begin selecting currency of company
 **************************************/
//print_r($_SESSION);
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysqli_query($conn,$qry_currency) or die (mysqli_error($conn));
$row_currency = mysqli_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
/**************************************
 * End selecting currency of company
 **************************************/
//if($_SERVER['HTTP_HOST']=='app.goodpickborg.in')

if($_SESSION['product_type']=='ERP'){
    // include_once('../menu/accounts_header.php');
    if($_SESSION['level'] =='user'){
        include_once('../admin/menu/erp.php');  
    }else{
       include_once('../admin/menu/erp.php');  
    }
}else if($_SESSION['product_type']=='TASK'){
    /*if($_SESSION['level'] =='user'){
        include_once('../user/menu/task.php');  
    }else{
       include_once('../admin/menu/task.php');  
    }*/
    include_once('../user/menu/task.php');
}else{
   include_once('../admin/menu/crm.php');  
}


 
function get_user_sno($user_id,$company_name,$conn){
    $userid='';
     $qryuser="select name from user where userid='".$user_id."' and company='".$company_name."'";
    $rsuser1 = mysqli_query($conn,$qryuser) or die (mysqli_error($conn));
    $rsuser = mysqli_fetch_assoc($rsuser1);
//    $userid = "'".$rsuser['sno']."'";
     $qryuser="select name,sno from user where manager='".$rsuser['name']."' and company='".$company_name."'";
    $rsuser = mysqli_query($qryuser) or die (mysqli_error($conn));
    while($rowuser = mysqli_fetch_array($rsuser))
    {
        $i=1;
        
        if($i=1)
        {
        $userid = "'".$rowuser['sno']."'";
        $manager2 = "'".$rowuser['name']."'";
        }
        else{
        $manager2 .= ','."'".$rowuser['name']."'";
        $userid .= ','."'".$rowuser['sno']."'";
        }
    $i++;
    }
    $rowuser_no = mysqli_num_rows($rsuser);
    if(isset($manager2))
    {
        $qryuser1="select name,sno from user where manager IN (".$manager2.") and company='".$company_name."'";
        $rsuser1 = mysqli_query($conn,$qryuser1) or die (mysqli_error($conn));
        while($rowuser1 = mysqli_fetch_array($rsuser1))
        {
            $userid .= ','."'".$rowuser1['sno']."'";
        }
    }
    return $userid;
}
function get_user_sno_1($user_id,$company_name,$conn){
    $qryuser="select name,sno from user where userid='".$user_id."' and company='".$company_name."'";
    $rsuser1 = mysqli_query($conn,$qryuser) or die (mysqli_error($conn));
    $rsuser = mysqli_fetch_assoc($rsuser1);
    $userid = "'".$rsuser['sno']."'";
    $qryuser="select name,sno from user where manager='".$rsuser['name']."' and company='".$company_name."'";
    $rsuser = mysqli_query($conn,$qryuser) or die (mysqli_error($conn));
    while($rowuser = mysqli_fetch_array($rsuser))
    {
        $i=1;
         $userid .= ','."'".$rowuser['sno']."'";
        if($i=1)
        {
        $manager2 = "'".$rowuser['name']."'";
        }
        else{
        $manager2 .= ','."'".$rowuser['name']."'";
       
        }
    $i++;
    }
    $rowuser_no = mysqli_num_rows($rsuser);
    if(isset($manager2))
    {
        $qryuser1="select name,sno from user where manager IN (".$manager2.") and company='".$company_name."'";
        $rsuser1 = mysqli_query($conn,$qryuser1) or die (mysqli_error($conn));
        while($rowuser1 = mysqli_fetch_array($rsuser1))
        {
            $userid .= ','."'".$rowuser1['sno']."'";
        }
    }
    return $userid;
}

 

   

 ?>
 <style>
	.module_menu img,.module_menu h4 {
	    margin-left:0;
	}
	.navbar-custom-menu>.navbar-nav>li>.dropdown-menu {
		padding-right:35px;
	}
 </style>