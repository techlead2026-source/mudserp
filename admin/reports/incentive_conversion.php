<?php
include_once('chklogin.php');
     if ($val==1)
     {	$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
   //-- Employees & Emp-Code Name Query 
//    $qrytra="select * from employee where company='".$_SESSION['company']."'  and p_type='Permanent' or  p_type='Trainee' or  p_type='Contract'  GROUP BY name ORDER BY name ASC" ;
   $qrytra2="select distinct(status) from employee where p_type='Permanent' and  company='".$_SESSION['company']."'" ;    
    $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
    $status = '';
    while($rst2 = mysql_fetch_assoc($rstr2))
    { 
        $status.='<option value="'.$rst2['status'].'">'.$rst2['status'].'</option>';
        
    }   
	
    $employee = $ecode = '';
	
	// $qrytra="select distinct(eid) from employee where p_type='Permanent'  and  company='".$_SESSION['company']."' order by eid DESC" ;    
    // $rstr = mysql_query($qrytra) or die (mysql_error($db));
    // while($rst = mysql_fetch_assoc($rstr))
    // { 
        // $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
        
    // }   
	
    $qrytra_name="select distinct(name) from employee where p_type='Permanent' and  company='".$_SESSION['company']."' ORDER BY name ASC" ;
//    $qrytra_name="select distinct(name) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;
    $rstr_name = mysql_query($qrytra_name) or die (mysql_error($db));
    while($rst_name = mysql_fetch_assoc($rstr_name))
    {
        $employee.='<option value="'.$rst_name['name'].'">'.$rst_name['name'].'</option>'; 
        
    }
      
   //--- Date Updation
    $s_date = date('Y-m-d',strtotime($_POST['s_date']));
    if(isset($_POST['e_date'])) {
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }else {
        $e_date = date('Y-m-d');
    }    
      
      
	/**********************************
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Manage Incentive Conversion</li>
          </ol>        
        
        
        </section>
      
            
      
        <section class="content-header">        
       
          <h1>Manage Incentive Conversion</h1> 
          <ul class="nav navbar-nav navbar-right">
          
             <!-- common search -->
      
        <!-- /common search -->
      <?php 
	  $aaa = "where company_id = '".$_SESSION['company_id']."'";
       if(isset($_GET['submit']))  {
			if($_GET['month'] != ''){
			   $month = $_GET['month'];
			   
			   $aaa .= " and month = '$month' ";
			}
			if($_GET['year'] != ''){
			   $year = $_GET['year'];
			   
			   $aaa .= " and year = '$year' ";
			}
	   }
      ?>
         
          
            <!--Add Customer Modal box-->
            <li class="cus-btn"><a href="add_incentive_conversion.php"><i class="fa fa-plus"></i></a><li>
          
            <!---/ bulk Modal box-->
          </ul>     
        
        
        </section>
      
      <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="incentive_conversion.php?p=1">
                        <input type ="hidden" value ="1" name ="p">
                        <!-- <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control select2" name="empcode" id="empcode" required>
                                    <option value="">-Employee Code-</option>
                                    <?php // echo $ecode ?>
                                </select>
                            </div>
                        </div> -->
						
                        <div class="col-md-2 ">
                            <div class="form-group">
								<select class="form-control select2" name="month" id="month" >
									<option value="">-Month-</option>
									<?php
									for ($m = 1; $m <= 12; $m++) {
										$monthName = date("F", mktime(0, 0, 0, $m, 10));
										echo "<option value='$m'>$monthName</option>";
									}
									?>
								</select>
                            </div>
                        </div>
						
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control select2" name="year" id="year" >
									<option value="">-Year-</option>
									<?php
									$currentYear = date("Y");
									for ($y = $currentYear; $y >= 2025; $y--) {
										echo "<option value='$y'>$y</option>";
									}
									?>
								</select>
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
      
      
      
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Incentive Conversion
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                        <table class="table table-hover">
                            <thead>
                          <tr>
                            <th>S.No</th>
                            <!--<th>Employee Code/ID</th>-->
                            <th>Month</th>
                            <th>Year</th>
							<!--
                            <th>Percentage</th> -->
                            <th>From Percentage</th>
                            <th>To Percentage</th>
                            <th>Conversion Count From</th>
                            <th>Conversion Count To</th>
                            <th>Incentive %</th>
                            <th>Action</th>
                          </tr>
                            </thead>
                            <tbody>
		<?php 	
    
    
                               
               $qrytrans="select * from tbl_incentive_master $aaa";
				$result1=  mysql_query($qrytrans);         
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
                                

               
					$qrytrans="select * from tbl_incentive_master $aaa order by id desc limit $s,15";  //	
					$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
					
				$i=1;
				$o=0;
					  while ($rowtrans = mysql_fetch_array($rstrans))
				{
				$j=(($_REQUEST['p']-1)*15)+$i; 
				
				?>
					
				<tr>
							<td><?php echo $j;?></td>
							<!-- <td><?php //echo $rowtrans['emp_id']?></td> -->
							<td>
								<?php 
									$monthNum = $rowtrans['month'];
									$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
									echo $monthName;
								?>
							</td>
							<td><?php echo $rowtrans['year'] ?></td>
							<!-- 
							<td><?php echo $rowtrans['percentage'] ?></td> -->
							

							 
							<td> 
								<input type="number" step="any"
								class="form-control from_percent"
								data-id="<?php echo $rowtrans['id'];?>"
								value="<?php echo $rowtrans['from_percent'];?>">
							</td>
							 
							<td> 
								<input type="number" step="any"
								class="form-control to_percent"
								data-id="<?php echo $rowtrans['id'];?>"
								value="<?php echo $rowtrans['to_percent'];?>">
							</td>
							
							<td> 
								<input type="number"
								class="form-control from_conversion"
								data-id="<?php echo $rowtrans['id'];?>"
								value="<?php echo $rowtrans['from_conversion_count'];?>">
							</td>
							<td>
								<input type="number"
								class="form-control conversion"
								data-id="<?php echo $rowtrans['id'];?>"
								value="<?php echo $rowtrans['conversion_count'];?>">
							</td>
							<td>
								<input type="number" step="0.01"
								class="form-control incentive_percent"
								data-id="<?php echo $rowtrans['id'];?>"
								value="<?php echo $rowtrans['incentive_percent'];?>">
							</td>
				
							<td>
        <button onclick="return confirm('Are you sure you want to delete this record?');">
            <a href="delete_inc_conversion.php?emp_id=<?= $rowtrans['emp_id']; ?>&month=<?= $rowtrans['month']; ?>&year=<?= $rowtrans['year']; ?>">
                <i class="fa fa-trash"></i>
            </a>
        </button>
    </td>
    </td>
						</tr>
						
					
<?php
					$i++;
				}
						 
              ?>             
		<!-- Code for Paging -->  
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
                            </ul>
                        </div>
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
    
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <!-- jquery-confirm files -->

        <!--<script type="text/javascript" src="js/jquery-confirm.js"></script>-->
<!--END jquery-confirm files-->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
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
           // alert('form data'+htmlData);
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


<script>

$(".conversion").on("blur", function(){

var id = $(this).data("id");
var conversion = $(this).val();

$.ajax({
url:"../hr/update_conversion.php",
type:"POST",
data:{
	id:id,
	conversion:conversion,
	data:'conversion'
},
success:function(response){
console.log(response);
}
});

});



$(".from_conversion").on("blur", function(){

var id = $(this).data("id");
var from_conversion = $(this).val();

$.ajax({
url:"../hr/update_conversion_from.php",
type:"POST",
data:{
	id:id,
	from_conversion:from_conversion,
	data:'from_conversion'
},
success:function(response){
console.log(response);
}
});
});

$(".incentive_percent").on("blur", function(){

var id = $(this).data("id");
var incentive_percent = $(this).val();

$.ajax({
url:"../hr/update_conversion.php",
type:"POST",
data:{
	id:id,
	incentive_percent:incentive_percent,
	data:'incentive_percent'
},
success:function(response){
console.log(response);
}
});

});


$(".from_percent").on("blur", function(){

var id = $(this).data("id");
var from_percent = $(this).val();

$.ajax({
url:"../hr/update_conversion.php",
type:"POST",
data:{
	id:id,
	from_percent:from_percent,
	data:'from_percent'
},
success:function(response){
console.log(response);
}
});

});

$(".to_percent").on("blur", function(){

var id = $(this).data("id");
var to_percent = $(this).val();

$.ajax({
url:"../hr/update_conversion.php",
type:"POST",
data:{
	id:id,
	to_percent:to_percent,
	data:'to_percent'
},
success:function(response){
console.log(response);
}
});

});

</script>

<?php
}

	 ?>