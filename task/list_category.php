<?php
require_once('../config.php');
header("Content-Type: application/json;charset=utf-8");   
$dat='';
$msg='Error';
if($_REQUEST['c_type'] =='list'){
      $qrytransv="select * from task_category where company_id='".$_SESSION['company_id']."'";
	 
    $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
    $rowre = mysqli_fetch_assoc($rstransv); 
    if($rowre){
        $df =  json_decode($rowre['category']);
        foreach($df as $re)
        {
            $dat .="<option value='$re'>$re</option>";
        }
    }
    $msg ='task Added';
}else{
    $qrytransv="select * from task_category where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
    $rowre = mysqli_fetch_assoc($rstransv); 
    $comp_id =$_SESSION['company_id'];
    if($rowre){
        $df =  json_decode($rowre['category']);
        foreach($df as $re)
        {
           $da[]=$re;
        }
        $da[]=$_REQUEST['category'];
        $da1 =array_unique($da);
        $custom_data =json_encode($da1); 
        $query1="update task_category set category='".$custom_data."' where company_id='".$comp_id."'";   
        $rstran = mysqli_query($db,$query1) or die (mysqli_error($db));  
    }else{
        $custom[]=$_REQUEST['category'];
        if($custom){
         $custom_data =json_encode($custom); 
         $query ="INSERT INTO task_category (category,company_id)
VALUES ('$custom_data', $comp_id)"; 
          $rstran = mysqli_query($db,$query) or die (mysqli_error($db));  
        }
    }
    $df =  json_decode($custom_data);
    foreach($df as $re)
    {
        $dat .="<option value='$re'>$re</option>";
    }
}
 $json =array('cat'=>$msg,'cat_msg'=>$dat);
// $json =array('cat'=>'FALSE','cat_msg'=>$dat);
 
  echo json_encode($json); 
