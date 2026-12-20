<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysql_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		//-------------------------------------------------------//
		//************** Service UOM List ******************//  
		//-------------------------------------------------------// 
		$qryuom="select * from pr_uom where company_id='".$_SESSION['company_id']."';";
		$rsuom = mysql_query($qryuom) or die (mysql_error($db));
		$uom='<option value="" > Select any uom</option>';
		while($rowuom = mysql_fetch_assoc($rsuom))
		{
          $uom.='<option value="'.$rowuom['name'].'">'.$rowuom['name'].'</option>';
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
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">MIS Count Report</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>MIS Count Report</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            <li>
                <form class="form-inline" method='post' action='services.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>   
           
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS MIS Count Report-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>MIS Count Report
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">



                      <div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 1</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage1) as c,stage1 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage1 IS NOT NULL 
             AND stage1 != '' group by stage1 "; 
			 
			  $stage1Count = 0;
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage1'].'</td>
<td>'.$rowtrans['c'].'
</tr>'; 
 $stage1Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage1Count.'</b></td></tr>';
     ?>
	 
         
                        </tbody>
                      </table>


                    </div>




                        <div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 2</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage2) as c,stage2 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage2 IS NOT NULL 
             AND stage2 != ''  group by stage2 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
			  
			   $stage2Count = 0;
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage2'].'</td>
<td>'.$rowtrans['c'].'
</tr>';
 $stage2Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage2Count.'</b></td></tr>';
     ?>
         
                        </tbody>
                      </table>


                    </div>





<div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 3</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage3) as c,stage3 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage3 IS NOT NULL 
             AND stage3 != ''  group by stage3 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
			  $stage3Count = 0;
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage3'].'</td>
<td>'.$rowtrans['c'].'
</tr>';
$stage3Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage3Count.'</b></td></tr>';
     ?>
         
                        </tbody>
                      </table>


                    </div>





<div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 4</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage4) as c,stage4 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage4 IS NOT NULL 
             AND stage4 != ''  group by stage4 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
			   $stage4Count = 0;
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage4'].'</td>
<td>'.$rowtrans['c'].'
</tr>';
$stage4Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage4Count.'</b></td></tr>';
     ?>
         
                        </tbody>
                      </table>


                    </div>





<div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 5</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage5) as c,stage5 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage5 IS NOT NULL 
             AND stage5 != ''  group by stage5 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
			   $stage5Count = 0;
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage5'].'</td>
<td>'.$rowtrans['c'].'
</tr>';
$stage5Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage5Count.'</b></td></tr>';
     ?>
         
                        </tbody>
                      </table>


                    </div>





<div class="col-md-2">
                        
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>Stage 6</th>
                            <th>Count</th>
                           
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                         

            <?php

              $qrytrans="select count(stage6) as c,stage6 from stage_master_status where company_id='".$_SESSION['company_id']."' AND stage6 IS NOT NULL 
             AND stage6 != ''  group by stage6 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
			  $stage6Count += $rowtrans['c']; 
while ($rowtrans = mysql_fetch_array($result1)){
  
echo '<tr><td>'.$rowtrans['stage6'].'</td>
<td>'.$rowtrans['c'].'
</tr>';
$stage6Count += $rowtrans['c']; // Add the count to total
}
 echo '<tr><td><b>Total:</b></td><td><b>'.$stage6Count.'</b></td></tr>';
     ?>
         
                        </tbody>
                      </table>


                    </div>

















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
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
		
		<!-- Important Note about page -->
        <section class="content-header">
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
		<br>2.	Select  the defined category &  name the Service belonging to the same.
		<br>3.	Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
		</div>
		</div>
		</div>
		</div>
		</section>
		<!-- /Important Note about page -->
		
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 <script type="text/javascript">
 $(document).ready(function(){			//------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
		
    });
	
	$(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
		
    });
	
	
	
	$('#n_cat').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#category > option:first").prop( 'selected', 'selected' );
		

	});
	
	$("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
		if(category_value != ""){
			$('#n_cat').val("");
			$(".add-new").hide();
		}
    });
	
	
	
	$('#n_uom').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#uom > option:first").prop( 'selected', 'selected' );
		

	});
	
	
	$("#uom").on('change',function(){ //------- To hide New UOM Box after selecting category
        uom_value = $(this).val();
		if(uom_value != ""){
			$('#n_uom').val("");
			$(".add-new_uom").hide();
		}
    });
	
});

 </script>
 