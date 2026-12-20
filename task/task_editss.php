<?php              
include_once('chklogin.php');
if ($val==1)
    {
		
	// error_reporting(E_ALL);
// ini_set('display_errors', 1);                     
   
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Time Sheet Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysqli_query($conn,$qrycat) or die (mysqli_error($conn));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysqli_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 <script type="text/javascript">
function selectManager(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("manager").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","select_manager.php?q="+str,true);
        xmlhttp.send();
    }
	
}
</script>

<style>
 #hideshow {
    display: none; 
}


.content-bar{
	display:none;
}

@media screen and (max-width:768px){
	.content-header{
		margin-top:85px;
		
}
.content-header h1{
	margin-bottom:-40px;
}
.navbar-nav .dow-btn {
	margin-top:0;
}
.navbar-nav .cus-btn{
	margin-top:0px;
}
.btn.blue{
	margin-bottom:10px;
}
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
</style>
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php?p=1"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Time Sheet</li>
          </ol>
        </section>
        <section class="content-header">
		<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-8">
          <h1>Time Sheet</h1>
		 </div>
		<div class="col-md-6 col-sm-6 col-xs-4">	
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
        <li>
                <form action="download_task_history.php" method="get">
		  <input type="hidden" name="keyword" value="<?php echo $_GET['keywords']; ?>">
						   <input type="hidden" name="customer" value="<?php echo $_GET['customers']; ?>">
						    <input type="hidden" name="userid" value="<?php echo $_GET['user_id']; ?>">
						   <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
						   <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
          <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
           </li>  
<li class="cus-btn"><a id="open_srch" style=""><i class="fa fa-search"></i></a></li>
 	   
            <!---/ bulk Modal box-->
          </ul>
		 
		  </div>
		  </div>
        </section>
        <!-- new section starts here-->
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
                    <form class="mart15" method="get" action="task_editss.php?p=1">
                        <input type="hidden" name="p" value="<?=$_GET['p'];?>">
						<div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keywords" class="form-control" placeholder="Keywords">
                </div>
              </div>
							

				
						
						
							

						
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select  class="form-control no-border-radius" name="customers">
                                <option value=''>Select Customer</option>
                                               
                                            <?php
                                            $qrytra =
                                                "select distinct(cust_id) from task_content where company_id='" .
                                                $_SESSION["company_id"] .
                                                "' AND cust_id <> ''";
                                            ($rstr = mysqli_query($conn,$qrytra)) or  
                                                die(mysqli_error($conn));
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
						
						
									<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                
                               <select  class="form-control no-border-radius" name="user_id">
                                <option value=''>Select User</option>
                                               
                                            <?php
                                            $qrytra =
                                                "select distinct name,userid from user where company='" .
                                                $_SESSION["company"] .
                                                "' and user_status='Active'";
                                            ($rstr = mysqli_query($conn,$qrytra)) or
                                                die(mysqli_error($conn));
                                            //$assign='';
                                            while (
                                                $rst = mysqli_fetch_assoc($rstr)
                                            ) { ?>
                                                    <option value="<?php echo $rst[
                                                        "userid"
                                                    ]; ?>"><?php echo $rst[
    "name"
]; ?></option>
                                                <?php }
                                            ?>
                                            </select>
                            </div>
                        </div>
						
						
						 <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="date" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                </div>
              </div>
         
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="date" name="e_date" id="e_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" placeholder="Select End Date">
                </div>
              </div>
						
						
						
						
						
						
					
						
						
                        
                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="search">Search</button>
                            
                        
                    </form>
					
					
				</div>
				</div>
				 <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()" style="margin-bottom:10px;float:left;top:-60px; position:relative; !important"><?= BACK_BUTTON?></a>
                </div>
            </div>
			
        </div>
		 
    </section>
	
	<?php 
	if (isset($_GET['search'])) {
		visited($_SERVER['REMOTE_ADDR'], 'Searched:Task Management/Searched Time Sheet ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
			$s_date= $_GET['s_date'];
			$e_date= $_GET['e_date'];
			if(!empty($_GET['s_date'])){
				 $agg.=" and start_date between '$s_date' and '$e_date' and end_date between '$s_date' and '$e_date' ";
			}
			 
			
			if(!empty($_GET['customers'])){
                 $agg.=" and cust_id = '".$_GET['customers']."'";
                } 
				
				if(!empty($_GET['user_id'])){
                 $agg.=" and user_id = '".$_GET['user_id']."'";
                } 
				
				if($_GET['keywords']){
          $agg.= " and task_content.sno like '%".$_GET['keywords']."%' ";
        }
		}
		
		
		
                else{
                   $agg= "";
                }
				
				
				
				
				 $qrytrans111 = "
   SELECT task_content.sno AS task_content_sno,task_content.*, task_timer_history.*
FROM task_content 
LEFT JOIN task_timer_history 
ON task_content.sno = task_timer_history.task_id 
    WHERE task_content.company_id = '".$_SESSION['company_id']."' and task_content.cust_id!='0' and task_content.cust_id!='' $agg
";
$result111=  mysqli_query($conn,$qrytrans111);   
$total_sec=0;
		while($data= mysqli_fetch_array($result111)){
			$total_sec += floatval($data['total_second']);    
		}
		
		$seconds = $total_sec;
								$hours = floor($seconds / 3600);
									$minutes = floor(($seconds % 3600) / 60);
									$seconds = $seconds % 60;
	
	?>
	
	
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
                  <!-- list starts here-->
                  <div id="list" class="tab-pane fade in active">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                      <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-cogs"></i>Time Sheet
                          </div>
                          <div class="tools pull-right" style="color:whtie">
                           
                              <b>Total Time:-</b><?= sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds)?>
                           
                          </div>
                        </div>
                        <div class="portlet-body" style="display: block;">
                          <div class="table-scrollable">
                            <table class="table table-bordered table-hover">
                              <thead>
                                <tr>
                                  <th>S.No</th>
                                  <th>Task ID</th>
                                  <th>Ticket ID</th>
                                  <th>Task Headline</th>
								  <th>Customer Name</th>
                                  <th>Username</th>
                                  <th>Start date</th>
                                  <th>End Date</th>
                                  <th>Start Time</th>
                                  <th>End Time</th>
                                  <th>Total Time</th>
                                  <th>Action</th>
                                  <!--<th>Delete</th>-->
                                </tr>
                              </thead>
                              <tbody class="bg-same">
							  
							  
							  
								  <?php
					
		

		  $qrytrans = "
   SELECT task_content.sno AS task_content_sno,task_content.*, task_timer_history.*
