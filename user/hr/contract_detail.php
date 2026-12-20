<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {	$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	/*     * ********************************
     * BEGIN Data form excel 
	 form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

    if (isset($_GET['s_date'])) {
        $excel_s_date = $_GET['s_date'];
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $_GET['e_date'];
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
	
	
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Employee</li>
			 <li class="active">Contract Detail</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Contract Employee</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a href="add_emp.php"><i class="fa fa-plus"></i></a><li>
            <!--- bulk Modal box-->
            <li class="bul-btn"><a data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register Customer using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="customers.php?p=1" enctype="multipart/form-data">
                        <div class="form-body padlr20">
                          <div class="form-group text-center">
                            <input id="exampleInputFile1" name="file" title="Example : filename.csv " required="" type="file">
                          </div>
                          <div class="form-group mart30">
                              <div class="form-action">
                              <div class="">
                                
                                <input name="upload" value="Upload File" class="btn btn-circle btn-success" type="submit">
								<input name="reset" value="Reset" class="btn btn-circle btn-info" type="reset">
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                          </div>
                          <div class="form-group">
                            <a class="btn btn-default btn-outline" href="sample customer.csv">Click here to download sample CSV file.</a>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_cus.php" method="get">
                    <input name="userid" value="'.$_GET['userid'].'" type="hidden">
                    <input name="mobile" value="'.$_GET['mobile'].'" type="hidden">
                    <button type="submit" class="dow-btn" value="Export Customer Details"><i class="fa fa-download"></i></button>
					
                </form>
            </li>
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Contract Employee List
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-bordered table-hover">
                            <thead>
                          <tr>
                            <th>S.No</th>
                           
                           <th>Employee Code</th>
						    <th>Name</th>
                            <th>Designation</th>
                            <th>Start Date</th>
							<th>End Date</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                            </thead>
                            <tbody>
		<?php 					
		//~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~=
		//		Employe Listing Code begins 		=
		//__________________________________________=
				$qrytrans="select * from employee where company='".$_SESSION['company']."' and p_type='Contract' ";
				$result1=  mysql_query($qrytrans);  
				// echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';        
				$a = mysql_num_rows($result1);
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
					$qrytrans="select * from employee where company='".$_SESSION['company']."' and p_type='Contract'  order by sno limit $s,15";  //	
					$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
					// echo "<table cellspacing=0px cellpadding=4px width=160% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:center'>Employee ID</th><th style='text-align:left'>Employee Name</th><th style='text-align:left'>Employee Code</th><th style='text-align:left'>Designation</th><th style='text-align:left'>Contact</th><th style='text-align:left'>Basic Salary(".$currency.")</th><th style='text-align:left'>HRA %</th><th style='text-align:left'>Edu. Allow.%</th><th style='text-align:left'>Travel Allow.(".$currency.")</th><th>Email</th><th>Update</th></b></tr>";
				$i=1;
				$o=0;
					  while ($rowtrans = mysql_fetch_array($rstrans))
				{
				$j=(($_REQUEST['p']-1)*15)+$i; 
					$statuCls = "";
					if($rowtrans['status'] == "Confirmed"){$statuCls = 'class="active"';}
					elseif($rowtrans['status'] == "Probation"){$statuCls = 'class="pending"';}
					elseif($rowtrans['status'] == "Contract"){$statuCls = 'class="contract"';}
					elseif($rowtrans['status'] == "Trainee"){$statuCls = 'class="trainee"';}
				echo '<tr>
							<td>'.$j.'</td>
							<td>'.$rowtrans['eid'].'</td>
							<td>'.$rowtrans['name'].'</td>
							<td>'.$rowtrans['designation'].'</td>
							<td>'.$rowtrans['join_date'].'</td>
							<td>'.$rowtrans['cont_end'].'</td>
							
							<td><span '.$statuCls.'>'.$rowtrans['status'].'</span></td>
							<td>
							<button><a title="View" href="contract_view.php?id='.$rowtrans["sno"].'" class="DTTT_button_small"> <i class="fa fa-eye"></i></a></button>
                                <button title="Edit" onclick="emp_edit('.$rowtrans["sno"].')" class="DTTT_button_small"> <i class="fa fa-edit"></i></button>
                                <button title="Delete" onclick="emp_del(this,'.$rowtrans["sno"].')" id="btn'.$rowtrans['sno'].'" class="DTTT_button_small example3 .anc_trend"> <i class="fa fa-trash-o"></i></button>
							
							</td>
						</tr>';
						
					//echo"><td style='text-align:center;'>".$rowtrans['sno']."</td><td style='text-align:left;'>".$rowtrans['name']."</td><td style='text-align:left;'>".$rowtrans['eid']."</td><td style='text-align:left;'>".$rowtrans['designation']."</td>";
					//echo "<td  style='text-align:left;'>".$rowtrans['contact']."</td><td  style='text-align:left;'>".$rowtrans['b_salary']."</td><td  style='text-align:left;'>".$rowtrans['hra']."</td><td  style='text-align:left;'>".$rowtrans['ea']."</td><td  style='text-align:left;'>".$rowtrans['ta']."</td><td  style='text-align:left;'>".$rowtrans['email']."</td><td style='text-align:left;'><a href=edit_emp.php?id=".$rowtrans['sno'].">Update</a></td></tr>";


					$i++;
				}
						 
              ?>             
					
                            </tbody>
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
				 <!----------------------------Angular------------------------------
					<div ng-app="sampleApp">
						<div class="container">
							<div class="row">
							<div class="col-md-3">
							   <ul class="nav">
									<li><a href="#AddNewOrder"> Add New Order </a></li>
									<li><a href="#ShowOrders"> Show Order </a></li>
								</ul>
							</div>
							<div class="col-md-9">
								<div ng-view></div>
							</div>

							</div>

						</div>
					</div>--->
				 <!-------------------------------------------------------------------->
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <!-- jquery-confirm files -->

        <script type="text/javascript" src="js/jquery-confirm.js"></script>
<!--END jquery-confirm files-->
 <script type="text/javascript" >

		function emp_del(el,id){
		  emp_id = id;
			    $.confirm({
				title: 'Confirm!',
				content: 'Are You sure to delete !',
				confirm: function(){
						
						$.ajax({
						   type: "POST",
						   url: "ajaxPages/emp_del.php",
						   async: false,
						   data: {datafor:'xxYzc',emp_id : emp_id, },                     
						   dataType: "text",
						   success: function(mdata){             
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

<!-----------------------------------------//------------------------------//----------------------------------------->
<!----------------------------------------// STARTS : Angular attachments //------------------------------------------>
<!--
<script type="text/ng-template" id="add_order.html">
		<h2> Add Order </h2>
		{{message}}
</script>

<script type="text/ng-template" id="show_orders.html">

		<h2> Show Orders </h2>
		{{message}}
</script>

	<script src="http://ajax.googleapis.com/ajax/libs/angularjs/1.0.7/angular.min.js"></script>
	<script src="plugins/ang/project.js"></script>-->
<!------------------------------------------// ENDS : Angular attachments //------------------------------------------>
<!-----------------------------------------//----------------------------//------------------------------------------->

<?php
}

	 ?>