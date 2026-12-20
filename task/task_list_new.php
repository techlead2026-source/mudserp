
<!DOCTYPE html>
<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include_once('chklogin.php');
if ($val==1)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/My To Do Task Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      


   
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
    $emp_array=[];
    $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    }
    //    $a=array("a"=>"red","b"=>"green","c"=>"blue");
    //    print_r($a);
    //    print_r($emp_array);
 ?>
 
 <style>
  #hideshow {
    display: none; 
}

#close_window{
				display:none;
			}
			@media screen and (max-width: 700px) {
    #close_window {
        display: inline-block; /* 'block' can stretch the button full width */
        margin-right: 10px;
        margin-top: 3px;
        width: auto;
        white-space: nowrap;

   margin-bottom:15px;
        padding: 10px 12px !important;
        line-height: 1.42857143 !important;
        font-size: 14px;
        vertical-align: middle;
    }
}

.content-header{
		margin-top:-30px !important;
		
	}

@media only screen and (max-width: 900px) {
	
	.content-header{
		margin-top:20px !important;
		
	}
}

 </style>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"> My To Do Task</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>My To Do Task</h1>
		 <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
		
        <?php
        if(isset($_GET['s_id']) && $_GET['s_id']!=''){
            ?>
            &nbsp;&nbsp;<strong> <a href="<?php echo SITE_URL.'user/support/edit_ticket.php?id='.$_GET['s_id']?>"> ( Ticket ID : <?php echo $_GET['s_id'];?> ) </a></strong>
            <?php
            
        }
        ?>
		
		 <?php
        if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
            ?>
            &nbsp;&nbsp;<strong> <a href="<?php echo SITE_URL.'user/support/edit_ticket.php?id='.$_GET['u_s_id']?>"> ( Ticket ID : <?php echo $_GET['u_s_id'];?> ) </a></strong>
            <?php
            
        }
        ?>
		<?php
        if(isset($_GET['l_id']) && $_GET['l_id']!=''){
            ?>
            &nbsp;&nbsp;<strong> ( Sales ID : <?php echo $_GET['l_id'];?> ) </strong>
            <?php
            
        }
        ?>
        <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
               <!-- <form class="form-inline" method='get' action='task_list.php?p=1'
                    style="float:right; padding-right:30px;">
                    <div class="form-group">
                        <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;"
                            placeholder="Search by Keyword">
                        <input type="hidden" name="p" value="1">
                        <?php
                            if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                            ?>
                                <input type="hidden" name="s_id" value="<?php echo $_GET['s_id'];?>">
                            <?php
                            }
                        ?>
						
						 <?php
                            if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
                            ?>
                                <input type="hidden" name="s_id" value="<?php echo $_GET['u_s_id'];?>">
                            <?php
                            }
                        ?>
                    </div>
                    <div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                </form>-->
            </li>
            <li class="cus-btn"><a href="checklist-task1.php"><i class="fa fa-plus"></i></a></li>
			<?php
			if($_SESSION['level'] == 'admin'){
				
				?>
            <li class="">
                <form action="download_task.php" method="get">
				<input type="hidden" name="keywords" value="<?php echo $_GET['keywords']; ?>">
                        <input type="hidden" name="search_user_id" value="<?php echo $_GET['search_user_id']; ?>">
						 <input type="hidden" name="search_creator_id" value="<?php echo $_GET['search_creator_id']; ?>">
						  <input type="hidden" name="search_category_id" value="<?php echo $_GET['search_category_id']; ?>">
						  <input type="hidden" name="search_status_id" value="<?php echo $_GET['search_status_id']; ?>">
						  <input type="hidden" name="customers" value="<?php echo $_GET['customers']; ?>">
						   <input type="hidden" name="search_deadline" value="<?php echo $_GET['search_deadline']; ?>">
						   <input type="hidden" name="start_date" value="<?php echo $_GET['start_date']; ?>">
						   <input type="hidden" name="end_date" value="<?php echo $_GET['end_date']; ?>">
                    <button type="submit" class="dow-btn" value="Export Task Details"><i
                            class="fa fa-download"></i></button>
                </form>
            </li>
			<?php 
			}
			?>
			 <li class="cus-btn"><a id="open_srch" style=""><i class="fa fa-search"></i></a></li>
           
	
        </ul>
    </section>
	
	<?php 
	
	 if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'task_listss'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'task_listss' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','task_listss', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('task_list.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'task_listss'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>

    <section class="tab-info" id="hideshow">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?php
                    if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                        $url = 'task_list.php?p=1&s_id='.$_GET['s_id'];
                    }else if(isset($_GET['u_s_id']) && $_GET['u_s_id']!='') {
    $url = 'task_list.php?p=1&u_s_id='.$_GET['u_s_id'];
}
else{
                        $url = 'task_list.php?p=1';
                    }
                    ?>
                    <form class="mart15" method="get" action="<?php echo $url;?>">
                        <input type="hidden" name="p" value="<?=$_GET['p'];?>">
						<div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keywords" class="form-control" placeholder="Keywords">
                </div>
              </div>
							<?php if( in_array('1', $searchFiels)){ ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius selects2" name="search_user_id">
                                    <option value=""> - Select Assignee - </option>
                                    <?php 
                                          //$search_user_id = $_GET['search_user_id'];
                                          $qrytra="select sno,display_username from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
                                          $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                                          while($rst = mysqli_fetch_assoc($rstr))
                                          {
                                              $selected = '';
                                              /*if($search_user_id==$rst['sno']){
                                                  $selected = 'selected';
                                              }*/
                                              ?>
                                            <option value="<?php echo $rst['sno']; ?>" <?php echo $selected; ?>>
                                                <?php echo $rst['display_username']; ?></option>
                                            <?php
                                          }
                                          ?>
                                </select>
                            </div>
                        </div>
						<?php }?>

				<?php if( in_array('2', $searchFiels)){ ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius selects2" name="search_creator_id">
                                    <option value=""> - Select Creator - </option>
                                    <?php 
                                      //$search_creator_id = $_GET['search_creator_id'];
                                      $qrytra="select sno,display_username from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
                                      $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                                      while($rst = mysqli_fetch_assoc($rstr))
                                      {
                                            $selected = '';
                                            /*if($search_creator_id==$rst['sno']){
                                              $selected = 'selected';
                                            }*/
                                            ?>
                                            <option value="<?php echo $rst['sno']; ?>" <?php echo $selected; ?>>
                                                <?php echo $rst['display_username']; ?></option>  
                                            <?php
                                      }
                                      ?>
                                </select>
                            </div>
                        </div>
					<?php }?>
						
						
							<?php if( in_array('3', $searchFiels)){ ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select class="form-control no-border-radius selects2" name="search_category_id"  id="">
                                                <option value="">Select Category</option>
												
                                            <?php
                                            $dat="";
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
    echo $dat;
    ?>
                                          </select>
                                </select>
                            </div>
                        </div>
						<?php }?>

								<?php if( in_array('4', $searchFiels)){ ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius selects2" name="search_status_id">
                                    <option selected disabled> - Select Status - </option>
                                    <option value="New Open"> New Open </option>
                                    <option value="In Progress"> In Progress </option>
									<option value="Pending Task">Pending Task </option>
                                    <option value="Outsource Task"> Outsource Task </option>
                                    <option value="Completed"> Completed </option>
                                    <option value="Hold"> Hold </option>
                                    <option value="Vendor Pending"> Vendor Pending </option>
                                    <option value="Approval Pending"> Approval Pending </option>
                                    <option value="Terminated"> Terminated </option>
                                    <option value="Still Pending"> Still Pending </option>
									 <option value="Technically Done">Technically Done</option>
                                </select>
                            </div>
                        </div>
						<?php }?>
								 <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <select id="" class="form-control no-border-radius selects2" name="task_type">
                                    <option selected disabled> - Task Type - </option>
									
                                    <?php
                                            $qrytra_task_type =
                                                "select distinct(task_type_new) from task_content where company_id='" .
                                                $_SESSION["company_id"] .
                                                "' and task_type_new IS NOT NULL";
                                            ($rstr_tasktype = mysqli_query($db,$qrytra_task_type)) or
                                                die(mysqli_error($db));
                                            //$assign='';
                                            while (
                                                $rst_tasktype = mysqli_fetch_assoc($rstr_tasktype)
                                            ) { ?>
                                                    <option value="<?php echo $rst_tasktype[
                                                        "task_type_new"
                                                    ]; ?>"><?php echo $rst_tasktype[
    "task_type_new"
]; ?></option>
                                                <?php }?>
                                    
                                </select>
                            </div>
                        </div>
						<?php if( in_array('6', $searchFiels)){ ?>
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select  class="form-control no-border-radius selects2" name="customers">
                                <option selected disabled>Select Customer</option>
                                               
                                            <?php
                                            $qrytra =
                                                "select distinct(cust_id) from task_content where company_id='" .
                                                $_SESSION["company_id"] .
                                                "' AND cust_id <> ''  AND cust_id NOT REGEXP '^[0-9]+$' ORDER BY cust_id ASC";
                                            ($rstr = mysqli_query($db,$qrytra)) or
                                                die(mysqli_error($db));
                                            //$assign='';
                                            while (
                                                $rst = mysqli_fetch_assoc($rstr)
                                            ) { ?>
                                                    <option value="<?php echo $rst[
                                                        "cust_id"
                                                    ]; ?>"><?php echo $rst[
    "cust_id"
]; ?></option>
                                                <?php }
                                            ?>
                                            </select>
                            </div>
                        </div>
						<?php } ?>
						
						
						<?php if( in_array('5', $searchFiels)){ ?>
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <!-- <input type="text" name="search_deadline" value="" class="form-control no-border-radius" placeholder="Seach by deadline"> -->
                                <select id="search_deadline" class="form-control no-border-radius selects2" name="search_deadline">
                                    <option value=""> - Select Deadline - </option>
                                    <option value="Today"> Today </option>
                                    <option value="Ongoing"> Ongoing </option>
                                    <option value="ASAP"> ASAP </option>
                                    <option value="Custom Date"> Custom Date </option>
                                </select>
                            </div>
                        </div>
					<?php }?>
					
						<div class="col-md-2 no-padding-left hide display_date">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="start_date" id="start_date" autocomplete="off" placeholder="Start Deadline Date">
                            </div>
                        </div>
                         <div class="col-md-2 no-padding-left hide display_date">
                            <div class="form-group">
                                <input class="form-control no-border-radius" type="text" name="end_date" id="end_date" autocomplete="off" placeholder="End Deadline Date">
                            </div>
                        </div>
						
                        
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="search">Search</button>
                            
                        
                    </form>
					
					<form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
					
					  <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>>Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>>Creator</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Category</label></li>
					      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>>Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Deadline</label></li>
					  <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Customer</label></li>
                  
                    
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
				</div>
				</div>
                </div>
            </div>
        </div>
    </section>

    <?php
        if(isset($_SESSION['success']) && $_SESSION['success']!=""){
			
        ?>
        <!--<div class="col-md-12 success_alert">
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];?>
            </div>
        </div>-->
		<?php
          unset($_SESSION['success']);
        }
		
		$search_keyword = $_REQUEST["keyword"];
		$search_flexible = str_replace(' ', '%', $search_keyword);
		$search_keywords = $_REQUEST["keywords"]; 
		$search_flexibles = str_replace(' ', '%', $search_keywords);


		$s_id = "";
		$u_s_id = "";

        $user_sno =$_SESSION['user_sno'];
		// $user_id = "";
		// if ($user_sno) {
		// $user_id =
		// "(add_by='" .
		// $user_sno .
		// "' OR FIND_IN_SET('" .
		// $user_sno .
		// "',emp_id) ) and";
		// }
	
	
        $user_id="FIND_IN_SET('".$user_sno."',emp_id) and ";
        if(isset($_GET['s_id']) && $_GET['s_id']!=''){
            $s_id="ticket_id='".$_GET['s_id']."' and ";
        }
		
		if(isset($_GET['l_id']) && $_GET['l_id']!=''){
            $s_id="tid='".$_GET['l_id']."' and ";
        }
		
		if(isset($_GET['o_id']) && $_GET['o_id']!=''){
            $s_id="order_id='".$_GET['o_id']."' and ";
        }
		
		
		if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
            $u_s_id="ticket_id='".$_GET['u_s_id']."' and ";
        }
        if (isset($_REQUEST['c_search'])) {
            if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                $s_id="ticket_id='".$_GET['s_id']."' and ";
            }
			if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
            $u_s_id="ticket_id='".$_GET['u_s_id']."' and ";
        }
            //$s_id=" sno='".$_GET['keyword']."' and ";
            $erer='';
            $key_data=$_REQUEST['keyword'];
            $search_user_id=$_REQUEST['search_user_id'];
            $seach_by_user = '';
            if(!empty($search_user_id)){
              $seach_by_user .="and FIND_IN_SET('".$search_user_id."',emp_id) ";
            }
            if($key_data){
            $erer .=" or category like '%".$key_data."%'";
            }
            ###$agg="where (sno like '%".$_REQUEST['keyword']."%' or task like '%".$_REQUEST['keyword']."%' or status like '%". $_REQUEST['keyword']."%' or content like '%".$_REQUEST['keyword']."%' $erer) and $s_id $user_id company_id='".$_SESSION['company_id'];
            if($_SESSION['level'] == 'admin'){
                $agg="where (sno like '%".$search_flexible."%' or task like '%".$search_flexible."%' or status like '%". $search_flexible."%' or content like '%".$search_flexible."%' $erer) and $s_id company_id='".$_SESSION['company_id'];
            } else {
                $agg="where (sno like '%".$search_flexible."%'  or task like '%".$search_flexible."%' or status like '%". $search_flexible."%' or category like '%". $search_flexible."%' or cust_id like '%". $search_flexible."%'  or content like '%".$search_flexible."%' $erer) and $s_id $user_id company_id='".$_SESSION['company_id'];
            }
        } else if(isset($_GET['search'])){
            if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                $s_id=" and ticket_id='".$_GET['s_id']."'";
            }
			if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=''){
            $u_s_id="ticket_id='".$_GET['u_s_id']."'";
        }
            $search_user_id=$_REQUEST['search_user_id'];
            $search_creator_id=$_REQUEST['search_creator_id'];
            $search_category_id=$_REQUEST['search_category_id'];
            $search_status_id=$_REQUEST['search_status_id'];
            $search_deadline=$_REQUEST['search_deadline'];
            $customers = $_REQUEST["customers"];
            $task_type = $_REQUEST["task_type"];
			
			if($_GET['keywords']){
			$query.=" and (task_content.sno like '%".$search_flexibles."%' or task like '%". $search_flexibles."%' or task_content.status like '%".$search_flexibles."%' or category like '%".$search_flexibles."%' or cust_id like '%".$search_flexibles."%' or content like '%".$search_flexibles."%')"; 
						
		}
			

           
            if (isset($search_creator_id) && $search_creator_id!="" && !is_null($search_creator_id))  
            {  
                $query .= "and add_by = '".$_REQUEST['search_creator_id']."' ";   
            }
            if (isset($search_category_id) && $search_category_id!="" && !is_null($search_category_id))  
            {  
                $query .= "and category like '%".$_REQUEST['search_category_id']."%' ";
            }
			if (isset($customers) && $customers!='%%') {
            $query .=
                "and cust_id like '%" . $_REQUEST["customers"] . "%' ";
        }
		
		if (isset($task_type)) {
            $query .=
                "and task_type_new like '%" . $_REQUEST["task_type"] . "%' ";
        }
		
		 if (isset($_REQUEST['search_status_id']) && $_REQUEST['search_status_id'] != '') {

    $search_status_id = $_REQUEST['search_status_id'];
		 if ($search_status_id == 'Pending Task') {
        $query .= " AND task_content.status IN ('In Progress', 'Outsource Task', 'Hold', 'Vendor Pending', 'Approval Pending', 'Still Pending') ";
    } else {
        $query .= " AND task_content.status LIKE '%" . mysqli_real_escape_string($conn, $search_status_id) . "%' ";
    }
	}
		
            
            if (isset($search_deadline) && $search_deadline!="" && !is_null($search_deadline))  
            {  
                if($search_deadline=='Ongoing' || $search_deadline=='ASAP' || $search_deadline=='Today'){
                    $query .= "and com_date like '%".$_REQUEST['search_deadline']."%' ";
                }else{
                    //$query .= "and com_date like '%Custom Date%' and com_data like '%".$_REQUEST['search_deadline']."%' ";
                    //$query .= "and ( com_data BETWEEN '".$_REQUEST['start_date']."' AND '".$_REQUEST['end_date']."' )";
                    $query .= "and ( com_data BETWEEN '".date("Y-m-d 00:00:00", strtotime($_REQUEST['start_date']))."%' AND '".date("Y-m-d 23:59:00", strtotime($_REQUEST['end_date']))."%' )";
                }
            } 
			
			if ($search_user_id) {
                      $query.=" and FIND_IN_SET('".$search_user_id."',emp_id)";
                      # code...
                  } 

					

			 				  
            ###$agg="where 1 $s_id $query and $user_id company_id='".$_SESSION['company_id'];
            //echo "@@".$agg; die;
            if($_SESSION['level'] == 'admin'){
                $agg="where 1 $u_s_id $s_id $query and $user_id task_content.company_id='".$_SESSION['company_id'];
            } else {
                $agg="where 1 $u_s_id $s_id $query and $user_id task_content.company_id='".$_SESSION['company_id'];
            }
        } else {

            if($_SESSION['level'] == 'admin'){
                $agg = "where $u_s_id $s_id $user_id task_content.company_id='".$_SESSION['company_id'];
            } else {
                $agg = "where $u_s_id $s_id $user_id task_content.company_id='".$_SESSION['company_id'];
            }
        }

        //$qrytrans = "select * from task_content ".$agg."' order by task_update_at";
         $qrytrans = "select * from task_content ".$agg."'";
		// print_r($qrytrans );
		
        //echo "@@@".$qrytrans;
        $result1=  mysqli_query($db,$qrytrans);   
        $total_cus=  mysqli_num_rows($result1);
    ?>
	
