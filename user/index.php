<?php 
include_once('chklogin.php');
if ($val==1)
{
    
    if($_SESSION['product_type']=='ERP'){
        include_once('menu/erp_dashboard.php');
    }else if($_SESSION['product_type']=='DESK'){
    	include_once('menu/desk_dashboard.php');
    } else if($_SESSION['product_type']=='TASK'){
    	include_once('menu/task_dashboard.php');
    }else if($_SESSION['product_type']=='SCM'){
        include_once('menu/scm_dashboard_user.php');
    } else{
       include_once('menu/crm_dashboard.php');  
    }
}

 ?>
    