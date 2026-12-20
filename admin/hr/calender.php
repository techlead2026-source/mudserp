<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Manage Holidays Calendar', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		if (isset($_POST['claimin']))
		{ 
        	$date1 = date('Y-m-d', strtotime($_POST['s_date']));
        	$date2 = date('Y-m-d', strtotime($_POST['e_date']));

			$month_from = date('m',strtotime($date1));
			$month_to = date('m',strtotime($date2));
			$year_from = date('Y',strtotime($date1));
			

			if($month_from==$month_to){
				$query1="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				VALUES('".$_POST['lev_com']."','".$date1."','".$date2."','".$_SESSION['company_id']."')";
				$rstrans = $conn->query($query1);
			}else{
				
				$last_day_from= date("Y-m-t", strtotime($date1));
				$f_date_to=$year_from.'-'.$month_to.'-01';

				$query1="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				VALUES('".$_POST['lev_com']."','".$date1."','".$last_day_from."','".$_SESSION['company_id']."')";
				$query2="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				VALUES('".$_POST['lev_com']."','".$f_date_to."','".$date2."','".$_SESSION['company_id']."')";
				$rstrans = $conn->query($query1);
				$rstrans = $conn->query($query2);
			}
			
			//$year=date("Y",$time);

			
			//echo "$query1";
			if($rstrans){
				visited($_SERVER['REMOTE_ADDR'], 'Added:Human Resource/Added Holiday Calendar', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
			
			print '<script>alert ("leave successfully added");window.location="calender.php?p=1";</script>';  
	        }
			
		}
		
		
			 
			 
			 
			 
		 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Manage Holidays Calendar</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Manage Holidays Calendar</h1>
            

            <ul class="nav navbar-nav navbar-right">
            
               <!-- common search -->
         <li>  <form class="form-inline" method='post' action='calender.php?p=1' style="padding-right:100px;">
              <div class="form-group">
                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                <input type="hidden" name="p" value="1">
            </div>
            <div class="form-group">
                <button class="btn blue" type="submit" name="c_search">Search</button>
            </div>
        </form>
        </li>
        <!-- /common search -->
            
            
            
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
				<div class="modal fade" id="myModal"  role="dialog"  >
                <div class="modal-dialog" role="document" style="margin-top:120px;">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">ADD HOLIDAY</h4>
                    </div>
                    <div class="modal-body">
                      <form class="form-horizontal" id="cusRes" action="calender.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">HOLIDAY NAME</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-user"></i>
                                </span>
                                <input class="form-control input-circle-right" id="cmpny_userid" name="lev_com" type="text" placeholder="Enter leave type" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">FROM DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input type="text" name="s_date" id="s_date" class="form-control input-circle-right " autocomplete="off" placeholder="Select Start Date" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">TO DATE</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                <i class="fa fa-calendar"></i>
                                </span>
                                <input type="text" name="e_date" id="e_date" class="form-control input-circle-right " autocomplete="off" placeholder="Select End Date" required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" name="claimin" class="btn btn-circle blue" value="Add Holiday" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
					   </div>
                  </div>
                </div>
              </div>
                </li>              
               <li class="">
         <form action="download_cal.php" method="get">
		 <button type="submit" title="Download Calender" class="dow-btn"  value="Export Calendar"><i class="fa fa-download"></i></button>
		 </form>
			   
               </li>
       </ul>
        </section>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Holidays Calendar
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table  table-hover"  >
                         <tr>
						 <th>sno</th>
						  <th>From Date</th>
					  <th>To Date</th>
                      <th>No of Days</th>
					  <th>Holiday Name</th>
					  <th>Action</th>
					 
						</tr>
						<?php
                                            if (isset($_POST['c_search'])) {
                                                $aaa = "(s_date like '%" . $_POST['keyword'] . "%' or e_date like '%" . $_POST['keyword'] . "%' or comment like '%" . mysql_real_escape_string($_POST['keyword']) . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                            }  
                                            else{
                                                $aaa="company_id='".$_SESSION['company_id']."'";
                                                $checked = '';
                                            }
                                            $qrytrans="select * from `leave` where ".$aaa;
//						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."'";
							$result1 = $conn->query($qrytrans);
							$total_cus=  $result1->num_rows;
							
															 
							$a = $total_cus;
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
						   $qrytrans="select * from `leave` where ".$aaa." order by s_date desc limit $s,15";
//						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."' order by id limit $s,15";
					     //echo $qrytrans;
						 $rstrans = $conn->query($qrytrans);
					$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
							   $startdate=strtotime($rowtrans['s_date']);
							   $enddate=strtotime($rowtrans['e_date']);
							   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
								$name = $rowtrans['name'];
								
                               $date1 = date('d-m-Y',$startdate);
                               $date2 = date('d-m-Y',$enddate);
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo '<td><input class="wd150 tydate" type="text" readonly="readonly" name="sdate'.$j.'" id="sdate'.$j.'" value ="'.$date1.'"></td>';
								//echo '<td>'.$rowtrans['s_date'].'</td>';
								echo '<td><input class="wd150 tydate" type="text" readonly="readonly" name="edate'.$j.'" id="edate'.$j.'" value ="'.$date2.'"></td>';
								//echo '<td>'.$rowtrans['e_date'].'</td>';
								echo '<td id="rdayz'.$j.'">'.$no_of_days.'</td>';
								echo '<td><input class="wd150" type="text" readonly="readonly" name="comment'.$j.'" id="comment'.$j.'" value ="'.$rowtrans['comment'].'"></td>';
							    
														
				echo '<td style="width:80px;">
								<button title="Edit" onclick=editable('.$j.',\'nwbtn'.$j.'\','.$rowtrans['id'].') id="nwbtn'.$j.'" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>
							    <button title="Delete" onclick="cal_del(this,'.$rowtrans["id"].')" id="delbtn'.$j.'" class="btn btn-default btn-xs example3 .anc_trend"> <i class="fa fa-trash-o"></i></button>
								<button title="Cancel" onclick="rowCancel('.$j.',\'nwbtn'.$j.'\')" id="cancel'.$j.'" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button></td>';	
                                  
                                  

								echo '</tr>';
								$i++;
							}

							
						
						?>
						
						
                        </table>
                    </div>
						<div class="row">
                      <div class="col-md-5 col-sm-12">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                           <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>               
						</div>
                      </div>
					<div class="col-md-7 col-sm-12">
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
                        </div>
                      </div>
					  
                  </div>
                   
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
      
<?php include_once("footer.php"); ?>
<script src="js/calenderScript.js"></script>
<script type="text/javascript">
function cal_del(el,id)
{
	id = id;
	$.confirm({
    	title: 'Confirm!',
    	content: 'Are You sure to delete !',
    	confirm: function()
		{				
			$.ajax({
				type: "POST",
				url: "ajaxPages/leave_del.php",
		    	async: false,
		    	data: {datafor:'xxYzc',id : id,},                     
		    	dataType: "text",
		    	success: function(mdata)
		   		{             
           			$(el).parents("tr").remove() 
		  			$.alert('leave deleted !');			
				}
			}); 
		},
	});
}  
</script>
</body>
</html>

<?php } ?>