<style>
@media only screen and (max-width: 768px) {
.search_icon {
	right: 85px;
}

}

		
						/* Default behavior for larger devices */
.box-body.table-scrollable {
    white-space: normal;
}

/* Apply white-space: nowrap on small devices */
@media (max-width: 768px) {
    .box-body.table-scrollable {
        white-space: nowrap;
    }
}

						
</style>

<?php 

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);     

  $qrytrans = "SELECT task_content.*, 
                    task_timer_history.status AS timer_status,
                    task_timer_history.start_time AS start_time, 
                    task_timer_history.end_time AS end_time, 
                
                    (SELECT SUM(total_second) 
                     FROM task_timer_history 
                     WHERE task_id = task_content.sno) AS total_seconds 
             FROM task_content 
             LEFT JOIN task_timer_history 
             ON task_content.sno = task_timer_history.task_id
             " . $agg . "' GROUP BY task_content.sno"; 

$result1 = mysqli_query($db, $qrytrans);
$total_cus = mysqli_num_rows($result1);
$total_seconds = 0;

while ($total_secc = mysqli_fetch_array($result1)) {
    $total_seconds += $total_secc['total_seconds'];
}

$total_time = gmdate("H:i:s", $total_seconds);


?>

    <div class="clearfix"></div>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12"  style="margin-top: 25px;">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>
                            <h3 class="box-title">My To Do Task</h3>
                            <div class="caption pull-right" style="font-size: 18px;">
							 <div class="caption pull-right" style="font-size: 18px; margin-left:15px">
                                Total Time: <?php echo $total_time; 
								
								
								?>
                            </div>
                                Total Records: <?php echo $total_cus; ?>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body table-scrollable" style="overflow-x:scroll;">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Task ID</th>
                                        <th style="width:15%">Task Headline</th>
                                        <!--<th>Attachment</th>-->
                                        <th>Category</th>
                                        <th>Creator</th>
                                        <th>Customer</th>
                                        <th>Assignee</th>
                                        <th>Create Date</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Ageing (in Days)</th>
                                        <th>Task Type</th>
                                        <th style="width:8%">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-same">

                                <?php
                                    //  echo $_SESSION['user'] ;             
                                    // if(($_SESSION['level'] =='admin') || ($_SESSION['level'] =='admin_right')) { 
                                    // $user_id='';
                                    //  }else{
                                    //  $user_sno =$_SESSION['user_sno'];
                                    //   $user_id =$_SESSION['user_id'];
                                    //  $company_name =$_SESSION['company'];
                                    //   $userid= get_user_sno($user_id,$company_name,$db);
                                    //$user_id="emp_id=$user_sno and ";
                                    ////   $user_id="emp_id IN (".$userid.") and";
                                    // }  
                                    
                                    $a = mysqli_num_rows($result1);
                                    $max = ceil($a / 15);
                                    if (isset($_GET['p'])) {
                                        if ($_GET['p'] < 1) {
                                            $p = 1;
                                        } else {
                                            $p = $_REQUEST['p'];
                                        }
                                    } else {
                                        $p = 1;
                                    }

                                    if ($p >= $max) {
                                        if ($p == 1) {
                                            $q = $r = 1;
                                        } else {
                                            $q = $p - 1;
                                            $r = $p;
                                        }
                                    } elseif ($p == "1") {
                                        $q = $p;
                                        $r = $p;
                                    } else {
                                        $q = $p - 1;
                                        $r = $p;
                                    }

                                    $s = ($p - 1) * 15;
                                    $t = ($r * 15);

                               $qrytrans = "select * from task_content ".$agg."' order by task_update_at desc limit $s,15";   
                                    $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));

                                    $i=1; 
                                    $o=0;
                                    while ($rowtrans = mysqli_fetch_array($rstrans))
                                    {
										
										$create_Date = formatDateByCompany($rowtrans['add_date']);
		$hasTime = (date('H:i:s', strtotime($rowtrans['add_date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $create_Date)) {
    $create_Date .= ' ' . date('H:i:s', strtotime($rowtrans['add_date']));
}

                                        $user_list = '';
                                        $task_sno = base64_encode($rowtrans['sno']);
                              if (
                                        $rowtrans["com_date"] == "Custom Date"
                                    ) {
                                        
										
										$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}

                                    }
									else if($rowtrans["com_date"] == "Today"){
									 $da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else if($rowtrans["com_date"] == "ASAP"){
									$da_c = formatDateByCompany($rowtrans["com_data"]);
		$hasTime = (date('H:i:s', strtotime($rowtrans["com_data"])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $da_c)) {
    $da_c .= ' ' . date('H:i:s', strtotime($rowtrans['com_data']));
}
									}
									else{
									 $da_c = $rowtrans["com_date"];	
									}
                                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                        $emp_name1 =$rowtrans['emp_id'];                           
                                        $emp_name_1 =$rowtrans['add_by'];                           
                                        $emp_name_ =array_search($emp_name_1,$emp_array);
                                        $emp_name =array_search($emp_name1,$emp_array);
                                        $a_down_link='&nbsp;&nbsp;&nbsp;';
                          $user_id_arr = explode(",", $emp_name1);
$full_user_list = "<ul class='assignee_pad'>";
$normal_user_list = "<ul class='assignee_pad'>";

if (is_array($user_id_arr)) {
    $count = 0;
    foreach ($user_id_arr as $user_id) {
        $display_name = get_display_username_by_id($user_id);
        $display_name = mb_substr($display_name, 0, 15);

        
        $full_user_list .= "<li>" . $display_name . "</li>";

       
        if ($count < 2) {
            $normal_user_list .= "<li>" . $display_name . "</li>";
        }

        $count++;
    }

    $full_user_list .= "</ul>";
    $normal_user_list .= "</ul>";
}
                                       
                                        $sno = $rowtrans['sno'];
										
										//ageing calculation
										$task_add_date = $rowtrans['add_date'];
										$status = $rowtrans['status'];
										$completed_date = $rowtrans['completed_date'] ?? null; 

$task_add_date_dt = new DateTime($task_add_date);

if ($status !== 'Completed') {
    $end_date = new DateTime();
} else {
    $end_date = new DateTime($completed_date);
}

$interval = $end_date->diff($task_add_date_dt);
$ageing_days = $interval->days;
										
                                       if($rowtrans['task_file']) { 
                                           $link_file= "//".$_SERVER['HTTP_HOST']."/task_manage/".$rowtrans['task_file'];
                                           $a_down_link ="<a href='$link_file' download>Download</a>"; } 
                                           $tas =$rowtrans['task'];
										   if($rowtrans['task_type_new']=='Sales-Task'){
									$tas = '(Sales Task ' . $rowtrans['tid'] . ') - ' . $rowtrans["task"];
								}
								else if($rowtrans['task_type_new']=='Order-Task'){  
									$tas = '(Order Task ' . $rowtrans['order_id'] . ') - ' . $rowtrans["task"];
								}  
                                        echo '<tr id="row'.$i.'">';
                                        echo '<td>'.($s+1).'</td>';
                                        echo '<td>'.$sno.'</td>';
                                       ?>
<td style="color:blue">
 <div onclick="openInNewTab('view_task.php?sno=<?php echo $task_sno; ?>')" 
         style="cursor:pointer;">
    <div class="task-text" 
         data-full="<?php echo htmlspecialchars($tas); ?>" 
         style="font-size:16px; line-height:1.4;">
        <?php echo substr($tas, 0, 40); ?>...
    </div>
    </div>

    <a href="javascript:void(0);" 
       onclick="toggleTaskContent(this)" 
       class="text-primary task-toggle" 
       style="font-size:13px; text-decoration:underline; display:inline-block; margin-top:5px;">
       View More
    </a>
</td>










                                     <?php    
										
										//color code 
										
										if($status=='New Open'){
											$color='blue';
										}
										elseif($status=='In Progress'){
											$color='orange';
										}
										elseif($status=='Completed'){
											$color='green';
										}
										elseif($status=='Technically Done'){
											$color='green';
										}
										
										elseif($status=='Hold'){
											$color='#44B6AE';
										}
										
										elseif($status=='Outsource Task'){
											$color='grey';
										}
										elseif($status=='Vendor Pending'){
											$color='red';
										}
										elseif($status=='Terminated'){
											$color='red';
										}
										elseif($status=='Still Pending'){
											$color='red';
										}
										elseif($status=='Approval Pending'){
											$color='red';
										}
										elseif($status=='Completed'){
											$color='green';
										}
										else{
											$color='';
										}
										         
                                       echo "<td style='color: $color'><span data-toggle='tooltip' data-placement='left' title='".$rowtrans['category']."'>".substr($rowtrans['category'], 0, 15)."</span></td>";
echo "<td style='color: $color' data-placement='left' title='".display_usernamebyname($emp_name_)."'>".display_usernamebyname($emp_name_)."</td>";
if ($rowtrans['cust_id']) {
    echo "<td style='color: $color'>".$rowtrans['cust_id']."</td>";
} else {
    echo "<td style='color: $color'>Not Set.</td>";
}


$user_id_arr = explode(",", $emp_name1);

$full_user_list = "<ul class='assignee_pad'>";  // Full list HTML
$first_two_list = "<ul class='assignee_pad'>";  // First 2 HTML

if (is_array($user_id_arr)) {
    $count = 0;
    foreach ($user_id_arr as $user_id) {
        $display_name = get_display_username_by_id($user_id);
        $display_name = mb_substr($display_name, 0, 20);

        // Full list
        $full_user_list .= "<li>" . $display_name . "</li>";

        // First 2
        if ($count < 2) {
            $first_two_list .= "<li>" . $display_name . "</li>";
        }

        $count++;
    }
    $full_user_list .= "</ul>";
    $first_two_list .= "</ul>";
}
?>

<td style="color:<?php echo $color?>">
    <div class="assignee-container" 
         data-full="<?php echo htmlspecialchars($full_user_list); ?>" 
         data-short="<?php echo htmlspecialchars($first_two_list); ?>">
        <?php echo $first_two_list; ?>
    </div>

    <?php if(php8_count($user_id_arr) > 2) { ?>
        <a href="javascript:void(0);" 
           onclick="toggleAssignees(this)" 
           class="text-primary" 
           style="font-size:13px; text-decoration:underline; display:inline-block; margin-top:5px;">
           View More
        </a>
    <?php } ?>
</td>



<?php


echo "<td style='color: $color'>".$create_Date."</td>";
echo "<td style='color: $color' title='$da_c'>".substr($da_c, 0, 50)."</td>";
echo "<td style='color: $color;'>".$status."</td>";
echo "<td style='color: $color; text-align:center;'>".$ageing_days."</td>";
echo "<td style='color: $color; text-align:center;'>".$rowtrans['task_type_new']."</td>";
     




                                          ?>
                                        <?php
                                        if(isset($_GET['s_id']) && $_GET['s_id']!=''){
                                            $edit_url="edit_checklist_task.php?task_id=".$rowtrans['sno']."&r=task_list&u_s_id=".$_GET['s_id'];
                                        }else{
                                            $edit_url="edit_checklist_task.php?task_id=".$rowtrans['sno']."&r=task_list";
                                        }
                                      ?>
                                    <td style="width:105px;">
                                        <a style="margin-right:5px;" class="btn btn-default btn-xs"
											   href="javascript:void(0);" 
											   title="Track" 
											   onclick="openInNewTab('view_task.php?sno=<?php echo $task_sno; ?>')">
												<i class="fa fa-file-text"></i>
											</a>
											
											<?php 
											if($rowtrans['task_type']=='Yes'){
												$edit_url_1 = 'edit_checklist_task.php?task_id=' . $rowtrans['sno'];
												?>
											 <a href="javascript:void(0);" 
										   class="btn btn-default btn-xs" 
										   title="Edit" 
										onclick="openInNewTab('<?php echo $edit_url_1; ?>')">
										   <i class="fa fa-pencil"></i>
										</a> 
										<?php
										}
											else{
											?>
											
                                        <a href="javascript:void(0);" 
										   class="btn btn-default btn-xs" 
										   title="Edit" 
										onclick="openInNewTab('<?php echo $edit_url; ?>')">
										   <i class="fa fa-pencil"></i>
										</a>
											<?php } ?>
                                        <?php if(($_SESSION['level'] =='admin') || ($_SESSION['level'] =='admin_right')) { ?>
                                            <!-- <a
                                            onclick="return confirm('Are you sure you want to Remove?');"
                                            href='delete_task.php?sno=<?php echo $task_sno;?>'
                                            class="btn btn-default btn-xs"><i class="fa fa-trash"></i></a> -->

                                            <a href='javascript:void(0);' data-sno="<?php echo $task_sno; ?>" class="btn btn-default btn-xs remove_task" title="Delete"><i class="fa fa-trash"></i></a> 

                                            <!-- <a style="margin-right:5px;" class="btn btn-default btn-xs" href="log_task.php?sno=<?php echo $task_sno;?>" title="Task Log"><i class="fa fa-eye"></i></a> -->

                                        <?php } ?>
                                    </td>
                                    <?php

                                        echo '</tr>';
                                        $i++; ++$s;
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <div class="clearfix"></div>

                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-md-5 col-sm-12">
                                    <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                        <?php $start = $s + 1;
                                        if ($a > $start + 15) {
                                            $end = $start + 14;
                                        } else {
                                            $end = $a;
                                        } echo "Showing $start to $end of $a entries"; ?>
                                    </div>
                                </div>
                                <div class="col-md-7 col-sm-12">
                                    <div id="sample_1_paginate"
                                        class="dataTables_paginate paging_bootstrap_full_number">
                                        <ul style="visibility: visible;" class="pagination">
                                            <?php
                                              $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
                                              $pag = 'p=' . $_REQUEST['p'];
                                              $lop = $_REQUEST['p'] - 1;
                                              $pop = $_REQUEST['p'] + 1;
                                              $amla = 'p=' . $lop;
                                              $amlp = 'p=' . $pop;
                                              $frt = 'p=1';
                                              $lst = 'p=' . $max;

                                              echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                              if ($_REQUEST['p'] > 1) {

                                                  echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                                              }
                                              for ($i = 1; $i <= $max; $i++) {
                                                  if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
                                                      $pag = 'p=' . $_REQUEST['p'];
                                                      $aml = 'p=' . $i;
                                                      if ($i == $_REQUEST['p']) {
                                                          $active = 'active';
                                                      } else {
                                                          $active = '';
                                                      }
                                                      echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
                                                      echo $i;

                                                      echo "</a></li>";
                                                  }
                                              }

                                              if ($_REQUEST['p'] < $max) {
                                                  echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                                              }

                                              echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                                              ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
<?php include_once("footer.php"); ?>
<script>
function new_modal(obj) {
    var obj_data = $(obj).attr("deta-cnt");
    $('#r_task').html(obj_data);
    $('#taskModal').modal('show');
}
</script>
<div class="modal fade" id="taskModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Task </h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <label id="r_task"> </label>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#end_date").datetimepicker({format: 'DD-MM-YYYY'});

        $("#search_deadline").change(function(){
            if($(this).val()=="Custom Date"){
                $('.display_date').removeClass('hide');
            }else{
                $('.display_date').addClass('hide');
            }
        }); 

$.ajax({
                   url: 'list_category.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   // data: dt, 
                  success: function(result){ 
                       $('#category').html(result.cat_msg);
                        $('#categoryModal').modal('hide');
                        $('#ad_category').val('');
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });










        
    });
</script>
<?php
}  
?>

