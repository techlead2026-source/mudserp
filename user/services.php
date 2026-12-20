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

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Services Lists</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Services Lists</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
         
            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_ser.php" method="get">
                    <input type="hidden" name="userid" value="'.$_GET['userid'].'">
                    <input type="hidden" name="mobile" value="'.$_GET['mobile'].'">
                    <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
                </form>
            </li>
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Services Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Service ID</th>
                            <th>Service Name</th>
							<th>Service Category</th>
                            <th>Remark</th>
                            <th>SAC</th>
                       <!---     <th>Action</th>  -->
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <?php
            
							$qrytrans="select * from services where company='".$_SESSION['company']."'";
							$result1=  mysql_query($qrytrans);   
							$total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows
								 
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
							$qrytrans="select * from services where company='".$_SESSION['company']."' order by sno limit $s,15";
							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = mysql_fetch_array($rstrans))
							{
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td>'.$j.'</td>';		 //--- serial Number
								echo '<td id="ser_id'.$j.'">'.$rowtrans['sno'].'</td>'; 		 //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['service'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['category'].'"></td>';						 //--- service catagory name 
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['remark'].'"></td>'; //--remark
                                                                echo '<td><input class="wd150" type="text" readonly="readonly"  name="sac'.$j.'" id="sac'.$j.'" value ="'.$rowtrans['sac'].'"></td>'; //--sac
								//echo '<td ><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button></td>'; //--- edit button
								//echo '<td><button id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-primary btn-sm"><i class="fa fa-trash"></i></button><button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-primary btn-sm"><i class="fa fa-close"></i></button></td>';
								echo '</tr>';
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
	
});

 </script>
 