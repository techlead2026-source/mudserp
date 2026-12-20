<?php 
include_once('chklogin.php');
if ($val==1){
	//    echo "KKRRR".$_SESSION['red_url'];
    /*if($_SESSION['product_type']=='ERP'){
        include_once('menu/erp_dashboard.php');
    }else{
       include_once('menu/crm_dashboard.php');  
    }*/


    if($_SESSION['product_type']=='ERP'){
		if(logged_userdata('level') == 'admin'){
			include_once('menu/erp_dashboard.php');
		}else{
			include_once('../user/menu/erp_dashboard.php');
		}
			
    }else if($_SESSION['product_type']=='DESK'){
    	include_once('menu/desk_dashboard.php');
    }else if($_SESSION['product_type']=='TASK'){
        include_once('../user/menu/task_dashboard.php');
        //include_once('menu/task_dashboard.php');
    }else if($_SESSION['product_type']=='SCM'){
        include_once('../user/menu/scm_dashboard.php');
    }else{
       include_once('menu/crm_dashboard.php');  
    }
}

 ?>