FROM task_content 
LEFT JOIN task_timer_history 
ON task_content.sno = task_timer_history.task_id 
    WHERE task_content.company_id = '".$_SESSION['company_id']."' and task_content.cust_id!='0' and task_content.cust_id!='' $agg
";



		


		

									$result1=  mysqli_query($conn,$qrytrans);   
									$total_cus=  mysqli_num_rows($result1); 
										 
									$a = mysqli_num_rows($result1);
									$max= ceil($a/15);
									if (isset($_GET['p']))
									   { 
										if ($_GET['p']<1)
											{ $p=1; }
											else{
										$p= $_REQUEST['p']; }}
									else
									   { $p=1; }

									if ($p>=$max)
									   { if ($p==1)
											{ $q=$r=1; }
											
										 else
											{ $q= $p-1;
											  $r= $p;
											}
									   }
									elseif ($p=="1") 
										   { $q= $p;
											 $r= $p;
										   } 
									else 
									   { $q= $p-1;
										 $r= $p;
									   }

									$s=($p-1)*15;
									$t=($r*15);
		  $qrytrans = "
    SELECT task_content.sno AS task_content_sno,
	task_content.task AS task_headline,
	task_content.ticket_id AS tkt_id,
	task_content.*, task_timer_history.*
FROM task_content 
LEFT JOIN task_timer_history 
ON task_content.sno = task_timer_history.task_id 
    WHERE task_content.company_id = '".$_SESSION['company_id']."' and task_content.cust_id!='0' and task_content.cust_id!='' $agg ORDER BY STR_TO_DATE(task_content.add_date, '%Y-%m-%d %H:%i:%s') Desc limit $s,15
";


		    // print_r($qrytrans);
