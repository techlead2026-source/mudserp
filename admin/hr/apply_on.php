 <?PHP  
include_once('chklogin.php');

        if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/On Duty Approval', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

 $qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';

    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['eid'] . '">' . $rst['name'] .'('.$rst['eid']. ')</option>';
    }
      
	if(isset($_POST['add_od'])){

    $emp_id = $_SESSION['user_id'];
    $date = $_POST['date'];
    $company_id = $_SESSION['company_id'];

    $check_qry = "SELECT * FROM emp_on_duty 
                  WHERE emp_id = '$emp_id' 
                  AND date = '$date' 
                  AND company_id = '$company_id'";

    $check_res = $conn->query($check_qry);

    if($check_res && $check_res->num_rows > 0){
        echo "<script>alert('Already applied for On Duty on this date!');window.location.href='apply_on.php?p=1;'</script>";
    } else {

        $qry_ins = "INSERT INTO emp_on_duty 
                    SET emp_id = '$emp_id',
                        date = '$date',
                        company_id = '$company_id',
                        status = 'Pending'";

        if($conn->query($qry_ins)){
			visited($_SERVER['REMOTE_ADDR'], 'Added:Human Resource/Added On Duty Request', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
            echo "<script>alert('On Duty Applied Successfully');window.location.href='apply_on.php?p=1;'</script>";
        } else {
            echo "Error: " . $conn->error;
        }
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
   

<style>
    .mar_btm{
	margin-bottom:0px;
     }
     </style>
<html>
<head>

</head>

<body>


</body>
</html>
      <!-- Content Wrapper. Contains page content -->
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">On Duty Approval Request</li>
          </ol>
        </section>
		         
        <section class="content-header">
            <h1>On Duty Approval Request</h1>
			
			<ul class="nav navbar-nav navbar-right">

               
                <li class="cus-btn"><a data-toggle="modal" title="Attendance Punch-In" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header cus-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Apply OD</h4>
                                </div>
                                <div class="modal-body">
                                    <form class="form-horizontal" id="cusRes" action="apply_on.php?p=1" method="post">
                                        <!----------- STARTS : ADD CUSTOMER FORM ----------->
                                        <div class="form-body">

                                            

                                            <div class="form-group">
                                                <label class="col-md-4 control-lable text-left">DATE</label>
                                                <div class="col-md-8">
                                                    <div class="input-group padr20">
                                                        <span class="input-group-addon input-circle-left">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                        <input class="form-control input-circle-right is-datepick" id="startdate" name="date" type="date" value="<?php echo date('Y-m-d')?>"  required="">
                                                        <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                                                    </div>

                                                </div>
                                            </div>
											
											  <div class="form-group">
                                                <label class="col-md-4 control-lable text-left">From Time</label>
                                                <div class="col-md-8">
                                                    <div class="input-group padr20">
                                                        <span class="input-group-addon input-circle-left">
                                                            <i class="fa fa-clock"></i>
                                                        </span>
                                                        <input class="form-control input-circle-right is-datepick" id="" name="from_time" type="time" required="">
                                                    </div>
                                                </div>
                                            </div>
											
											 <div class="form-group">
                                                <label class="col-md-4 control-lable text-left">To Time</label>
                                                <div class="col-md-8">
                                                    <div class="input-group padr20">
                                                        <span class="input-group-addon input-circle-left">
                                                            <i class="fa fa-clock"></i>
                                                        </span>
                                                        <input class="form-control input-circle-right is-datepick" id="" name="to_time" type="time" required="">
                                                    </div>
                                                </div>
                                            </div>

                                            

                                            <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="col-md-offset-2 col-md-9">
                                                        <input type="submit" name="add_od" class="btn btn-circle blue" value="Submit" >
                                                        <input type="reset" id="reset" class="btn btn-circle default">
                                                    </div>
                                                </div>
                                            </div>

                                    
                                </div></form>
                            </div>
                        </div>
                    </div>
    </div>
    </li>


    </ul>
	
	
            </section>
      
       <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="apply_on.php?p=1">
                       
                                           
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date" value="<?php if($_GET['s_date']){ echo $_GET['s_date']; } ?>">
                                <input type="hidden" name="p" value="1">
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                             <input type="text" 
       name="e_date" 
       id="e_date_id" 
       class="form-control" 
       autocomplete="off"
       value="<?php echo (isset($_GET['e_date']) && $_GET['e_date']!='') ? $_GET['e_date'] : date('Y-m-d'); ?>"
       placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->
      
      
      
      
      
      
      
			
		<!--------Table Section Start----->	
			 <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>On Duty Approval Request
                        </div>
						<div class="tools pull-right">

                                       
                                        
                                </div>
					</div>    
    
   
   
   
                          
			<div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" style="overflow-x:scroll;">
                        <table class="table table-hover">
                           <thead>
                                   <tr>
						                <th>sno</th>
						                <th>Emp Id</th>
						                <th>Name</th>
					                    <th>Date</th>                                               
					                    <th>From Time</th>                                               
					                    <th>To Time</th>                                               
					                    <th>Status</th>                                               
					                    <th>Action</th>
                                                        
                                     </tr>
                             </thead>
                        </tbody>
			
			<?php
                        
            if (isset($_REQUEST['submit'])) {
//               
             $sDate = date('Y-m-d',strtotime($_REQUEST['s_date']));  
            $eDate = isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != NULL ? date('Y-m-d',strtotime($_REQUEST['e_date'])) : date('Y-m-d');                                        
//        $aaa = "(date between '" . $sDate . "' and '" . $eDate . "') and (name like '%" . $_REQUEST['empname'] . "%' and empid like '%" . $_REQUEST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
       $aaa="";
            if($sDate){
            $aaa .= "(date between '" . $sDate . "' and '" . $eDate . "') and ";
        }
       
       
            $aaa .= "company_id='" . $_SESSION['company_id'] . "'";
        } 
          
           else {
              // $to_day =date('Y-m-d');
        $aaa = "company_id='" . $_SESSION['company_id'] . "'";
            }
					
						    $qrytrans="select * from `emp_on_duty` where $aaa";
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
						
						   $qrytrans="select * from `emp_on_duty` where $aaa order by date DESC limit $s,15";
				 
						    $rstrans = $conn->query($qrytrans);
					        $i=1;     
							$o=0;
								  while ($rowtrans = $rstrans->fetch_assoc())
							{
									$j=(($_REQUEST['p']-1)*15)+$i; 
								
							$qry_emp = "select name from employee where eid = '".$rowtrans['emp_id']."'";
							$rs_emp = mysql_query($qry_emp,$db);
							$row_emp = mysql_fetch_assoc($rs_emp);
							
							   
                              
?>


							
								                          
								<tr>
								<td><?= $i;?></td>
								<td><?= $rowtrans['emp_id']?></td>
								<td><?= $row_emp['name']?></td>
								<td><?= $rowtrans['date']?></td>
								<td><?= $rowtrans['from_time']?></td>
								<td><?= $rowtrans['to_time']?></td>
								<td><?= $rowtrans['status']?></td>
								
								<td>
								
								<?php
if($rowtrans['status'] != 'Approved' ){
?>
								 <a href="approve_on.php?id=<?php echo $rowtrans['id']?>" 
       onclick="return confirm('Are you sure to approve this attendance?')" title="Approve Request">
         <i class="fa fa-check" style="color: green;"></i>
    </a>
<?php } else{?>
 <a href="javascript:void(0);" style="pointer-events: none; opacity: 0.5; cursor: not-allowed;">
        <i class="fa fa-check" style="color: green;"></i>
    </a>
<?php }?>

<?php
if($rowtrans['status'] != 'Rejected' ){
?>
 <a href="reject_on.php?id=<?php echo $rowtrans['id']?>&emp_id=<?php echo $rowtrans['emp_id']?>&date=<?php echo $rowtrans['date']?>" 
       onclick="return confirm('Are you sure to reject this attendance?')" title="Reject Request">
         <i class="fa fa-times" style="color: red;"></i>
    </a>
<?php } else{?>
<a href="javascript:void(0);" style="pointer-events: none; opacity: 0.5; cursor: not-allowed;">
        <i class="fa fa-times" style="color: red;"></i>
    </a>

<?php } ?>
<!--	
<?php
if($rowtrans['status'] == 'Pending' || $rowtrans['status'] == 'Rejected'){
?>
    <a href="delete_on.php?id=<?php echo $rowtrans['id']?>" 
       onclick="return confirm('Are you sure to delete this row?')">
        <i class="fa fa-trash"></i>
    </a>
<?php
} else {
?>
    <a href="javascript:void(0);" style="pointer-events: none; opacity: 0.5; cursor: not-allowed;">
        <i class="fa fa-trash"></i>
    </a>
<?php
}
?>-->
</td>
								</tr>
							
							<?php
$i++;							
							}
							
							?>
								

				  </table>
				  
				</div>		<!----Portlet Table --->
				


<script>
$(document).on("click", ".open-modal", function(e){
    e.preventDefault();

    var emp = $(this).data("emp");
    var date = $(this).data("date");

    $("#emp_code_show").text(emp);
    $("#log_table_data").html("<tr><td colspan='6'>Loading...</td></tr>");

    $.ajax({
        url: "aten_logs.php",
        type: "POST",
        data: { empid: emp, date: date },
        success: function(response){
            $("#log_table_data").html(response);
        }
    });
});
</script>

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


				
				</div>    <!-----Close Portletbody---->
			
		
   </div>
   </div>
   </div>
   </div>
   </div>
   </section>

		
		
		
			
			
</div>    <!----Close Main Height----->
<?php include_once("footer.php"); ?>
   <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date_id').datepick({dateFormat: 'yyyy-mm-dd'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'yyyy-mm-dd'});
$('#startdate').datepick();
$('#a_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#a_date').datepick();
$('#e_date_id').datepick();
});
</script>
<!--------------------starts : SELECT  --------------->
    <script src="plugins/ang/select/select2.full.min.js"></script>
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
   <script type="text/javascript">
   //----------- STarts : SELECT  ==============
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
   });
   //----------- Ends : SELECT  ================
   //----------- Starts : PF/ESI  ==============

   //----------- Ends : PF/ESI  ==============
  

  </script>


   
  <script src="js/attendanceScript.js"></script><!------------attendance Page Script ------------>  
    <script type="text/javascript" src="js/jquery-confirm.js"></script>
    <script type="text/javascript" >
        function atten_del(el,id) {
		    emp_id = id;
			$.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function(){
					$.ajax({
						type: "POST",
						url: "ajaxPages/atten_del.php",
						//async: false,
						data: {datafor:'xxYzc',emp_id : emp_id,},                     
						dataType: "html",
						success: function(mdata) {             
							console.log(mdata); 
							//alert(mdata.length);
							$(el).parents("tr").remove() 
							$.alert('Employee deleted !');
									
						}
					}); 
				},
				//cancel: function(){
				//	$.alert('Canceled!')
				//}
			});
		}
		function emp_edit(id){
		  emp_id = id;
		  $.ajax({
		   type: "POST",
		   url: "ajaxPages/emp_edit.php",
		   async: false,
		   data: {datafor:'ccZty',emp_id : emp_id, },                     
		   dataType: "text",
		   success: function(edata){             
				var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ emp_id +'" /></form>';	
				$('body').append(htmlData);
				$('form#sendEmpEditForm').submit();
			}
			}); 

		}

</script>

   
   
	 <?php
	//----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
  ///----------- Main Closing of chklgn
	 }
	 ?>  
      
        