<script>
function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }
</script>
<script>
$(document).ready(function() {
    var pageIdentifier = window.location.pathname;  
    if (sessionStorage.getItem('sectionVisible_' + pageIdentifier) === 'true') {
        $('#hideshow').show(); 
    } else {
        $('#hideshow').hide();  
    }
    $('#open_srch').click(function() {
        $('#hideshow').slideToggle();  
        if ($('#hideshow').is(':visible')) {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'true');  
        } else {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'false');  
        }
    });
});


</script>

<script>

let openedTabs = {}; 
function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

   
   if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
}
</script>

<script>
function toggleTaskContent(el) {
    const container = el.closest('td').querySelector('.task-text');
    const fullContent = container.getAttribute('data-full');
    const shortContent = fullContent.substring(0, 40) + "...";

    if(el.getAttribute('data-expanded') === 'true') {
        // Collapse to short content
        container.innerText = shortContent;
        el.innerText = "View More";
        el.setAttribute('data-expanded', 'false');
    } else {
        // Expand to full content
        container.innerText = fullContent;
        el.innerText = "View Less";
        el.setAttribute('data-expanded', 'true');
    }
}
</script>

<script>
function toggleAssignees(el) {
    const container = el.closest('td').querySelector('.assignee-container');
    const fullContent = container.getAttribute('data-full');
    const shortContent = container.getAttribute('data-short');

    if(el.getAttribute('data-expanded') === 'true') {
        // Collapse to first 2 (short)
        container.innerHTML = shortContent;
        el.innerText = "View More";
        el.setAttribute('data-expanded', 'false');
    } else {
        // Expand to full
        container.innerHTML = fullContent;
        el.innerText = "View Less";
        el.setAttribute('data-expanded', 'true');
    }
}
</script>

