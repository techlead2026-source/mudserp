<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
  
	  include_once 'chklogin.php';
	if (isset($_POST['submit_category'])){ 
	
	
       
        $custom =$_REQUEST['custom'];

        
        $qrycat="select category from task_category where company_id='".$_SESSION['company_id']."'";
        $rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
        while($row_cat = mysqli_fetch_assoc($rscat)){
          $old_status_data = $row_cat['category'];
        }
        $old_status_data = str_replace('[', '', $old_status_data);
        $old_status_data = str_replace(']', '', $old_status_data);
        $old_status_data = str_replace('"', '', $old_status_data);
        $old_status_data = explode(",",$old_status_data);

        $arr_dffs = array_diff($custom, $old_status_data);
        $array_merge = array_merge($arr_dffs, $old_status_data);

        if( php8_count($arr_dffs) > 0){
          ##$custom = array_unique($array_merge);
          $custom = $custom;
        } else {
          $custom = $custom;
        }
        
        if($custom){
             $custom_data =json_encode($custom);
        }else{
            $custom_data='';
        }

        
        $comp_id =$_SESSION['company_id']; 
        $qrycat="select * from task_category where company_id='".$_SESSION['company_id']."'";
        $rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
        $rowre = mysqli_fetch_assoc($rscat); 
        if($rowre){
          $query="update task_category set category='".$custom_data."' where company_id='".$comp_id."'";   
        }else{
           $query ="INSERT INTO task_category (category,company_id) VALUES ('$custom_data', $comp_id)"; 
        }
        $rstran = mysqli_query($db,$query) or die (mysqli_error($db));

        print'<script>alert ("Category Update Successfully");</script>';  
        print'<script>window.location="add_task.php?p=1";</script>';
    }
     
	?>