//                $qrytrans = "select * from user where (level='distributor') ".$agg."' order by sno limit $s,15";
//								$qrytrans="select * from user where (level='distributor') and company='".$_SESSION['company']."' order by sno limit $s,15";
									$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
										 
									$i=1; /// intializing for row generation
									$o=0;
									while ($rowtrans = mysqli_fetch_array($rstrans)){
										$snoo= $rowtrans['sno'];
										if(empty($rowtrans['sno'])){
											$snoo= $rowtrans['task_content_sno'];
										}
										$seconds = (int)$rowtrans['total_second']; // Cast to integer
								$hours = floor($seconds / 3600);
									$minutes = floor(($seconds % 3600) / 60);
									$seconds = $seconds % 60;
									
								$userid= $rowtrans['user_id'];
									$username = "SELECT * From user  WHERE userid='$userid'";
//                
                  $userdetails = mysqli_query($conn,$username) or die (mysqli_error($conn)) ;
//                             
                $getdet = mysqli_fetch_array($userdetails);
				
				$user_names= $getdet['display_username'];
                     
                 
                                                                        
									// query to select distributor enterprise name end
//                                                                        print_r($row_enterprise);
									
										$j=(($_REQUEST['p']-1)*15)+$i;
										echo '<tr id="row'.$j.'">';   //---Row Started for 1. // S No. // username // right** //  reporting manger** // userid // password** // contact** // email** // depart // status // delete 
										echo '<td ><input class="" style="width:20px" type="text" readonly="readonly"  value ="'.$i.'"></td>';		 //--- reporting managers
										echo '<td ><input class="" style="width:40px" type="text" readonly="readonly"  value ="'.$rowtrans['task_content_sno'].'"></td>';		 //--- reporting managers
										?>
										
									
									<td><?php echo $rowtrans['tkt_id']?></td>
									<td><?php echo $rowtrans['task_headline']?></td>
										
										<?php
								
										echo '<td ><input class="" type="text" readonly="readonly"  value ="'.$rowtrans['cust_id'].'"></td>';		 //--- reporting managers
										echo '<td id="username'.$j.'" class="" style="width:10%">'.$user_names.'</td>';		 //--- username
										echo '<td id="userid'.$j.'">'.$rowtrans['start_date'].'</td>'; 		 //--- userid
										echo '<td id="password'.$j.'">'.$rowtrans['end_date'].'</td>'; 		 //--- userid
										echo '<td ><input class="" type="text"  style="width:80px" readonly="readonly" id="mobile'.$j.'" value ="'.$rowtrans['start_time'].'"></td>';  //--- mobile no
										echo '<td ><input class="" type="text" readonly="readonly" style="width:80px" id="email'.$j.'" value ="'.$rowtrans['end_time'].'"></td>';  //--- email
										echo '<td id="userstatus'.$j.'">'.sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds).'</td>';
										echo "<td style='display:flex;'>
        <a class='btn btn-default btn-xs' style='margin-right:5px;' href='edit_task_new.php?id=".$snoo."&p=".$p."' title='Edit'><i class='fa fa-pencil'></i></a>
      
       <a class='btn btn-default btn-xs' href='view_task.php?sno=".base64_encode($rowtrans['task_content_sno'])."&p=".$p."' title='View' onclick='window.open(\"view_task.php?sno=".base64_encode($rowtrans['task_content_sno'])."&p=".$p."\", \"newwindow\", \"width=1300,height=600\"); return false;'>
            <i class='fa fa-eye'></i>
        </a>
      </td>";

										echo '</tr>';
										$i++;
									}
								  ?>
								</tbody>
                            </table>
                          </div>
						  <div class="row">
							  <div class="col-md-5 col-sm-6">
								<div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
									<?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
							  </div>
							  </div>
							  <div class="col-md-7 col-sm-6">
								<div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
								  <ul style="visibility: visible;" class="pagination">
									 <?php
									$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
									$pag='p='.$_REQUEST['p'];
									$lop=$_REQUEST['p']-1;
									$pop=$_REQUEST['p']+1;
									$amla='p='.$lop;
									$amlp='p='.$pop;
									$frt ='p=1';
									$lst='p='.$max;

									echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
									if ($_REQUEST['p']>1)
									{ 

									echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
									}
									for($i=1; $i<=$max; $i++)
									{ 
										 if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
										  {
										$pag='p='.$_REQUEST['p'];
										  $aml='p='.$i;
										  if($i==$_REQUEST['p'])
										  {
										  $active='active';
										  }
										  else{$active='';}
										 echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
										  echo $i;
										  
										  echo "</a></li>";
										}
										}

									if ($_REQUEST['p']<$max)
									{ 
										echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
									}

									 echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

									?>
								  </ul>
								</div>
							  </div>
						  </div>
                        </div>
                      </div>
                      <!--END SAMPLE TABLE PORTLET-->
                    </div>
                  </div>
                  <!--/ list ends here-->
                  <!--add user starts here-->  
                  <div id="adduser" class="tab-pane fade">  
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Add New Distributor
                            </div>
                          </div>
                          <div class="portlet-body form">
			
		<!------------------------------------New Code------------------------------------------------>
               
		<!------------------------------------New Code------------------------------------------------>				  
                          <!--<form class="horizontal-form" action="distributors.php?p=1" id="addUser" method="post">-->
                          <!--<form class="horizontal-form" action="distributors.php?p=1"  method="post">-->
                        <form class="horizontal-form" action="distributors.php?p=1" id="addUser" method="post">
                            <div class="form-body">
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Enterprise Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-users"></i>
                                      </span>
                                        <input class="form-control" name="enterprise_name" id="enterprise_name" placeholder="Enter your distributor" type="text" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact Person</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <input class="form-control" id="username" name="username" placeholder="Contact Person" type="tel">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
							  
							  <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                        <input class="form-control" name="contact" id="contact" placeholder="Enter your contact no" type="tel" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Login ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <input class="form-control" name="userid" id="userid" placeholder="Enter Login id" type="text">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              </div>
							  
                              <div class="row">
                                
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Email ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                        <input class="form-control" id="useremail" name="useremail" placeholder="Enter your email address" type="email">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" placeholder="Enter your password" id="newpsw" name="newpsw" type="text" >
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_newpsw"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Distributor Level</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-sitemap"></i>
                                      </span>
                                        <select class="form-control" name="distributor_level" id="distributor_level">
									  <option value="">Select Distributor Level</option>
									  <option value="3">Level-3</option>
									  <option value="2">Level-2</option>
									  <option value="1">Level-1</option>
									  </select>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_distributor_level"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Sales Manager</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                        <select class="form-control" name="sales_manager" id="sales_manager">
									   <option value="">Select Sales Manager</option>
									   <?php echo $sales_manager; ?>
									   </select>
									   <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sales_manager"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">GSTIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                        <input class="form-control" placeholder="GSTIN" name="s_tax" id="s_tax" type="text" >
									</div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">State Code</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                        <input class="form-control" placeholder="State Code" name="tin" id="tin" type="text" >
									</div>
                                  </div>
                                </div>
					<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label"> License Key</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-key"></i>
                                      </span>
                                        <input class="form-control" id="lic_key" name="lic_key" required onkeyup="get_lic_key(this)" data-id="expired_date" placeholder="Enter your License Key" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_lic_key"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Expired Date</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                      </span>
                                        <input class="form-control" name="expired_date" id="expired_date" readonly="" required="" placeholder="Enter your Expired Date" type="text">
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_expired_date"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>		 
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">Address</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-map-marker"></i>
                                      </span>
                                        <textarea class="form-control" placeholder="Address" name="address" id="address"></textarea>
									</div>
                                  </div>
                                </div>
                                  
							</div>
							  
                            </div>
                            <div class="form-actions left" style="text-align:right;">
                                 <input type="submit" name="newuser" value="Submit" class="btn blue">
                              <!--<button class="btn blue" type="button" onclick="formValidJson();">Add Distributor</button>-->
							  <button class="btn default" type="button">Reset</button>
                            </div>
                          </form>
	
                          </div>
                        </div>
                      </div>




                          
                    <!--add user contact form starts here-->
                  </div>
                </div>
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
     <script type="text/javascript">
//    -------------------------get HSN
function get_lic_key(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
//    alert(pat2+''+pat);
    $.post('get_lic_key.php', {id:pat}, function(result){    
        if(result.sts=='FALSE')
        {
           $('#span_lic_key').show();   
           $('#span_lic_key').text(result.val);   
           $(pat2).val('');  
        }  
        else{
            $(pat2).val(result.sts); 
            $('#span_lic_key').hide();   
        } 
           
//            alert('ee'+result); 
        });
}
$(document).ready(function(){
	  $('select').select2();
  });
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

<!----------------------- End : Your page Content ----------------------->
<script src="js/distributorsScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}
 ?>
