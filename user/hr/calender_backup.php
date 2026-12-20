<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		if (isset($_POST['upload']))
		{ 
		$query1="insert into `leave`(`type`,`comment`,`s_date`,`e_date`,`company_id`)VALUES('".$_POST['emp_lev']."','".$_POST['lev_com']."','".$_POST['s_date']."','".$_POST['e_date']."','".$_SESSION['company_id']."')";
		//echo "$query1";
		$rstrans = $conn->query($query1);
		print'<script>alert ("leave successfully added");window.location="calender.php?p=1";</script>';  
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
            <li class="active">Leave Calendar</li>
          </ol>
        </section>
<!--        <section class="content-header">
            <h1>Leave Calendar</h1>
			 <div style="width:480px;float:right;">
			<form method="post" action="calender.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-5 no-padding">
                
                   <input type="hidden" name="p" value="1">
                   <input type="text" name="empcode" class="form-control" placeholder="Employee Code/ID"   style="margin-bottom:5px">
               
		    </div>
            <div class="col-md-3 no-padding-right">
               
           <input type="submit" name="search" value="Search" class="btn blue">
                
             
		  </div>
		  </form></div>
          </section>-->
          <section class="leave-list">
		   <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave Calendar
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
         <!-- <div class="container-fluid">
            <div class="row">
              <div class="col-md-6 col-sm-12 col-xs-12">
                
				 <div class="portlet box yellow">
                <div class="box box-primary no-border-radius">
                  <div class="portlet-title">
                    <div class="caption pull-left">
					<i class="fa fa-cogs"></i>Leave Calendar
                     
                    </div>
                    
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">-->
                        <table class="table table-bordered "  >
                         <tr>
						 <th>SNO</th>
						 <th>FROM DATE</th>
						 <th>TO DATE</th>
                      <th>NO. OF DAYS</th>
					  <th>LEAVE REMARKS</th>
					  
					  
						</tr>
						<?php
					
						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."'";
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
						
						$qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."' order by id limit $s,15";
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
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$j.'</td>';
								echo '<td>'.$rowtrans['s_date'].'</td>';
								echo '<td>'.$rowtrans['e_date'].'</td>';
							    echo '<td>'.$no_of_days.'</td>';
								echo '<td>'.$rowtrans['comment'].'</td>';
								
								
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
                    <div class="row">
                      <div class="col-md-5 col-sm-12">
                       
                      </div>
                      
                  </div>
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
				
				 </div>
                 
			 
			    <div class="col-md-6 col-sm-12 col-xs-12">
				<div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Leave Record 
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
				
				<!--<div class="portlet box yellow">
				 <div class="box box-primary no-border-radius">
			
				 <div class="portlet-title">
				 <i class="fa fa-cogs"></i>Leave Type
				 
				 </div> 
                <div class="portlet-body" style="display: block;">-->
				 <table class="table table-bordered table-hover"  >
                         <tr>
						 <th>EMP. ID</th>
                      <th>CL</th>
					  <th>PL</th>
					  <th>SL</th>
					  <th>LWP</th>
					   <th>PAL</th>
					   <th>MAL</th>
					   </tr>
					  <?php
//                                          echo $_SESSION['user_id'];
                                          $condition="eid='".$_SESSION['user_id']."'";	
//					  if(isset($_POST['empcode']))
//					  {
//					  $condition="eid like '%".$_POST['empcode']."%' and company='".$_SESSION['company']."' order by sno";
//					  }
//					  else{
//					  $condition="sno=''";	  
//					  }
					  $qrytrans23="select * from `employee` where $condition";
					     //echo $qrytrans23;
						 $rstrans23 = $conn->query($qrytrans23);
					$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans23 = $rstrans23->fetch_assoc())
							{
							   
								echo '<td>'.$rowtrans23['eid'].'</td>';
								echo '<td>'.$rowtrans23['r_cl'].'</td>';
							    echo '<td>'.$rowtrans23['r_pl'].'</td>';
								echo '<td>'.$rowtrans23['r_sl'].'</td>';
								echo '<td>'.$rowtrans23['r_lwp'].'</td>';
							    echo '<td>'.$rowtrans23['r_pal'].'</td>';
							    echo '<td>'.$rowtrans23['r_mal'].'</td>';
								
		echo '</tr>';
								$i++;
							}
							?>
						
                        </table>
						</div>
				 </div>
				 </div>
				</div> 
            </div>
          </div>
	
		
				 
        </section>
      </div>
<!-- End : Your page Content -->

<?php 
 include_once("footer.php"); 
 ?>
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


 
<?php 
   //----------- STarts : SELECT  ==============
	if($dprt != ""){
		echo '<script>$("#emp_dprt").select2().select2("val","'.$dprt.'");</script>';
	} 
	if($grade != ""){
		echo '<script>$("#emp_grade").select2().select2("val","'.$grade.'");</script>';
	} 
	//----------- Ends : SELECT  ================
}  ///----------- Main Closing of chklgn
?>
 